@extends('layouts.app')

@section('title', 'Pinjam Buku')
@section('page-title', 'Pinjam Buku')

@section('content')

<div class="row">

@foreach($buku as $b)
<div class="col-md-3 mb-4">
    <div class="card h-100 shadow-sm">

        <img src="{{ asset('cover/' . $b->cover) }}" 
             class="card-img-top" 
             style="height:220px; object-fit:cover;">

        <div class="card-body text-center">
            <h6 class="fw-bold">{{ $b->judul }}</h6>
            <small class="text-muted d-block">
                {{ $b->pengarang }}
            </small>
            <small class="text-muted">
                {{ $b->penerbit }}
            </small>
        </div>

        <div class="card-footer text-center bg-white">

            @if($b->sedang_dipinjam > 0)
                <button class="btn btn-secondary btn-sm" disabled>
                    Sedang Dipinjam
                </button>
            @else
                <form action="{{ route('transaksi.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="buku_id" value="{{ $b->id }}">
                    <button class="btn btn-primary btn-sm">
                        Pinjam Buku
                    </button>
                </form>
            @endif

        </div>

    </div>
</div>
@endforeach

</div>

@endsection