@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="mb-4">
        <h3 class="fw-bold">Selamat Datang, {{ auth()->user()->name }}</h3>
        <p class="text-muted mb-0">
            {{ now()->format('d F Y') }} • {{ auth()->user()->role }}
        </p>
    </div>
</div>

@endsection