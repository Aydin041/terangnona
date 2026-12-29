<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index()
    {
        $daftarBerita = Berita::query()
            ->orderByDesc('dipin')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.berita.index', compact('daftarBerita'));
    }

    public function create()
    {
        return view('admin.berita.form', [
            'berita' => new Berita(['status' => 'publish']),
            'modeEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('berita/gambar', 'public');
        }

        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $data['lampiran'] = $file->store('berita/lampiran', 'public');
            $data['lampiran_nama'] = $file->getClientOriginalName();
        }

        $data['slug'] = Berita::buatSlugUnik($data['judul']);
        $data['dipin'] = $request->boolean('dipin');
        $data['admin_id'] = Auth::guard('admin')->id();
        $data['published_at'] = $data['status'] === 'publish' ? now() : null;

        Berita::create($data);

        return redirect()
            ->route('admin.berita.index')
            ->with('sukses', 'Berita berhasil ditambahkan.');
    }

    public function edit(Berita $berita)
    {
        return view('admin.berita.form', [
            'berita' => $berita,
            'modeEdit' => true,
        ]);
    }

    public function update(Request $request, Berita $berita)
    {
        $data = $this->validasi($request);

        if ($request->boolean('hapus_gambar') && $berita->gambar) {
            Storage::disk('public')->delete($berita->gambar);
            $data['gambar'] = null;
        }
        if ($request->hasFile('gambar')) {
            if ($berita->gambar) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('berita/gambar', 'public');
        }

        if ($request->boolean('hapus_lampiran') && $berita->lampiran) {
            Storage::disk('public')->delete($berita->lampiran);
            $data['lampiran'] = null;
            $data['lampiran_nama'] = null;
        }
        if ($request->hasFile('lampiran')) {
            if ($berita->lampiran) {
                Storage::disk('public')->delete($berita->lampiran);
            }
            $file = $request->file('lampiran');
            $data['lampiran'] = $file->store('berita/lampiran', 'public');
            $data['lampiran_nama'] = $file->getClientOriginalName();
        }

        if ($data['judul'] !== $berita->judul) {
            $data['slug'] = Berita::buatSlugUnik($data['judul'], $berita->id);
        }

        $data['dipin'] = $request->boolean('dipin');
        if ($data['status'] === 'publish' && is_null($berita->published_at)) {
            $data['published_at'] = now();
        } elseif ($data['status'] === 'draft') {
            $data['published_at'] = null;
        }

        $berita->update($data);

        return redirect()
            ->route('admin.berita.index')
            ->with('sukses', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita)
    {
        if ($berita->gambar) {
            Storage::disk('public')->delete($berita->gambar);
        }
        if ($berita->lampiran) {
            Storage::disk('public')->delete($berita->lampiran);
        }

        $berita->delete();

        return redirect()
            ->route('admin.berita.index')
            ->with('sukses', 'Berita berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'isi' => ['required', 'string'],
            'status' => ['required', 'in:draft,publish'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png', 'max:5120'],
        ], [
            'judul.required' => 'Judul berita wajib diisi.',
            'isi.required' => 'Isi berita wajib diisi.',
            'gambar.image' => 'File sampul harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 3 MB.',
            'lampiran.max' => 'Ukuran lampiran maksimal 5 MB.',
        ]);
    }
}
