<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Konsul;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Hanya ambil data konsul/jadwal milik user yang sedang login
        $username = auth()->check() ? auth()->user()->username : null;

        $sesiAktif = $username ? Konsul::where('username', $username)->count() : 0;
        $selesai = $username ? Konsul::where('username', $username)->where('status', 'N')->count() : 0;
        $terjadwal = $username ? Konsul::where('username', $username)->where('status', 'Y')->count() : 0;

        // Ambil psikolog sebagai konselor (berdasarkan level 'psikolog' di database)
        $konselor = User::where('level', 'psikolog')->get();
        
        // Ambil jadwal konsul terbaru untuk widget
        $jadwal = $username ? Konsul::where('username', $username)->orderBy('id_konsul', 'desc')->limit(2)->get() : collect([]);

        // Data untuk tab Konsultasi & Jadwal (semua konsul)
        $semuaKonsul = $username ? Konsul::where('username', $username)->orderBy('id_konsul', 'desc')->paginate(3, ['*'], 'konsul_page') : collect([]);
        $semuaJadwal = $username ? Konsul::where('username', $username)->orderBy('id_konsul', 'desc')->paginate(3, ['*'], 'jadwal_page') : collect([]);

        // Data untuk tab Artikel
        $semuaBerita = \App\Models\Beritum::where('status', 'Y')->orderBy('tanggal', 'desc')->paginate(3, ['*'], 'artikel_page');

        return view('dashboard', compact('sesiAktif', 'selesai', 'terjadwal', 'konselor', 'jadwal', 'semuaKonsul', 'semuaJadwal', 'semuaBerita'));
    }
}
