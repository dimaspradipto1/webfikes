<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class PengumumanAgenda extends Model
{
    protected $table = 'pengumuman_agendas';

    protected $fillable = [
        'tipe',
        'judul',
        'tanggal_label',
        'deskripsi',
        'link_url',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'is_active' => 'boolean',
    ];

    public static function ensureDefaults(): void
    {
        try {
            if (! Schema::hasTable('pengumuman_agendas')) {
                return;
            }

            if (self::count() === 0) {
                $defaults = [
                    [
                        'tipe' => 'pengumuman',
                        'judul' => 'Pengumuman Pengisian KRS dan Validasi KRS Tahun Akademik 2026/2027 Gasal',
                        'tanggal_label' => '15 Agustus 2026',
                        'link_url' => '/berita',
                        'urutan' => 1,
                        'is_active' => true,
                    ],
                    [
                        'tipe' => 'pengumuman',
                        'judul' => 'Pengumuman Semester Antara TA. 2025-2026',
                        'tanggal_label' => '1 Agustus 2026',
                        'link_url' => '/berita',
                        'urutan' => 2,
                        'is_active' => true,
                    ],
                    [
                        'tipe' => 'agenda',
                        'judul' => 'Pendaftaran Semester Antara',
                        'tanggal_label' => '20 - 31 Juli 2026',
                        'link_url' => '/kalender-akademik',
                        'urutan' => 1,
                        'is_active' => true,
                    ],
                    [
                        'tipe' => 'agenda',
                        'judul' => 'Perkuliahan Semester Antara',
                        'tanggal_label' => '03 - 28 Agustus 2026',
                        'link_url' => '/kalender-akademik',
                        'urutan' => 2,
                        'is_active' => true,
                    ],
                    [
                        'tipe' => 'agenda',
                        'judul' => 'Penyerahan Nilai Semester Antara',
                        'tanggal_label' => '31 Agustus - 05 September 2026',
                        'link_url' => '/kalender-akademik',
                        'urutan' => 3,
                        'is_active' => true,
                    ],
                ];

                foreach ($defaults as $item) {
                    self::create($item);
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }
    }
}
