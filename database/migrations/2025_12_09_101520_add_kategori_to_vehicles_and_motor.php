<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->string('kategori')->after('nama_kendaraan')->nullable();
        });

        Schema::table('motor', function (Blueprint $table) {
            $table->string('kategori')->after('nama_kendaraan')->nullable();
        });
    }

    public function down()
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });

        Schema::table('motor', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });
    }
};
