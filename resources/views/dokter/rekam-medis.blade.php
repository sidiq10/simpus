<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekam Medis Dokter</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3 class="mb-4 text-center text-primary">Rekam Medis Dokter</h3>

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ url('/dokter/tambah-rekam') }}" class="btn btn-success">+ Tambah Rekam Medis</a>
    </div>

    <table class="table table-bordered table-striped shadow-sm bg-white">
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
            @foreach($rekam as $r)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $r->pasien->nama ?? '-' }}</td>
                <td>{{ $r->tanggal_kunjungan }}</td>
                <td>{{ $r->diagnosa }}</td>
                <td>{{ $r->catatan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>
