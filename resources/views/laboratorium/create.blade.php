@extends('layouts.appdok')

@section('content')
<h3>Input Hasil Laboratorium</h3>
<form action="{{ route('lab.store') }}" method="POST">
    @csrf
    <label>Pasien:</label>
    <select name="pasien_id">
        @foreach($pasien as $p)
            <option value="{{ $p->id }}">{{ $p->nama }}</option>
        @endforeach
    </select><br>
    <label>Jenis Pemeriksaan:</label><input type="text" name="jenis_pemeriksaan"><br>
    <label>Hasil:</label><input type="text" name="hasil"><br>
    <label>Catatan:</label><textarea name="catatan"></textarea><br>
    <button type="submit">Simpan</button>
</form>
@endsection
