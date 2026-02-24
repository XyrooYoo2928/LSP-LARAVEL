@extends('layouts.app')

@section('title', 'Pengembalian Buku')
@section('page-title', 'Pengembalian Buku')

@section('content')

<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">Daftar Buku Yang Sedang Dipinjam</h5>
    </div>

    <div class="card-body">

        @if($transaksi->isEmpty())
            <p class="text-muted">Tidak ada buku yang sedang dipinjam.</p>
        @else

        <div class="row">
            @foreach($transaksi as $t)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">

                    <img src="{{ asset('cover/' . $t->buku->cover) }}" 
                         class="card-img-top" 
                         style="height:200px; object-fit:cover;">

                    <div class="card-body text-center">
                        <h6 class="fw-bold">{{ $t->buku->judul }}</h6>
                        <small class="text-muted d-block">
                            {{ $t->buku->penerbit }}
                        </small>

                        <small class="text-danger d-block mt-2">
                            Kembali: {{ $t->tanggal_kembali }}
                        </small>
                    </div>

                    <div class="card-footer text-center bg-white">
                        <form action="{{ route('transaksi.update', $t->id) }}" 
                              method="POST">
                            @csrf
                            @method('PUT')

                            <button class="btn btn-success btn-sm">
                                Kembalikan Buku
                            </button>
                        </form>
                    </div>

                </div>
            </div>
            @endforeach
        </div>

        @endif

    </div>
</div>

@endsection