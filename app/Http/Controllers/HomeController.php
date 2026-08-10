<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Beritum;
use App\Models\Identita;

class HomeController extends Controller
{
    public function index()
    {
        // Get the identity configuration if it exists
        $identitas = Identita::first();
        
        // Get latest news
        $latestBerita = Beritum::where('status', 'Y')->orderBy('tanggal', 'desc')->take(6)->get();

        return view('home', compact('identitas', 'latestBerita'));
    }
}
