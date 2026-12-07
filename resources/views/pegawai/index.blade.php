@extends('layouts.app')

@section('title', 'Master Pegawai & Staf')
@section('page_title', 'Master Pegawai & Staf')

@section('content')
<div class="d-flex flex-column gap-3">

    <!-- Clean Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-slate-800">Master Pegawai & Staf</h4>
            <p class="text-muted small mb-0">Kelola data pegawai dan penempatan wilayah kerja</p>
        </div>
        <a href="{{ route('pegawai.create') }}" class="btn btn-emerald btn-sm px-3 shadow-none">
            <i class="bi bi-plus-lg"></i> Tambah Pegawai
        </a>
    </div>

    <!-- Data Table & Filter Toolbar -->
    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="card-header bg-white border-bottom py-3">
            <form method="GET" action="{{ route('pegawai.index') }}" class="row g-2 align-items-center">
                <div class="col-md-5 col-lg-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama, NIP, atau jabatan..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4 col-lg-3">
                    <select name="wilayah_kerja_id" class="form-select form-select-sm">
                        <option value="">-- Semua Wilayah Kerja --</option>
                        @foreach($wilayahKerjas as $wk)
                            <option value="{{ $wk->id }}" {{ request('wilayah_kerja_id') == $wk->id ? 'selected' : '' }}>{{ $wk->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-emerald btn-sm shadow-none">Filter</button>
                    @if(request()->anyFilled(['search', 'wilayah_kerja_id']))
                        <a href="{{ route('pegawai.index') }}" class="btn btn-light btn-sm text-secondary border">Reset</a>
                    @endif
                </div>
            </form>
        </div>
        <div class="table-responsive mobile-card-table-wrap">
            <table class="table table-hover align-middle mb-0 mobile-card-table" style="width: 100%;">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th>Pegawai & Identitas</th>
                        <th>NIP</th>
                        <th>Jabatan</th>
                        <th>Penempatan Wilker</th>
                        <th class="text-center" style="width: 130px;">Arsip Terkait</th>
                        <th class="text-end" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pegawais as $index => $pegawai)
                        <tr>
                            <td class="text-center text-muted small fw-semibold cell-hide-mobile">
                                {{ $pegawais->firstItem() + $index }}
                            </td>
                            <td class="cell-primary-mobile">
                                @php
                                    $avIdx = abs(crc32($pegawai->nama)) % 5;
                                @endphp
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar-pastel av-{{ $avIdx }}" style="width: 34px; height: 34px; font-size: 0.78rem;">
                                        {{ strtoupper(mb_substr($pegawai->nama, 0, 2)) }}
                                    </span>
                                    <div>
                                        <div class="fw-bold text-navy">{{ $pegawai->nama }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="NIP">
                                @if($pegawai->nip)
                                    <span class="badge badge-muted-soft fw-medium" style="font-family: var(--code-font);">
                                        {{ $pegawai->nip }}
                                    </span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td data-label="Jabatan">
                                <span class="text-dark small">{{ $pegawai->jabatan ?: '-' }}</span>
                            </td>
                            <td data-label="Wilker">
                                @if($pegawai->wilayahKerja)
                                    <span class="badge badge-steel-soft">
                                        <i class="bi bi-geo-alt text-navy me-1"></i> {{ $pegawai->wilayahKerja->nama }}
                                    </span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center" data-label="Arsip">
                                <a href="{{ route('surats.index', ['search' => $pegawai->nama]) }}" class="badge badge-navy-soft text-decoration-none">
                                    <i class="bi bi-envelope me-1"></i> {{ $pegawai->surats_count }} arsip
                                </a>
                            </td>
                            <td class="text-end" data-label="Aksi">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="{{ route('pegawai.edit', $pegawai) }}" class="action-icon-btn edit" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('pegawai.destroy', $pegawai) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pegawai {{ $pegawai->nama }} ini?')">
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
                            <td colspan="7" class="text-center py-5 text-muted cell-empty-mobile">
                                Belum ada data pegawai ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 py-3 px-4">
            <small class="text-muted">Total: <strong>{{ $pegawais->total() }}</strong> pegawai terdaftar</small>
            <div>{{ $pegawais->links() }}</div>
        </div>
    </div>

</div>
@endsection
