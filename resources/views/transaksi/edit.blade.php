@extends('layouts.app')

@section('title', 'Edit Status Peminjaman')

@section('content')

<div class="card col-md-6 mx-auto">
    <div class="card-header">
        <h3 class="card-title">Edit Status Peminjaman</h3>
    </div>

    <div class="card-body">

        {{-- ERROR --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <table class="table table-bordered mb-3">
            <tr>
                <th>Nama Siswa</th>
                <td>{{ $transaksi->user->name }}</td>
            </tr>
            <tr>
                <th>Judul Buku</th>
                <td>{{ $transaksi->buku->judul }}</td>
            </tr>
            <tr>
                <th>Tanggal Pinjam</th>
                <td>{{ $transaksi->tanggal_pinjam }}</td>
            </tr>
        </table>

        <form action="{{ route('admin.transaksi.update', $transaksi->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            {{-- STATUS --}}
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="dipinjam"
                        {{ $transaksi->status === 'dipinjam' ? 'selected' : '' }}>
                        Dipinjam
                    </option>
                    <option value="dikembalikan"
                        {{ $transaksi->status === 'dikembalikan' ? 'selected' : '' }}>
                        Dikembalikan
                    </option>
                </select>
            </div>

            {{-- TANGGAL KEMBALI --}}
            <div class="mb-3">
                <label class="form-label">Tanggal Kembali</label>
                <input type="date"
                       name="tanggal_kembali"
                       class="form-control"
                       value="{{ $transaksi->tanggal_kembali }}">
                <small class="text-muted">
                    * Kosongkan jika status masih dipinjam
                </small>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.transaksi.index') }}"
                   class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>

                <button class="btn btn-success">
                    <i class="bi bi-save"></i> Simpan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
