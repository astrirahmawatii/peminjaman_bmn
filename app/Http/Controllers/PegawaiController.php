<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::all();
        return view('home.pegawai.index', compact('pegawai'));
    }

    public function create()
    {
        return view('home.pegawai.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pegawai' => 'required',
            'nip'          => 'required|string|min:18|max:18',
            'jabatan'      => 'required',
            'unit_kerja'   => 'required'
        ]);

        Pegawai::create([
            'nama_pegawai' => $request->nama_pegawai,
            'nip'          => $request->nip,
            'jabatan'      => $request->jabatan,
            'unit_kerja'   => $request->unit_kerja,
        ]);

        return redirect()->route('pegawai.index')
            ->with('success', 'Pegawai berhasil disimpan');
    }

    public function edit(string $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        return view('home.pegawai.edit', compact('pegawai'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_pegawai' => 'required',
            'nip'          => 'required|string|min:18|max:18',
            'jabatan'      => 'required|max:45',
            'unit_kerja'   => 'required'
        ]);

        $pegawai = Pegawai::findOrFail($id);

        $pegawai->update([
            'nama_pegawai' => $request->nama_pegawai,
            'nip'          => $request->nip,
            'jabatan'      => $request->jabatan,
            'unit_kerja'   => $request->unit_kerja,
        ]);

        return redirect()->route('pegawai.index')
            ->with('success', 'Pegawai berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->delete();

        return redirect()->route('pegawai.index')
            ->with('success', 'Data berhasil dihapus');
    }
}