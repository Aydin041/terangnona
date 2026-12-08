<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitasJuri extends Model
{
    protected $table = 'log_aktivitas_juri';

    protected $fillable = [
        'juri_id',
        'pengajuan_id',
        'aktivitas',
        'tahap',
        'keterangan',
    ];

    public function juri()
    {
        return $this->belongsTo(Juri::class, 'juri_id');
    }

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class, 'pengajuan_id');
    }

    public static function catat(int $juriId, ?int $pengajuanId, string $aktivitas, ?string $tahap = null, ?string $keterangan = null): void
    {
        static::create([
            'juri_id' => $juriId,
            'pengajuan_id' => $pengajuanId,
            'aktivitas' => $aktivitas,
            'tahap' => $tahap,
            'keterangan' => $keterangan,
        ]);
    }
}
