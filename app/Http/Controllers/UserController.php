<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // =====================
    // INDEX (LIST + SEARCH USER)
    // =====================
    public function index(Request $request)
    {
        $search = $request->search;

        $users = User::when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('nis', 'like', "%{$search}%")
                      ->orWhere('kelas', 'like', "%{$search}%")
                      ->orWhere('jurusan', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        // ✅ FOLDER anggota ADA DI LUAR admin
        return view('anggota.index', compact('users', 'search'));
    }

    // =====================
    // STORE (ADMIN TAMBAH USER)
    // =====================
    public function store(Request $request)
    {
        $request->validate([
            'nis'      => 'required|unique:users,nis',
            'name'     => 'required',
            'kelas'    => 'required',
            'jurusan'  => 'required',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role'     => 'nullable|in:admin,siswa',
        ]);

        User::create([
            'nis'      => $request->nis,
            'name'     => $request->name,
            'kelas'    => $request->kelas,
            'jurusan'  => $request->jurusan,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role ?? 'siswa',
        ]);

        return redirect()->route('anggota.index')
            ->with('message', 'User berhasil ditambahkan');
    }

    // =====================
    // UPDATE (EDIT USER)
    // =====================
    public function update(Request $request, $id)
    {
        $request->validate([
            'nis'      => 'required|unique:users,nis,' . $id,
            'name'     => 'required',
            'kelas'    => 'required',
            'jurusan'  => 'required',
            'email'    => 'required|email|unique:users,email,' . $id,
            'role'     => 'required|in:admin,siswa',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user = User::findOrFail($id);

        $user->update([
            'nis'     => $request->nis,
            'name'    => $request->name,
            'kelas'   => $request->kelas,
            'jurusan' => $request->jurusan,
            'email'   => $request->email,
            'role'    => $request->role,
        ]);

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            $user->save();
        }

        return redirect()->route('anggota.index')
            ->with('message', 'Data user berhasil diupdate');
    }

    // =====================
    // DELETE (HAPUS USER)
    // =====================
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // 🚫 CEGAH ADMIN HAPUS DIRI SENDIRI
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri');
        }

        $user->delete();

        return redirect()->route('anggota.index')
            ->with('message', 'User berhasil dihapus');
    }
}
