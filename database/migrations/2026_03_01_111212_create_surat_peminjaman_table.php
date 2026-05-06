<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('surat_peminjaman', function (Blueprint $table) {
            $table->id();
            $table->integer('id_pegawai');
            $table->string('no_surat');
            $table->date('tanggal_surat');
            $table->date('tanggal_pimjam');
            $table->date('tanggal_kembali');
            $table->string('lokasi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_peminjamen');
    }
};
