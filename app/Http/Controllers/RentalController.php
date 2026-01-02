<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\vehicles;
use App\Models\Review;
use App\Models\Rental;
use App\Models\Motor;
use Carbon\Carbon;
use Midtrans\Config;
use Midtrans\Snap;
class RentalController extends Controller
{
    public function index()
    {
        $vehicles = vehicles::all();
        $motors = Motor::latest()->get();
        $reviews = Review::latest()->take(3)->get();
        return view('home', compact('vehicles', 'reviews', 'motors'));
    }
    public function detail($id)
    {
        $motor = Motor::findOrFail($id);
        return view('detail', compact('motor'));
    }

    public function detailvehicles($id)
    {
        // Jika user belum login, redirect ke halaman register
        if (!auth()->check()) {
            return redirect()->route('register.form')->with('warning', 'Silakan daftar atau login terlebih dahulu untuk melanjutkan.');
        }

        // Jika sudah login, tampilkan halaman detail kendaraan
        $vehicles = vehicles::findOrFail($id);
        return view('rentMobil', compact('vehicles'));
    }

    public function rent(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'telepon' => 'required|numeric|digits_between:10,15',
            'alamat' => 'nullable|string|max:500',
            'tanggal_rental' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_rental',
            'catatan' => 'nullable|string|max:1000',
            'motor_id' => 'nullable|exists:motor,id',
            'vehicle_id' => 'nullable|exists:vehicles,id',
        ]);

        // Pastikan hanya salah satu yang diisi
        if (!$request->motor_id && !$request->vehicle_id) {
            return back()->withErrors(['Pilih kendaraan yang ingin disewa.']);
        }

        // Ambil data kendaraan
        $nama_kendaraan = null;
        $harga = null;
        $vehicleType = null;
        $vehicleId = null;

        if ($request->motor_id) {
            $motor = Motor::findOrFail($request->motor_id);
            $nama_kendaraan = $motor->nama_kendaraan;
            $harga = $motor->harga;
            $vehicleType = 'motor';
            $vehicleId = $motor->id;

            // Cek ketersediaan
            if (!$motor->status_tersedia) {
                return back()->withErrors(['Kendaraan ini sedang tidak tersedia.']);
            }
        } elseif ($request->vehicle_id) {
            $vehicle = Vehicles::findOrFail($request->vehicle_id);
            $nama_kendaraan = $vehicle->nama_kendaraan;
            $harga = $vehicle->harga;
            $vehicleType = 'vehicle';
            $vehicleId = $vehicle->id;

            // Cek ketersediaan
            if (!$vehicle->status_tersedia) {
                return back()->withErrors(['Kendaraan ini sedang tidak tersedia.']);
            }
        }

        // Simpan pemesanan
        $rental = Rental::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'tanggal_rental' => $request->tanggal_rental,
            'tanggal_kembali' => $request->tanggal_kembali,
            'catatan' => $request->catatan,
            'motor_id' => $request->motor_id,
            'vehicle_id' => $request->vehicle_id,
            'nama_kendaraan' => $nama_kendaraan,
            'harga' => $harga,
            'status' => 'pending', // ← tambahkan status
        ]);

        // 🔒 Set kendaraan menjadi TIDAK TERSEDIA
        if ($vehicleType === 'motor') {
            Motor::where('id', $vehicleId)->update(['status_tersedia' => false]);
        } else {
            Vehicles::where('id', $vehicleId)->update(['status_tersedia' => false]);
        }

        return back()->with('success', 'Penyewaan berhasil dikirim. Kami akan segera menghubungi Anda.');
    }


    public function showForm()
    {
        return view('detail'); // ganti dengan nama view kamu
    }

    public function submitReview(Request $request)
    {
        $request->validate([
            'review_text' => 'required|string|max:1000',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Review::create([
            'text' => $request->review_text,
            'rating' => $request->rating,
        ]);

        return back()->with('success', 'Ulasan berhasil dikirim.');
    }
    public function create($id)
    {
        $motors = Motor::findOrFail($id); // Ambil data dari database berdasarkan ID
        return view('detail', compact('motor'));
    }

    public function cancel(Request $request, $id)
    {
        $rental = Rental::where('id', $id)
            ->where('email', auth()->user()->email) // pastikan user pemilik
            ->firstOrFail();

        // Cek apakah sudah lewat tanggal rental
        if (Carbon::parse($rental->tanggal_rental)->isPast()) {
            return back()->withErrors(['Pembatalan gagal: Tanggal rental sudah lewat.']);
        }

        // Cek apakah status memungkinkan dibatalkan
        if (in_array($rental->status, ['cancelled', 'completed', 'paid'])) {
            return back()->withErrors(['Pembatalan gagal: Pesanan tidak dapat dibatalkan.']);
        }

        // Batalkan
        $rental->update(['status' => 'cancelled']);

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
    public function myRentals()
    {
        $rentals = Rental::where('email', auth()->user()->email)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.rentals', compact('rentals'));
    }
    public function processRental(Request $request)
    {
        // Validasi sama seperti sebelumnya
        // $request->validate([
        //     'nama' => 'required|string|max:255',
        //     'email' => 'required|email',
        //     'telepon' => 'required|numeric|digits_between:10,15',
        //     'alamat' => 'nullable|string|max:500',
        //     'tanggal_rental' => 'required|date|after_or_equal:today',
        //     'tanggal_kembali' => 'required|date|after:tanggal_rental',
        //     'catatan' => 'nullable|string|max:1000',
        //     'vehicle_id' => 'nullable|exists:vehicles,id',
        // ]);

        // Ambil data kendaraan & hitung total

        $vehicle = Vehicles::findOrFail($request->vehicle_id);
        $nama_kendaraan = $vehicle->nama_kendaraan;
        $harga_per_hari = $vehicle->harga;
        $vehicleType = 'vehicle';
        $vehicleId = $vehicle->id;
        if (!$vehicle->status_tersedia) {
            return back()->withErrors(['Kendaraan tidak tersedia.']);
        }

        // Hitung total harga penuh
        $tanggal_rental = Carbon::parse($request->tanggal_rental);
        $tanggal_kembali = Carbon::parse($request->tanggal_kembali);
        $durasi = $tanggal_rental->diffInDays($tanggal_kembali);
        $total_harga = $harga_per_hari * max(1, $durasi); // minimal 1 hari

        // Hitung DP 30%
        $dp = ceil($total_harga * 0.3);

        // Simpan pemesanan sementara (status: pending)
        $rental = Rental::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'tanggal_rental' => $request->tanggal_rental,
            'tanggal_kembali' => $request->tanggal_kembali,
            'catatan' => $request->catatan,
            'motor_id' => $request->motor_id,
            'vehicle_id' => $request->vehicle_id,
            'nama_kendaraan' => $nama_kendaraan,
            'harga' => $total_harga, // simpan harga penuh
            'status' => 'pending',
        ]);


        Vehicles::where('id', $vehicleId)->update(['status_tersedia' => false]);


        // === KONFIGURASI MIDTRANS ===
        $serverKey = config('services.midtrans.server_key');
        Config::$isProduction = false; // ganti jadi true di production
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // Buat parameter transaksi
        $params = [
            'transaction_details' => [
                'order_id' => 'RENT-' . $rental->id,
                'gross_amount' => $dp,
            ],
            'customer_details' => [
                'first_name' => $request->nama,
                'email' => $request->email,
                'phone' => $request->telepon,
            ],
            'item_details' => [
                [
                    'id' => $rental->id,
                    'price' => $dp,
                    'quantity' => 1,
                    'name' => 'DP 30% - ' . $nama_kendaraan,
                ]
            ],
            'finish_redirect_url' => route('whatsapp.redirect', ['id' => $rental->id]),
            'expiry' => [
                'start_time' => date('Y-m-d H:i:s T'),
                'unit' => 'minutes',
                'duration' => 60,
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            $redirectUrl = Snap::createTransaction($params)->redirect_url;

            return redirect($redirectUrl);
        } catch (\Exception $e) {
            \Log::error('Midtrans error: ' . $e->getMessage());
            return back()->withErrors(['Gagal memproses pembayaran. Silakan coba lagi.']);
        }
    }
    public function midtransCallback(Request $request)
    {
        $notif = $request->all();

        $orderId = $notif['order_id'];
        $statusCode = $notif['status_code'];
        $transactionStatus = $notif['transaction_status'];

        // Ambil ID rental dari order_id: "RENT-5" → 5
        $rentalId = (int) str_replace('RENT-', '', $orderId);
        $rental = Rental::find($rentalId);

        if (!$rental)
            return response('Rental not found', 404);

        // Update status berdasarkan notifikasi
        if ($statusCode == 200 || $transactionStatus == 'capture') {
            $rental->update(['status' => 'paid']);
        } elseif ($transactionStatus == 'cancel' || $transactionStatus == 'expire') {
            $rental->update(['status' => 'cancelled']);
            // Kembalikan status kendaraan
            if ($rental->motor_id) {
                Motor::where('id', $rental->motor_id)->update(['status_tersedia' => true]);
            } elseif ($rental->vehicle_id) {
                Vehicles::where('id', $rental->vehicle_id)->update(['status_tersedia' => true]);
            }
        }

        return response('OK', 200);
    }
    public function redirectToWhatsApp($id)
    {
        $rental = Rental::findOrFail($id);
        $waNumber = '6285129377747'; // nomor admin Anda
        $message = urlencode("Halo Admin, saya sudah melakukan DP 30% untuk pemesanan:\nNama: {$rental->nama}\nKendaraan: {$rental->nama_kendaraan}\nID Pemesanan: {$rental->id}");

        return redirect("https://wa.me/{$waNumber}?text={$message}");
    }
}
