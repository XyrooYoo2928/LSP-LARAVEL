@extends('layouts.app')

@section('title', 'Data Transaksi Peminjaman')
@section('page-title', 'Data Transaksi Peminjaman')

@section('content')

<div class="card">
    <div class="card-header">
        <h4>Data Transaksi Peminjaman</h4>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Siswa</th>
                        <th>Buku</th>
                        <th width="120">Tanggal Pinjam</th>
                        <th width="120">Tanggal Kembali</th>
                        <th width="120">Status</th>
                        <th width="220">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksi as $t)
                    <tr>
                        <td>
                            {{ ($transaksi->currentPage() - 1) * $transaksi->perPage() + $loop->iteration }}
                        </td>
                        <td>
                            <strong>{{ $t->user->name }}</strong><br>
                            <small>{{ $t->user->email }}</small>
                        </td>
                        <td>
                            <strong>{{ $t->buku->judul }}</strong><br>
                            <small>{{ $t->buku->pengarang }}</small>
                        </td>
                        <td>{{ $t->tanggal_pinjam }}</td>
                        <td>{{ $t->tanggal_kembali ?? '-' }}</td>
                        <td>
                            @if($t->status == 'dipinjam')
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                            @else
                                <span class="badge bg-success">Dikembalikan</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.transaksi.edit', $t->id) }}" 
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            @if($t->status == 'dipinjam')
                            <form action="{{ route('admin.transaksi.update', $t->id) }}" 
                                  method="POST" 
                                  style="display:inline;">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="dikembalikan">
                                <button type="submit" class="btn btn-sm btn-success">
                                    Tandai Dikembalikan
                                </button>
                            </form>
                            @endif

                            <form action="{{ route('admin.transaksi.destroy', $t->id) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            Tidak ada data transaksi.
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