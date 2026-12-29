<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GaleriAlbum;
use App\Models\GaleriFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
    {
        $daftarAlbum = GaleriAlbum::query()
            ->with('sampul')
            ->withCount('foto')
            ->orderByDesc('tanggal_kegiatan')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('admin.galeri.index', compact('daftarAlbum'));
    }

    public function create()
    {
        return view('admin.galeri.form', [
            'album' => new GaleriAlbum(['status' => 'publish']),
            'modeEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['slug'] = GaleriAlbum::buatSlugUnik($data['judul']);
        $data['admin_id'] = Auth::guard('admin')->id();

        $album = GaleriAlbum::create($data);
        $this->simpanFoto($request, $album);

        return redirect()
            ->route('admin.galeri.edit', $album->uuid)
            ->with('sukses', 'Album galeri berhasil dibuat.');
    }

    public function edit(GaleriAlbum $album)
    {
        $album->load('foto');

        return view('admin.galeri.form', [
            'album' => $album,
            'modeEdit' => true,
        ]);
    }

    public function update(Request $request, GaleriAlbum $album)
    {
        $data = $this->validasi($request);

        if ($data['judul'] !== $album->judul) {
            $data['slug'] = GaleriAlbum::buatSlugUnik($data['judul'], $album->id);
        }

        $album->update($data);
        $this->simpanFoto($request, $album);

        return redirect()
            ->route('admin.galeri.edit', $album->uuid)
            ->with('sukses', 'Album galeri berhasil diperbarui.');
    }

    public function destroy(GaleriAlbum $album)
    {
        foreach ($album->foto as $foto) {
            Storage::disk('public')->delete($foto->file_path);
        }
        $album->delete();

        return redirect()
            ->route('admin.galeri.index')
            ->with('sukses', 'Album galeri beserta seluruh fotonya berhasil dihapus.');
    }

    public function destroyFoto(GaleriFoto $foto)
    {
        $albumUuid = $foto->album?->uuid;
        Storage::disk('public')->delete($foto->file_path);
        $foto->delete();

        return redirect()
            ->route('admin.galeri.edit', $albumUuid)
            ->with('sukses', 'Foto berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'tanggal_kegiatan' => ['nullable', 'date'],
            'status' => ['required', 'in:draft,publish'],
            'foto' => ['nullable', 'array'],
            'foto.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'judul.required' => 'Judul album/kegiatan wajib diisi.',
            'foto.*.image' => 'Semua file yang diunggah harus berupa gambar.',
            'foto.*.max' => 'Ukuran setiap foto maksimal 5 MB.',
        ]);
    }

    private function simpanFoto(Request $request, GaleriAlbum $album): void
    {
        if (! $request->hasFile('foto')) {
            return;
        }

        $urutan = (int) ($album->foto()->max('urutan') ?? 0);
        foreach ($request->file('foto') as $file) {
            $urutan++;
            $path = $file->store('galeri/' . $album->id, 'public');
            $album->foto()->create([
                'file_path' => $path,
                'urutan' => $urutan,
            ]);
        }
    }
}
