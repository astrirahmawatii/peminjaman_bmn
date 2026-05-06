<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'nama_admin',  
        'username',
        'email',
        'password',
    ];

    // Relasi: admin bisa tangani banyak surat peminjaman
    public function suratPeminjaman()
    {
        return $this->hasMany(Surat_Peminjaman::class, 'id_admin', 'id');
    }
}