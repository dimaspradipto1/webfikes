<?php

namespace Database\Seeders;

use App\Models\Kurikulum;
use App\Models\Layanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ProdiDummySeeder extends Seeder
{
    public function run(): void
    {
        $disk = Storage::disk('public');
        $dummyDir = 'prodi/dummy';
        $disk->makeDirectory($dummyDir);

        // Collect existing real images in storage/app/public to copy cleanly into prodi/dummy
        $copyAsset = function (array $candidates, string $targetName) use ($disk, $dummyDir): ?string {
            $destRel = "{$dummyDir}/{$targetName}";
            if ($disk->exists($destRel)) {
                return $destRel;
            }
            foreach ($candidates as $cand) {
                $full = storage_path('app/public/' . ltrim($cand, '/'));
                if (File::exists($full)) {
                    $ext = pathinfo($full, PATHINFO_EXTENSION) ?: 'jpg';
                    $finalRel = "{$dummyDir}/" . pathinfo($targetName, PATHINFO_FILENAME) . ".{$ext}";
                    $disk->put($finalRel, File::get($full));
                    return $finalRel;
                }
            }
            return null;
        };

        $banners = glob(storage_path('app/public/banners/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [];
        $dekans = glob(storage_path('app/public/dekan/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [];
        $newsImgs = array_merge(
            glob(storage_path('app/public/news/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [],
            glob(storage_path('app/public/news/gallery/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: []
        );

        $toRel = fn (array $paths) => array_map(fn ($p) => str_replace(storage_path('app/public') . DIRECTORY_SEPARATOR, '', $p), $paths);

        $bannerRelList = $toRel($banners);
        $dekanRelList = $toRel($dekans);
        $newsRelList = $toRel($newsImgs);

        $banner1 = $copyAsset($bannerRelList, 'banner-1.png') ?? $copyAsset($newsRelList, 'banner-1.jpg');
        $banner2 = $copyAsset(array_slice($bannerRelList, 1), 'banner-2.png') ?? $banner1;
        $banner3 = $copyAsset($newsRelList, 'banner-3.jpg') ?? $banner1;

        $kaprodi1 = $copyAsset($dekanRelList, 'kaprodi-1.png') ?? $copyAsset($newsRelList, 'kaprodi-1.jpg');
        $kaprodi2 = $copyAsset(array_slice($dekanRelList, 1), 'kaprodi-2.png') ?? $kaprodi1;

        $fasPool = [];
        foreach (array_slice($newsRelList, 0, 8) as $idx => $rel) {
            $copied = $copyAsset([$rel], 'fas-' . ($idx + 1) . '.jpg');
            if ($copied) {
                $fasPool[] = $copied;
            }
        }
        if (empty($fasPool) && $banner1) {
            $fasPool = [$banner1, $banner2 ?? $banner1];
        }

        $pickPair = function (int $offset) use ($fasPool): array {
            $n = count($fasPool);
            if ($n === 0) {
                return [];
            }
            if ($n === 1) {
                return [$fasPool[0]];
            }
            return [
                $fasPool[$offset % $n],
                $fasPool[($offset + 1) % $n],
            ];
        };

        $prodis = Layanan::orderBy('urutan')->get();

        foreach ($prodis as $index => $prodi) {
            $upper = strtoupper($prodi->judul);
            $isS2 = str_contains($upper, 'S2') || str_contains($upper, 'MAGISTER');
            $isK3 = str_contains($upper, 'K3') || str_contains($upper, 'KESELAMATAN');
            $isKesling = str_contains($upper, 'LINGKUNGAN');

            if ($isKesling) {
                $bannerImg = $banner1;
                $kaprodiImg = $kaprodi1;
                $namaKaprodi = 'Dr. Rina Rahmawati, S.K.M., M.Kes.';
                $dasarHukum = 'Terakreditasi Baik Sekali — LAM-PTKes';
                $deskripsi = '<p><strong>Program Studi S1 Kesehatan Lingkungan</strong> Fakultas Ilmu Kesehatan dirancang untuk mencetak tenaga sanitarian dan ahli kesehatan lingkungan yang profesional, adaptif terhadap tantangan industri modern, serta unggul dalam pengelolaan kualitas lingkungan hidup.</p><p>Mahasiswa dibekali kompetensi terapan meliputi pengawasan kualitas air, udara, tanah, pengolahan limbah domestik &amp; B3 industri, penyusunan dokumen AMDAL, serta manajemen sanitasi rumah sakit dan kawasan pelabuhan/industri.</p>';
                $sambutan = '<p><em>Assalamu\'alaikum Warahmatullahi Wabarakatuh.</em></p><p>Selamat datang di Program Studi S1 Kesehatan Lingkungan Fakultas Ilmu Kesehatan. Kami berkomitmen menghadirkan pembelajaran berbasis praktik laboratorium modern, riset lingkungan terapan, dan kolaborasi aktif bersama rumah sakit serta kawasan industri di Batam dan Kepulauan Riau.</p><p>Mari bergabung bersama kami untuk membangun masa depan lingkungan yang sehat dan berkelanjutan.</p>';
                $visi = '<p>Menjadi Program Studi S1 Kesehatan Lingkungan yang unggul, inovatif, dan berdaya saing internasional dalam pengelolaan kesehatan lingkungan industri dan masyarakat berbasis riset terapan pada tahun 2030.</p>';
                $misi = '<ol><li>Menyelenggarakan pendidikan sarjana kesehatan lingkungan berbasis kurikulum OBE dan standar kompetensi nasional.</li><li>Mengembangkan penelitian inovatif di bidang pengendalian pencemaran, sanitasi permukiman, dan pengelolaan limbah B3.</li><li>Melaksanakan pengabdian masyarakat untuk peningkatan derajat kesehatan lingkungan pesisir dan industri.</li><li>Memperluas jejaring kemitraan dengan rumah sakit, dinas kesehatan, dan industri nasional maupun multinasional.</li></ol>';
                $tujuan = '<ul><li>Menghasilkan lulusan Sarjana Kesehatan Lingkungan yang kompeten, beretika, dan siap terserap di sektor kesehatan maupun industri.</li><li>Meningkatkan publikasi ilmiah dosen dan mahasiswa pada jurnal nasional terakreditasi dan internasional bereputasi.</li><li>Mewujudkan program pemberdayaan masyarakat berbasis kesehatan lingkungan berkelanjutan.</li></ul>';
                $profilLulusan = '<ul><li><strong>Sanitarian &amp; Environmental Health Officer</strong> di Rumah Sakit, Puskesmas, dan Dinas Kesehatan.</li><li><strong>Konsultan AMDAL &amp; Pengelola Limbah Industri</strong> di perusahaan manufaktur, galangan kapal, dan kawasan industri.</li><li><strong>Peneliti &amp; Auditor Lingkungan</strong> pada lembaga riset, laboratorium pengujian, dan instansi pemerintah.</li></ul>';
                $sampleCourses = [
                    ['KL101', 'Pengantar Ilmu Kesehatan Lingkungan', 1, 3, 'Wajib'],
                    ['KL102', 'Kimia & Mikrobiologi Lingkungan', 1, 3, 'Wajib'],
                    ['KL103', 'Anatomi & Fisiologi Dasar', 1, 2, 'Wajib'],
                    ['KL201', 'Penyediaan Air Bersih & Sanitasi', 2, 3, 'Wajib'],
                    ['KL202', 'Epidemiologi Kesehatan Lingkungan', 2, 3, 'Wajib'],
                    ['KL203', 'Toksikologi Lingkungan Dasar', 2, 2, 'Wajib'],
                    ['KL301', 'Pengelolaan Limbah Cair & B3 Industri', 3, 3, 'Wajib'],
                    ['KL302', 'Analisis Mengenai Dampak Lingkungan (AMDAL)', 3, 3, 'Wajib'],
                    ['KL303', 'Sanitasi Pesisir & Pelabuhan', 3, 2, 'Pilihan'],
                    ['KL401', 'Sistem Manajemen Lingkungan ISO 14001', 4, 3, 'Pilihan'],
                ];
            } elseif ($isK3) {
                $bannerImg = $banner2;
                $kaprodiImg = $kaprodi2;
                $namaKaprodi = 'Assoc. Prof. Dr. Hendra Wijaya, S.K.M., M.K.K.K.';
                $dasarHukum = 'Terakreditasi Baik Sekali — LAM-PTKes';
                $deskripsi = '<p><strong>Program Studi S1 Kesehatan dan Keselamatan Kerja (K3)</strong> Fakultas Ilmu Kesehatan berfokus mencetak profesional HSE (<em>Health, Safety, and Environment</em>) yang siap bekerja di sektor manufaktur, migas, galangan kapal, konstruksi, dan fasilitas pelayanan kesehatan.</p><p>Kurikulum kami mengintegrasikan teori manajemen risiko, higiene industri, ergonomi, keselamatan kebakaran, hingga sertifikasi Ahli K3 Umum dan SMK3 berstandar internasional.</p>';
                $sambutan = '<p><em>Assalamu\'alaikum Warahmatullahi Wabarakatuh.</em></p><p>Selamat datang di Program Studi S1 Kesehatan dan Keselamatan Kerja. Berada di jantung kawasan industri strategis Batam, kami membuka akses luas bagi mahasiswa untuk praktik langsung, magang industri, dan sertifikasi kompetensi K3 sejak masa kuliah.</p>';
                $visi = '<p>Menjadi Program Studi S1 Kesehatan dan Keselamatan Kerja terkemuka yang menghasilkan tenaga profesional HSE unggul, berjiwa entrepreneur, dan berdaya saing global pada tahun 2030.</p>';
                $misi = '<ol><li>Menyelenggarakan pendidikan tinggi K3 yang adaptif terhadap perkembangan teknologi dan regulasi industri global.</li><li>Melaksanakan penelitian terapan dalam pencegahan kecelakaan kerja, penyakit akibat kerja, dan ergonomi industri.</li><li>Mendorong pengabdian masyarakat dalam membangun budaya keselamatan kerja di UMKM dan kawasan industri.</li></ol>';
                $tujuan = '<ul><li>Menghasilkan lulusan K3 yang memiliki sertifikasi kompetensi dan siap menjadi HSE Officer profesional.</li><li>Meningkatkan kerja sama magang dan rekrutmen langsung bersama perusahaan multinasional.</li><li>Menghasilkan karya ilmiah dan inovasi alat ukur higiene industri.</li></ul>';
                $profilLulusan = '<ul><li><strong>HSE Officer / Safety Engineer</strong> di industri manufaktur, migas, offshore, dan konstruksi.</li><li><strong>Auditor SMK3 &amp; Konsultan Keselamatan Kerja</strong> bersertifikasi nasional/internasional.</li><li><strong>Industrial Hygienist &amp; Ahli K3 Rumah Sakit (K3RS)</strong>.</li></ul>';
                $sampleCourses = [
                    ['K3101', 'Dasar-Dasar Keselamatan & Kesehatan Kerja', 1, 3, 'Wajib'],
                    ['K3102', 'Higiene Industri & Faktor Bahaya Kerja', 1, 3, 'Wajib'],
                    ['K3103', 'Ergonomi & Fisiologi Kerja', 1, 2, 'Wajib'],
                    ['K3201', 'Manajemen Risiko & HIRADC', 2, 3, 'Wajib'],
                    ['K3202', 'Keselamatan Kebakaran & Tanggap Darurat', 2, 3, 'Wajib'],
                    ['K3203', 'Toksikologi Industri', 2, 2, 'Wajib'],
                    ['K3301', 'Sistem Manajemen K3 (SMK3 & ISO 45001)', 3, 3, 'Wajib'],
                    ['K3302', 'K3 Rumah Sakit & Fasilitas Kesehatan', 3, 2, 'Pilihan'],
                    ['K3303', 'K3 Migas & Offshore Safety', 3, 3, 'Pilihan'],
                    ['K3401', 'Audit & Investigasi Kecelakaan Kerja', 4, 3, 'Wajib'],
                ];
            } else {
                $bannerImg = $banner3;
                $kaprodiImg = $kaprodi1;
                $namaKaprodi = 'Prof. Dr. dr. Siti Aminah, M.K.M.';
                $dasarHukum = 'Terakreditasi Baik Sekali — LAM-PTKes';
                $deskripsi = '<p><strong>Program Magister (S2) Kesehatan Masyarakat</strong> Fakultas Ilmu Kesehatan menyiapkan pemimpin strategis, manajer pelayanan kesehatan, peneliti, dan analis kebijakan kesehatan yang mampu menjawab tantangan sistem kesehatan modern.</p><p>Didukung dosen bergelar Doktor dan Guru Besar serta jadwal kuliah fleksibel bagi profesional, program ini menawarkan peminatan Administrasi Kebijakan Kesehatan (AKK), Epidemiologi, dan Manajemen Rumah Sakit.</p>';
                $sambutan = '<p><em>Assalamu\'alaikum Warahmatullahi Wabarakatuh.</em></p><p>Selamat datang di Program Magister (S2) Kesehatan Masyarakat Fakultas Ilmu Kesehatan. Kami hadir untuk memperkuat kapasitas kepemimpinan dan riset para praktisi kesehatan, pimpinan fasilitas kesehatan, dan akademisi di Indonesia.</p>';
                $visi = '<p>Menjadi Program Magister Kesehatan Masyarakat yang unggul dalam riset kebijakan kesehatan, manajemen pelayanan kesehatan, dan kepemimpinan kesehatan masyarakat berdaya saing internasional.</p>';
                $misi = '<ol><li>Menyelenggarakan pendidikan magister berbasis riset mutakhir dan pemecahan masalah kesehatan strategis.</li><li>Menghasilkan publikasi ilmiah bereputasi internasional dan rekomendasi kebijakan kesehatan berbasis bukti.</li><li>Menjalin kemitraan strategis dengan pemerintah daerah, rumah sakit, dan organisasi kesehatan global.</li></ol>';
                $tujuan = '<ul><li>Menghasilkan Magister Kesehatan Masyarakat (M.K.M.) yang kompeten dalam analisis kebijakan dan kepemimpinan kesehatan.</li><li>Meningkatkan kontribusi riset tesis dalam penyelesaian isu kesehatan masyarakat regional dan nasional.</li></ul>';
                $profilLulusan = '<ul><li><strong>Direktur / Manajer Rumah Sakit &amp; Fasilitas Pelayanan Kesehatan</strong>.</li><li><strong>Analis &amp; Perencana Kebijakan Kesehatan</strong> di Kementerian/Dinas Kesehatan.</li><li><strong>Peneliti Senior &amp; Dosen Perguruan Tinggi Kesehatan</strong>.</li></ul>';
                $sampleCourses = [
                    ['MK101', 'Filosofi & Teori Kesehatan Masyarakat Lanjut', 1, 3, 'Wajib'],
                    ['MK102', 'Biostatistika & Analisis Data Kesehatan', 1, 3, 'Wajib'],
                    ['MK103', 'Epidemiologi Lanjut & Surveilans', 1, 3, 'Wajib'],
                    ['MK201', 'Kebijakan & Manajemen Pelayanan Kesehatan', 2, 3, 'Wajib'],
                    ['MK202', 'Metodologi Penelitian Kesehatan Lanjut', 2, 3, 'Wajib'],
                    ['MK203', 'Ekonomi Kesehatan & Pembiayaan RS', 2, 2, 'Pilihan'],
                    ['MK301', 'Manajemen Mutu & Akreditasi Rumah Sakit', 3, 3, 'Pilihan'],
                    ['MK302', 'Seminar Proposal Tesis', 3, 2, 'Wajib'],
                    ['MK401', 'Publikasi Ilmiah & Tesis Magister', 4, 6, 'Wajib'],
                ];
            }

            $prodi->update([
                'dasar_hukum' => $dasarHukum,
                'gambar_banner' => $bannerImg,
                'deskripsi' => $deskripsi,
                'layanan_kami' => [
                    ['icon' => 'bi-mortarboard-fill', 'image' => null, 'label' => 'SIAKAD', 'url' => '#'],
                    ['icon' => 'bi-book-half', 'image' => null, 'label' => 'Kurikulum', 'url' => '#kurikulum-prodi'],
                    ['icon' => 'bi-calendar-check-fill', 'image' => null, 'label' => 'Kalender Akademik', 'url' => '/kalender-akademik'],
                    ['icon' => 'bi-file-earmark-text-fill', 'image' => null, 'label' => 'Pedoman Akademik', 'url' => '/pedoman-akademik'],
                    ['icon' => 'bi-journal-bookmark-fill', 'image' => null, 'label' => 'E-Learning', 'url' => '#'],
                    ['icon' => 'bi-people-fill', 'image' => null, 'label' => 'Dosen & Tendik', 'url' => '/dosen'],
                    ['icon' => 'bi-building-check', 'image' => null, 'label' => 'Fasilitas & Lab', 'url' => '#fasilitas-prodi'],
                    ['icon' => 'bi-person-plus-fill', 'image' => null, 'label' => 'Pendaftaran PMB', 'url' => '/kontak'],
                ],
                'foto_kaprodi' => $kaprodiImg,
                'nama_kaprodi' => $namaKaprodi,
                'jabatan_kaprodi' => 'Ketua Program Studi',
                'sambutan_kaprodi' => $sambutan,
                'visi' => $visi,
                'misi' => $misi,
                'tujuan' => $tujuan,
                'profil_lulusan' => $profilLulusan,
                'pengumuman_items' => [
                    ['judul' => 'Pengumuman UTS (Mahasiswa) T.A 2026/2027 Gasal', 'tanggal' => '17 Oktober 2026', 'url' => '/berita'],
                    ['judul' => 'Pengumuman UTS (Dosen) T.A 2026/2027 Gasal', 'tanggal' => '17 Oktober 2026', 'url' => '/berita'],
                    ['judul' => 'Jadwal Pengisian KRS & Perwalian Akademik', 'tanggal' => '05 September 2026', 'url' => '/kalender-akademik'],
                ],
                'epedoman_items' => Layanan::defaultEpedomanItems($prodi->judul),
                'esurat_judul' => 'E-Surat',
                'esurat_deskripsi' => 'Bagi mahasiswa Fakultas Ilmu Kesehatan yang ingin mengajukan surat izin penelitian untuk Kerja Praktek (KP) serta pengajuan Judul Skripsi/Tesis, silakan mengklik tautan di bawah ini.',
                'esurat_button_text' => 'Klik Disini >',
                'esurat_url' => '/kontak',
                'keunggulan_strip' => [
                    ['icon' => 'bi-award-fill', 'judul' => 'Kurikulum OBE', 'subjudul' => 'Berbasis capaian & standar KKNI'],
                    ['icon' => 'bi-hospital-fill', 'judul' => 'Praktikum Terpadu', 'subjudul' => 'Lab modern & kemitraan RS/Industri'],
                    ['icon' => 'bi-briefcase-fill', 'judul' => 'Siap Berkarir', 'subjudul' => 'Lulusan terserap di instansi kesehatan'],
                ],
                'cta_judul' => 'Tertarik Bergabung Bersama Kami?',
                'cta_deskripsi' => 'Mulai langkah karir kesehatan profesional Anda bersama ' . $prodi->judul . ' Fakultas Ilmu Kesehatan.',
                'cta_button_text' => 'Daftar Sekarang',
                'cta_button_url' => '/kontak',
                'fasilitas_judul' => 'Tumbuh Bersama, Terhubung Lebih Erat, dan Berkembang Dalam Kebersamaan.',
                'fasilitas_deskripsi' => 'Berbagai fasilitas praktikum, laboratorium modern, ruang kelas multimedia, dan pusat riset disiapkan untuk menunjang kompetensi mahasiswa secara optimal.',
                'fasilitas_items' => [
                    [
                        'nama' => 'Laboratorium Terpadu',
                        'deskripsi' => 'Laboratorium pengujian kualitas lingkungan, higiene industri, mikrobiologi, dan ergonomi dengan peralatan praktikum modern.',
                        'foto' => $pickPair($index * 2)[0] ?? null,
                        'fotos' => $pickPair($index * 2),
                    ],
                    [
                        'nama' => 'Ruang Kuliah Multimedia',
                        'deskripsi' => 'Ruang kelas ber-AC dengan proyektor interaktif, audio jernih, dan koneksi Wi-Fi berkecepatan tinggi.',
                        'foto' => $pickPair($index * 2 + 2)[0] ?? null,
                        'fotos' => $pickPair($index * 2 + 2),
                    ],
                    [
                        'nama' => 'Perpustakaan & E-Journal',
                        'deskripsi' => 'Koleksi referensi buku kesehatan terkini, akses jurnal nasional terakreditasi SINTA, dan repositori digital.',
                        'foto' => $pickPair($index * 2 + 4)[0] ?? null,
                        'fotos' => $pickPair($index * 2 + 4),
                    ],
                    [
                        'nama' => 'Ruang Diskusi & Riset',
                        'deskripsi' => 'Area kolaborasi mahasiswa dan dosen untuk bimbingan akademik, penelitian bersama, serta persiapan seminar.',
                        'foto' => $pickPair($index * 2 + 6)[0] ?? null,
                        'fotos' => $pickPair($index * 2 + 6),
                    ],
                ],
            ]);

            // Seed Kurikulum dummy courses if this prodi has none yet
            if (Kurikulum::where('layanan_id', $prodi->id)->count() === 0) {
                $urutan = 1;
                foreach ($sampleCourses as [$kode, $nama, $sem, $sks, $kat]) {
                    Kurikulum::create([
                        'layanan_id' => $prodi->id,
                        'kode_mk' => $kode,
                        'nama_mk' => $nama,
                        'semester' => $sem,
                        'sks' => $sks,
                        'kategori' => $kat,
                        'deskripsi' => 'Mata kuliah ' . strtolower($kat) . ' program studi ' . $prodi->judul . '.',
                        'rps_url' => '#',
                        'urutan' => $urutan++,
                        'is_active' => true,
                    ]);
                }
            }
        }
    }
}
