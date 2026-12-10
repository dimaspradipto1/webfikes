@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Keterangan Warna Kalender</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('akademik.kalender') }}">Kalender Akademik</a></li>
            <li class="breadcrumb-item active">Keterangan Warna</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <form action="{{ route('kalender-akademik.save-warna') }}" method="POST" id="formKeteranganWarna">
            @csrf
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-palette-fill me-2"></i>Daftar Keterangan</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddKategori">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Keterangan
                    </button>
                </div>
                <div class="card-body pt-3">
                    <p class="small text-muted mb-3">
                        Atur urutan dengan tombol <strong>↑ ↓</strong>. Keterangan <strong>paling atas</strong> diprioritaskan warnanya bila satu tanggal memiliki beberapa kegiatan (mis. Libur Nasional menimpa Perkuliahan).
                    </p>

                    <div id="kategoriList" class="d-flex flex-column gap-2">
                        @foreach($kategoris as $idx => $kat)
                            <div class="d-flex align-items-center gap-2 p-2 border rounded-3 bg-white kategori-row">
                                <input type="hidden" name="kategoris[{{ $idx }}][id]" value="{{ $kat->id }}">
                                <div class="d-flex flex-column gap-1">
                                    <button type="button" class="btn btn-sm btn-light py-0 px-1 btn-move-up" title="Naik"><i class="bi bi-arrow-up small"></i></button>
                                    <button type="button" class="btn btn-sm btn-light py-0 px-1 btn-move-down" title="Turun"><i class="bi bi-arrow-down small"></i></button>
                                </div>
                                <input type="color" name="kategoris[{{ $idx }}][warna]" value="{{ $kat->warna }}" class="form-control form-control-color kat-color" style="width: 48px; height: 38px; cursor: pointer;">
                                <input type="text" name="kategoris[{{ $idx }}][nama]" value="{{ $kat->nama }}" class="form-control kat-name" required>
                                <span class="badge bg-light text-success border text-nowrap px-2 py-2" style="min-width: 85px;">
                                    {{ $kat->kegiatans_count }} kegiatan
                                </span>
                                @if($kat->is_locked)
                                    <span class="btn btn-sm btn-light text-muted disabled" title="Kategori bawaan"><i class="bi bi-lock"></i></span>
                                @else
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-kat" title="Hapus"><i class="bi bi-trash"></i></button>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('akademik.kalender') }}" class="btn btn-secondary px-3">
                            <i class="bi bi-arrow-left"></i>
                        </a>
                        <button type="submit" class="btn btn-primary flex-grow-1 fw-semibold py-2">
                            <i class="bi bi-save me-1"></i> Simpan Keterangan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-eye me-2 text-primary"></i>Pratinjau</h6>
            </div>
            <div class="card-body pt-3">
                <div id="warnaPreviewWrap" class="d-flex flex-wrap gap-2 mb-3">
                    @foreach($kategoris as $kat)
                        <div class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 border bg-light small fw-semibold">
                            <span class="rounded-2 d-inline-flex align-items-center justify-content-center fw-bold" style="width: 24px; height: 24px; font-size: 11px; background: {{ $kat->warna }}; color: {{ $kat->text_color }};">17</span>
                            <span>{{ $kat->nama }}</span>
                        </div>
                    @endforeach
                </div>
                <p class="small text-muted mb-0">
                    <i class="bi bi-lightbulb text-warning me-1"></i>
                    Contoh keterangan tambahan: <em>Dies Natalis, Minggu Pengganti, Yudisium, Registrasi Biaya Pendidikan</em>. Warna teks pada tanggal otomatis menyesuaikan (hitam/putih) agar tetap terbaca.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const list = document.getElementById('kategoriList');
    const preview = document.getElementById('warnaPreviewWrap');

    function contrastColor(hex) {
        hex = (hex || '#823ca2').replace('#', '');
        const r = parseInt(hex.substr(0, 2), 16) || 0;
        const g = parseInt(hex.substr(2, 2), 16) || 0;
        const b = parseInt(hex.substr(4, 2), 16) || 0;
        return ((r * 299 + g * 587 + b * 114) / 1000) >= 155 ? '#1e293b' : '#ffffff';
    }

    function reindexAndPreview() {
        const rows = list.querySelectorAll('.kategori-row');
        preview.innerHTML = '';
        rows.forEach(function (row, idx) {
            row.querySelectorAll('input').forEach(function (inp) {
                inp.name = inp.name.replace(/kategoris\[\d+\]/, 'kategoris[' + idx + ']');
            });
            const color = row.querySelector('.kat-color')?.value || '#823ca2';
            const name = row.querySelector('.kat-name')?.value || 'Kategori';
            const pill = document.createElement('div');
            pill.className = 'd-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 border bg-light small fw-semibold';
            pill.innerHTML = `<span class="rounded-2 d-inline-flex align-items-center justify-content-center fw-bold" style="width:24px;height:24px;font-size:11px;background:${color};color:${contrastColor(color)};">17</span><span>${name}</span>`;
            preview.appendChild(pill);
        });
    }

    document.getElementById('btnAddKategori')?.addEventListener('click', function () {
        const idx = list.querySelectorAll('.kategori-row').length;
        const div = document.createElement('div');
        div.className = 'd-flex align-items-center gap-2 p-2 border rounded-3 bg-white kategori-row';
        div.innerHTML = `
            <input type="hidden" name="kategoris[${idx}][id]" value="">
            <div class="d-flex flex-column gap-1">
                <button type="button" class="btn btn-sm btn-light py-0 px-1 btn-move-up"><i class="bi bi-arrow-up small"></i></button>
                <button type="button" class="btn btn-sm btn-light py-0 px-1 btn-move-down"><i class="bi bi-arrow-down small"></i></button>
            </div>
            <input type="color" name="kategoris[${idx}][warna]" value="#823ca2" class="form-control form-control-color kat-color" style="width:48px;height:38px;cursor:pointer;">
            <input type="text" name="kategoris[${idx}][nama]" value="" class="form-control kat-name" placeholder="Nama keterangan baru..." required>
            <span class="badge bg-light text-muted border text-nowrap px-2 py-2" style="min-width:85px;">0 kegiatan</span>
            <button type="button" class="btn btn-sm btn-outline-danger btn-remove-kat"><i class="bi bi-trash"></i></button>`;
        list.appendChild(div);
        reindexAndPreview();
    });

    list.addEventListener('click', function (e) {
        const row = e.target.closest('.kategori-row');
        if (!row) return;
        if (e.target.closest('.btn-move-up') && row.previousElementSibling) {
            list.insertBefore(row, row.previousElementSibling);
            reindexAndPreview();
        } else if (e.target.closest('.btn-move-down') && row.nextElementSibling) {
            list.insertBefore(row.nextElementSibling, row);
            reindexAndPreview();
        } else if (e.target.closest('.btn-remove-kat')) {
            row.remove();
            reindexAndPreview();
        }
    });

    list.addEventListener('input', reindexAndPreview);
});
</script>
@endpush
