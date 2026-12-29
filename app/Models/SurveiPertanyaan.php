<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SurveiPertanyaan extends Model
{
    protected $table = 'survei_pertanyaan';

    protected $fillable = [
        'uuid',
        'pertanyaan',
        'tipe',
        'opsi',
        'wajib',
        'aktif',
        'urutan',
    ];

    protected $casts = [
        'opsi' => 'array',
        'wajib' => 'boolean',
        'aktif' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (SurveiPertanyaan $item) {
            if (empty($item->uuid)) {
                $item->uuid = (string) Str::uuid();
            }
        });
    }

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    public function respon()
    {
        return $this->hasMany(SurveiRespon::class, 'pertanyaan_id');
    }
}
