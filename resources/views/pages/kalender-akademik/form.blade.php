@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>{{ $isEdit ? 'Pengaturan Tahun Akademik ' . $kalender->tahun_akademik : 'Tambah Tahun Akademik' }}</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('akademik.kalender') }}">Kalender Akademik</a></li>
            <li class="breadcrumb-item active">{{ $isEdit ? 'Pengaturan' : 'Tambah' }}</li>
        </ol>
    </nav>
</div>

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Periksa kembali data Anda:</strong>
        <ul class="mb-0 mt-1 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form action="{{ $isEdit ? route('kalender-akademik.update', $kalender->id) : route('kalender-akademik.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="row g-4">
        {{-- KOLOM KIRI --}}
        <div class="col-lg-8 d-flex flex-column gap-4">
            {{-- Langkah Membuat Kalender --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-primary mb-2"><i class="bi bi-info-circle me-2"></i>Langkah Membuat Kalender</h6>
                    <ol class="small text-muted mb-0 ps-3 d-flex flex-column gap-1">
                        <li>Tentukan <strong>tahun akademik</strong> serta periode <strong>Semester Gasal & Genap</strong> (dari tanggal – sampai tanggal).</li>
                        <li>Unggah file PDF resmi atau tempel link Google Drive (opsional, bisa menyusul).</li>
                        <li>Klik <strong>Simpan</strong>, lalu tambahkan kegiatan: perkuliahan, registrasi & KRS, UTS/UAS, libur, yudisium/wisuda.</li>
                        <li>Aktifkan agar kalender tampil di website.</li>
                    </ol>
                </div>
            </div>

            {{-- Jadwal Rutin Bulanan --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-arrow-repeat me-2 text-primary"></i>Jadwal Rutin Bulanan</h6>
                        <small class="text-muted">Tampil di kotak kanan bagian Keterangan website, mis. <em>Seminar Proposal</em> atau <em>Yudisium</em> setiap bulan.</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddJadwalRutin">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Jadwal
                    </button>
                </div>
                <div class="card-body p-4">
                    @php
                        $jadwalRutin = old('jadwal_rutin', $kalender->jadwal_rutin ?? []);
                    @endphp
                    <div id="jadwalRutinList" class="d-flex flex-column gap-2">
                        @forelse($jadwalRutin as $ji => $jr)
                            <div class="row g-2 align-items-center jadwal-rutin-row">
                                <div class="col-md-5">
                                    <input type="text" name="jadwal_rutin[{{ $ji }}][judul]" class="form-control form-control-sm" value="{{ $jr['judul'] ?? '' }}" placeholder="Nama jadwal rutin">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="jadwal_rutin[{{ $ji }}][jadwal]" class="form-control form-control-sm" value="{{ $jr['jadwal'] ?? '' }}" placeholder="Waktu / keterangan rutin">
                                </div>
                                <div class="col-md-1 text-end">
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-jr"><i class="bi bi-trash"></i></button>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted small py-3" id="emptyJadwalRutin">
                                <i class="bi bi-arrow-repeat fs-4 d-block mb-1"></i>Belum ada jadwal rutin.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Keterangan (TinyMCE) --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-card-text me-2 text-primary"></i>Keterangan</h6>
                </div>
                <div class="card-body p-4">
                    <textarea id="keterangan_kalender" name="keterangan" rows="6" class="form-control tinymce-editor">{{ old('keterangan', $kalender->keterangan) }}</textarea>
                    <div class="form-text small">Paragraf pengantar di bagian "Keterangan" pada website.</div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN --}}
        <div class="col-lg-4 d-flex flex-column gap-4">
            {{-- Pengaturan Tahun & Semester --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-gear-fill me-2 text-primary"></i>Pengaturan</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tahun Akademik <span class="text-danger">*</span></label>
                        <input type="text" name="tahun_akademik" class="form-control" value="{{ old('tahun_akademik', $kalender->tahun_akademik) }}" placeholder="Contoh: 2026/2027" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold d-block">Semester <span class="text-danger">*</span></label>
                        <span class="badge bg-warning text-dark mb-2 px-3 py-1">Semester Gasal</span>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small text-muted mb-1">Dari tanggal</label>
                                <input type="date" name="gasal_mulai" class="form-control form-control-sm" value="{{ old('gasal_mulai', $kalender->gasal_mulai?->format('Y-m-d')) }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted mb-1">Sampai tanggal</label>
                                <input type="date" name="gasal_selesai" class="form-control form-control-sm" value="{{ old('gasal_selesai', $kalender->gasal_selesai?->format('Y-m-d')) }}" required>
                            </div>
                        </div>

                        <span class="badge bg-primary text-white mb-2 px-3 py-1">Semester Genap</span>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small text-muted mb-1">Dari tanggal</label>
                                <input type="date" name="genap_mulai" class="form-control form-control-sm" value="{{ old('genap_mulai', $kalender->genap_mulai?->format('Y-m-d')) }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted mb-1">Sampai tanggal</label>
                                <input type="date" name="genap_selesai" class="form-control form-control-sm" value="{{ old('genap_selesai', $kalender->genap_selesai?->format('Y-m-d')) }}" required>
                            </div>
                        </div>
                        <div class="form-text small mt-2">Kalender di website menampilkan bulan dari awal Gasal sampai akhir Genap.</div>
                    </div>

                    <div class="p-3 rounded-3 border mb-3" style="background: #f0fdf4;">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="is_active" id="kalIsActive" value="1" {{ old('is_active', $kalender->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold text-dark small" for="kalIsActive">Aktif — tampilkan di website</label>
                        </div>
                        <small class="text-muted d-block mt-1" style="font-size: 11px;">Nonaktifkan untuk menyembunyikan kalender (mis. masih draf).</small>
                    </div>

                    @if(! $isEdit)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="auto_libur_nasional" id="autoLibur" value="1" checked>
                        <label class="form-check-label small text-dark" for="autoLibur">
                            Isi otomatis libur nasional bertanggal tetap (1 Jan, 1 Mei, 1 Jun, 17 Agu, 25 Des)
                        </label>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Dokumen PDF --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-file-earmark-pdf-fill me-2 text-danger"></i>Dokumen PDF</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Unggah file PDF</label>
                        <input type="file" name="file_pdf" class="form-control form-control-sm" accept="application/pdf">
                        <div class="form-text small">PDF, maks. 20 MB.</div>
                        @if($kalender->file_pdf)
                            <a href="{{ asset('storage/' . $kalender->file_pdf) }}" target="_blank" class="small text-primary d-inline-block mt-1">
                                <i class="bi bi-file-earmark-pdf me-1"></i>Lihat PDF terunggah
                            </a>
                        @endif
                    </div>

                    <div class="text-center text-muted small my-2">— atau —</div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Link PDF (Google Drive)</label>
                        <input type="text" name="link_pdf" class="form-control form-control-sm" value="{{ old('link_pdf', $kalender->link_pdf) }}" placeholder="https://drive.google.com/file/d/.../view">
                        <div class="form-text small">Dipakai bila tidak ada file yang diunggah.</div>
                    </div>

                    <div>
                        <label class="form-label small fw-semibold">Link English Version (opsional)</label>
                        <input type="text" name="link_english" class="form-control form-control-sm" value="{{ old('link_english', $kalender->link_english) }}" placeholder="https://drive.google.com/...">
                    </div>
                </div>
            </div>

            {{-- Submit --}}
            <div class="d-flex gap-2">
                <a href="{{ route('akademik.kalender') }}" class="btn btn-secondary px-3 py-2">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <button type="submit" class="btn btn-primary flex-grow-1 fw-bold py-2">
                    <i class="bi bi-save me-1"></i> {{ $isEdit ? 'Simpan Pengaturan' : 'Simpan & Lanjut Isi Kegiatan' }}
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let jrIdx = {{ count($jadwalRutin ?? []) }};
    const jrList = document.getElementById('jadwalRutinList');

    document.getElementById('btnAddJadwalRutin')?.addEventListener('click', function () {
        const empty = document.getElementById('emptyJadwalRutin');
        if (empty) empty.remove();
        const idx = jrIdx++;
        const row = document.createElement('div');
        row.className = 'row g-2 align-items-center jadwal-rutin-row';
        row.innerHTML = `
            <div class="col-md-5"><input type="text" name="jadwal_rutin[${idx}][judul]" class="form-control form-control-sm" placeholder="Nama jadwal rutin"></div>
            <div class="col-md-6"><input type="text" name="jadwal_rutin[${idx}][jadwal]" class="form-control form-control-sm" placeholder="Waktu / keterangan rutin"></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-jr"><i class="bi bi-trash"></i></button></div>`;
        jrList.appendChild(row);
    });

    jrList?.addEventListener('click', function (e) {
        if (e.target.closest('.btn-remove-jr')) {
            e.target.closest('.jadwal-rutin-row')?.remove();
        }
    });
});
</script>
@endpush
