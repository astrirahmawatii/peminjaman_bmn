<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $admin = Admin::all();
        return view('home.admin.index', compact('admin'));
    }

    public function create()
    {
        return view('home.admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_admin'=>'required',
            'username'=>'required',
            'email'=>'required|max:45',
            'password'=>'nullable'
        ]);

        Admin::create([
            'nama_admin'=>$request->nama_admin,
            'username'=>$request->username,
            'email'=>$request->email,
            'password'=>bcrypt($request->password),
        ]);

        return redirect()->route('admin.index')->with('success','Admin berhasil disimpan');
    }

    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        return view('home.admin.edit', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $request->validate([
            'nama_admin'=>'required',
            'username'=>'required',
            'email'=>'required|max:45',
            'password'=>'nullable'
        ]);

        $data = [
            'nama_admin'=>$request->nama_admin,
            'username'=>$request->username,
            'email'=>$request->email,
        ];

        if($request->password){
            $data['password'] = bcrypt($request->password);
        }

        $admin->update($data);

        return redirect()->route('admin.index')->with('success','Admin berhasil diupdate');
    }

    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();

        return redirect()->route('admin.index')->with('success','Data berhasil dihapus');
    }
}