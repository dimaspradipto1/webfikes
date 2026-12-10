<?php

namespace App\Http\Controllers;

use App\Models\KalenderAkademik;
use App\Models\KalenderKategori;
use App\Models\KalenderKegiatan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KalenderAkademikController extends Controller
{
    public function index(): View
    {
        KalenderAkademik::ensureDefaults();

        $kalenders = KalenderAkademik::withCount('kegiatans')
            ->orderByDesc('is_default')
            ->orderByDesc('tahun_akademik')
            ->get();

        $totalTahun = $kalenders->count();
        $totalAktif = $kalenders->where('is_active', true)->count();
        $defaultKalender = $kalenders->firstWhere('is_default', true) ?? $kalenders->first();

        return view('pages.kalender-akademik.index', compact(
            'kalenders',
            'totalTahun',
            'totalAktif',
            'defaultKalender'
        ));
    }

    public function create(): View
    {
        KalenderKategori::ensureDefaults();

        $nextYear = (int) date('Y');
        $kalender = new KalenderAkademik([
            'tahun_akademik' => ($nextYear + 1) . '/' . ($nextYear + 2),
            'gasal_mulai' => ($nextYear + 1) . '-08-01',
            'gasal_selesai' => ($nextYear + 2) . '-02-12',
            'genap_mulai' => ($nextYear + 2) . '-02-01',
            'genap_selesai' => ($nextYear + 2) . '-09-03',
            'is_active' => true,
            'jadwal_rutin' => [],
        ]);

        return view('pages.kalender-akademik.form', [
            'kalender' => $kalender,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tahun_akademik' => ['required', 'string', 'max:50'],
            'gasal_mulai' => ['required', 'date'],
            'gasal_selesai' => ['required', 'date', 'after_or_equal:gasal_mulai'],
            'genap_mulai' => ['required', 'date'],
            'genap_selesai' => ['required', 'date', 'after_or_equal:genap_mulai'],
            'file_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'link_pdf' => ['nullable', 'string', 'max:500'],
            'link_english' => ['nullable', 'string', 'max:500'],
            'keterangan' => ['nullable', 'string'],
            'jadwal_rutin' => ['nullable', 'array'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['is_default'] = KalenderAkademik::count() === 0;
        $validated['jadwal_rutin'] = $this->normalizeJadwalRutin($request->input('jadwal_rutin', []));

        if ($request->hasFile('file_pdf')) {
            $validated['file_pdf'] = $request->file('file_pdf')->store('kalender/pdf', 'public');
        }

        $kalender = KalenderAkademik::create($validated);

        if ($request->boolean('auto_libur_nasional')) {
            $this->seedFixedNationalHolidays($kalender);
        }

        return redirect()
            ->route('kalender-akademik.kegiatan', $kalender->id)
            ->with('success', 'Tahun Akademik ' . $kalender->tahun_akademik . ' berhasil dibuat. Silakan isi kegiatan kalender.');
    }

    public function edit(KalenderAkademik $kalender): View
    {
        return view('pages.kalender-akademik.form', [
            'kalender' => $kalender,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, KalenderAkademik $kalender): RedirectResponse
    {
        $validated = $request->validate([
            'tahun_akademik' => ['required', 'string', 'max:50'],
            'gasal_mulai' => ['required', 'date'],
            'gasal_selesai' => ['required', 'date', 'after_or_equal:gasal_mulai'],
            'genap_mulai' => ['required', 'date'],
            'genap_selesai' => ['required', 'date', 'after_or_equal:genap_mulai'],
            'file_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'link_pdf' => ['nullable', 'string', 'max:500'],
            'link_english' => ['nullable', 'string', 'max:500'],
            'keterangan' => ['nullable', 'string'],
            'jadwal_rutin' => ['nullable', 'array'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['jadwal_rutin'] = $this->normalizeJadwalRutin($request->input('jadwal_rutin', []));

        if ($request->hasFile('file_pdf')) {
            if ($kalender->file_pdf && Storage::disk('public')->exists($kalender->file_pdf)) {
                Storage::disk('public')->delete($kalender->file_pdf);
            }
            $validated['file_pdf'] = $request->file('file_pdf')->store('kalender/pdf', 'public');
        } else {
            unset($validated['file_pdf']);
        }

        $kalender->update($validated);

        return redirect()
            ->route('kalender-akademik.kegiatan', $kalender->id)
            ->with('success', 'Pengaturan Kalender Akademik ' . $kalender->tahun_akademik . ' berhasil disimpan.');
    }

    public function toggleActive(KalenderAkademik $kalender): RedirectResponse
    {
        $kalender->update(['is_active' => ! $kalender->is_active]);

        return redirect()
            ->route('akademik.kalender')
            ->with('success', 'Status kalender ' . $kalender->tahun_akademik . ' berhasil diperbarui.');
    }

    public function setDefault(KalenderAkademik $kalender): RedirectResponse
    {
        KalenderAkademik::where('id', '!=', $kalender->id)->update(['is_default' => false]);
        $kalender->update(['is_default' => true, 'is_active' => true]);

        return redirect()
            ->route('akademik.kalender')
            ->with('success', 'Tahun Akademik ' . $kalender->tahun_akademik . ' ditetapkan sebagai tampil default.');
    }

    public function destroy(KalenderAkademik $kalender): RedirectResponse
    {
        if ($kalender->file_pdf && Storage::disk('public')->exists($kalender->file_pdf)) {
            Storage::disk('public')->delete($kalender->file_pdf);
        }

        $kalender->delete();

        return redirect()
            ->route('akademik.kalender')
            ->with('success', 'Kalender Akademik berhasil dihapus.');
    }

    public function warna(): View
    {
        KalenderKategori::ensureDefaults();

        $kategoris = KalenderKategori::withCount('kegiatans')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return view('pages.kalender-akademik.warna', compact('kategoris'));
    }

    public function saveWarna(Request $request): RedirectResponse
    {
        $items = $request->input('kategoris', []);
        $submittedIds = [];

        foreach ($items as $idx => $item) {
            $nama = trim($item['nama'] ?? '');
            if ($nama === '') {
                continue;
            }
            $warna = trim($item['warna'] ?? '#823ca2');
            if (! preg_match('/^#[0-9a-fA-F]{6}$/', $warna)) {
                $warna = '#823ca2';
            }

            $id = ! empty($item['id']) ? (int) $item['id'] : null;
            if ($id && ($existing = KalenderKategori::find($id))) {
                $existing->update([
                    'nama' => $nama,
                    'warna' => $warna,
                    'urutan' => $idx + 1,
                ]);
                $submittedIds[] = $existing->id;
            } else {
                $created = KalenderKategori::create([
                    'nama' => $nama,
                    'warna' => $warna,
                    'urutan' => $idx + 1,
                    'is_locked' => false,
                ]);
                $submittedIds[] = $created->id;
            }
        }

        if (! empty($submittedIds)) {
            KalenderKategori::where('is_locked', false)
                ->whereNotIn('id', $submittedIds)
                ->delete();
        }

        return redirect()
            ->route('kalender-akademik.warna')
            ->with('success', 'Keterangan warna kalender berhasil disimpan.');
    }

    public function kegiatan(KalenderAkademik $kalender): View
    {
        KalenderKategori::ensureDefaults();

        $kategoris = KalenderKategori::orderBy('urutan')->orderBy('id')->get();
        $kegiatans = $kalender->kegiatans()->with('kategori')->get();

        return view('pages.kalender-akademik.kegiatan', compact('kalender', 'kategoris', 'kegiatans'));
    }

    public function storeKegiatan(Request $request, KalenderAkademik $kalender): RedirectResponse
    {
        $validated = $request->validate([
            'kalender_kategori_id' => ['required', 'exists:kalender_kategoris,id'],
            'semester' => ['required', 'in:gasal,genap,semua'],
            'judul' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $kalender->kegiatans()->create($validated);

        return redirect()
            ->route('kalender-akademik.kegiatan', $kalender->id)
            ->with('success', 'Kegiatan kalender berhasil ditambahkan.');
    }

    public function updateKegiatan(Request $request, KalenderKegiatan $kegiatan): RedirectResponse
    {
        $validated = $request->validate([
            'kalender_kategori_id' => ['required', 'exists:kalender_kategoris,id'],
            'semester' => ['required', 'in:gasal,genap,semua'],
            'judul' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $kegiatan->update($validated);

        return redirect()
            ->route('kalender-akademik.kegiatan', $kegiatan->kalender_akademik_id)
            ->with('success', 'Kegiatan kalender berhasil diperbarui.');
    }

    public function destroyKegiatan(KalenderKegiatan $kegiatan): RedirectResponse
    {
        $kalenderId = $kegiatan->kalender_akademik_id;
        $kegiatan->delete();

        return redirect()
            ->route('kalender-akademik.kegiatan', $kalenderId)
            ->with('success', 'Kegiatan kalender berhasil dihapus.');
    }

    private function normalizeJadwalRutin(array $rows): array
    {
        $result = [];
        foreach ($rows as $row) {
            $judul = trim($row['judul'] ?? '');
            $jadwal = trim($row['jadwal'] ?? '');
            if ($judul !== '') {
                $result[] = ['judul' => $judul, 'jadwal' => $jadwal];
            }
        }

        return $result;
    }

    private function seedFixedNationalHolidays(KalenderAkademik $kalender): void
    {
        KalenderKategori::ensureDefaults();
        $liburCat = KalenderKategori::where('nama', 'like', '%Libur%')->orderBy('urutan')->first();
        if (! $liburCat) {
            return;
        }

        $start = Carbon::parse($kalender->gasal_mulai);
        $end = Carbon::parse($kalender->genap_selesai);
        $years = range($start->year, $end->year);

        $fixed = [
            ['01-01', 'Tahun Baru Masehi'],
            ['05-01', 'Hari Buruh Internasional'],
            ['06-01', 'Hari Lahir Pancasila'],
            ['08-17', 'Hari Kemerdekaan Republik Indonesia'],
            ['12-25', 'Hari Raya Natal'],
        ];

        foreach ($years as $y) {
            foreach ($fixed as [$md, $name]) {
                $dt = Carbon::parse("{$y}-{$md}");
                if ($dt->between($start, $end)) {
                    $sem = $dt->lte($kalender->gasal_selesai) ? 'gasal' : 'genap';
                    KalenderKegiatan::create([
                        'kalender_akademik_id' => $kalender->id,
                        'kalender_kategori_id' => $liburCat->id,
                        'semester' => $sem,
                        'judul' => $name,
                        'tanggal_mulai' => $dt->toDateString(),
                        'tanggal_selesai' => $dt->toDateString(),
                    ]);
                }
            }
        }
    }
}
