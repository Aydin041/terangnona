<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Berita extends Model
{
    protected $table = 'berita';

    protected $fillable = [
        'uuid',
        'judul',
        'slug',
        'ringkasan',
        'isi',
        'gambar',
        'lampiran',
        'lampiran_nama',
        'status',
        'dipin',
        'admin_id',
        'published_at',
    ];

    protected $casts = [
        'dipin' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Berita $berita) {
            if (empty($berita->uuid)) {
                $berita->uuid = (string) Str::uuid();
            }
            if (empty($berita->slug)) {
                $berita->slug = static::buatSlugUnik($berita->judul);
            }
        });
    }

    public static function buatSlugUnik(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul) ?: 'berita';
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

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}
