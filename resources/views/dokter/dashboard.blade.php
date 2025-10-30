@extends('layouts.appdok')

@section('post')
<div class="container-fluid py-4">
    <h3 class="mb-4">Dashboard Dokter</h3>
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Jumlah Pasien</h5>
                    <h2>{{ $jumlahPasien }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total Rekam Medis</h5>
                    <h2>{{ $jumlahRekam }}</h2>
                </div>
            </div>
        </div>
    </div>

    <h5 class="mt-4 mb-3">Rekam Medis Terbaru</h5>
    <table class="table table-bordered table-striped bg-white">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Nama Pasien</th>
                <th>Tanggal Kunjungan</th>
                <th>Diagnosa</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekamTerbaru as $r)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $r->pasien->nama ?? '-' }}</td>
                <td>{{ $r->tanggal_kunjungan }}</td>
                <td>{{ $r->diagnosa }}</td>
                <td>{{ $r->catatan }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Belum ada data rekam medis.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
