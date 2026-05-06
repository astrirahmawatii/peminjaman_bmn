<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detail_peminjaman extends Model
{
    use HasFactory;

    protected $table = 'detail_peminjaman';

    protected $fillable = [
        'id_barang',
        'no_surat',
        'jumlah',
        'lokasi_barang'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }

    public function surat()
    {
        return $this->belongsTo(Surat_Peminjaman::class, 'no_surat', 'no_surat');
    }
}