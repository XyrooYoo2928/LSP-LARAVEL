<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::all();
        return view('buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:buku,kode', // ⬅️ buku
            'judul' => 'required',
            'pengarang' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required|digits:4|integer|min:1900|max:' . date('Y'),
            'cover' => 'required|image|mimes:jpg,jpeg,png',
        ]);

        $namaFile = time() . '.' . $request->cover->extension();
        $request->cover->move(public_path('cover'), $namaFile);

        Buku::create([
            'kode' => $request->kode,
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'penerbit' => $request->penerbit,
            'tahun' => $request->tahun,
            'cover' => $namaFile,
        ]);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'kode' => 'required|unique:buku,kode,' . $buku->id, // ⬅️ buku
            'judul' => 'required',
            'pengarang' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required|digits:4|integer|min:1900|max:' . date('Y'),
            'cover' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        if ($request->hasFile('cover')) {
            if ($buku->cover && file_exists(public_path('cover/' . $buku->cover))) {
                unlink(public_path('cover/' . $buku->cover));
            }

            $namaFile = time() . '.' . $request->cover->extension();
            $request->cover->move(public_path('cover'), $namaFile);
            $buku->cover = $namaFile;
        }

        $buku->update($request->except('cover'));

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diupdate');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->cover && file_exists(public_path('cover/' . $buku->cover))) {
            unlink(public_path('cover/' . $buku->cover));
        }

        $buku->delete();

        return back()->with('success', 'Buku berhasil dihapus');
    }
}
