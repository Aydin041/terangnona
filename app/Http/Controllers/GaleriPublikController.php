<?php

namespace App\Http\Controllers;

use App\Models\GaleriAlbum;

class GaleriPublikController extends Controller
{
    public function index()
    {
        $daftarAlbum = GaleriAlbum::published()
            ->with('sampul')
            ->withCount('foto')
            ->orderByDesc('tanggal_kegiatan')
            ->orderByDesc('created_at')
            ->paginate(9);

        return view('publik.galeri.index', compact('daftarAlbum'));
    }

    public function show(string $slug)
    {
        $album = GaleriAlbum::published()
            ->with('foto')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('publik.galeri.show', compact('album'));
    }
}
