@extends('layouts.app')

@php
    $pageHeading = 'Agenda Surat';
    $activeJenis = request('jenis_surat', '');
    $hasActiveFilter = request()->anyFilled(['search', 'tanggal_surat', 'no_berkas', 'hal', 'asal_naskah', 'status_kirim']);
    $toggleAllUrl = route('surats.index', request()->except('jenis_surat', 'page'));
    $toggleMasukUrl = route('surats.index', array_merge(request()->except('page'), ['jenis_surat' => 'Masuk']));
    $toggleKeluarUrl = route('surats.index', array_merge(request()->except('page'), ['jenis_surat' => 'Keluar']));
@endphp

@section('title', $pageHeading . ' - KARDUS')
@section('page_title', $pageHeading)

@push('styles')
<style>
    /* Modern Card Shell */
    .agenda-surface-card {
        border-radius: 16px !important;
        border: 1px solid #e6ecf5 !important;
        box-shadow: 0 6px 24px -10px rgba(15, 23, 42, 0.07) !important;
        background: #ffffff;
    }

    /* Unified Modern Control Toolbar (Toggle + Search/Date in one sleek row) */
    .agenda-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 14px;
        background: #f8fafd;
        border: 1px solid #e8eef6;
        border-radius: 13px;
        margin-bottom: 16px;
    }

    /* Segmented Toggle: Semua / Surat Masuk / Surat Keluar */
    .jenis-segmented-toggle {
        display: inline-flex;
        align-items: center;
        background: #eaf0f7;
        border-radius: 10px;
        padding: 3px;
        gap: 3px;
        flex-shrink: 0;
    }

    .jenis-seg-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #475569;
        text-decoration: none;
        transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1);
        line-height: 1.25;
        white-space: nowrap;
    }

    .jenis-seg-btn:hover {
        color: #0f172a;
        background: rgba(255, 255, 255, 0.65);
    }

    .jenis-seg-count {
        font-size: 0.68rem;
        font-weight: 700;
        padding: 1px 6px;
        border-radius: 999px;
        background: rgba(100, 116, 139, 0.14);
        color: #475569;
        transition: all 0.18s ease;
    }

    .jenis-seg-btn.is-active-all {
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }

    .jenis-seg-btn.is-active-all .jenis-seg-count {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .jenis-seg-btn.is-active-masuk {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: #ffffff;
        box-shadow: 0 3px 10px -2px rgba(22, 163, 74, 0.45);
    }

    .jenis-seg-btn.is-active-masuk .jenis-seg-count {
        background: rgba(255, 255, 255, 0.24);
        color: #ffffff;
    }

    .jenis-seg-btn.is-active-keluar {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: #ffffff;
        box-shadow: 0 3px 10px -2px rgba(37, 99, 235, 0.45);
    }

    .jenis-seg-btn.is-active-keluar .jenis-seg-count {
        background: rgba(255, 255, 255, 0.24);
        color: #ffffff;
    }

    /* Inline Filter Controls */
    .agenda-filter-controls {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 1 1 360px;
        justify-content: flex-end;
    }

    .agenda-filter-controls .form-control {
        height: 35px;
        font-size: 0.79rem;
        border-radius: 9px;
        border-color: #dce4f0;
        background-color: #ffffff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .agenda-filter-controls .form-control:focus {
        border-color: #22c55e;
        box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.14);
    }

    .agenda-filter-search {
        position: relative;
        flex: 1 1 210px;
        max-width: 310px;
    }

    .agenda-filter-search .filter-search-icon {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 0.8rem;
        pointer-events: none;
    }

    .agenda-filter-search input {
        padding-left: 32px;
    }

    .agenda-filter-date {
        width: 146px;
        flex-shrink: 0;
    }

    .btn-filter-modern {
        height: 35px;
        padding: 0 13px;
        font-size: 0.78rem;
        font-weight: 600;
        border-radius: 9px;
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #cbd5e1;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
        flex-shrink: 0;
    }

    .btn-filter-modern:hover {
        background: #f0fdf4;
        border-color: #86efac;
        color: #15803d;
    }

    @media (max-width: 1199.98px) {
        .agenda-filter-controls {
            flex: 1 1 100%;
            justify-content: flex-start;
        }
        .agenda-filter-search {
            max-width: none;
        }
    }

    @media (max-width: 575.98px) {
        .jenis-segmented-toggle {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            width: 100%;
        }
        .jenis-seg-btn {
            justify-content: center;
            padding: 7px 6px;
            font-size: 0.73rem;
        }
        .agenda-filter-controls {
            flex-wrap: wrap;
        }
        .agenda-filter-search {
            flex: 1 1 100%;
        }
        .agenda-filter-date {
            flex: 1 1 auto;
            width: auto;
        }
    }

    /* Modern Crisp Table */
    .agenda-table-shell {
        border: 1px solid #e6ecf5;
        border-radius: 13px;
        overflow: hidden;
        background: #ffffff;
    }

    .agenda-table {
        width: 100%;
        table-layout: fixed;
        margin-bottom: 0;
    }

    .agenda-table col.col-nomor { width: 132px; }
    .agenda-table col.col-tgl { width: 162px; }
    .agenda-table col.col-kode { width: 164px; }
    .agenda-table col.col-hal { width: auto; }
    .agenda-table col.col-aksi { width: 122px; }

    .agenda-table thead th {
        background: #f8fafd !important;
        border-bottom: 1px solid #e6ecf5 !important;
        color: #64748b !important;
        font-size: 0.7rem !important;
        font-weight: 700 !important;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        white-space: nowrap;
        padding: 0.78rem 0.75rem;
    }

    .agenda-table tbody td {
        padding: 0.88rem 0.75rem;
        vertical-align: middle;
        border-color: #f1f5f9;
        transition: background-color 0.14s ease;
    }

    .agenda-table thead th:first-child,
    .agenda-table tbody td:first-child {
        padding-left: 1.1rem;
    }

    .agenda-table thead th:last-child,
    .agenda-table tbody td:last-child {
        padding-right: 1.1rem;
    }

    .agenda-table tbody tr.agenda-row:hover td {
        background-color: #f7fef9 !important;
    }

    .agenda-table tbody tr.agenda-row:last-child td {
        border-bottom: 0;
    }

    .agenda-table .nomor-urut-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 30px;
        padding: 0 11px;
        border-radius: 9px;
        background: #eef2ff;
        color: #3730a3;
        border: 1px solid #dbe4ff;
        font-size: 0.82rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .agenda-table .tanggal-text {
        font-size: 0.83rem;
        font-weight: 500;
        color: #475569;
        font-variant-numeric: tabular-nums;
    }

    .agenda-table .kode-klas-badge {
        display: inline-flex;
        align-items: center;
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        border-radius: 8px;
        padding: 4px 10px;
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .agenda-table .hal-title-link {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        font-size: 0.85rem;
        line-height: 1.45;
        color: #0f172a;
        font-weight: 600;
        text-decoration: none;
        word-break: break-word;
        transition: color 0.14s ease;
    }

    .agenda-table .hal-title-link:hover {
        color: #16a34a;
    }

    .agenda-table .lampiran-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 0.67rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 999px;
        line-height: 1.3;
        text-decoration: none;
        background: #f5f3ff;
        color: #7c3aed;
        border: 1px solid #e9d5ff;
        transition: all 0.15s ease;
    }

    .agenda-table .lampiran-status-pill:hover {
        background: #7c3aed;
        color: #ffffff;
        border-color: #7c3aed;
    }

    .agenda-table .aksi-group {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        flex-wrap: nowrap;
    }

    .agenda-table .action-icon-btn {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        font-size: 0.8rem;
        flex-shrink: 0;
    }

    /* Compact Desktop Breakpoint (992px - 1199px) */
    @media (min-width: 992px) and (max-width: 1199.98px) {
        .agenda-table col.col-nomor { width: 118px; }
        .agenda-table col.col-tgl { width: 146px; }
        .agenda-table col.col-kode { width: 144px; }
        .agenda-table col.col-aksi { width: 110px; }

        .agenda-table thead th,
        .agenda-table tbody td {
            padding-left: 0.55rem;
            padding-right: 0.55rem;
        }
    }

    /* True Responsive Card Mode on Tablet & Mobile (< 992px) */
    @media (max-width: 991.98px) {
        .agenda-table-shell {
            border: 0;
            background: transparent;
            border-radius: 0;
            overflow: visible;
        }

        .agenda-table,
        .agenda-table tbody {
            display: block;
            width: 100%;
        }

        .agenda-table colgroup,
        .agenda-table thead {
            display: none;
        }

        .agenda-table tbody tr.agenda-row {
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: 10px 10px;
            background: #ffffff;
            border: 1px solid #e6ecf5;
            border-radius: 14px;
            padding: 14px 16px;
            margin-bottom: 10px;
            box-shadow: 0 2px 10px -4px rgba(15, 23, 42, 0.06);
        }

        .agenda-table tbody tr.agenda-row:last-child {
            margin-bottom: 0;
        }

        .agenda-table tbody tr.agenda-row td {
            display: block;
            border: 0 !important;
            padding: 0 !important;
            text-align: left !important;
            background: transparent !important;
        }

        .agenda-table tbody tr.agenda-row td.cell-nomor {
            grid-column: 1;
            grid-row: 1;
            align-self: center;
        }

        .agenda-table tbody tr.agenda-row td.cell-kode {
            grid-column: 2;
            grid-row: 1;
            align-self: center;
        }

        .agenda-table tbody tr.agenda-row td.cell-tgl {
            grid-column: 3;
            grid-row: 1;
            align-self: center;
            text-align: right !important;
        }

        .agenda-table tbody tr.agenda-row td.cell-hal {
            grid-column: 1 / -1;
            grid-row: 2;
        }

        .agenda-table tbody tr.agenda-row td.cell-aksi {
            grid-column: 1 / -1;
            grid-row: 3;
            padding-top: 10px !important;
            margin-top: 2px;
            border-top: 1px solid #f1f5f9 !important;
        }

        .agenda-table tbody tr.agenda-row td.cell-aksi .aksi-group {
            justify-content: flex-end;
            width: 100%;
            gap: 6px;
        }

        .agenda-table tbody tr.agenda-row td.cell-aksi .action-icon-btn {
            width: 32px;
            height: 32px;
            font-size: 0.85rem;
        }

        .agenda-table tbody tr.agenda-empty-row,
        .agenda-table tbody tr.agenda-empty-row td {
            display: block;
            width: 100%;
            background: #ffffff;
            border: 1px solid #e6ecf5;
            border-radius: 14px;
        }
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-column gap-3">

    <!-- Main Modern Card -->
    <div class="card border-0 card-accent-colorful agenda-surface-card">
        <div class="card-body p-3 p-xl-4">

            <!-- Header: Title & Primary Actions -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-3 pb-1">
                <div>
                    <h5 class="fw-bold text-navy mb-1" style="font-size: 1.2rem; letter-spacing: -0.02em;">
                        {{ $pageHeading }}
                    </h5>
                    <div class="small text-muted" style="font-size: 0.8rem;">
                        @if($activeJenis === 'Masuk')
                            Menampilkan daftar agenda <strong class="text-navy">Surat Masuk</strong> terdaftar
                        @elseif($activeJenis === 'Keluar')
                            Menampilkan daftar agenda <strong class="text-navy">Surat Keluar</strong> terdaftar
                        @else
                            Kelola dan telusuri daftar agenda surat masuk &amp; surat keluar
                        @endif
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2 ms-md-auto">
                    <div class="d-flex align-items-center gap-2 small text-muted me-1">
                        <span class="d-none d-sm-inline" style="font-size: 0.78rem;">Tampilkan</span>
                        <select id="perPageSelector" class="form-select form-select-sm" style="width: 66px; height: 36px; font-size: 0.8rem; border-radius: 9px;" onchange="changePerPage(this.value)" aria-label="Jumlah baris per halaman">
                            <option value="10" {{ ($perPage ?? 10) == 10 ? 'selected' : '' }}>10</option>
                            <option value="15" {{ ($perPage ?? 10) == 15 ? 'selected' : '' }}>15</option>
                            <option value="25" {{ ($perPage ?? 10) == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ ($perPage ?? 10) == 50 ? 'selected' : '' }}>50</option>
                        </select>
                    </div>

                    <a href="{{ route('surats.create', $activeJenis ? ['jenis_surat' => $activeJenis] : []) }}" class="btn btn-sm btn-navy px-3 py-2 d-inline-flex align-items-center gap-2" style="height: 36px; font-size: 0.81rem; border-radius: 10px;">
                        <i class="bi bi-plus-lg"></i>
                        <span>Input Agenda Surat</span>
                    </a>
                </div>
            </div>

            <!-- Unified Toolbar: Segmented Toggle + Inline Search & Date Filter -->
            <form method="GET" action="{{ route('surats.index') }}" id="srikandiTableForm" class="agenda-toolbar">
                <input type="hidden" name="per_page" id="perPageInput" value="{{ $perPage ?? 10 }}">
                @if($activeJenis)
                    <input type="hidden" name="jenis_surat" value="{{ $activeJenis }}">
                @endif
                @if(request('no_berkas'))
                    <input type="hidden" name="no_berkas" value="{{ request('no_berkas') }}">
                @endif
                @if(request('hal'))
                    <input type="hidden" name="hal" value="{{ request('hal') }}">
                @endif

                <div class="jenis-segmented-toggle" role="tablist" aria-label="Pemisahan Surat Masuk dan Surat Keluar">
                    <a href="{{ $toggleAllUrl }}" class="jenis-seg-btn {{ $activeJenis === '' ? 'is-active-all' : '' }}" role="tab" aria-selected="{{ $activeJenis === '' ? 'true' : 'false' }}">
                        <i class="bi bi-layers-fill"></i>
                        <span>Semua</span>
                        <span class="jenis-seg-count">{{ $stats['total'] ?? $surats->total() }}</span>
                    </a>
                    <a href="{{ $toggleMasukUrl }}" class="jenis-seg-btn {{ $activeJenis === 'Masuk' ? 'is-active-masuk' : '' }}" role="tab" aria-selected="{{ $activeJenis === 'Masuk' ? 'true' : 'false' }}">
                        <i class="bi bi-arrow-down-left"></i>
                        <span>Surat Masuk</span>
                        <span class="jenis-seg-count">{{ $stats['masuk'] ?? 0 }}</span>
                    </a>
                    <a href="{{ $toggleKeluarUrl }}" class="jenis-seg-btn {{ $activeJenis === 'Keluar' ? 'is-active-keluar' : '' }}" role="tab" aria-selected="{{ $activeJenis === 'Keluar' ? 'true' : 'false' }}">
                        <i class="bi bi-arrow-up-right"></i>
                        <span>Surat Keluar</span>
                        <span class="jenis-seg-count">{{ $stats['keluar'] ?? 0 }}</span>
                    </a>
                </div>

                <div class="agenda-filter-controls">
                    <div class="agenda-filter-search">
                        <i class="bi bi-search filter-search-icon"></i>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nomor, kode, atau hal..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="agenda-filter-date">
                        <input
                            type="date"
                            name="tanggal_surat"
                            class="form-control"
                            value="{{ request('tanggal_surat') }}"
                            onchange="this.form.submit()"
                            title="Filter Tanggal Surat"
                        >
                    </div>

                    <button type="submit" class="btn-filter-modern" title="Terapkan Filter">
                        <i class="bi bi-sliders2"></i>
                        <span>Filter</span>
                    </button>

                    @if($hasActiveFilter)
                        <a href="{{ $activeJenis ? route('surats.index', ['jenis_surat' => $activeJenis]) : route('surats.index') }}" class="btn btn-sm btn-light border d-inline-flex align-items-center justify-content-center text-danger" style="height: 35px; width: 35px; border-radius: 9px; flex-shrink: 0;" title="Reset Filter">
                            <i class="bi bi-x-lg" style="font-size: 0.74rem;"></i>
                        </a>
                    @endif
                </div>
            </form>

            <!-- Modern Responsive Table -->
            <div class="agenda-table-shell">
                <table class="table agenda-table align-middle mb-0">
                    <colgroup>
                        <col class="col-nomor">
                        <col class="col-tgl">
                        <col class="col-kode">
                        <col class="col-hal">
                        <col class="col-aksi">
                    </colgroup>
                    <thead>
                        <tr>
                            <th class="text-center">Nomor Surat</th>
                            <th>Tanggal Surat</th>
                            <th>Kode Klasifikasi</th>
                            <th>Hal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $monthsFull = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                        @endphp
                        @forelse($surats as $surat)
                            @php
                                $tgl = $surat->tanggal_surat;
                                $tanggalFull = sprintf('%02d %s %d', $tgl->day, $monthsFull[$tgl->month], $tgl->year);
                                $senderName = $surat->pegawai->nama ?? 'Instansi Eksternal';
                                $wilkerName = $surat->wilayahKerja->nama ?? '-';
                                $kodeKlas = $surat->kodeKlasifikasi?->kode ?? '-';
                                $deskKlas = $surat->kodeKlasifikasi?->deskripsi ?? '';
                                $previewPayload = [
                                    'id' => $surat->id,
                                    'nomor_surat' => $surat->nomor_surat,
                                    'jenis_surat' => $surat->jenis_surat,
                                    'indeks_berkas' => $surat->indeks_berkas,
                                    'isi_ringkas' => $surat->isi_ringkas,
                                    'tanggal_full' => $tanggalFull,
                                    'sifat_surat' => $surat->sifat_surat,
                                    'jumlah_hal' => $surat->jumlah_hal,
                                    'pegawai' => $senderName,
                                    'wilker' => $wilkerName,
                                    'klasifikasi' => ($kodeKlas !== '-' ? '[' . $kodeKlas . '] ' : '') . ($deskKlas ?: '-'),
                                    'has_file' => (bool) $surat->file_path,
                                    'file_name' => $surat->file_original_name ?: ($surat->file_path ? basename($surat->file_path) : ''),
                                    'lampiran_url' => $surat->file_path ? route('surats.lampiran', $surat) : null,
                                    'show_url' => route('surats.show', $surat),
                                    'edit_url' => route('surats.edit', $surat),
                                ];
                            @endphp
                            <tr class="agenda-row">
                                <td class="text-center cell-nomor">
                                    <span class="nomor-urut-badge" title="Nomor Urut Surat: {{ $surat->no_berkas }}">
                                        {{ $surat->no_berkas }}
                                    </span>
                                </td>

                                <td class="text-nowrap cell-tgl">
                                    <span class="tanggal-text">{{ $tanggalFull }}</span>
                                </td>

                                <td class="cell-kode">
                                    <span class="kode-klas-badge" title="{{ $deskKlas }}">{{ $kodeKlas }}</span>
                                </td>

                                <td class="cell-hal">
                                    <a href="{{ route('surats.show', $surat) }}" class="hal-title-link" title="{{ $surat->indeks_berkas }}">
                                        {{ $surat->indeks_berkas }}
                                    </a>
                                    @if($surat->file_path)
                                        <div class="mt-1">
                                            <a href="{{ route('surats.lampiran', $surat) }}" target="_blank" class="lampiran-status-pill" title="Lihat Lampiran: {{ $surat->file_original_name }}">
                                                <i class="bi bi-paperclip"></i>
                                                <span>Lampiran</span>
                                            </a>
                                        </div>
                                    @endif
                                </td>

                                <td class="text-center text-nowrap cell-aksi">
                                    <div class="aksi-group">
                                        <a href="{{ route('surats.edit', $surat) }}" class="action-icon-btn edit" title="Ubah Naskah">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <button
                                            type="button"
                                            class="action-icon-btn view"
                                            title="Pratinjau Cepat Naskah"
                                            data-kardus-preview="{{ json_encode($previewPayload) }}"
                                            data-fallback-url="{{ route('surats.show', $surat) }}"
                                        >
                                            <i class="bi bi-eye"></i>
                                        </button>

                                        @if(Auth::check() && Auth::user()->canManageLokasiFisik())
                                            @php
                                                $deletePayload = [
                                                    'title' => 'Hapus Arsip Surat?',
                                                    'message' => 'Arsip dan lampiran digital surat ini akan dihapus permanen.',
                                                    'itemLabel' => $surat->nomor_surat,
                                                    'formId' => 'delete-form-' . $surat->id,
                                                ];
                                            @endphp
                                            <button
                                                type="button"
                                                class="action-icon-btn danger"
                                                title="Hapus Naskah"
                                                data-kardus-delete="{{ json_encode($deletePayload) }}"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="agenda-empty-row">
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary opacity-50"></i>
                                    <div class="fw-medium text-navy">Tidak ada data agenda surat yang cocok</div>
                                    <small class="text-muted">Coba ubah pilihan toggle atau reset filter yang aktif.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Hidden Delete Forms -->
            @foreach($surats as $surat)
                @if(Auth::check() && Auth::user()->canManageLokasiFisik())
                    <form id="delete-form-{{ $surat->id }}" action="{{ route('surats.destroy', $surat) }}" method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                @endif
            @endforeach

            <!-- Pagination Footer -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 mt-3 pt-2 border-top" style="border-color: #f1f5f9 !important;">
                <small class="text-muted" style="font-size: 0.79rem;">
                    Menampilkan <strong class="text-navy">{{ $surats->firstItem() ?? 0 }}&ndash;{{ $surats->lastItem() ?? 0 }}</strong> dari <strong class="text-navy">{{ $surats->total() }}</strong> naskah
                </small>
                <div>
                    {{ $surats->links() }}
                </div>
            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function changePerPage(val) {
        document.getElementById('perPageInput').value = val;
        document.getElementById('srikandiTableForm').submit();
    }
</script>
@endpush
