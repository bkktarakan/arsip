@extends('layouts.app')

@section('title', 'Klasifikasi Arsip - KARDUS')
@section('page_title', 'Klasifikasi Arsip')

@section('content')
<div class="d-flex flex-column gap-3">

    <!-- Card Container -->
    <div class="card border-0 shadow-sm" style="background: #ffffff; border-radius: 12px; border: 1px solid #eaedf1 !important;">
        <div class="card-body p-4">

            <!-- Clean Header & Actions -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-3">
                <div>
                    <h5 class="fw-bold text-slate-800 mb-1" style="font-size: 1.15rem; letter-spacing: -0.01em;">
                        Daftar Klasifikasi Arsip
                    </h5>
                    <p class="text-muted small mb-0">Pola klasifikasi persuratan dan kearsipan kedinasan standar Kemenkes RI &bull; ANRI</p>
                </div>
                <div>
                    @if(!auth()->check() || auth()->user()->canManageKodeKlasifikasi())
                        <a href="{{ route('kode-klasifikasi.create') }}" class="btn btn-sm btn-navy px-3 d-inline-flex align-items-center gap-1.5" style="font-size: 0.8rem;">
                            <i class="bi bi-plus-lg"></i>
                            <span>Tambah Klasifikasi Baru</span>
                        </a>
                    @else
                        <span class="badge badge-navy-soft py-2 px-3 fw-medium">
                            <i class="bi bi-info-circle me-1 text-navy"></i>Daftar Referensi Kode Arsip (Hanya Lihat)
                        </span>
                    @endif
                </div>
            </div>

            <!-- Filter Toolbar -->
            <div class="p-2.5 rounded-3 mb-3 bg-light border" style="border-color: #eaedf1 !important;">
                <form method="GET" action="{{ route('kode-klasifikasi.index') }}" class="row g-2 align-items-center">
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control border-start-0" placeholder="Cari kode (mis: SR.04.02) atau deskripsi..." value="{{ request('search') }}" style="font-size: 0.8rem;">
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 d-flex gap-2">
                        <button type="submit" class="btn btn-sm btn-navy px-3" style="font-size: 0.8rem;">
                            Cari
                        </button>
                        @if(request('search'))
                            <a href="{{ route('kode-klasifikasi.index') }}" class="btn btn-light btn-sm text-secondary border px-3" style="border-radius: 6px; font-size: 0.8rem;">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Data Table (Clean Srikandi Style) -->
            <div class="table-responsive" style="border: 1px solid #eaedf1; border-radius: 8px;">
                <table class="table table-bordered table-hover align-middle mb-0" style="min-width: 700px; border-color: #eaedf1;">
                    <thead style="background-color: #f8fafc;">
                        <tr>
                            <th class="text-center text-muted" style="width: 50px; font-size: 0.75rem; font-weight: 700;">NO</th>
                            <th class="text-muted" style="width: 160px; font-size: 0.75rem; font-weight: 700;">KODE KLASIFIKASI</th>
                            <th class="text-muted" style="font-size: 0.75rem; font-weight: 700;">URAIAN / DESKRIPSI POKOK MASALAH</th>
                            <th class="text-center text-muted" style="width: 140px; font-size: 0.75rem; font-weight: 700;">VOLUME NASKAH</th>
                            <th class="text-center text-muted" style="width: 110px; font-size: 0.75rem; font-weight: 700;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kodeKlasifikasis as $index => $kk)
                            <tr>
                                <td class="text-center text-muted small fw-semibold">
                                    {{ $kodeKlasifikasis->firstItem() + $index }}
                                </td>
                                <td>
                                    <span class="badge badge-navy-soft" style="font-family: var(--code-font); font-size: 0.8rem; font-weight: 700; padding: 4px 8px;">
                                        {{ $kk->kode }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold text-navy" style="font-size: 0.85rem;">{{ $kk->deskripsi }}</div>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('surats.index', ['kode_klasifikasi_id' => $kk->id]) }}" class="badge badge-steel-soft text-decoration-none" style="font-size: 0.74rem; padding: 4px 8px;">
                                        <i class="bi bi-file-earmark-text me-1"></i> {{ $kk->surats_count }} naskah
                                    </a>
                                </td>
                                <td class="text-center">
                                    @if(!auth()->check() || auth()->user()->canManageKodeKlasifikasi())
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <a href="{{ route('surats.index', ['kode_klasifikasi_id' => $kk->id]) }}" class="action-icon-btn folder" title="Lihat Berkas Terkait">
                                                <i class="bi bi-folder2-open"></i>
                                            </a>
                                            <a href="{{ route('kode-klasifikasi.edit', $kk) }}" class="action-icon-btn edit" title="Ubah">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('kode-klasifikasi.destroy', $kk) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kode klasifikasi {{ $kk->kode }} ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-icon-btn danger" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <a href="{{ route('surats.index', ['kode_klasifikasi_id' => $kk->id]) }}" class="btn btn-light btn-sm py-1 px-2 border" title="Lihat Naskah Terkait" style="font-size: 0.75rem;">
                                            <i class="bi bi-folder2-open me-1"></i> Lihat Naskah
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted small">
                                    Belum ada kode klasifikasi arsip ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 mt-3 pt-2">
                <small class="text-muted" style="font-size: 0.8rem;">
                    Menampilkan <strong>{{ $kodeKlasifikasis->firstItem() ?? 0 }}</strong> sampai <strong>{{ $kodeKlasifikasis->lastItem() ?? 0 }}</strong> dari total <strong>{{ $kodeKlasifikasis->total() }}</strong> kode klasifikasi
                </small>
                <div>
                    {{ $kodeKlasifikasis->links() }}
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
