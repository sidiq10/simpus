@extends('layouts.app')

@section('content')
<h3>Data Rekam Medis</h3>
<a href="{{ route('dokter.create') }}" class="btn btn-primary mb-3">+ Tambah Rekam Medis</a>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Pasien</th>
            <th>Tanggal</th>
            <th>Keluhan</th>
            <th>Diagnosa</th>
            <th>Tindakan</th>
            <th>Catatan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rekam as $r)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $r->pasien->nama }}</td>
            <td>{{ $r->tanggal_kunjungan }}</td>
            <td>{{ $r->keluhan }}</td>
            <td>{{ $r->diagnosa }}</td>
            <td>{{ $r->tindakan ?? '-' }}</td>
            <td>{{ $r->catatan ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
