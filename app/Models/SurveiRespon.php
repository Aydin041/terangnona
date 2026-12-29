<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveiRespon extends Model
{
    protected $table = 'survei_respon';

    public $timestamps = false;

    protected $fillable = [
        'pertanyaan_id',
        'nilai_skala',
        'pilihan',
        'jawaban_teks',
    ];

    public function pertanyaan()
    {
        return $this->belongsTo(SurveiPertanyaan::class, 'pertanyaan_id');
    }
}
