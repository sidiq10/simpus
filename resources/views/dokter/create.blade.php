@extends('layouts.appdok')

@section('content')
<h3>Input Rekam Medis</h3>
<form action="{{ route('dokter.store') }}" method="POST">
    @csrf
    <label>Pasien:</label>
    <select name="pasien_id">
        @foreach($pasien as $p)
            <option value="{{ $p->id }}">{{ $p->nama }}</option>
        @endforeach
    </select><br>
    <label>Keluhan:</label><input type="text" name="keluhan"><br>
    <label>Diagnosa:</label><input type="text" name="diagnosa"><br>
    <label>Tindakan:</label><input type="text" name="tindakan"><br>
    <label>Catatan:</label><textarea name="catatan"></textarea><br>
    <button type="submit">Simpan</button>
</form>
@endsection
