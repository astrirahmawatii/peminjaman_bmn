<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;    

    protected $fillable = [
        'nama_pegawai',  
        'nip',
        'jabatan',
        'unit_kerja',
    ];

    // Relasi: pegawai punya banyak surat peminjaman
    public function suratPeminjaman()
    {
        return $this->hasMany(Surat_Peminjaman::class, 'id_pegawai', 'id');
    }
}