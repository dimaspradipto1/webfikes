@extends('layouts.frontend.template')

@section('title', ($pageTitle ?? 'Kalender Akademik') . ' — Fakultas Ilmu Kesehatan')
@section('meta_description', 'Kalender Akademik resmi Fakultas Ilmu Kesehatan: jadwal perkuliahan, KRS, UTS, UAS, libur nasional, dan agenda akademik.')

@section('content')
@php
  $today = \Carbon\Carbon::today();

  // Build months from gasal_mulai to genap_selesai
  $monthsData = [];
  if ($currentKalender && $currentKalender->gasal_mulai && $currentKalender->genap_selesai) {
      $cursor = $currentKalender->gasal_mulai->copy()->startOfMonth();
      $endMonth = $currentKalender->genap_selesai->copy()->startOfMonth();
      while ($cursor->lte($endMonth)) {
          $mStart = $cursor->copy()->startOfMonth();
          $mEnd = $cursor->copy()->endOfMonth();
          $inGasal = $mEnd->gte($currentKalender->gasal_mulai) && $mStart->lte($currentKalender->gasal_selesai);
          $inGenap = $mEnd->gte($currentKalender->genap_mulai) && $mStart->lte($currentKalender->genap_selesai);
          $monthsData[] = [
              'year' => $cursor->year,
              'month' => $cursor->month,
              'label' => strtoupper($cursor->translatedFormat('F')),
              'in_gasal' => $inGasal,
              'in_genap' => $inGenap,
              'days_in_month' => $cursor->daysInMonth,
              'first_dow' => $cursor->dayOfWeek, // 0=Sun..6=Sat
          ];
          $cursor->addMonth();
      }
  }

  // Map date (Y-m-d) => list of events ordered by category priority (urutan asc)
  $katOrder = $kategoris->pluck('urutan', 'id');
  $sortedKegiatans = $kegiatans->sortBy(function ($k) use ($katOrder) {
      return [($katOrder[$k->kalender_kategori_id] ?? 999), $k->tanggal_mulai?->timestamp ?? 0];
  });

  $dateEvents = [];
  foreach ($sortedKegiatans as $ev) {
      if (! $ev->tanggal_mulai || ! $ev->tanggal_selesai) continue;
      $d = $ev->tanggal_mulai->copy();
      $limit = 0;
      while ($d->lte($ev->tanggal_selesai) && $limit < 400) {
          $key = $d->format('Y-m-d');
          $dateEvents[$key][] = $ev;
          $d->addDay();
          $limit++;
      }
  }

  // Highlights: ongoing & upcoming
  $ongoingEvent = $kegiatans->first(fn ($e) => $e->tanggal_mulai && $e->tanggal_selesai && $today->between($e->tanggal_mulai, $e->tanggal_selesai));
  $nextEvent = $kegiatans->first(fn ($e) => $e->tanggal_mulai && $e->tanggal_mulai->gt($today)) ?? $kegiatans->first();

  // Group events by category for bottom KETERANGAN
  $eventsByKategori = $kategoris->map(function ($kat) use ($kegiatans) {
      return [
          'kategori' => $kat,
          'items' => $kegiatans->where('kalender_kategori_id', $kat->id)->values(),
      ];
  })->filter(fn ($g) => $g['items']->count() > 0)->values();
@endphp

<style>
  .kal-shell-card {
    background: #ffffff;
    border-radius: 18px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
    overflow: hidden;
  }
  .kal-banner-bar {
    background: linear-gradient(135deg, var(--uis-purple, #823ca2), var(--uis-purple-dark, #652c80));
    color: #ffffff;
    padding: 20px 26px;
  }
  .kal-pill-group {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 4px;
    background: #ffffff;
    padding: 4px;
    border-radius: 999px;
    border: 1.5px solid rgba(130, 60, 162, 0.22);
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
  }
  .kal-sem-group {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 4px;
    background: #ffffff;
    padding: 4px 6px;
    border-radius: 999px;
    border: 1.5px solid rgba(255, 156, 0, 0.55);
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
  }
  .kal-sem-label {
    font-size: 13px;
    font-weight: 800;
    color: var(--uis-purple, #823ca2);
    padding: 0 8px 0 12px;
  }
  .kal-pill-btn {
    border: none;
    background: transparent;
    color: #334155;
    font-weight: 700;
    font-size: 13px;
    padding: 8px 16px;
    border-radius: 999px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
  .kal-pill-btn:hover {
    color: var(--uis-purple, #823ca2);
    background: rgba(130, 60, 162, 0.06);
  }
  .kal-pill-btn.active {
    background: var(--uis-yellow, #ff9c00);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(255, 156, 0, 0.32);
  }
  .kal-pill-btn.active-primary {
    background: var(--uis-purple, #823ca2);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(130, 60, 162, 0.28);
  }
  .kal-legend-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 999px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    font-size: 12px;
    font-weight: 600;
    color: #334155;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .kal-legend-chip.active {
    border-color: var(--uis-purple, #823ca2);
    background: #faf5fc;
    color: var(--uis-purple, #823ca2);
  }
  .kal-legend-dot {
    width: 11px;
    height: 11px;
    border-radius: 3px;
    display: inline-block;
    flex-shrink: 0;
  }
  .kal-month-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 14px;
    height: 100%;
    display: flex;
    flex-direction: column;
  }
  .kal-month-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 4px;
    text-align: center;
  }
  .kal-dow {
    font-size: 10.5px;
    font-weight: 700;
    color: #64748b;
    padding-bottom: 4px;
  }
  .kal-dow.sun { color: #e11d48; }
  .kal-day-cell {
    height: 30px;
    border-radius: 7px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    color: #334155;
    background: #f8fafc;
    position: relative;
    transition: transform 0.15s ease, opacity 0.2s ease;
  }
  .kal-day-cell.is-sun { color: #e11d48; background: #fff1f2; }
  .kal-day-cell.is-empty { background: transparent; }
  .kal-day-cell.has-event { cursor: pointer; }
  .kal-day-cell.has-event:hover { transform: scale(1.1); z-index: 3; box-shadow: 0 4px 10px rgba(0,0,0,0.18); }
  .kal-day-cell.is-today { outline: 2px solid var(--uis-purple, #823ca2); outline-offset: 1px; }
  .kal-day-cell.is-dimmed { opacity: 0.22; }
  .kal-month-notes {
    margin-top: 12px;
    padding-top: 10px;
    border-top: 1px dashed #e2e8f0;
    font-size: 11.5px;
    line-height: 1.5;
    display: flex;
    flex-direction: column;
    gap: 4px;
  }
  .kal-ket-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-left: 4px solid var(--uis-purple, #823ca2);
    border-radius: 12px;
    padding: 14px 16px;
  }
  @media print {
    .navbar-main, .footer-main, .back-to-top, .kal-no-print { display: none !important; }
    .kal-shell-card { box-shadow: none !important; border: none !important; }
  }
</style>

<!-- HERO HEADER -->
<div class="akademik-hero text-white">
  <div class="container">
    <div data-aos="fade-up">
      <div class="badge px-3 py-2 rounded-pill mb-2" style="background: rgba(255, 156, 0, 0.22); color: #ffd180; border: 1px solid rgba(255, 156, 0, 0.45);">
        <i class="bi bi-calendar3 me-1"></i> Layanan Akademik Fakultas Ilmu Kesehatan
      </div>
      <h1 class="fw-bold mb-2 text-white" style="font-size: 34px;">
        Kalender Akademik {{ $currentKalender?->tahun_akademik ?? '2026/2027' }}
      </h1>
      <p class="text-white-50 mb-0" style="max-width: 640px; font-size: 14.5px;">
        Jadwal resmi perkuliahan, registrasi & KRS, UTS/UAS, libur nasional, dan agenda kegiatan akademik Fakultas Ilmu Kesehatan.
      </p>
      <div class="breadcrumb-custom mt-3">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill me-1"></i>Beranda</a>
        <span>/</span>
        <span>Akademik</span>
        <span>/</span>
        <span class="active">Kalender Akademik</span>
      </div>
    </div>
  </div>
</div>

<section class="section-bg-sand py-5">
  <div class="container">

    <!-- TOP FILTER BAR -->
    @php
      $gasalRange = ($currentKalender?->gasal_mulai && $currentKalender?->gasal_selesai)
          ? $currentKalender->gasal_mulai->translatedFormat('M') . ' - ' . $currentKalender->gasal_selesai->translatedFormat('M')
          : 'Agt - Feb';
      $genapRange = ($currentKalender?->genap_mulai && $currentKalender?->genap_selesai)
          ? $currentKalender->genap_mulai->translatedFormat('M') . ' - ' . $currentKalender->genap_selesai->translatedFormat('M')
          : 'Feb - Sept';
    @endphp
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 kal-no-print">
      {{-- Left: Tahun Akademik / Program Pill Group --}}
      <div class="kal-pill-group">
        @foreach($kalenders as $kal)
          <a href="{{ route('homepage.kalender-akademik', ['tahun' => $kal->tahun_akademik]) }}"
             class="kal-pill-btn {{ $currentKalender && $currentKalender->id === $kal->id ? 'active-primary' : '' }}">
            <i class="bi bi-mortarboard-fill"></i> {{ $kal->tahun_akademik }}
          </a>
        @endforeach
      </div>

      {{-- Right: Unified Semester Segmented Pill Group --}}
      <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="kal-sem-group">
          <span class="kal-sem-label">Semester:</span>
          <button type="button" class="kal-pill-btn kal-sem-btn" data-sem-filter="gasal">Gasal ({{ $gasalRange }})</button>
          <button type="button" class="kal-pill-btn kal-sem-btn" data-sem-filter="genap">Genap ({{ $genapRange }})</button>
          <button type="button" class="kal-pill-btn kal-sem-btn active" data-sem-filter="all">Setahun</button>
        </div>
        @if($currentKalender?->pdf_url)
          <a href="{{ $currentKalender->pdf_url }}" target="_blank" rel="noopener noreferrer" class="kal-pill-group text-decoration-none px-3 py-2 small fw-bold text-danger">
            <i class="bi bi-file-earmark-pdf-fill me-1"></i> PDF
          </a>
        @endif
      </div>
    </div>

    <!-- MAIN CALENDAR CARD -->
    <div class="kal-shell-card mb-5">
      <!-- Branded Header Bar -->
      <div class="kal-banner-bar d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
          <img src="{{ asset('assets/img/logouis.png') }}" alt="Logo FIKES" style="height: 46px; width: auto; background: #fff; border-radius: 50%; padding: 3px;">
          <div>
            <div class="fw-bold" style="font-size: 16px; letter-spacing: 0.4px;">FAKULTAS ILMU KESEHATAN</div>
            <small class="text-white-50">Universitas Ibnu Sina (UIS) Batam</small>
          </div>
        </div>
        <div class="text-md-end">
          <div class="fw-bold" style="font-size: 20px; color: var(--uis-yellow, #ff9c00); letter-spacing: 0.6px;">KALENDER AKADEMIK</div>
          <span class="badge rounded-pill px-3 py-1" style="background: rgba(255,255,255,0.18); font-size: 12px;">
            TAHUN AKADEMIK {{ $currentKalender?->tahun_akademik ?? '2026/2027' }}
          </span>
        </div>
      </div>

      <div class="p-4">
        <!-- 3 Quick Info Cards -->
        <div class="row g-3 mb-4">
          <div class="col-md-4">
            <div class="p-3 rounded-3 border bg-light h-100 d-flex align-items-start gap-3">
              <div class="rounded-3 p-2 text-white" style="background: var(--uis-purple, #823ca2);"><i class="bi bi-broadcast"></i></div>
              <div>
                <div class="small text-muted fw-semibold">Sedang Berlangsung</div>
                <div class="fw-bold text-dark small">{{ $ongoingEvent?->judul ?? 'Aktivitas Akademik Berjalan' }}</div>
                @if($ongoingEvent)
                  <small class="text-muted" style="font-size: 11px;">{{ $ongoingEvent->tanggal_mulai?->translatedFormat('j M Y') }} – {{ $ongoingEvent->tanggal_selesai?->translatedFormat('j M Y') }}</small>
                @endif
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="p-3 rounded-3 border bg-light h-100 d-flex align-items-start gap-3">
              <div class="rounded-3 p-2 text-white" style="background: #0d9488;"><i class="bi bi-calendar-event"></i></div>
              <div>
                <div class="small text-muted fw-semibold">Kegiatan Berikutnya</div>
                <div class="fw-bold text-dark small">{{ $nextEvent?->judul ?? '-' }}</div>
                @if($nextEvent)
                  <small class="text-muted" style="font-size: 11px;">{{ $nextEvent->tanggal_mulai?->translatedFormat('j F Y') }}</small>
                @endif
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="p-3 rounded-3 border bg-light h-100 d-flex align-items-start gap-3">
              <div class="rounded-3 p-2 text-white" style="background: var(--uis-yellow, #ff9c00);"><i class="bi bi-clock-history"></i></div>
              <div>
                <div class="small text-muted fw-semibold">Periode Tahun Akademik</div>
                <div class="fw-bold text-dark small">Gasal & Genap {{ $currentKalender?->tahun_akademik }}</div>
                <small class="text-muted" style="font-size: 11px;">
                  {{ $currentKalender?->gasal_mulai?->translatedFormat('j M Y') }} – {{ $currentKalender?->genap_selesai?->translatedFormat('j M Y') }}
                </small>
              </div>
            </div>
          </div>
        </div>

        <!-- View Mode & Print Bar -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 mb-3 border-bottom kal-no-print">
          <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn btn-primary kal-view-btn active" data-view-target="kalViewGrid">
              <i class="bi bi-calendar3 me-1"></i> Kalender
            </button>
            <button type="button" class="btn btn-outline-secondary kal-view-btn" data-view-target="kalViewList">
              <i class="bi bi-list-ul me-1"></i> Daftar Kegiatan
            </button>
          </div>
          <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">
            <i class="bi bi-printer me-1"></i> Cetak
          </button>
        </div>

        <!-- Color Legend Filter Chips -->
        <div class="d-flex flex-wrap align-items-center gap-2 mb-4 kal-no-print">
          <button type="button" class="kal-legend-chip active" data-kat-filter="all">
            <i class="bi bi-grid-fill"></i> Semua Kategori
          </button>
          @foreach($kategoris as $kat)
            <button type="button" class="kal-legend-chip" data-kat-filter="{{ $kat->id }}">
              <span class="kal-legend-dot" style="background: {{ $kat->warna }};"></span>
              <span>{{ $kat->nama }}</span>
            </button>
          @endforeach
        </div>

        <!-- VIEW 1: MONTHLY CALENDAR GRID (3 COLUMNS) -->
        <div id="kalViewGrid">
          <div class="row g-3">
            @foreach($monthsData as $m)
              @php
                $monthKeyPrefix = sprintf('%04d-%02d-', $m['year'], $m['month']);
                $monthStart = \Carbon\Carbon::create($m['year'], $m['month'], 1);
                $monthEnd = $monthStart->copy()->endOfMonth();
                $monthEvents = $kegiatans->filter(function ($ev) use ($monthStart, $monthEnd) {
                    return $ev->tanggal_mulai && $ev->tanggal_selesai
                        && $ev->tanggal_selesai->gte($monthStart)
                        && $ev->tanggal_mulai->lte($monthEnd);
                })->values();
              @endphp
              <div class="col-md-6 col-lg-4 kal-month-col"
                   data-in-gasal="{{ $m['in_gasal'] ? '1' : '0' }}"
                   data-in-genap="{{ $m['in_genap'] ? '1' : '0' }}">
                <div class="kal-month-card">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold" style="font-size: 13px; color: var(--uis-purple, #823ca2); letter-spacing: 0.4px;">{{ $m['label'] }}</span>
                    <span class="small text-muted fw-semibold">{{ $m['year'] }}</span>
                  </div>

                  <div class="kal-month-grid mb-1">
                    <div class="kal-dow sun">Min</div>
                    <div class="kal-dow">Sen</div>
                    <div class="kal-dow">Sel</div>
                    <div class="kal-dow">Rab</div>
                    <div class="kal-dow">Kam</div>
                    <div class="kal-dow">Jum</div>
                    <div class="kal-dow">Sab</div>

                    @for($blank = 0; $blank < $m['first_dow']; $blank++)
                      <div class="kal-day-cell is-empty"></div>
                    @endfor

                    @for($day = 1; $day <= $m['days_in_month']; $day++)
                      @php
                        $dateStr = $monthKeyPrefix . sprintf('%02d', $day);
                        $dow = ($m['first_dow'] + $day - 1) % 7;
                        $evs = $dateEvents[$dateStr] ?? [];
                        $katIds = collect($evs)->pluck('kalender_kategori_id')->unique()->implode(',');
                        $tooltip = collect($evs)->map(fn($e) => ($e->kategori?->nama ? '['.$e->kategori->nama.'] ' : '') . $e->judul)->implode(' • ');
                        $cellStyle = '';
                        if (count($evs) === 1 && $evs[0]->kategori) {
                            $cellStyle = 'background:' . $evs[0]->kategori->warna . ';color:' . $evs[0]->kategori->text_color . ';';
                        } elseif (count($evs) >= 2 && $evs[0]->kategori && $evs[1]->kategori) {
                            $c1 = $evs[0]->kategori->warna;
                            $c2 = $evs[1]->kategori->warna;
                            $cellStyle = "background: linear-gradient(135deg, {$c1} 50%, {$c2} 50%); color: #ffffff; text-shadow: 0 1px 2px rgba(0,0,0,0.45);";
                        }
                        $isToday = ($dateStr === $today->format('Y-m-d'));
                      @endphp
                      <div class="kal-day-cell {{ $dow === 0 && empty($evs) ? 'is-sun' : '' }} {{ !empty($evs) ? 'has-event' : '' }} {{ $isToday ? 'is-today' : '' }}"
                           style="{{ $cellStyle }}"
                           data-kat-ids="{{ $katIds }}"
                           @if($tooltip) title="{{ $tooltip }}" @endif>
                        {{ $day }}
                      </div>
                    @endfor
                  </div>

                  @if($monthEvents->count() > 0)
                    <div class="kal-month-notes">
                      @foreach($monthEvents as $mev)
                        <div class="d-flex align-items-start gap-2 kal-note-item" data-kat-id="{{ $mev->kalender_kategori_id }}">
                          <span class="kal-legend-dot mt-1" style="background: {{ $mev->kategori?->warna ?? '#823ca2' }};"></span>
                          <span class="text-muted">
                            <strong class="text-dark">
                              {{ $mev->tanggal_mulai->format('j M') }}@if(!$mev->tanggal_selesai->equalTo($mev->tanggal_mulai))–{{ $mev->tanggal_selesai->format('j M') }}@endif:
                            </strong>
                            {{ $mev->judul }}
                          </span>
                        </div>
                      @endforeach
                    </div>
                  @endif
                </div>
              </div>
            @endforeach
          </div>
        </div>

        <!-- VIEW 2: DAFTAR KEGIATAN TABLE -->
        <div id="kalViewList" class="d-none">
          <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0 small">
              <thead style="background: var(--uis-purple-dark, #652c80); color: #fff;">
                <tr>
                  <th class="text-center" style="width: 50px;">No</th>
                  <th style="width: 140px;">Kategori</th>
                  <th style="width: 110px;">Semester</th>
                  <th>Kegiatan Akademik</th>
                  <th style="width: 220px;">Tanggal</th>
                </tr>
              </thead>
              <tbody>
                @foreach($kegiatans as $i => $ev)
                  <tr class="kal-list-row" data-sem="{{ $ev->semester }}" data-kat-id="{{ $ev->kalender_kategori_id }}">
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>
                      @if($ev->kategori)
                        <span class="badge px-2 py-1" style="background: {{ $ev->kategori->warna }}; color: {{ $ev->kategori->text_color }};">
                          {{ $ev->kategori->nama }}
                        </span>
                      @endif
                    </td>
                    <td class="text-capitalize">{{ $ev->semester }}</td>
                    <td class="fw-semibold text-dark">{{ $ev->judul }}</td>
                    <td>
                      {{ $ev->tanggal_mulai?->translatedFormat('j F Y') }}
                      @if($ev->tanggal_selesai && ! $ev->tanggal_selesai->equalTo($ev->tanggal_mulai))
                        – {{ $ev->tanggal_selesai->translatedFormat('j F Y') }}
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- BOTTOM KETERANGAN SECTION (3 COLUMNS) -->
    <div class="kal-shell-card p-4">
      <h4 class="fw-bold mb-4" style="color: var(--uis-purple, #823ca2); font-size: 18px; letter-spacing: 0.5px;">KETERANGAN</h4>
      <div class="row g-4">
        @php
          $col1 = $eventsByKategori->filter(fn($g, $idx) => $idx % 2 === 0);
          $col2 = $eventsByKategori->filter(fn($g, $idx) => $idx % 2 === 1);
        @endphp

        <div class="col-lg-4 d-flex flex-column gap-3">
          @foreach($col1 as $grp)
            <div class="kal-ket-card" style="border-left-color: {{ $grp['kategori']->warna }};">
              <div class="d-flex align-items-center gap-2 mb-2">
                <span class="kal-legend-dot" style="background: {{ $grp['kategori']->warna }}; width: 14px; height: 14px;"></span>
                <strong class="text-dark small">{{ $grp['kategori']->nama }}</strong>
              </div>
              <ul class="mb-0 ps-3 small text-muted d-flex flex-column gap-1" style="font-size: 12.5px;">
                @foreach($grp['items'] as $it)
                  <li>
                    <span class="text-dark fw-semibold">{{ $it->judul }}</span> —
                    {{ $it->tanggal_mulai?->translatedFormat('j F Y') }}@if($it->tanggal_selesai && !$it->tanggal_selesai->equalTo($it->tanggal_mulai)) – {{ $it->tanggal_selesai->translatedFormat('j F Y') }}@endif
                  </li>
                @endforeach
              </ul>
            </div>
          @endforeach
        </div>

        <div class="col-lg-4 d-flex flex-column gap-3">
          @foreach($col2 as $grp)
            <div class="kal-ket-card" style="border-left-color: {{ $grp['kategori']->warna }};">
              <div class="d-flex align-items-center gap-2 mb-2">
                <span class="kal-legend-dot" style="background: {{ $grp['kategori']->warna }}; width: 14px; height: 14px;"></span>
                <strong class="text-dark small">{{ $grp['kategori']->nama }}</strong>
              </div>
              <ul class="mb-0 ps-3 small text-muted d-flex flex-column gap-1" style="font-size: 12.5px;">
                @foreach($grp['items'] as $it)
                  <li>
                    <span class="text-dark fw-semibold">{{ $it->judul }}</span> —
                    {{ $it->tanggal_mulai?->translatedFormat('j F Y') }}@if($it->tanggal_selesai && !$it->tanggal_selesai->equalTo($it->tanggal_mulai)) – {{ $it->tanggal_selesai->translatedFormat('j F Y') }}@endif
                  </li>
                @endforeach
              </ul>
            </div>
          @endforeach
        </div>

        <div class="col-lg-4 d-flex flex-column gap-3">
          @if($currentKalender?->pdf_url || $currentKalender?->link_english)
            <div class="kal-ket-card" style="border-left-color: var(--uis-yellow, #ff9c00);">
              <div class="fw-bold text-dark small mb-2"><i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> Dokumen Kalender Akademik</div>
              <div class="d-flex flex-column gap-2">
                @if($currentKalender->pdf_url)
                  <a href="{{ $currentKalender->pdf_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-danger text-start">
                    <i class="bi bi-download me-1"></i> Kalender Akademik {{ $currentKalender->tahun_akademik }} (PDF)
                  </a>
                @endif
                @if($currentKalender->link_english)
                  <a href="{{ $currentKalender->link_english }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary text-start">
                    <i class="bi bi-globe me-1"></i> Academic Calendar (English Version)
                  </a>
                @endif
              </div>
            </div>
          @endif

          @if(!empty($currentKalender?->jadwal_rutin))
            <div class="kal-ket-card" style="border-left-color: var(--uis-purple, #823ca2);">
              <div class="fw-bold text-dark small mb-2"><i class="bi bi-arrow-repeat me-1 text-primary"></i> Jadwal Rutin Bulanan</div>
              <ul class="mb-0 ps-3 small text-muted d-flex flex-column gap-2" style="font-size: 12.5px;">
                @foreach($currentKalender->jadwal_rutin as $jr)
                  <li>
                    <strong class="text-dark d-block">{{ $jr['judul'] ?? '' }}</strong>
                    <span>{{ $jr['jadwal'] ?? '' }}</span>
                  </li>
                @endforeach
              </ul>
            </div>
          @endif

          @if(!empty($currentKalender?->keterangan))
            <div class="kal-ket-card" style="border-left-color: #64748b;">
              <div class="fw-bold text-dark small mb-2"><i class="bi bi-info-circle me-1"></i> Catatan</div>
              <div class="small text-muted" style="line-height: 1.7;">{!! $currentKalender->keterangan !!}</div>
            </div>
          @endif
        </div>
      </div>
    </div>

  </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
  if (window.__kalAkademikDelegated) return;
  window.__kalAkademikDelegated = true;

  var activeSem = 'all';
  var activeKat = 'all';

  function applyKalFilters() {
    document.querySelectorAll('.kal-month-col').forEach(function (col) {
      var show = activeSem === 'all'
        || (activeSem === 'gasal' && col.dataset.inGasal === '1')
        || (activeSem === 'genap' && col.dataset.inGenap === '1');
      col.classList.toggle('d-none', !show);
    });

    document.querySelectorAll('.kal-day-cell.has-event').forEach(function (cell) {
      if (activeKat === 'all') {
        cell.classList.remove('is-dimmed');
      } else {
        var ids = (cell.dataset.katIds || '').split(',');
        cell.classList.toggle('is-dimmed', ids.indexOf(activeKat) === -1);
      }
    });

    document.querySelectorAll('.kal-note-item').forEach(function (note) {
      note.classList.toggle('d-none', activeKat !== 'all' && note.dataset.katId !== activeKat);
    });

    document.querySelectorAll('.kal-list-row').forEach(function (row) {
      var okS = activeSem === 'all' || row.dataset.sem === activeSem || row.dataset.sem === 'semua';
      var okK = activeKat === 'all' || row.dataset.katId === activeKat;
      row.classList.toggle('d-none', !(okS && okK));
    });
  }

  document.addEventListener('click', function (e) {
    var semBtn = e.target.closest('.kal-sem-btn[data-sem-filter]');
    if (semBtn) {
      activeSem = semBtn.dataset.semFilter;
      document.querySelectorAll('.kal-sem-btn').forEach(function (b) { b.classList.remove('active'); });
      semBtn.classList.add('active');
      applyKalFilters();
      return;
    }

    var katBtn = e.target.closest('.kal-legend-chip[data-kat-filter]');
    if (katBtn) {
      activeKat = katBtn.dataset.katFilter;
      document.querySelectorAll('.kal-legend-chip').forEach(function (b) { b.classList.remove('active'); });
      katBtn.classList.add('active');
      applyKalFilters();
      return;
    }

    var viewBtn = e.target.closest('.kal-view-btn[data-view-target]');
    if (viewBtn) {
      var target = viewBtn.dataset.viewTarget;
      document.querySelectorAll('.kal-view-btn').forEach(function (b) {
        b.classList.remove('active', 'btn-primary');
        b.classList.add('btn-outline-secondary');
      });
      viewBtn.classList.add('active', 'btn-primary');
      viewBtn.classList.remove('btn-outline-secondary');

      document.getElementById('kalViewGrid')?.classList.toggle('d-none', target !== 'kalViewGrid');
      document.getElementById('kalViewList')?.classList.toggle('d-none', target !== 'kalViewList');
    }
  });
})();
</script>
@endpush
