@extends('layouts.appdok')

@section('content')
<h3>Dashboard Dokter</h3>
<hr>

<a href="{{ route('dokter.create') }}" class="btn btn-primary mb-3">+ Tambah Rekam Medis</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Pasien</th>
            <th>Tanggal</th>
            <th>Diagnosa</th>
            <th>Catatan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rekam as $r)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $r->pasien->nama }}</td>
            <td>{{ $r->tanggal_kunjungan }}</td>
            <td>{{ $r->diagnosa }}</td>
            <td>{{ $r->catatan }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
