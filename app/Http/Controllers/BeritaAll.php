<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BeritaRed;
use App\Models\BeritaVid;

class BeritaAll extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $beritas = BeritaRed::when($search, function ($query, $search) {
            $query->where('judul', 'like', "%{$search}%")
                ->orWhere('hari', 'like', "%{$search}%");
        })
            ->orderBy('tgl', 'desc')
            ->paginate(10)
            ->withQueryString(); // keep ?search= on pagination links

        $video = BeritaVid::orderBy('tgl', 'desc')->paginate(10);

        return view('berita-all', compact('beritas', 'video', 'search'));
    }
}
