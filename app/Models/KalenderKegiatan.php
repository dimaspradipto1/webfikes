<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KalenderKegiatan extends Model
{
    protected $table = 'kalender_kegiatans';

    protected $fillable = [
        'kalender_akademik_id',
        'kalender_kategori_id',
        'semester',
        'judul',
        'tanggal_mulai',
        'tanggal_selesai',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function kalender(): BelongsTo
    {
        return $this->belongsTo(KalenderAkademik::class, 'kalender_akademik_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KalenderKategori::class, 'kalender_kategori_id');
    }
}
