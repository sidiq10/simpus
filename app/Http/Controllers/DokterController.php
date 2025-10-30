<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RekamMedis;
use App\Models\Pengunjung;
use App\Models\Pasien;
use Illuminate\Support\Facades\Auth;

class DokterController extends Controller
{
 public function index()
    {
        // Hitung jumlah pasien (pastikan model Pasien menunjuk ke tabel yang benar)
        $jumlahPasien = Pasien::count();

        // Hitung total rekam medis
        $jumlahRekam = RekamMedis::count();

        // Ambil 5 rekam medis terbaru untuk ditampilkan pada tabel
        $rekamTerbaru = RekamMedis::with('pasien')->latest()->take(5)->get();

        return view('dokter.dashboard', [
            'title' => 'Dashboard Dokter',
            'jumlahPasien' => $jumlahPasien,
            'jumlahRekam' => $jumlahRekam,
            'rekamTerbaru' => $rekamTerbaru,
        ]);
    }

    // Halaman daftar rekam medis (opsional)
    public function rekamMedis()
    {
        $rekam = RekamMedis::with('pasien')->get();

        return view('dokter.rekam-medis', [
            'rekam' => $rekam,
            'title' => 'Rekam Medis Dokter'
        ]);
    }

    public function create()
    {
        $pasien = Pengunjung::all();
        return view('dokter.create', compact('pasien'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pasien_id' => 'required',
            'keluhan' => 'required',
            'diagnosa' => 'required',
        ]);

        RekamMedis::create([
            'pasien_id' => $request->pasien_id,
            'dokter_id' => Auth::id(),
            'tanggal_kunjungan' => now(),
            'keluhan' => $request->keluhan,
            'diagnosa' => $request->diagnosa,
            'tindakan' => $request->tindakan,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('dokter.index')->with('success', 'Rekam medis berhasil ditambahkan.');
    }
}
