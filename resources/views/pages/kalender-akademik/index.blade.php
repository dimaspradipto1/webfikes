@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Kalender Akademik</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Akademik</li>
            <li class="breadcrumb-item active">Kalender Akademik</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Top Summary Cards & Action Buttons --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div class="d-flex flex-wrap gap-3">
        <div class="bg-white border rounded-4 px-3 py-2 shadow-sm d-flex align-items-center gap-3" style="min-width: 175px;">
            <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: #f5ecf9; color: var(--uis-purple, #823ca2);">
                <i class="bi bi-calendar3 fs-5"></i>
            </div>
            <div>
                <div class="fw-bold fs-5 lh-1 text-dark">{{ $totalTahun }}</div>
                <small class="text-muted" style="font-size: 12px;">Tahun akademik</small>
            </div>
        </div>

        <div class="bg-white border rounded-4 px-3 py-2 shadow-sm d-flex align-items-center gap-3" style="min-width: 175px;">
            <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: #fff7ed; color: #ea580c;">
                <i class="bi bi-eye-fill fs-5"></i>
            </div>
            <div>
                <div class="fw-bold fs-5 lh-1 text-dark">{{ $totalAktif }}</div>
                <small class="text-muted" style="font-size: 12px;">Aktif di website</small>
            </div>
        </div>

        <div class="bg-white border rounded-4 px-3 py-2 shadow-sm d-flex align-items-center gap-3" style="min-width: 195px;">
            <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: #f1f5f9; color: #475569;">
                <i class="bi bi-star-fill fs-5 text-warning"></i>
            </div>
            <div>
                <div class="fw-bold fs-5 lh-1 text-dark">{{ $defaultKalender?->tahun_akademik ?? '-' }}</div>
                <small class="text-muted" style="font-size: 12px;">Tampil default</small>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('homepage.kalender-akademik') }}" target="_blank" class="btn btn-outline-primary btn-sm px-3 py-2 fw-semibold rounded-3">
            <i class="bi bi-box-arrow-up-right me-1"></i> Lihat di Website
        </a>
        <a href="{{ route('kalender-akademik.warna') }}" class="btn btn-outline-secondary btn-sm px-3 py-2 fw-semibold rounded-3">
            <i class="bi bi-palette-fill me-1"></i> Keterangan Warna
        </a>
        <a href="{{ route('kalender-akademik.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold rounded-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Tahun Akademik
        </a>
    </div>
</div>

{{-- Info Banner --}}
<div class="alert bg-white border rounded-4 shadow-sm d-flex align-items-center gap-2 mb-4 py-2 px-3 small text-muted">
    <i class="bi bi-lightbulb-fill text-warning fs-5"></i>
    <span>Hanya kalender berstatus <strong>Aktif</strong> yang tampil di website. Halaman Kalender Akademik otomatis membuka tahun akademik yang ditetapkan sebagai default; tahun aktif lainnya tampil sebagai <strong>Arsip</strong>.</span>
</div>

{{-- Grid Kartu Tahun Akademik --}}
<div class="row g-4">
    @forelse($kalenders as $kal)
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden" style="border-top: 4px solid var(--uis-purple, #823ca2) !important;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-uppercase fw-bold text-muted" style="font-size: 11px; letter-spacing: 0.6px;">TAHUN AKADEMIK</div>
                            <h3 class="fw-bold mb-0" style="color: var(--uis-purple, #823ca2);">{{ $kal->tahun_akademik }}</h3>
                            <small class="text-muted">
                                {{ $kal->gasal_mulai?->translatedFormat('F Y') }} – {{ $kal->genap_selesai?->translatedFormat('F Y') }}
                            </small>
                        </div>
                        <form action="{{ route('kalender-akademik.toggle', $kal->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="badge rounded-pill border-0 px-3 py-2 {{ $kal->is_active ? 'bg-success' : 'bg-secondary' }}" style="cursor: pointer;">
                                <i class="bi {{ $kal->is_active ? 'bi-toggle-on' : 'bi-toggle-off' }} me-1"></i>
                                {{ $kal->is_active ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </form>
                    </div>

                    <div class="d-flex flex-wrap gap-2 my-2">
                        @if($kal->is_default)
                            <span class="badge rounded-pill bg-warning text-dark px-2 py-1" style="font-size: 11px;">
                                <i class="bi bi-star-fill me-1"></i> Tampil default
                            </span>
                        @else
                            <form action="{{ route('kalender-akademik.set-default', $kal->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="badge rounded-pill bg-light text-dark border px-2 py-1" style="font-size: 11px; cursor: pointer;">
                                    <i class="bi bi-star me-1"></i> Jadikan Default
                                </button>
                            </form>
                        @endif
                        @if($kal->is_active)
                            <span class="badge rounded-pill px-2 py-1" style="background: #dcfce7; color: #166534; font-size: 11px;">
                                ● Sedang berjalan
                            </span>
                        @endif
                    </div>

                    <ul class="list-unstyled small text-muted my-3 d-flex flex-column gap-2">
                        <li>
                            <i class="bi bi-1-circle me-2 text-primary"></i>
                            <strong class="text-dark">Gasal</strong> &middot; {{ $kal->gasal_mulai?->translatedFormat('j F Y') }} – {{ $kal->gasal_selesai?->translatedFormat('j F Y') }}
                        </li>
                        <li>
                            <i class="bi bi-2-circle me-2 text-primary"></i>
                            <strong class="text-dark">Genap</strong> &middot; {{ $kal->genap_mulai?->translatedFormat('j F Y') }} – {{ $kal->genap_selesai?->translatedFormat('j F Y') }}
                        </li>
                        <li>
                            <i class="bi bi-list-task me-2"></i>
                            {{ $kal->kegiatans_count }} kegiatan
                        </li>
                        <li>
                            <i class="bi bi-file-earmark-pdf me-2 {{ $kal->pdf_url ? 'text-danger' : '' }}"></i>
                            {{ $kal->pdf_url ? 'Dokumen PDF tersedia' : 'PDF belum ada' }}
                        </li>
                        <li>
                            <i class="bi bi-clock-history me-2"></i>
                            Diperbarui {{ $kal->updated_at?->diffForHumans() }}
                        </li>
                    </ul>

                    <div class="d-flex gap-2 mt-auto pt-2">
                        <a href="{{ route('kalender-akademik.kegiatan', $kal->id) }}" class="btn btn-primary btn-sm flex-grow-1 fw-semibold py-2">
                            <i class="bi bi-pencil-square me-1"></i> Kelola Kegiatan
                        </a>
                        <a href="{{ route('kalender-akademik.edit', $kal->id) }}" class="btn btn-outline-secondary btn-sm py-2 px-2" title="Pengaturan Tahun Akademik">
                            <i class="bi bi-gear"></i>
                        </a>
                        <a href="{{ route('homepage.kalender-akademik', ['tahun' => $kal->tahun_akademik]) }}" target="_blank" class="btn btn-outline-secondary btn-sm py-2 px-2" title="Lihat di Website">
                            <i class="bi bi-eye"></i>
                        </a>
                        <form action="{{ route('kalender-akademik.destroy', $kal->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus Kalender Akademik {{ $kal->tahun_akademik }} beserta seluruh kegiatannya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm py-2 px-2" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                <i class="bi bi-calendar-x fs-1 text-muted mb-2 d-block"></i>
                <h5 class="fw-bold">Belum Ada Kalender Akademik</h5>
                <p class="text-muted small">Klik tombol <strong>Tambah Tahun Akademik</strong> untuk mulai membuat kalender.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection
