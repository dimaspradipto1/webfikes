@extends('layouts.dashboard.template')

@section('content')
@php
    $activeTab = request('tab', 'pengumuman');
@endphp

<div class="pagetitle d-flex flex-wrap align-items-center justify-content-between gap-2">
    <div>
        <h1>Pengumuman & Agenda</h1>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item">Informasi</li>
                <li class="breadcrumb-item active">Pengumuman & Agenda</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('homepage') }}#berita" target="_blank" class="btn btn-outline-primary btn-sm px-3">
            <i class="bi bi-box-arrow-up-right me-1"></i> Lihat di Beranda
        </a>
        <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTambahPA" id="btnOpenAddPA">
            <i class="bi bi-plus-circle me-1"></i> Tambah Pengumuman / Agenda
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

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white border-bottom pt-3 pb-0">
        <ul class="nav nav-tabs card-header-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold {{ $activeTab !== 'agenda' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-pengumuman" type="button" role="tab">
                    <i class="bi bi-megaphone-fill me-1 text-primary"></i> Pengumuman ({{ $pengumumans->count() }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold {{ $activeTab === 'agenda' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-agenda" type="button" role="tab">
                    <i class="bi bi-calendar4-week me-1 text-warning"></i> Agenda ({{ $agendas->count() }})
                </button>
            </li>
        </ul>
    </div>

    <div class="card-body pt-4">
        <div class="tab-content">
            {{-- TAB 1: PENGUMUMAN --}}
            <div class="tab-pane fade {{ $activeTab !== 'agenda' ? 'show active' : '' }}" id="tab-pengumuman" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 60px;">Urutan</th>
                                <th>Judul Pengumuman</th>
                                <th style="width: 180px;">Tanggal</th>
                                <th style="width: 180px;">Link Tujuan</th>
                                <th class="text-center" style="width: 110px;">Status</th>
                                <th class="text-center" style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pengumumans as $item)
                                <tr>
                                    <td class="text-center fw-bold">{{ $item->urutan }}</td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $item->judul }}</div>
                                        @if($item->deskripsi)
                                            <small class="text-muted">{{ Str::limit($item->deskripsi, 80) }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $item->tanggal_label ?: '-' }}</td>
                                    <td class="small text-truncate" style="max-width: 180px;">
                                        @if($item->link_url)
                                            <a href="{{ $item->link_url }}" target="_blank" class="text-decoration-none">{{ $item->link_url }}</a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('pengumuman-agenda.toggle', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="badge border-0 {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}" style="cursor: pointer;">
                                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-warning py-1 px-2 btn-edit-pa"
                                                data-id="{{ $item->id }}"
                                                data-tipe="{{ $item->tipe }}"
                                                data-judul="{{ $item->judul }}"
                                                data-tanggal="{{ $item->tanggal_label }}"
                                                data-deskripsi="{{ $item->deskripsi }}"
                                                data-link="{{ $item->link_url }}"
                                                data-urutan="{{ $item->urutan }}"
                                                data-active="{{ $item->is_active ? '1' : '0' }}"
                                                title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <form action="{{ route('pengumuman-agenda.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">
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
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada data pengumuman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- TAB 2: AGENDA --}}
            <div class="tab-pane fade {{ $activeTab === 'agenda' ? 'show active' : '' }}" id="tab-agenda" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 60px;">Urutan</th>
                                <th style="width: 220px;">Waktu / Tanggal Agenda</th>
                                <th>Nama Kegiatan / Agenda</th>
                                <th style="width: 180px;">Link Tujuan</th>
                                <th class="text-center" style="width: 110px;">Status</th>
                                <th class="text-center" style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($agendas as $item)
                                <tr>
                                    <td class="text-center fw-bold">{{ $item->urutan }}</td>
                                    <td class="fw-semibold text-primary">{{ $item->tanggal_label ?: '-' }}</td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $item->judul }}</div>
                                        @if($item->deskripsi)
                                            <small class="text-muted">{{ Str::limit($item->deskripsi, 80) }}</small>
                                        @endif
                                    </td>
                                    <td class="small text-truncate" style="max-width: 180px;">
                                        @if($item->link_url)
                                            <a href="{{ $item->link_url }}" target="_blank" class="text-decoration-none">{{ $item->link_url }}</a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('pengumuman-agenda.toggle', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="badge border-0 {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}" style="cursor: pointer;">
                                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-warning py-1 px-2 btn-edit-pa"
                                                data-id="{{ $item->id }}"
                                                data-tipe="{{ $item->tipe }}"
                                                data-judul="{{ $item->judul }}"
                                                data-tanggal="{{ $item->tanggal_label }}"
                                                data-deskripsi="{{ $item->deskripsi }}"
                                                data-link="{{ $item->link_url }}"
                                                data-urutan="{{ $item->urutan }}"
                                                data-active="{{ $item->is_active ? '1' : '0' }}"
                                                title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <form action="{{ route('pengumuman-agenda.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus agenda ini?')">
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
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada data agenda.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modalTambahPA" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="{{ route('pengumuman-agenda.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Pengumuman / Agenda</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jenis Item <span class="text-danger">*</span></label>
                        <select name="tipe" id="addPaTipe" class="form-select" required>
                            <option value="pengumuman">Pengumuman</option>
                            <option value="agenda">Agenda</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Pendaftaran Semester Antara" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-8">
                            <label class="form-label fw-semibold">Tanggal / Periode</label>
                            <input type="text" name="tanggal_label" class="form-control" placeholder="Contoh: 20 - 31 Juli 2026">
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Urutan</label>
                            <input type="number" name="urutan" class="form-control" value="1" min="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Link Tujuan (opsional)</label>
                        <input type="text" name="link_url" class="form-control" placeholder="https://... atau /berita">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan / Deskripsi Singkat (opsional)</label>
                        <textarea name="deskripsi" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="addPaActive" value="1" checked>
                        <label class="form-check-label fw-semibold" for="addPaActive">Tampilkan di Beranda Website</label>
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

{{-- Modal Edit --}}
<div class="modal fade" id="modalEditPA" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form id="formEditPA" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Pengumuman / Agenda</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jenis Item <span class="text-danger">*</span></label>
                        <select name="tipe" id="editPaTipe" class="form-select" required>
                            <option value="pengumuman">Pengumuman</option>
                            <option value="agenda">Agenda</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul <span class="text-danger">*</span></label>
                        <input type="text" name="judul" id="editPaJudul" class="form-control" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-8">
                            <label class="form-label fw-semibold">Tanggal / Periode</label>
                            <input type="text" name="tanggal_label" id="editPaTanggal" class="form-control">
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Urutan</label>
                            <input type="number" name="urutan" id="editPaUrutan" class="form-control" min="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Link Tujuan (opsional)</label>
                        <input type="text" name="link_url" id="editPaLink" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan / Deskripsi Singkat (opsional)</label>
                        <textarea name="deskripsi" id="editPaDeskripsi" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="editPaActive" value="1">
                        <label class="form-check-label fw-semibold" for="editPaActive">Tampilkan di Beranda Website</label>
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
    document.getElementById('btnOpenAddPA')?.addEventListener('click', function () {
        const agendaTabActive = document.querySelector('#tab-agenda.active');
        const tipeSel = document.getElementById('addPaTipe');
        if (tipeSel) tipeSel.value = agendaTabActive ? 'agenda' : 'pengumuman';
    });

    document.querySelectorAll('.btn-edit-pa').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = btn.getAttribute('data-id');
            document.getElementById('formEditPA').action = "{{ url('admin-pengumuman-agenda') }}/" + id;
            document.getElementById('editPaTipe').value = btn.getAttribute('data-tipe') || 'pengumuman';
            document.getElementById('editPaJudul').value = btn.getAttribute('data-judul') || '';
            document.getElementById('editPaTanggal').value = btn.getAttribute('data-tanggal') || '';
            document.getElementById('editPaDeskripsi').value = btn.getAttribute('data-deskripsi') || '';
            document.getElementById('editPaLink').value = btn.getAttribute('data-link') || '';
            document.getElementById('editPaUrutan').value = btn.getAttribute('data-urutan') || '0';
            document.getElementById('editPaActive').checked = btn.getAttribute('data-active') === '1';

            const modalEl = document.getElementById('modalEditPA');
            if (modalEl && window.bootstrap) {
                new window.bootstrap.Modal(modalEl).show();
            }
        });
    });
});
</script>
@endpush
