@extends('layouts.app')

@section('title', 'Wilayah Kerja - KARDUS')
@section('page_title', 'Wilayah Kerja')

@section('content')
<div class="d-flex flex-column gap-3">

    <!-- Card Container -->
    <div class="card border-0 card-accent-colorful kardus-surface-card">
        <div class="card-body p-3 p-xl-4">

            <!-- Header & Action -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-3">
                <div>
                    <h5 class="fw-bold mb-1 text-navy" style="font-size: 1.2rem; letter-spacing: -0.02em;">Master Wilayah Kerja</h5>
                    <p class="text-muted small mb-0">Kantor induk, layanan bandara, pelabuhan, wilayah kerja, dan pos pelayanan</p>
                </div>
                <a href="{{ route('wilayah-kerja.create') }}" class="btn btn-navy btn-sm px-3 py-2 d-inline-flex align-items-center gap-2" style="font-size: 0.81rem; border-radius: 10px;">
                    <i class="bi bi-plus-lg"></i>
                    <span>Tambah Wilayah Kerja</span>
                </a>
            </div>

            <!-- Filter Toolbar -->
            <form method="GET" action="{{ route('wilayah-kerja.index') }}" class="kardus-filter-bar mb-3 d-flex flex-wrap align-items-center gap-2">
                <div class="flex-grow-1" style="min-width: 210px; max-width: 380px;">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" style="height: 34px; font-size: 0.79rem;" placeholder="Cari nama atau kode wilayah..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="d-flex align-items-center gap-1">
                    <button type="submit" class="btn btn-sm btn-light border px-3 fw-semibold" style="height: 34px; font-size: 0.78rem; border-radius: 8px;">
                        <i class="bi bi-search me-1"></i>Cari
                    </button>
                    @if(request('search'))
                        <a href="{{ route('wilayah-kerja.index') }}" class="btn btn-light btn-sm text-danger border d-inline-flex align-items-center justify-content-center" style="height: 34px; width: 34px; border-radius: 8px;" title="Reset">
                            <i class="bi bi-x-lg" style="font-size: 0.74rem;"></i>
                        </a>
                    @endif
                </div>
            </form>

            <!-- Unified Modern Table -->
            <div class="table-responsive kardus-table-shell mobile-card-table-wrap">
                <table class="table table-hover table-header-fresh align-middle mb-0 mobile-card-table kardus-table-fixed" style="width: 100%;">
                    <colgroup>
                        <col style="width: 52px;">
                        <col style="width: 104px;">
                        <col>
                        <col style="width: 114px;">
                        <col style="width: 122px;">
                        <col style="width: 118px;">
                    </colgroup>
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Kode</th>
                            <th>Nama Wilayah Kerja</th>
                            <th class="text-center">Pegawai</th>
                            <th class="text-center">Volume Surat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($wilayahKerjas as $index => $wk)
                            <tr>
                                <td class="text-center text-muted small fw-semibold cell-hide-mobile">
                                    <span class="d-inline-flex align-items-center justify-content-center fw-bold" style="width: 26px; height: 26px; border-radius: 7px; background: #f1f5f9; color: var(--royal-navy); font-size: 0.75rem;">
                                        {{ $wilayahKerjas->firstItem() + $index }}
                                    </span>
                                </td>
                                <td data-label="Kode">
                                    @if($wk->kode)
                                        <span class="badge" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe; font-size: 0.75rem; font-weight: 700; padding: 4px 9px; border-radius: 7px;">
                                            {{ $wk->kode }}
                                        </span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="cell-primary-mobile">
                                    <div class="fw-semibold text-navy" style="font-size: 0.85rem;">{{ $wk->nama }}</div>
                                </td>
                                <td class="text-center" data-label="Pegawai">
                                    <span class="badge badge-muted-soft" style="font-size: 0.72rem; padding: 4px 9px;">
                                        {{ $wk->pegawais_count ?? 0 }} staf
                                    </span>
                                </td>
                                <td class="text-center" data-label="Arsip">
                                    <a href="{{ route('surats.index', ['wilayah_kerja_id' => $wk->id]) }}" class="badge badge-keluar text-decoration-none" style="font-size: 0.72rem; padding: 4px 9px;">
                                        {{ $wk->surats_count }} arsip
                                    </a>
                                </td>
                                <td class="text-center text-nowrap" data-label="Aksi">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <a href="{{ route('surats.index', ['wilayah_kerja_id' => $wk->id]) }}" class="action-icon-btn view" title="Lihat Surat">
                                            <i class="bi bi-folder2-open"></i>
                                        </a>
                                        <a href="{{ route('wilayah-kerja.edit', $wk) }}" class="action-icon-btn edit" title="Ubah">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        @php
                                            $delWkPayload = [
                                                'title' => 'Hapus Wilayah Kerja?',
                                                'message' => 'Data wilayah kerja ini akan dihapus secara permanen.',
                                                'itemLabel' => $wk->nama . ($wk->kode ? ' (' . $wk->kode . ')' : ''),
                                                'formId' => 'delete-wk-' . $wk->id,
                                            ];
                                        @endphp
                                        <form id="delete-wk-{{ $wk->id }}" action="{{ route('wilayah-kerja.destroy', $wk) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="action-icon-btn danger" title="Hapus" data-kardus-delete="{{ json_encode($delWkPayload) }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted small cell-empty-mobile">
                                    <i class="bi bi-geo-alt fs-2 d-block mb-2 opacity-50"></i>
                                    Belum ada data wilayah kerja ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer Pagination -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 mt-3 pt-2 border-top" style="border-color: #f1f5f9 !important;">
                <small class="text-muted" style="font-size: 0.79rem;">Total: <strong class="text-navy">{{ $wilayahKerjas->total() }}</strong> wilayah kerja</small>
                <div>{{ $wilayahKerjas->links() }}</div>
            </div>

        </div>
    </div>

</div>
@endsection
