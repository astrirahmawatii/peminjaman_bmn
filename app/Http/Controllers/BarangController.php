<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::all();
        return view('home.barang.index', compact('barang'));
    }

    public function create()
    {
        return view('home.barang.create');
    }

public function store(Request $request)
{
    $request->validate([
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'nama_barang' => 'required',
        'kode_barang' => 'required',
        'jenis_barang' => 'required',
        'merk' => 'required',
        'jumlah_barang' => 'required|numeric',
        'tahun_perolehan' => 'required|numeric',
        'nilai_perolehan' => 'required|numeric',
        'sumber_perolehan' => 'required',
        'lokasi' => 'required',
    ]);

    if ($request->hasFile('gambar')) {
        $fileName = 'gambar-' . uniqid() . '.' . $request->gambar->extension();
        $request->gambar->move(public_path('image'), $fileName);
    } else {
        $fileName = 'nophoto.jpg';
    }

    Barang::create([
        'gambar' => $fileName,
        'nama_barang' => $request->nama_barang,
        'kode_barang' => $request->kode_barang,
        'jenis_barang' =>$request->jenis_barang,
        'merk' => $request->merk,
        'jumlah_barang' => $request->jumlah_barang,
        'tahun_perolehan' => $request->tahun_perolehan,
        'nilai_perolehan' => $request->nilai_perolehan,
        'sumber_perolehan' => $request->sumber_perolehan,
        'lokasi' => $request->lokasi,
    ]);

    return redirect()->route('barang.index')
        ->with('success', 'Barang berhasil disimpan');
}
    public function edit(string $id)
    {
        $barang = Barang::findOrFail($id);
        return view('home.barang.edit', compact('barang'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_barang' => 'required',
            'kode_barang' => 'required',
            'jenis_barang' => 'required',
            'merk' => 'required',
            'jumlah_barang' => 'required|numeric',
            'tahun_perolehan' => 'required|numeric',
            'nilai_perolehan' => 'required|numeric',
            'sumber_perolehan' => 'required',
            'lokasi' => 'required',
        ]);

        $barang = Barang::findOrFail($id);

        if (!empty($request->gambar)) {
            if ($barang->gambar && $barang->gambar != 'nophoto.jpg' && file_exists(public_path('image/' . $barang->gambar))) {
                unlink(public_path('image/' . $barang->gambar));
            }
            $fileName = 'gambar_' . uniqid() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('image'), $fileName);
        } else {
            $fileName = $barang->gambar;
        }

        $barang->update([
            'gambar' =>$fileName,
            'nama_barang' => $request->nama_barang,
            'kode_barang' => $request->kode_barang,
            'jenis_barang' => $request->jenis_barang,
            'merk' => $request->merk,
            'jumlah_barang' => $request->jumlah_barang,
            'tahun_perolehan' => $request->tahun_perolehan,
            'nilai_perolehan' => $request->nilai_perolehan,
            'sumber_perolehan' => $request->sumber_perolehan,
            'lokasi' => $request->lokasi,
        ]);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->gambar && $barang->gambar != 'nophoto.jpg' && file_exists(public_path('image/' . $barang->gambar))) {
            unlink(public_path('image/' . $barang->gambar));
        }

        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Data berhasil dihapus');
    }
}