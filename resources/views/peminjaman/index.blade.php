@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')
@section('page-title', 'Riwayat Peminjaman')

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Riwayat Peminjaman Buku</h4>
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">
            Pinjam Buku
        </a>
    </div>

    <div class="card-body">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Buku</th>
                        <th width="120">Tanggal Pinjam</th>
                        <th width="120">Tanggal Kembali</th>
                        <th width="120">Status</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksi as $t)
                    @php
                        $isOverdue = false;
                        if ($t->status === 'dipinjam' && $t->tanggal_kembali) {
                            $returnDate = \Carbon\Carbon::parse($t->tanggal_kembali);
                            $today = \Carbon\Carbon::now();
                            $isOverdue = $today->gt($returnDate);
                        }
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $t->buku->judul }}</strong><br>
                            <small>{{ $t->buku->pengarang }}</small>
                        </td>

                        <td>{{ $t->tanggal_pinjam }}</td>

                        <td>{{ $t->tanggal_kembali ?? '-' }}</td>

                        <td>
                            @if($t->status === 'dipinjam')
                                @if($isOverdue)
                                    <span class="badge bg-danger">Terlambat</span>
                                @else
                                    <span class="badge bg-warning text-dark">Dipinjam</span>
                                @endif
                            @else
                                <span class="badge bg-success">Dikembalikan</span>
                            @endif
                        </td>

                        <td>
                            @if($t->status === 'dipinjam')
                                <form action="{{ route('transaksi.update', $t->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Yakin ingin mengembalikan buku ini?')">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="dikembalikan">
                                    <button type="submit" class="btn btn-sm btn-success">
                                        Kembalikan
                                    </button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada peminjaman.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $transaksi->links() }}
        </div>

    </div>
</div>

@endsection