@extends('layouts.appdok')

@section('content')
<div class="container mt-5">
    <h2 class="mb-3 text-center">Dashboard Petugas Laboratorium</h2>
    <div class="card p-4 shadow-sm">
        <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong>!</p>
        <p>Anda login sebagai <strong>Petugas Laboratorium</strong>.</p>
        <p>Anda dapat menginput dan melihat hasil pemeriksaan laboratorium di halaman ini.</p>
    </div>
</div>

@endsection
