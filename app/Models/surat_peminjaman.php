<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat_Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'surat_peminjaman';

    protected $fillable = [
        'id_pegawai',
        'id_admin',
        'no_surat',
        'tanggal_surat',
        'tanggal_pinjam',
        'tanggal_kembali'
    ];

    // Relasi ke pegawai
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai', 'id');
    }

    // Relasi ke admin
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id');
    }

    // Relasi ke detail peminjaman
    public function detailPeminjaman()
    {
        return $this->hasMany(Detail_Peminjaman::class, 'no_surat', 'no_surat');
    }
}