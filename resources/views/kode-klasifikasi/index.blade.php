@extends('layouts.app')

@section('title', 'Klasifikasi Arsip - KARDUS')
@section('page_title', 'Klasifikasi Arsip')

@push('styles')
<style>
    .klas-surface-card {
        border-radius: 16px !important;
        border: 1px solid #e6ecf5 !important;
        box-shadow: 0 6px 24px -10px rgba(15, 23, 42, 0.07) !important;
    }

    .klas-table-shell {
        border: 1px solid #dbe4f0;
        border-radius: 13px;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        background: #ffffff;
    }

    .klas-table {
        border-collapse: collapse;
        width: 100%;
        table-layout: fixed;
    }

    .klas-table thead th {
        background: #f8fafd !important;
        border-bottom: 1.5px solid #dbe4f0 !important;
        border-right: 1px solid #edf2f7;
        color: #475569 !important;
        font-size: 0.7rem !important;
        font-weight: 700 !important;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        white-space: nowrap;
        padding: 0.8rem 0.9rem;
    }

    .klas-table thead th:last-child {
        border-right: 0;
    }

    .klas-table tbody td {
        padding: 0.78rem 0.9rem;
        vertical-align: top;
        border-color: #edf2f7;
        background-color: #ffffff;
    }

    /* Clean column dividers for the 3-level hierarchy */
    .klas-table td.cell-pokok-merged {
        border-right: 1px solid #e2e8f0;
        background-color: #fbfdff !important;
    }

    .klas-table td.cell-sub-merged {
        border-right: 1px solid #e2e8f0;
        background-color: #ffffff !important;
    }

    .klas-table td.cell-subsub {
        border-right: 1px solid #f1f5f9;
    }

    /* Group separation borders */
    .klas-table tr.is-new-pokok td {
        border-top: 2px solid #cbd5e1 !important;
    }

    .klas-table tr.is-first-row td {
        border-top: 0 !important;
    }

    .klas-table tr.is-new-sub:not(.is-new-pokok) td:not(.cell-pokok-merged) {
        border-top: 1.5px solid #e2e8f0 !important;
    }

    .klas-table tr.is-same-sub td:not(.cell-pokok-merged):not(.cell-sub-merged) {
        border-top: 1px dashed #eef2f7 !important;
    }

    /* Subtle hover highlight only on the right-side item cells (keeps merged Pokok/Sub crisp) */
    .klas-table tbody tr:hover td.cell-subsub,
    .klas-table tbody tr:hover td.cell-meta {
        background-color: #f7fef9 !important;
    }

    .klas-level-code {
        display: inline-block;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 6px;
        line-height: 1.35;
    }

    .klas-level-code.is-pokok {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
    }

    .klas-level-code.is-sub {
        background: #ecfdf5;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .klas-level-code.is-full {
        background: #f5f3ff;
        color: #6d28d9;
        border: 1px solid #e9d5ff;
    }

    .klas-sub-count-hint {
        display: inline-block;
        margin-top: 6px;
        font-size: 0.68rem;
        color: #94a3b8;
        font-weight: 500;
    }
</style>
@endpush

@php
    // Group paginated records by Pokok Masalah -> Sub Masalah for clean rowspan merging
    $groupedPokoks = [];
    foreach ($kodeKlasifikasis as $kk) {
        $pokokKey = strtoupper(trim((string) ($kk->kode_pokok ?: $kk->kode)));
        $subKey = trim((string) ($kk->kode_sub ?? '')) ?: '__nosub__';

        if (!isset($groupedPokoks[$pokokKey])) {
            $groupedPokoks[$pokokKey] = [
                'kode_pokok' => $kk->kode_pokok ?: $pokokKey,
                'pokok_masalah' => $kk->pokok_masalah ?: '-',
                'rowspan' => 0,
                'subs' => [],
            ];
        } elseif (($groupedPokoks[$pokokKey]['pokok_masalah'] === '-') && !empty($kk->pokok_masalah)) {
            $groupedPokoks[$pokokKey]['pokok_masalah'] = $kk->pokok_masalah;
        }

        if (!isset($groupedPokoks[$pokokKey]['subs'][$subKey])) {
            $groupedPokoks[$pokokKey]['subs'][$subKey] = [
                'kode_sub' => $kk->kode_sub,
                'sub_masalah' => $kk->sub_masalah ?: '-',
                'items' => [],
            ];
        } elseif (($groupedPokoks[$pokokKey]['subs'][$subKey]['sub_masalah'] === '-') && !empty($kk->sub_masalah)) {
            $groupedPokoks[$pokokKey]['subs'][$subKey]['sub_masalah'] = $kk->sub_masalah;
        }

        $groupedPokoks[$pokokKey]['subs'][$subKey]['items'][] = $kk;
        $groupedPokoks[$pokokKey]['rowspan']++;
    }
@endphp

@section('content')
<div class="d-flex flex-column gap-3">

    <!-- Card Container -->
    <div class="card border-0 card-accent-colorful klas-surface-card">
        <div class="card-body p-3 p-xl-4">

            <!-- Header & Actions -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-3">
                <div>
                    <h5 class="fw-bold text-navy mb-1" style="font-size: 1.2rem; letter-spacing: -0.02em;">
                        Daftar Klasifikasi Arsip
                    </h5>
                    <p class="text-muted small mb-0">Struktur Pokok Masalah, Sub Masalah, dan Sub-sub Masalah</p>
                </div>
                <div>
                    @if(!auth()->check() || auth()->user()->canManageKodeKlasifikasi())
                        <a href="{{ route('kode-klasifikasi.create') }}" class="btn btn-sm btn-navy px-3 py-2 d-inline-flex align-items-center gap-2" style="font-size: 0.81rem; border-radius: 10px;">
                            <i class="bi bi-plus-lg"></i>
                            <span>Tambah Klasifikasi</span>
                        </a>
                    @else
                        <span class="badge badge-keluar py-2 px-3 fw-medium" style="font-size: 0.74rem;">
                            <i class="bi bi-info-circle me-1"></i>Daftar Referensi Kode Arsip
                        </span>
                    @endif
                </div>
            </div>

            <!-- Filter Toolbar -->
            <form method="GET" action="{{ route('kode-klasifikasi.index') }}" class="p-2.5 px-3 rounded-3 mb-3 d-flex flex-wrap align-items-center gap-2" style="background: #f8fafd; border: 1px solid #e8eef6;">
                <div class="flex-grow-1" style="min-width: 210px; max-width: 380px;">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari kode, pokok, sub, atau sub-sub masalah..." value="{{ request('search') }}" style="height: 34px; font-size: 0.79rem;">
                    </div>
                </div>

                @if(!empty($pokokOptions))
                <div style="min-width: 190px;">
                    <select name="kode_pokok" class="form-select form-select-sm bg-white" style="height: 34px; font-size: 0.79rem; border-radius: 8px;" onchange="this.form.submit()">
                        <option value="">Semua Pokok Masalah</option>
                        @foreach($pokokOptions as $po)
                            <option value="{{ $po['kode_pokok'] }}" {{ strtoupper((string) request('kode_pokok')) === $po['kode_pokok'] ? 'selected' : '' }}>
                                {{ $po['kode_pokok'] }}{{ $po['pokok_masalah'] ? '. ' . $po['pokok_masalah'] : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="d-flex align-items-center gap-1">
                    <button type="submit" class="btn btn-sm btn-light border px-3 fw-semibold" style="height: 34px; font-size: 0.78rem; border-radius: 8px;">
                        <i class="bi bi-search me-1"></i>Cari
                    </button>
                    @if(request()->anyFilled(['search', 'kode_pokok']))
                        <a href="{{ route('kode-klasifikasi.index') }}" class="btn btn-light btn-sm text-danger border d-inline-flex align-items-center justify-content-center" style="height: 34px; width: 34px; border-radius: 8px;" title="Reset">
                            <i class="bi bi-x-lg" style="font-size: 0.74rem;"></i>
                        </a>
                    @endif
                </div>
            </form>

            <!-- 3-Level Grouped Hierarchy Table (Desktop >= 992px) -->
            <div class="d-none d-lg-block table-responsive klas-table-shell">
                <table class="table klas-table mb-0" style="width: 100%;">
                    <colgroup>
                        <col style="width: 19%;">
                        <col style="width: 21%;">
                        <col>
                        <col style="width: 104px;">
                        <col style="width: 88px;">
                        <col style="width: 108px;">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>Pokok Masalah</th>
                            <th>Sub Masalah</th>
                            <th>Sub-sub Masalah</th>
                            <th class="text-center">Kode</th>
                            <th class="text-center">Naskah</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(empty($groupedPokoks))
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted small">
                                    <i class="bi bi-folder-x fs-2 d-block mb-2 opacity-50"></i>
                                    Belum ada kode klasifikasi arsip ditemukan.
                                </td>
                            </tr>
                        @else
                            @php $globalRowIdx = 0; @endphp
                            @foreach($groupedPokoks as $pokokGroup)
                                @php $isFirstOfPokok = true; @endphp
                                @foreach($pokokGroup['subs'] as $subGroup)
                                    @php
                                        $subRowspan = count($subGroup['items']);
                                        $isFirstOfSub = true;
                                    @endphp
                                    @foreach($subGroup['items'] as $kk)
                                        @php
                                            $rowClasses = [];
                                            if ($globalRowIdx === 0) $rowClasses[] = 'is-first-row';
                                            if ($isFirstOfPokok) $rowClasses[] = 'is-new-pokok';
                                            if ($isFirstOfSub) {
                                                $rowClasses[] = 'is-new-sub';
                                            } else {
                                                $rowClasses[] = 'is-same-sub';
                                            }
                                            $globalRowIdx++;
                                        @endphp
                                        <tr class="{{ implode(' ', $rowClasses) }}">
                                            @if($isFirstOfPokok)
                                                <td rowspan="{{ $pokokGroup['rowspan'] }}" class="cell-pokok-merged">
                                                    <span class="klas-level-code is-pokok">{{ $pokokGroup['kode_pokok'] }}.</span>
                                                    <div class="fw-bold text-navy mt-1.5" style="font-size: 0.84rem; line-height: 1.38;">
                                                        {{ $pokokGroup['pokok_masalah'] }}
                                                    </div>
                                                    <span class="klas-sub-count-hint">
                                                        {{ count($pokokGroup['subs']) }} sub &bull; {{ $pokokGroup['rowspan'] }} kode
                                                    </span>
                                                </td>
                                                @php $isFirstOfPokok = false; @endphp
                                            @endif

                                            @if($isFirstOfSub)
                                                <td rowspan="{{ $subRowspan }}" class="cell-sub-merged">
                                                    @if($subGroup['kode_sub'])
                                                        <span class="klas-level-code is-sub">{{ $subGroup['kode_sub'] }}.</span>
                                                        <div class="small fw-semibold text-navy mt-1.5" style="line-height: 1.38;">
                                                            {{ $subGroup['sub_masalah'] }}
                                                        </div>
                                                    @else
                                                        <span class="text-muted small">-</span>
                                                    @endif
                                                </td>
                                                @php $isFirstOfSub = false; @endphp
                                            @endif

                                            <td class="cell-subsub">
                                                <div class="d-flex align-items-baseline gap-1.5" style="font-size: 0.835rem; line-height: 1.42;">
                                                    @if($kk->kode_sub_sub)
                                                        <span class="text-primary fw-bold flex-shrink-0">{{ $kk->kode_sub_sub }}.</span>
                                                    @endif
                                                    <span class="fw-medium text-navy">{{ $kk->sub_sub_masalah ?: $kk->deskripsi }}</span>
                                                </div>
                                            </td>

                                            <td class="text-center text-nowrap cell-meta align-middle">
                                                <span
                                                    class="klas-level-code is-full nomor-surat-copyable"
                                                    title="Klik untuk menyalin {{ $kk->kode }}"
                                                    data-kardus-copy="{{ $kk->kode }}"
                                                    data-kardus-copy-label="Kode klasifikasi"
                                                >
                                                    {{ $kk->kode }}
                                                </span>
                                            </td>

                                            <td class="text-center text-nowrap cell-meta align-middle">
                                                <a href="{{ route('surats.index', ['kode_klasifikasi_id' => $kk->id]) }}" class="badge badge-keluar text-decoration-none" style="font-size: 0.71rem; padding: 4px 8px;">
                                                    {{ $kk->surats_count }} naskah
                                                </a>
                                            </td>

                                            <td class="text-center text-nowrap cell-meta align-middle">
                                                @if(!auth()->check() || auth()->user()->canManageKodeKlasifikasi())
                                                    <div class="d-inline-flex align-items-center gap-1">
                                                        <a href="{{ route('surats.index', ['kode_klasifikasi_id' => $kk->id]) }}" class="action-icon-btn view" title="Lihat Berkas Terkait">
                                                            <i class="bi bi-folder2-open"></i>
                                                        </a>
                                                        <a href="{{ route('kode-klasifikasi.edit', $kk) }}" class="action-icon-btn edit" title="Ubah">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                        @php
                                                            $deleteKlasPayload = [
                                                                'title' => 'Hapus Kode Klasifikasi?',
                                                                'message' => 'Kode klasifikasi ini akan dihapus dari daftar referensi.',
                                                                'itemLabel' => $kk->kode . ' — ' . ($kk->sub_sub_masalah ?: $kk->deskripsi),
                                                                'formId' => 'delete-klas-' . $kk->id,
                                                            ];
                                                        @endphp
                                                        <form id="delete-klas-{{ $kk->id }}" action="{{ route('kode-klasifikasi.destroy', $kk) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button" class="action-icon-btn danger" title="Hapus" data-kardus-delete="{{ json_encode($deleteKlasPayload) }}">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                @else
                                                    <a href="{{ route('surats.index', ['kode_klasifikasi_id' => $kk->id]) }}" class="btn btn-light btn-sm py-1 px-2 border" title="Lihat Naskah Terkait" style="font-size: 0.74rem; border-radius: 8px;">
                                                        <i class="bi bi-folder2-open me-1"></i>Lihat
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Mobile & Tablet Grouped Hierarchy Cards (< 992px) -->
            <div class="d-lg-none d-flex flex-column gap-3">
                @forelse($groupedPokoks as $pokokGroup)
                    <div class="border rounded-4 overflow-hidden bg-white" style="border-color: #dbe4f0 !important; box-shadow: 0 2px 10px -4px rgba(15, 23, 42, 0.06);">
                        <div class="px-3 py-2.5 d-flex align-items-center justify-content-between gap-2" style="background: #f8fafd; border-bottom: 1px solid #e2e8f0;">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="klas-level-code is-pokok flex-shrink-0">{{ $pokokGroup['kode_pokok'] }}.</span>
                                <span class="fw-bold text-navy small text-truncate">{{ $pokokGroup['pokok_masalah'] }}</span>
                            </div>
                            <span class="text-muted flex-shrink-0" style="font-size: 0.7rem;">{{ $pokokGroup['rowspan'] }} kode</span>
                        </div>

                        <div class="p-2.5 d-flex flex-column gap-2.5">
                            @foreach($pokokGroup['subs'] as $subGroup)
                                <div class="rounded-3 border overflow-hidden" style="border-color: #edf2f7 !important;">
                                    @if($subGroup['kode_sub'])
                                        <div class="px-3 py-2 d-flex align-items-center gap-2" style="background: #fcfdfd; border-bottom: 1px solid #edf2f7;">
                                            <span class="klas-level-code is-sub flex-shrink-0">{{ $subGroup['kode_sub'] }}.</span>
                                            <span class="small fw-semibold text-navy">{{ $subGroup['sub_masalah'] }}</span>
                                        </div>
                                    @endif

                                    <div class="divide-y">
                                        @foreach($subGroup['items'] as $itemIdx => $kk)
                                            <div class="p-3 {{ $itemIdx > 0 ? 'border-top' : '' }}" style="border-color: #f1f5f9 !important;">
                                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1.5">
                                                    <span
                                                        class="klas-level-code is-full nomor-surat-copyable"
                                                        data-kardus-copy="{{ $kk->kode }}"
                                                        data-kardus-copy-label="Kode klasifikasi"
                                                    >
                                                        {{ $kk->kode }}
                                                    </span>
                                                    <a href="{{ route('surats.index', ['kode_klasifikasi_id' => $kk->id]) }}" class="badge badge-keluar text-decoration-none" style="font-size: 0.7rem; padding: 3px 8px;">
                                                        {{ $kk->surats_count }} naskah
                                                    </a>
                                                </div>
                                                <div class="small fw-medium text-navy mb-2" style="line-height: 1.4;">
                                                    @if($kk->kode_sub_sub)
                                                        <span class="text-primary fw-bold me-1">{{ $kk->kode_sub_sub }}.</span>
                                                    @endif
                                                    {{ $kk->sub_sub_masalah ?: $kk->deskripsi }}
                                                </div>
                                                <div class="d-flex justify-content-end align-items-center gap-1.5 pt-2 border-top" style="border-color: #f8fafc !important;">
                                                    @if(!auth()->check() || auth()->user()->canManageKodeKlasifikasi())
                                                        <a href="{{ route('surats.index', ['kode_klasifikasi_id' => $kk->id]) }}" class="action-icon-btn view" title="Lihat Berkas">
                                                            <i class="bi bi-folder2-open"></i>
                                                        </a>
                                                        <a href="{{ route('kode-klasifikasi.edit', $kk) }}" class="action-icon-btn edit" title="Ubah">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                        @php
                                                            $deleteKlasMobPayload = [
                                                                'title' => 'Hapus Kode Klasifikasi?',
                                                                'message' => 'Kode klasifikasi ini akan dihapus dari daftar referensi.',
                                                                'itemLabel' => $kk->kode . ' — ' . ($kk->sub_sub_masalah ?: $kk->deskripsi),
                                                                'formId' => 'delete-klas-' . $kk->id,
                                                            ];
                                                        @endphp
                                                        <button type="button" class="action-icon-btn danger" title="Hapus" data-kardus-delete="{{ json_encode($deleteKlasMobPayload) }}">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    @else
                                                        <a href="{{ route('surats.index', ['kode_klasifikasi_id' => $kk->id]) }}" class="btn btn-light btn-sm py-1 px-2.5 border" style="font-size: 0.74rem; border-radius: 8px;">
                                                            <i class="bi bi-folder2-open me-1"></i>Lihat Naskah
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted small bg-white rounded-4 border">
                        <i class="bi bi-folder-x fs-2 d-block mb-2 opacity-50"></i>
                        Belum ada kode klasifikasi arsip ditemukan.
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 mt-3 pt-2 border-top" style="border-color: #f1f5f9 !important;">
                <small class="text-muted" style="font-size: 0.79rem;">
                    Menampilkan <strong class="text-navy">{{ $kodeKlasifikasis->firstItem() ?? 0 }}&ndash;{{ $kodeKlasifikasis->lastItem() ?? 0 }}</strong> dari <strong class="text-navy">{{ $kodeKlasifikasis->total() }}</strong> kode klasifikasi
                </small>
                <div>
                    {{ $kodeKlasifikasis->links() }}
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
