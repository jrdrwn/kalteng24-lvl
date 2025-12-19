<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BeritaRed;

class BeritaKategori extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->input('kategori');
        // dd($kategori);

        $beritas = BeritaRed::when($kategori, function ($query, $kategori) {
            $query->where('kategori', $kategori);
        })
            ->orderBy('tgl', 'desc')
            ->paginate(10)
            ->withQueryString(); // keep ?search= on pagination links

        return view('berita-kategori', compact('beritas', 'kategori'));
    }
}
