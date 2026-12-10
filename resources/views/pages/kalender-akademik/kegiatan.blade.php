@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle d-flex flex-wrap align-items-center justify-content-between gap-2">
    <div>
        <h1>Kelola Kegiatan — Tahun Akademik {{ $kalender->tahun_akademik }}</h1>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('akademik.kalender') }}">Kalender Akademik</a></li>
                <li class="breadcrumb-item active">{{ $kalender->tahun_akademik }}</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('homepage.kalender-akademik', ['tahun' => $kalender->tahun_akademik]) }}" target="_blank" class="btn btn-outline-primary btn-sm px-3">
            <i class="bi bi-box-arrow-up-right me-1"></i> Lihat di Website
        </a>
        <a href="{{ route('kalender-akademik.edit', $kalender->id) }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-gear me-1"></i> Pengaturan Tahun
        </a>
        <a href="{{ route('kalender-akademik.warna') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-palette me-1"></i> Keterangan Warna
        </a>
        <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTambahKegiatan">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kegiatan
        </button>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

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

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-calendar-event me-2"></i>Daftar Kegiatan ({{ $kegiatans->count() }} kegiatan)</h6>
            <small class="text-muted">
                Gasal: {{ $kalender->gasal_mulai?->translatedFormat('j M Y') }} – {{ $kalender->gasal_selesai?->translatedFormat('j M Y') }} &bull;
                Genap: {{ $kalender->genap_mulai?->translatedFormat('j M Y') }} – {{ $kalender->genap_selesai?->translatedFormat('j M Y') }}
            </small>
        </div>
        <div class="d-flex gap-2">
            <select id="filterSemKegiatan" class="form-select form-select-sm" style="width: 150px;">
                <option value="all">Semua Semester</option>
                <option value="gasal">Semester Gasal</option>
                <option value="genap">Semester Genap</option>
            </select>
            <select id="filterKatKegiatan" class="form-select form-select-sm" style="width: 170px;">
                <option value="all">Semua Kategori</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="card-body pt-3">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th style="width: 145px;">Kategori Warna</th>
                        <th style="width: 100px;">Semester</th>
                        <th>Nama Kegiatan</th>
                        <th style="width: 210px;">Tanggal</th>
                        <th class="text-center" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kegiatans as $idx => $keg)
                        <tr class="kegiatan-row" data-sem="{{ $keg->semester }}" data-kat="{{ $keg->kalender_kategori_id }}">
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td>
                                @if($keg->kategori)
                                    <span class="badge px-2 py-1" style="background: {{ $keg->kategori->warna }}; color: {{ $keg->kategori->text_color }};">
                                        {{ $keg->kategori->nama }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">-</span>
                                @endif
                            </td>
                            <td class="text-capitalize">{{ $keg->semester }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $keg->judul }}</div>
                                @if($keg->keterangan)
                                    <small class="text-muted">{{ $keg->keterangan }}</small>
                                @endif
                            </td>
                            <td class="small">
                                {{ $keg->tanggal_mulai?->translatedFormat('j M Y') }}
                                @if($keg->tanggal_selesai && ! $keg->tanggal_selesai->equalTo($keg->tanggal_mulai))
                                    – {{ $keg->tanggal_selesai->translatedFormat('j M Y') }}
                                @endif
                            </td>
                            <td class="text-center">
                                <button type="button"
                                        class="btn btn-sm btn-warning py-1 px-2 btn-edit-keg"
                                        data-id="{{ $keg->id }}"
                                        data-kat="{{ $keg->kalender_kategori_id }}"
                                        data-sem="{{ $keg->semester }}"
                                        data-judul="{{ $keg->judul }}"
                                        data-mulai="{{ $keg->tanggal_mulai?->format('Y-m-d') }}"
                                        data-selesai="{{ $keg->tanggal_selesai?->format('Y-m-d') }}"
                                        data-ket="{{ $keg->keterangan }}"
                                        title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ route('kalender-akademik.destroy-kegiatan', $keg->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger py-1 px-2" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada kegiatan. Klik <strong>Tambah Kegiatan</strong> untuk mengisi kalender.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Tambah Kegiatan --}}
<div class="modal fade" id="modalTambahKegiatan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="{{ route('kalender-akademik.store-kegiatan', $kalender->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Kegiatan Kalender</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Kategori Warna <span class="text-danger">*</span></label>
                            <select name="kalender_kategori_id" class="form-select" required>
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Semester <span class="text-danger">*</span></label>
                            <select name="semester" class="form-select" required>
                                <option value="gasal">Semester Gasal</option>
                                <option value="genap">Semester Genap</option>
                                <option value="semua">Semua Semester</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kegiatan <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Ujian Tengah Semester (UTS) Gasal" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_mulai" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Tanggal Selesai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_selesai" class="form-control" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label fw-semibold">Keterangan Tambahan (opsional)</label>
                        <textarea name="keterangan" rows="2" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit Kegiatan --}}
<div class="modal fade" id="modalEditKegiatan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form id="formEditKegiatan" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Kegiatan Kalender</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Kategori Warna <span class="text-danger">*</span></label>
                            <select name="kalender_kategori_id" id="editKegKat" class="form-select" required>
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Semester <span class="text-danger">*</span></label>
                            <select name="semester" id="editKegSem" class="form-select" required>
                                <option value="gasal">Semester Gasal</option>
                                <option value="genap">Semester Genap</option>
                                <option value="semua">Semua Semester</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kegiatan <span class="text-danger">*</span></label>
                        <input type="text" name="judul" id="editKegJudul" class="form-control" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_mulai" id="editKegMulai" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Tanggal Selesai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_selesai" id="editKegSelesai" class="form-control" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label fw-semibold">Keterangan Tambahan (opsional)</label>
                        <textarea name="keterangan" id="editKegKet" rows="2" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fSem = document.getElementById('filterSemKegiatan');
    const fKat = document.getElementById('filterKatKegiatan');
    function applyFilter() {
        const s = fSem?.value || 'all';
        const k = fKat?.value || 'all';
        document.querySelectorAll('.kegiatan-row').forEach(function (r) {
            const okS = s === 'all' || r.dataset.sem === s || r.dataset.sem === 'semua';
            const okK = k === 'all' || r.dataset.kat === k;
            r.classList.toggle('d-none', !(okS && okK));
        });
    }
    fSem?.addEventListener('change', applyFilter);
    fKat?.addEventListener('change', applyFilter);

    document.querySelectorAll('.btn-edit-keg').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('formEditKegiatan').action = "{{ url('admin-kalender-akademik/kegiatan') }}/" + btn.dataset.id;
            document.getElementById('editKegKat').value = btn.dataset.kat || '';
            document.getElementById('editKegSem').value = btn.dataset.sem || 'gasal';
            document.getElementById('editKegJudul').value = btn.dataset.judul || '';
            document.getElementById('editKegMulai').value = btn.dataset.mulai || '';
            document.getElementById('editKegSelesai').value = btn.dataset.selesai || '';
            document.getElementById('editKegKet').value = btn.dataset.ket || '';
            new window.bootstrap.Modal(document.getElementById('modalEditKegiatan')).show();
        });
    });
});
</script>
@endpush
