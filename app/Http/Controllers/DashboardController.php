<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Barang;
use App\Models\Surat_Peminjaman;
use App\Models\Detail_Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $pegawai   = Pegawai::count();   
        $barang    = Barang::count();
        $surat_peminjaman = Surat_Peminjaman::count();
        $detail_peminjaman = Detail_Peminjaman::count();

        // HISTORY PEMINJAMAN
        $history = Detail_Peminjaman::with(['barang','surat.pegawai'])
                    ->latest()
                    ->take(10)
                    ->get();

        return view('home.dashboard', compact(
            'pegawai',
            'barang',
            'surat_peminjaman',
            'detail_peminjaman',
            'history'
        ));
    }
}