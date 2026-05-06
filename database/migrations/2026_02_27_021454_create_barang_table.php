<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('gambar');
            $table->string('nama_barang');
            $table->string('kode_barang');
            $table->string('jenis_barang');
            $table->string('merk');
            $table->string('jumlah_barang');
            $table->string('tahun_perolehan');
            $table->string('nilai_perolehan');
            $table->string('sumber_perolehan');
            $table->string('lokasi');
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
