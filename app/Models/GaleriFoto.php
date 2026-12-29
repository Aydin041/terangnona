<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class GaleriFoto extends Model
{
    protected $table = 'galeri_foto';

    protected $fillable = [
        'uuid',
        'album_id',
        'file_path',
        'caption',
        'urutan',
    ];

    protected static function booted(): void
    {
        static::creating(function (GaleriFoto $foto) {
            if (empty($foto->uuid)) {
                $foto->uuid = (string) Str::uuid();
            }
        });
    }

    public function album()
    {
        return $this->belongsTo(GaleriAlbum::class, 'album_id');
    }
}
