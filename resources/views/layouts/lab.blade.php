@extends('layouts.appdok')

@section('content')
<h3>Dashboard Laboratorium</h3>
<hr>

<a href="{{ route('lab.create') }}" class="btn btn-success mb-3">+ Tambah Hasil Lab</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Pasien</th>
            <th>Tanggal</th>
            <th>Jenis Pemeriksaan</th>
            <th>Hasil</th>
        </tr>
    </thead>
    <tbody>
        @foreach($hasil as $h)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $h->pasien->nama }}</td>
            <td>{{ $h->tanggal_periksa }}</td>
            <td>{{ $h->jenis_pemeriksaan }}</td>
            <td>{{ $h->hasil }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
