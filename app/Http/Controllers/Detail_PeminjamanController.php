<?php

namespace App\Http\Controllers;

use App\Models\Detail_peminjaman;
use App\Models\Barang;
use App\Models\Surat_Peminjaman;
use Illuminate\Http\Request;

class Detail_PeminjamanController extends Controller
{
    public function index()
    {
        $detail_peminjaman = Detail_peminjaman::with('barang','surat')->get();
        return view('home.detail_peminjaman.index', compact('detail_peminjaman'));
    }

    public function create()
    {
        $barang = Barang::all();
        $surat = Surat_Peminjaman::all();

        return view('home.detail_peminjaman.create', compact('barang','surat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_surat' => 'required',
            'id_barang' => 'required|array',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:1',
            'lokasi_barang' => 'required|array'
        ]);

        foreach ($request->id_barang as $index => $id_barang) {

            $barang = Barang::findOrFail($id_barang);
            $jumlahPinjam = $request->jumlah[$index];

            if ($jumlahPinjam > $barang->jumlah_barang) {
                return back()->with('error',
                    'Jumlah ' . $barang->nama_barang .
                    ' tidak mencukupi. Sisa: ' . $barang->jumlah_barang
                )->withInput();
            }

            Detail_peminjaman::create([
                'no_surat' => $request->no_surat,
                'id_barang' => $id_barang,
                'jumlah' => $jumlahPinjam,
                'lokasi_barang' => $request->lokasi_barang[$index]
            ]);

            $barang->jumlah_barang -= $jumlahPinjam;
            $barang->save();
        }

        return redirect()->route('detail_peminjaman.index')
        ->with('success','Peminjaman berhasil');
    }

    public function edit($id)
    {
        $detail_peminjaman = Detail_peminjaman::findOrFail($id);
        $barang = Barang::all();
        $surat = Surat_Peminjaman::all();

        return view('home.detail_peminjaman.edit', compact('detail_peminjaman','barang','surat'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_barang' => 'required',
            'no_surat' => 'required',
            'jumlah' => 'required',
            'lokasi_barang' => 'required'
        ]);

        $detail_peminjaman = Detail_peminjaman::findOrFail($id);

        $detail_peminjaman->update([
            'id_barang' => $request->id_barang,
            'no_surat' => $request->no_surat,
            'jumlah' => $request->jumlah,
            'lokasi_barang' => $request->lokasi_barang
        ]);

        return redirect()->route('detail_peminjaman.index')
        ->with('success','Detail peminjaman berhasil diupdate');
    }

    public function destroy($id)
    {
        $detail_peminjaman = Detail_peminjaman::findOrFail($id);
        $detail_peminjaman->delete();

        return redirect()->route('detail_peminjaman.index')
        ->with('success','Data berhasil dihapus');
    }
}