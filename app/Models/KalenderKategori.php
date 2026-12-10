<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class KalenderKategori extends Model
{
    protected $table = 'kalender_kategoris';

    protected $fillable = ['nama', 'warna', 'urutan', 'is_locked'];

    protected $casts = [
        'urutan' => 'integer',
        'is_locked' => 'boolean',
    ];

    public function kegiatans(): HasMany
    {
        return $this->hasMany(KalenderKegiatan::class, 'kalender_kategori_id');
    }

    public static function ensureDefaults(): void
    {
        try {
            if (! Schema::hasTable('kalender_kategoris')) {
                return;
            }
            if (self::count() === 0) {
                $defaults = [
                    ['nama' => 'Libur', 'warna' => '#e11d48', 'urutan' => 1, 'is_locked' => true],
                    ['nama' => 'UTS/UAS', 'warna' => '#f59e0b', 'urutan' => 2, 'is_locked' => true],
                    ['nama' => 'Nilai', 'warna' => '#ec4899', 'urutan' => 3, 'is_locked' => true],
                    ['nama' => 'KRS', 'warna' => '#3b82f6', 'urutan' => 4, 'is_locked' => true],
                    ['nama' => 'Libur Kuliah', 'warna' => '#cbd5e1', 'urutan' => 5, 'is_locked' => true],
                    ['nama' => 'Kuliah', 'warna' => '#84cc16', 'urutan' => 6, 'is_locked' => true],
                    ['nama' => 'Kegiatan Kampus', 'warna' => '#0d9488', 'urutan' => 7, 'is_locked' => true],
                ];
                foreach ($defaults as $d) {
                    self::create($d);
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }
    }

    public function getTextColorAttribute(): string
    {
        $hex = ltrim($this->warna ?: '#823ca2', '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        if (strlen($hex) !== 6) {
            return '#ffffff';
        }
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        $yiq = (($r * 299) + ($g * 587) + ($b * 114)) / 1000;

        return $yiq >= 155 ? '#1e293b' : '#ffffff';
    }
}
