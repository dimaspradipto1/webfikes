<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class KalenderAkademik extends Model
{
    protected $table = 'kalender_akademiks';

    protected $fillable = [
        'tahun_akademik',
        'gasal_mulai',
        'gasal_selesai',
        'genap_mulai',
        'genap_selesai',
        'is_active',
        'is_default',
        'file_pdf',
        'link_pdf',
        'link_english',
        'keterangan',
        'jadwal_rutin',
    ];

    protected $casts = [
        'gasal_mulai' => 'date',
        'gasal_selesai' => 'date',
        'genap_mulai' => 'date',
        'genap_selesai' => 'date',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'jadwal_rutin' => 'array',
    ];

    public function kegiatans(): HasMany
    {
        return $this->hasMany(KalenderKegiatan::class, 'kalender_akademik_id')
            ->orderBy('tanggal_mulai')
            ->orderBy('id');
    }

    public function getPdfUrlAttribute(): ?string
    {
        if (! empty($this->file_pdf)) {
            return asset('storage/' . $this->file_pdf);
        }

        return ! empty($this->link_pdf) ? $this->link_pdf : null;
    }

    public static function ensureDefaults(): void
    {
        try {
            if (! Schema::hasTable('kalender_akademiks') || ! Schema::hasTable('kalender_kategoris')) {
                return;
            }
            KalenderKategori::ensureDefaults();

            if (self::count() === 0) {
                $kal = self::create([
                    'tahun_akademik' => '2026/2027',
                    'gasal_mulai' => '2026-08-01',
                    'gasal_selesai' => '2027-02-12',
                    'genap_mulai' => '2027-02-01',
                    'genap_selesai' => '2027-09-03',
                    'is_active' => true,
                    'is_default' => true,
                    'keterangan' => '<p>Kalender Akademik Fakultas Ilmu Kesehatan (FIKES) menjadi acuan resmi pelaksanaan kegiatan pendidikan, registrasi, perkuliahan, ujian, dan kegiatan kemahasiswaan selama Tahun Akademik 2026/2027.</p>',
                    'jadwal_rutin' => [
                        ['judul' => 'Seminar Proposal & Hasil', 'jadwal' => 'Minggu ke-2 & ke-4 setiap bulan'],
                        ['judul' => 'Yudisium Fakultas', 'jadwal' => 'Akhir bulan (sesuai jadwal Prodi)'],
                    ],
                ]);

                $cats = KalenderKategori::pluck('id', 'nama');
                $seedEvents = [
                    // Gasal
                    ['gasal', 'Kegiatan Kampus', 'PKKMB Mahasiswa Baru FIKES', '2026-08-24', '2026-08-26'],
                    ['gasal', 'KRS', 'Registrasi Ulang & Pengisian KRS Semester Gasal', '2026-08-10', '2026-08-28'],
                    ['gasal', 'Libur', 'Hari Kemerdekaan Republik Indonesia', '2026-08-17', '2026-08-17'],
                    ['gasal', 'Kuliah', 'Perkuliahan Semester Gasal (Bagian I)', '2026-09-07', '2026-10-23'],
                    ['gasal', 'UTS/UAS', 'Ujian Tengah Semester (UTS) Gasal', '2026-10-26', '2026-11-06'],
                    ['gasal', 'Kuliah', 'Perkuliahan Semester Gasal (Bagian II)', '2026-11-09', '2026-12-24'],
                    ['gasal', 'Libur', 'Hari Raya Natal', '2026-12-25', '2026-12-25'],
                    ['gasal', 'Libur', 'Tahun Baru Masehi 2027', '2027-01-01', '2027-01-01'],
                    ['gasal', 'UTS/UAS', 'Ujian Akhir Semester (UAS) Gasal', '2027-01-04', '2027-01-15'],
                    ['gasal', 'Nilai', 'Input & Pengumuman Nilai Semester Gasal', '2027-01-18', '2027-01-29'],
                    ['gasal', 'Libur Kuliah', 'Libur Antar Semester Gasal', '2027-01-18', '2027-02-12'],
                    // Genap
                    ['genap', 'KRS', 'Registrasi Ulang & Pengisian KRS Semester Genap', '2027-02-01', '2027-02-19'],
                    ['genap', 'Kegiatan Kampus', 'Kuliah Umum & Pembekalan Praktikum FIKES', '2027-02-22', '2027-02-24'],
                    ['genap', 'Kuliah', 'Perkuliahan Semester Genap (Bagian I)', '2027-03-08', '2027-04-30'],
                    ['genap', 'Libur', 'Hari Buruh Internasional', '2027-05-01', '2027-05-01'],
                    ['genap', 'UTS/UAS', 'Ujian Tengah Semester (UTS) Genap', '2027-05-03', '2027-05-14'],
                    ['genap', 'Kuliah', 'Perkuliahan Semester Genap (Bagian II)', '2027-05-17', '2027-07-02'],
                    ['genap', 'Libur', 'Hari Lahir Pancasila', '2027-06-01', '2027-06-01'],
                    ['genap', 'UTS/UAS', 'Ujian Akhir Semester (UAS) Genap', '2027-07-05', '2027-07-16'],
                    ['genap', 'Nilai', 'Pengumuman Nilai Semester Genap', '2027-07-19', '2027-07-23'],
                    ['genap', 'KRS', 'Pendaftaran Semester Antara', '2027-07-19', '2027-07-23'],
                    ['genap', 'Kuliah', 'Perkuliahan Semester Antara', '2027-07-26', '2027-08-27'],
                    ['genap', 'Libur', 'Hari Kemerdekaan Republik Indonesia', '2027-08-17', '2027-08-17'],
                    ['genap', 'Nilai', 'Penyerahan Nilai Semester Antara', '2027-08-30', '2027-09-03'],
                ];

                foreach ($seedEvents as $ev) {
                    KalenderKegiatan::create([
                        'kalender_akademik_id' => $kal->id,
                        'kalender_kategori_id' => $cats[$ev[1]] ?? null,
                        'semester' => $ev[0],
                        'judul' => $ev[2],
                        'tanggal_mulai' => $ev[3],
                        'tanggal_selesai' => $ev[4],
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }
    }
}
