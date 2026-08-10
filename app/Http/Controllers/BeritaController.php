<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Beritum;
use App\Models\Identita;

class BeritaController extends Controller
{
    public function index()
    {
        $identitas = Identita::first();
        $semuaBerita = Beritum::where('status', 'Y')->orderBy('tanggal', 'desc')->paginate(12);

        return view('berita.index', compact('identitas', 'semuaBerita'));
    }

    public function show($slug)
    {
        $identitas = Identita::first();
        $berita = Beritum::where('judul_seo', $slug)->firstOrFail();
        
        // Update dibaca count
        $berita->increment('dibaca');

        return view('berita.show', compact('identitas', 'berita'));
    }
}
