<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $fillable = [
        'gambar',
        'nama_barang',
        'kode_barang',
        'jenis_barang',
        'merk',
        'jumlah_barang',
        'tahun_perolehan',
        'nilai_perolehan',
        'sumber_perolehan',
        'lokasi',
    ];


    public function detailPeminjaman()
    {
        return $this->hasMany(Detail_Peminjaman::class, 'id_barang');
    }
}