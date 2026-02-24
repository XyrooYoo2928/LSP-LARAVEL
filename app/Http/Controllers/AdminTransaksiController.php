<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class AdminTransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with(['buku','user'])
            ->latest()
            ->paginate(10);

        return view('transaksi.index', compact('transaksi'));
    }

    public function edit($id)
    {
        $transaksi = Transaksi::with(['buku','user'])->findOrFail($id);
        return view('transaksi.edit', compact('transaksi'));
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $request->validate([
            'status' => 'required'
        ]);

        $transaksi->update([
            'status' => $request->status
        ]);

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Status berhasil diperbarui');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus');
    }
}
