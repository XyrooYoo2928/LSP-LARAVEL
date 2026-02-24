@extends('layouts.app')

@section('title', 'Dashboard Siswa')
@section('page-title', 'Dashboard Siswa')

@section('content')

<div class="student-header">
    <div class="student-profile">
        <div class="profile-avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div>
            <h1>SELAMAT DATANG </h1>
            <h2>{{ auth()->user()->name }}</h2>
        </div>
    </div>
</div>


@endsection