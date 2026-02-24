<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Buku;

class TransaksiController extends Controller
{
public function index()
{
    $transaksi = Transaksi::with('buku')
        ->where('user_id', auth()->id())
        ->latest()
        ->paginate(5); // ← ganti get() dengan paginate()

    return view('peminjaman.index', compact('transaksi'));
}

    public function create()
    {
        $buku = Buku::withCount([
            'transaksi as sedang_dipinjam' => function ($q) {
                $q->where('status', 'dipinjam');
            }
        ])->get();

        return view('peminjaman.create', compact('buku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required',
        ]);

        $masihDipinjam = Transaksi::where('buku_id', $request->buku_id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($masihDipinjam) {
            return back()->with('error', 'Buku ini sedang dipinjam');
        }

        Transaksi::create([
            'user_id' => auth()->id(),
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDays(7),
            'status' => 'dipinjam',
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Buku berhasil dipinjam');
    }

  public function update(Request $request, $id)
{
    $transaksi = Transaksi::where('user_id', auth()->id())
        ->where('status', 'dipinjam')
        ->findOrFail($id);

    $transaksi->update([
        'status' => 'dikembalikan',
        'tanggal_kembali' => now(), // ← ini yang ditambahkan
    ]);

    return redirect()->route('transaksi.index')
        ->with('success', 'Buku berhasil dikembalikan');
}
    public function pengembalian()
{
    $transaksi = Transaksi::with('buku')
        ->where('user_id', auth()->id())
        ->where('status', 'dipinjam')
        ->latest()
        ->get();

    return view('peminjaman.pengembalian', compact('transaksi'));
}
}