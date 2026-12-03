<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Layanan extends Model
{
    protected $table = 'layanans';

    protected $fillable = [
        'icon',
        'judul',
        'slug',
        'dasar_hukum',
        'link',
        'deskripsi',
        'rincian',
        'urutan',
        'aktif',
        'gambar_banner',
        'layanan_kami',
        'foto_kaprodi',
        'nama_kaprodi',
        'jabatan_kaprodi',
        'sambutan_kaprodi',
        'visi',
        'misi',
        'tujuan',
        'profil_lulusan',
        'pengumuman_items',
        'epedoman_items',
        'esurat_judul',
        'esurat_deskripsi',
        'esurat_button_text',
        'esurat_url',
        'akreditasi_status',
        'akreditasi_sk',
        'akreditasi_link',
        'jenjang',
        'gelar',
        'masa_studi',
        'konsentrasi',
        'peluang_karir',
        'info_kontak_deskripsi',
        'kontak_email',
        'kontak_telepon',
        'link_pendaftaran',
        'keunggulan_strip',
        'cta_judul',
        'cta_deskripsi',
        'cta_button_text',
        'cta_button_url',
        'fasilitas_judul',
        'fasilitas_deskripsi',
        'fasilitas_items',
    ];

    protected $casts = [
        'aktif' => 'boolean',
        'layanan_kami' => 'array',
        'keunggulan_strip' => 'array',
        'fasilitas_items' => 'array',
        'pengumuman_items' => 'array',
        'epedoman_items' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($layanan) {
            if (empty($layanan->slug) && ! empty($layanan->judul)) {
                $layanan->slug = Str::slug($layanan->judul);
            }
        });
    }

    public function kurikulums(): HasMany
    {
        return $this->hasMany(Kurikulum::class, 'layanan_id');
    }

    public static function defaultLayananKami(): array
    {
        return [
            ['icon' => 'bi-mortarboard-fill', 'label' => 'SIAKAD', 'url' => '#'],
            ['icon' => 'bi-book-half', 'label' => 'Kurikulum', 'url' => '#kurikulum-prodi'],
            ['icon' => 'bi-calendar-check-fill', 'label' => 'Kalender Akademik', 'url' => '/kalender-akademik'],
            ['icon' => 'bi-file-earmark-text-fill', 'label' => 'Pedoman Akademik', 'url' => '/pedoman-akademik'],
            ['icon' => 'bi-journal-bookmark-fill', 'label' => 'E-Learning', 'url' => '#'],
            ['icon' => 'bi-people-fill', 'label' => 'Dosen & Tendik', 'url' => '/dosen'],
            ['icon' => 'bi-building-check', 'label' => 'Fasilitas & Lab', 'url' => '#fasilitas-prodi'],
            ['icon' => 'bi-person-plus-fill', 'label' => 'Pendaftaran PMB', 'url' => '/kontak'],
        ];
    }

    public static function defaultKeunggulanStrip(): array
    {
        return [
            ['icon' => 'bi-award-fill', 'judul' => 'Kurikulum OBE', 'subjudul' => 'Berbasis capaian & standar KKNI'],
            ['icon' => 'bi-hospital-fill', 'judul' => 'Praktikum Terpadu', 'subjudul' => 'Laboratorium modern & kemitraan RS/Industri'],
            ['icon' => 'bi-briefcase-fill', 'judul' => 'Siap Berkarir', 'subjudul' => 'Lulusan terserap di instansi kesehatan & industri'],
        ];
    }

    public static function defaultEpedomanItems(string $prodiName = 'Program Studi'): array
    {
        return [
            ['judul' => 'Pedoman Akademik FIKES', 'deskripsi' => 'Buku pedoman resmi penyelenggaraan pendidikan dan tata tertib akademik Fakultas Ilmu Kesehatan.', 'file' => null, 'url' => '/pedoman-akademik'],
            ['judul' => 'Pedoman PMB', 'deskripsi' => 'Panduan penerimaan mahasiswa baru, jalur seleksi, dan registrasi ulang.', 'file' => null, 'url' => '#'],
            ['judul' => 'Buku Kurikulum ' . $prodiName, 'deskripsi' => 'Struktur kurikulum lengkap, capaian pembelajaran lulusan, dan sebaran mata kuliah.', 'file' => null, 'url' => '#kurikulum-prodi'],
            ['judul' => 'Panduan Penasehat Akademik (PA)', 'deskripsi' => 'Prosedur bimbingan akademik mahasiswa bersama dosen pembimbing akademik.', 'file' => null, 'url' => '#'],
            ['judul' => 'Panduan Kerja Praktek (KP) / Magang', 'deskripsi' => 'Ketentuan pelaksanaan magang, praktik kerja lapangan, dan penyusunan laporan.', 'file' => null, 'url' => '#'],
            ['judul' => 'Panduan Kuliah Pengabdian Masyarakat (KPM)', 'deskripsi' => 'Pedoman kegiatan pengabdian masyarakat mahasiswa di lingkungan mitra.', 'file' => null, 'url' => '#'],
            ['judul' => 'Panduan Penulisan Skripsi / Tugas Akhir', 'deskripsi' => 'Format penulisan, tata cara pengajuan judul, seminar proposal, dan sidang akhir.', 'file' => null, 'url' => '#'],
            ['judul' => 'Panduan Laporan Praktikum', 'deskripsi' => 'Tata tertib laboratorium dan sistematika penyusunan laporan praktikum.', 'file' => null, 'url' => '#'],
        ];
    }

    public static function defaultFasilitasItems(): array
    {
        return [
            ['nama' => 'Laboratorium Terpadu', 'deskripsi' => 'Dilengkapi peralatan praktikum kesehatan modern sesuai standar kompetensi nasional.', 'foto' => null],
            ['nama' => 'Ruang Kuliah Nyaman', 'deskripsi' => 'Ruang kelas ber-AC dengan dukungan multimedia interaktif untuk pembelajaran aktif.', 'foto' => null],
            ['nama' => 'Perpustakaan & E-Journal', 'deskripsi' => 'Akses koleksi buku kesehatan, jurnal nasional terakreditasi, dan repositori digital.', 'foto' => null],
            ['nama' => 'Ruang Diskusi & Riset', 'deskripsi' => 'Area kolaborasi mahasiswa dan dosen untuk bimbingan tugas akhir dan penelitian.', 'foto' => null],
        ];
    }
}
