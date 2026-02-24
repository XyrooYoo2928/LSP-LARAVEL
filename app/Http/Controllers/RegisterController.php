<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // tampil halaman register
    public function index()
    {
        return view('register'); 
        // atau: return view('auth.register');
    }

    // proses simpan data
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:users',
            'name' => 'required|string|max:255',
            'kelas' => 'required',
            'jurusan' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'nis' => $request->nis,
            'name' => $request->name,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')->with('success', 'Register berhasil');
    }
}
