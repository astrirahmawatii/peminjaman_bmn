<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function actionLogin(Request $request)
    {
        $admin = Admin::where('email', $request->email)->first();

        if($admin && Hash::check($request->password, $admin->password)){

            Session::put('id_admin', $admin->id_admin);
            Session::put('nama_admin', $admin->nama_admin);

            return redirect('/dashboard')
            ->with('success','Login berhasil');
        }

        return redirect('/login')
        ->with('error','Email atau Password salah');
    }

    public function logout()
    {
        Session::flush();

        return redirect('/login')
        ->with('logout','Anda berhasil logout');
    }
}