<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class GaleriAlbum extends Model
{
    protected $table = 'galeri_album';

    protected $fillable = [
        'uuid',
        'judul',
        'slug',
        'deskripsi',
        'tanggal_kegiatan',
        'status',
        'admin_id',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (GaleriAlbum $album) {
            if (empty($album->uuid)) {
                $album->uuid = (string) Str::uuid();
            }
            if (empty($album->slug)) {
                $album->slug = static::buatSlugUnik($album->judul);
            }
        });
    }

    public static function buatSlugUnik(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul) ?: 'album';
        $slug = $base;
        $counter = 1;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'publish');
    }

    public function foto()
    {
        return $this->hasMany(GaleriFoto::class, 'album_id')->orderBy('urutan')->orderBy('id');
    }

    public function sampul()
    {
        return $this->hasOne(GaleriFoto::class, 'album_id')->orderBy('urutan')->orderBy('id');
    }
}
