<?php

namespace App\Http\Controllers;

use App\Models\Surat_Peminjaman;
use App\Models\Pegawai;
use App\Models\Detail_Peminjaman;
use Illuminate\Http\Request;

class Surat_PeminjamanController extends Controller
{
    // =========================
    // FUNCTION NOMOR OTOMATIS
    // =========================
    private function generateNomorSurat()
    {
        $bulan = date('m');
        $tahun = date('Y');

        $last = Surat_Peminjaman::whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->orderBy('id', 'desc')
            ->first();

        if ($last) {
            $lastNumber = (int) substr($last->no_surat, 0, 3);
            $noUrut = $lastNumber + 1;
        } else {
            $noUrut = 1;
        }

        $noUrut = str_pad($noUrut, 3, '0', STR_PAD_LEFT);

        $romawi = $this->bulanRomawi($bulan);

        return "$noUrut/PSDMBP/BMN/$romawi/$tahun";
    }

    // =========================
    // BULAN ROMAWI
    // =========================
    private function bulanRomawi($bulan)
    {
        $map = [
            '01'=>'I','02'=>'II','03'=>'III','04'=>'IV',
            '05'=>'V','06'=>'VI','07'=>'VII','08'=>'VIII',
            '09'=>'IX','10'=>'X','11'=>'XI','12'=>'XII'
        ];

        return $map[$bulan];
    }

 
    public function index()
    {
        $surat_peminjaman = Surat_Peminjaman::with('pegawai')->get();
        return view('home.surat_peminjaman.index', compact('surat_peminjaman'));
    }

    
    public function create()
    {
        $pegawai = Pegawai::all();
        return view('home.surat_peminjaman.create', compact('pegawai'));
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'id_pegawai' => 'required',
            'tanggal_surat' => 'required',
            'tanggal_pinjam' => 'required',
            'tanggal_kembali' => 'nullable',
            'barang' => 'nullable|array'
        ]);

        $surat = Surat_Peminjaman::create([
            'id_pegawai' => $request->id_pegawai,
            'no_surat' => $this->generateNomorSurat(),
            'tanggal_surat' => $request->tanggal_surat,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali ?: null
        ]);

        if ($request->barang) {
            foreach ($request->barang as $id_barang) {
                Detail_Peminjaman::create([
                    'no_surat' => $surat->no_surat,
                    'id_barang' => $id_barang,
                    'jumlah' => 1
                ]);
            }
        }

        return redirect()->route('surat_peminjaman.index')
            ->with('success', 'Surat berhasil disimpan');
    }

   
    public function edit($id)
    {
        $surat_peminjaman = Surat_Peminjaman::findOrFail($id);
        $pegawai = Pegawai::all();

        return view('home.surat_peminjaman.edit', compact('surat_peminjaman','pegawai'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'id_pegawai' => 'required',
            'no_surat' => 'required',
            'tanggal_surat' => 'required',
            'tanggal_pinjam' => 'required',
            'tanggal_kembali' => 'nullable'
        ]);

        $surat_peminjaman = Surat_Peminjaman::findOrFail($id);

        $surat_peminjaman->update([
            'id_pegawai' => $request->id_pegawai,
            'no_surat' => $request->no_surat,
            'tanggal_surat' => $request->tanggal_surat,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali ?: null
        ]);

        return redirect()->route('surat_peminjaman.index')
            ->with('success','Surat berhasil diupdate');
    }

  
    public function destroy($id)
    {
        $surat_peminjaman = Surat_Peminjaman::findOrFail($id);
        $surat_peminjaman->delete();

        return redirect()->route('surat_peminjaman.index')
            ->with('success','Data berhasil dihapus');
    }

  
    public function cetak($id)
    {
        $surat = Surat_Peminjaman::with([
            'pegawai',
            'admin',
            'detailPeminjaman.barang'
        ])->findOrFail($id);

        return view('home.surat_peminjaman.cetak', compact('surat'));
    }
}