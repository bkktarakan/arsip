@extends('layouts.app')

@section('title', 'Master Wilayah Kerja')
@section('page_title', 'Master Wilayah Kerja')

@section('content')
<div class="d-flex flex-column gap-3">

    <!-- Clean Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-slate-800">Master Wilayah Kerja</h4>
            <p class="text-muted small mb-0">Kantor induk, wilayah kerja pelabuhan, bandara, dan pos pelayanan</p>
        </div>
        <a href="{{ route('wilayah-kerja.create') }}" class="btn btn-emerald btn-sm px-3 shadow-none">
            <i class="bi bi-plus-lg"></i> Tambah Wilayah Kerja
        </a>
    </div>

    <!-- Data Table & Filter Toolbar -->
    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="card-header bg-white border-bottom py-3">
            <form method="GET" action="{{ route('wilayah-kerja.index') }}" class="row g-2 align-items-center">
                <div class="col-md-6 col-lg-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama atau kode wilayah..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 d-flex gap-2">
                    <button type="submit" class="btn btn-emerald btn-sm shadow-none">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('wilayah-kerja.index') }}" class="btn btn-light btn-sm text-secondary border">Reset</a>
                    @endif
                </div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="min-width: 650px;">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 60px;">No</th>
                        <th style="width: 120px;">Kode</th>
                        <th>Nama Wilayah Kerja</th>
                        <th class="text-center" style="width: 150px;">Jumlah Pegawai</th>
                        <th class="text-center" style="width: 150px;">Volume Surat</th>
                        <th class="text-end" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wilayahKerjas as $index => $wk)
                        <tr>
                            <td class="text-center text-muted small fw-semibold">
                                {{ $wilayahKerjas->firstItem() + $index }}
                            </td>
                            <td>
                                @if($wk->kode)
                                    <span class="badge bg-light text-dark border fw-bold" style="font-family: var(--code-font);">
                                        {{ $wk->kode }}
                                    </span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-slate-800">{{ $wk->nama }}</div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-secondary border">
                                    <i class="bi bi-people me-1"></i> {{ $wk->pegawais_count ?? 0 }} staf
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('surats.index', ['wilayah_kerja_id' => $wk->id]) }}" class="badge badge-navy-soft text-decoration-none">
                                    <i class="bi bi-envelope me-1"></i> {{ $wk->surats_count }} arsip
                                </a>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="{{ route('surats.index', ['wilayah_kerja_id' => $wk->id]) }}" class="action-icon-btn folder" title="Lihat Surat">
                                        <i class="bi bi-folder2-open"></i>
                                    </a>
                                    <a href="{{ route('wilayah-kerja.edit', $wk) }}" class="action-icon-btn edit" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('wilayah-kerja.destroy', $wk) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus wilayah kerja ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-icon-btn danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Belum ada data wilayah kerja ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center py-3 px-4">
            <small class="text-muted">Total: <strong>{{ $wilayahKerjas->total() }}</strong> wilayah kerja</small>
            <div>{{ $wilayahKerjas->links() }}</div>
        </div>
    </div>

</div>
@endsection
