<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaPublikController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));

        $daftarBerita = Berita::published()
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('judul', 'like', '%' . $cari . '%')
                        ->orWhere('ringkasan', 'like', '%' . $cari . '%')
                        ->orWhere('isi', 'like', '%' . $cari . '%');
                });
            })
            ->orderByDesc('dipin')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->paginate(9)
            ->withQueryString();

        return view('publik.berita.index', compact('daftarBerita', 'cari'));
    }

    public function show(string $slug)
    {
        $berita = Berita::published()->where('slug', $slug)->firstOrFail();

        $beritaLainnya = Berita::published()
            ->where('id', '!=', $berita->id)
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        return view('publik.berita.show', compact('berita', 'beritaLainnya'));
    }
}
