@extends('layouts.app')

@section('title', 'Rekap Surat per Kode Klasifikasi - KARDUS')
@section('page_title', 'Rekap Klasifikasi')

@section('content')
<div class="d-flex flex-column gap-4">

    <!-- Clean Header & Actions -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-navy" style="letter-spacing: -0.02em;">Rekap Surat per Kode Klasifikasi</h4>
            <p class="small mb-0" style="color: var(--text-muted);">
                Rekapitulasi volume arsip surat berdasarkan pola klasifikasi dinas Kemenkes RI
                @if($selectedWilker)
                    &bull; <span class="text-navy fw-semibold">{{ $selectedWilker->nama }}</span>
                @endif
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('surats.cetak-rekap-klasifikasi', request()->all()) }}" target="_blank" class="btn btn-sm btn-light border px-3 py-2 d-inline-flex align-items-center gap-2" style="font-size: 0.82rem;">
                <i class="bi bi-printer text-navy"></i>
                <span>Cetak Rekap</span>
            </a>
            <a href="{{ route('surats.index') }}" class="btn btn-sm btn-light border px-3 py-2 d-inline-flex align-items-center gap-2" style="font-size: 0.82rem;">
                <i class="bi bi-arrow-left text-navy"></i>
                <span>Agenda Surat</span>
            </a>
        </div>
    </div>

    <!-- Filter & Options Card -->
    <div class="card border-0">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('surats.rekap-klasifikasi') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold mb-1" style="font-size: 0.75rem; color: var(--text-secondary);">Kode / Uraian</label>
                        <input type="text" name="search" class="form-control form-control-sm" style="height: 36px;" placeholder="Cari kode / uraian..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold mb-1" style="font-size: 0.75rem; color: var(--text-secondary);">Wilayah Kerja</label>
                        <select name="wilayah_kerja_id" class="form-select form-select-sm" style="height: 36px;">
                            <option value="">Semua Wilayah Kerja</option>
                            @foreach($wilayahKerjas as $wk)
                                <option value="{{ $wk->id }}" {{ request('wilayah_kerja_id') == $wk->id ? 'selected' : '' }}>
                                    {{ $wk->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold mb-1" style="font-size: 0.75rem; color: var(--text-secondary);">Jenis Naskah</label>
                        <select name="jenis_surat" class="form-select form-select-sm" style="height: 36px;">
                            <option value="">Semua Jenis</option>
                            <option value="Masuk" {{ request('jenis_surat') == 'Masuk' ? 'selected' : '' }}>Naskah Masuk</option>
                            <option value="Keluar" {{ request('jenis_surat') == 'Keluar' ? 'selected' : '' }}>Naskah Keluar</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-6">
                        <label class="form-label small fw-semibold mb-1" style="font-size: 0.75rem; color: var(--text-secondary);">Dari Tanggal</label>
                        <input type="date" name="tanggal_dari" class="form-control form-control-sm" style="height: 36px;" value="{{ request('tanggal_dari') }}">
                    </div>
                    <div class="col-md-2 col-6">
                        <label class="form-label small fw-semibold mb-1" style="font-size: 0.75rem; color: var(--text-secondary);">Sampai Tanggal</label>
                        <input type="date" name="tanggal_sampai" class="form-control form-control-sm" style="height: 36px;" value="{{ request('tanggal_sampai') }}">
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 pt-3 mt-3 border-top" style="border-color: var(--card-border) !important;">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" name="semua_kode" value="1" id="semuaKodeCheck" style="border-color: #cbd5e1;" {{ request()->boolean('semua_kode') ? 'checked' : '' }} onchange="this.form.submit()">
                        <label class="form-check-label small user-select-none" for="semuaKodeCheck" style="color: var(--text-secondary);">
                            Tampilkan semua kode (termasuk yang 0 berkas)
                        </label>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @if(request()->anyFilled(['search', 'wilayah_kerja_id', 'jenis_surat', 'tanggal_dari', 'tanggal_sampai', 'semua_kode']))
                            <a href="{{ route('surats.rekap-klasifikasi') }}" class="btn btn-sm btn-light border px-3 py-2" style="font-size: 0.8rem;">
                                Reset
                            </a>
                        @endif
                        <button type="submit" class="btn btn-sm btn-navy px-3 py-2 d-inline-flex align-items-center gap-2" style="font-size: 0.8rem;">
                            <i class="bi bi-funnel-fill"></i>
                            <span>Terapkan Filter</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Metrics -->
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="card border-0 h-100 kpi-card kpi-accent-amber">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="rounded-4 d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 44px; height: 44px; background: linear-gradient(135deg, #fbbf24 0%, #f97316 100%); box-shadow: 0 8px 16px -6px rgba(249, 115, 22, 0.45);">
                        <i class="bi bi-tags-fill fs-5"></i>
                    </div>
                    <div>
                        <span class="small d-block" style="font-size: 0.74rem; color: var(--text-muted);">Klasifikasi Aktif</span>
                        <div class="h4 fw-bold text-navy mb-0" style="font-family: var(--code-font);">
                            {{ $totalKlasifikasiAktif }} <span class="fw-normal" style="font-size: 0.8rem; color: var(--text-muted);">kode</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 h-100 kpi-card kpi-accent-green">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="rounded-4 d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 44px; height: 44px; background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); box-shadow: 0 8px 16px -6px rgba(22, 163, 74, 0.45);">
                        <i class="bi bi-inbox-fill fs-5"></i>
                    </div>
                    <div>
                        <span class="small d-block" style="font-size: 0.74rem; color: var(--text-muted);">Total Naskah Masuk</span>
                        <div class="h4 fw-bold text-navy mb-0" style="font-family: var(--code-font);">
                            {{ number_format($grandTotalMasuk) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 h-100 kpi-card kpi-accent-blue">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="rounded-4 d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 44px; height: 44px; background: linear-gradient(135deg, #38bdf8 0%, #2563eb 100%); box-shadow: 0 8px 16px -6px rgba(37, 99, 235, 0.45);">
                        <i class="bi bi-send-fill fs-5"></i>
                    </div>
                    <div>
                        <span class="small d-block" style="font-size: 0.74rem; color: var(--text-muted);">Total Naskah Keluar</span>
                        <div class="h4 fw-bold text-navy mb-0" style="font-family: var(--code-font);">
                            {{ number_format($grandTotalKeluar) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 h-100 kpi-card kpi-accent-purple">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="rounded-4 d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 44px; height: 44px; background: linear-gradient(135deg, #d946ef 0%, #9333ea 100%); box-shadow: 0 8px 16px -6px rgba(147, 51, 234, 0.45);">
                        <i class="bi bi-layers-fill fs-5"></i>
                    </div>
                    <div>
                        <span class="small d-block" style="font-size: 0.74rem; color: var(--text-muted);">Total Arsip &amp; Lembar</span>
                        <div class="h4 fw-bold text-navy mb-0" style="font-family: var(--code-font);">
                            {{ number_format($grandTotalSurat) }} <span class="fw-normal" style="font-size: 0.78rem; color: var(--text-muted);">({{ number_format($grandTotalLembar) }} lbr)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rekapitulasi Table Card -->
    <div class="card border-0 card-accent-colorful kardus-surface-card">
        <div class="card-body p-3 p-xl-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0 text-navy" style="font-size: 1.05rem;">Tabel Rekapitulasi per Kode Klasifikasi</h6>
                <span class="badge badge-keluar px-2.5 py-1" style="font-size: 0.72rem;">{{ count($rekapData) }} klasifikasi terdata</span>
            </div>
            <!-- Desktop Table (>= 992px) -->
            <div class="d-none d-lg-block table-responsive kardus-table-shell">
                <table class="table table-hover table-header-fresh align-middle mb-0 kardus-table-fixed" style="width: 100%;">
                <colgroup>
                    <col style="width: 46px;">
                    <col style="width: 104px;">
                    <col>
                    <col style="width: 72px;">
                    <col style="width: 72px;">
                    <col style="width: 74px;">
                    <col style="width: 72px;">
                    <col style="width: 126px;">
                    <col style="width: 114px;">
                </colgroup>
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Kode</th>
                        <th>Uraian / Pokok Masalah</th>
                        <th class="text-center">Masuk</th>
                        <th class="text-center">Keluar</th>
                        <th class="text-center">Total</th>
                        <th class="text-center">Fisik</th>
                        <th>Proporsi</th>
                        <th class="text-center">Rincian</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapData as $item)
                        @php
                            $persen = $grandTotalSurat > 0 ? round(($item->total_surat / $grandTotalSurat) * 100, 1) : 0;
                        @endphp
                        <tr>
                            <td class="text-center small fw-semibold" style="color: var(--text-muted);">{{ $loop->iteration }}</td>
                            <td>
                                <span class="badge badge-navy-soft px-2 py-1" style="font-family: var(--code-font); font-size: 0.78rem;">
                                    {{ $item->kode }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold text-navy small">{{ $item->deskripsi }}</div>
                            </td>
                            <td class="text-center" style="font-family: var(--code-font);">
                                @if($item->total_masuk > 0)
                                    <span class="text-emerald fw-bold small">{{ $item->total_masuk }}</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center" style="font-family: var(--code-font);">
                                @if($item->total_keluar > 0)
                                    <span class="fw-bold small" style="color: #2563eb;">{{ $item->total_keluar }}</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center" style="font-family: var(--code-font);">
                                <span class="fw-bold text-navy">{{ $item->total_surat }}</span>
                            </td>
                            <td class="text-center small" style="font-family: var(--code-font); color: var(--text-secondary);">
                                {{ $item->total_lembar }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 6px; background: #edf1f7; border-radius: 99px;">
                                        <div class="progress-bar" style="width: {{ $persen }}%; background: linear-gradient(90deg, #1ec967, #4ade80); border-radius: 99px;"></div>
                                    </div>
                                    <small class="fw-semibold text-end" style="font-size: 0.73rem; width: 40px; color: var(--text-secondary); font-family: var(--code-font);">{{ $persen }}%</small>
                                </div>
                            </td>
                            <td class="text-center">
                                @if($item->total_surat > 0)
                                    <button class="btn btn-light btn-sm py-1 px-2 border d-inline-flex align-items-center gap-1 text-nowrap" type="button" data-bs-toggle="collapse" data-bs-target="#rincian-{{ $item->id }}" aria-expanded="false" title="Tampilkan / Sembunyikan Rincian Berkas" style="font-size: 0.75rem;">
                                        <i class="bi bi-chevron-down"></i>
                                        <span>{{ $item->total_surat }} Berkas</span>
                                    </button>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                        @if($item->total_surat > 0)
                            <tr class="collapse" id="rincian-{{ $item->id }}" style="background: #f8fafd;">
                                <td colspan="9" class="p-3">
                                    <div class="bg-white rounded-3 p-3 border" style="border-color: var(--card-border) !important;">
                                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom" style="border-color: var(--card-border) !important;">
                                            <div class="small fw-bold text-navy">
                                                Daftar Berkas: <span class="badge badge-navy-soft ms-1" style="font-family: var(--code-font);">{{ $item->kode }}</span> &mdash; {{ $item->deskripsi }}
                                            </div>
                                            <a href="{{ route('surats.index', ['kode_klasifikasi_id' => $item->id]) }}" class="small fw-semibold text-decoration-none text-emerald d-inline-flex align-items-center gap-1">
                                                <span>Buka di Agenda Surat</span>
                                                <i class="bi bi-arrow-right"></i>
                                            </a>
                                        </div>
                                        <div class="table-responsive kardus-table-shell">
                                            <table class="table table-sm table-hover align-middle mb-0 small kardus-table-fixed" style="width: 100%;">
                                                <colgroup>
                                                    <col style="width: 114px;">
                                                    <col style="width: 98px;">
                                                    <col>
                                                    <col style="width: 22%;">
                                                    <col style="width: 92px;">
                                                    <col style="width: 62px;">
                                                </colgroup>
                                                <thead>
                                                    <tr>
                                                        <th class="text-center">Nomor Agenda</th>
                                                        <th>Tanggal</th>
                                                        <th>Perihal</th>
                                                        <th>Petugas</th>
                                                        <th class="text-center">Jenis</th>
                                                        <th class="text-center">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($item->surats as $surat)
                                                        <tr>
                                                            <td class="text-center text-nowrap">
                                                                <span class="d-inline-flex align-items-center justify-content-center fw-bold" style="min-width: 32px; height: 26px; padding: 0 9px; border-radius: 7px; background: #eef2ff; color: #3730a3; border: 1px solid #dbe4ff; font-size: 0.76rem;" title="{{ $surat->nomor_surat }}">
                                                                    {{ $surat->no_berkas }}
                                                                </span>
                                                            </td>
                                                            <td class="text-nowrap text-muted">{{ $surat->tanggal_surat->format('d/m/Y') }}</td>
                                                            <td>
                                                                <a href="{{ route('surats.show', $surat) }}" class="text-decoration-none text-navy fw-medium d-block text-truncate" title="{{ $surat->indeks_berkas }}">
                                                                    {{ $surat->indeks_berkas }}
                                                                </a>
                                                            </td>
                                                            <td class="text-truncate" title="{{ $surat->pegawai->nama ?? '-' }}">{{ $surat->pegawai->nama ?? '-' }}</td>
                                                            <td class="text-center text-nowrap">
                                                                @if($surat->jenis_surat == 'Masuk')
                                                                    <span class="badge badge-masuk" style="font-size: 0.66rem; padding: 3px 8px;">MASUK</span>
                                                                @else
                                                                    <span class="badge badge-keluar" style="font-size: 0.66rem; padding: 3px 8px;">KELUAR</span>
                                                                @endif
                                                            </td>
                                                            <td class="text-center">
                                                                <a href="{{ route('surats.show', $surat) }}" class="action-icon-btn" title="Detail">
                                                                    <i class="bi bi-eye"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary opacity-50"></i>
                                <div>Tidak ada data surat untuk kriteria rekap ini.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if(count($rekapData) > 0)
                    <tfoot style="background: #f8fafd; border-top: 2px solid var(--card-border);">
                        <tr class="fw-bold text-navy">
                            <td colspan="3" class="text-end py-3 small text-uppercase" style="letter-spacing: 0.04em;">Total Keseluruhan</td>
                            <td class="text-center text-emerald" style="font-family: var(--code-font);">{{ number_format($grandTotalMasuk) }}</td>
                            <td class="text-center" style="color: #2563eb; font-family: var(--code-font);">{{ number_format($grandTotalKeluar) }}</td>
                            <td class="text-center text-navy" style="font-family: var(--code-font);">{{ number_format($grandTotalSurat) }}</td>
                            <td class="text-center" style="color: var(--text-secondary); font-family: var(--code-font);">{{ number_format($grandTotalLembar) }}</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
            </div>

            <!-- Mobile & Tablet Responsive Cards (< 992px) -->
            <div class="d-lg-none d-flex flex-column gap-3">
                @forelse($rekapData as $item)
                    @php
                        $persen = $grandTotalSurat > 0 ? round(($item->total_surat / $grandTotalSurat) * 100, 1) : 0;
                    @endphp
                    <div class="border rounded-4 bg-white overflow-hidden" style="border-color: #e6ecf5 !important; box-shadow: 0 2px 10px -4px rgba(15, 23, 42, 0.06);">
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <span class="badge" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe; font-size: 0.76rem; font-weight: 700; padding: 4px 9px; border-radius: 7px;">
                                    {{ $item->kode }}
                                </span>
                                <span class="small fw-bold text-navy">{{ $persen }}%</span>
                            </div>
                            <div class="fw-semibold text-navy small mb-2.5" style="line-height: 1.4;">{{ $item->deskripsi }}</div>

                            <div class="progress mb-2.5" style="height: 6px; background: #edf1f7; border-radius: 99px;">
                                <div class="progress-bar" style="width: {{ $persen }}%; background: linear-gradient(90deg, #1ec967, #4ade80); border-radius: 99px;"></div>
                            </div>

                            <div class="row g-2 text-center mb-2">
                                <div class="col-3">
                                    <div class="p-1.5 rounded-3" style="background: #f0fdf4;">
                                        <div style="font-size: 0.65rem; color: #64748b;">Masuk</div>
                                        <div class="fw-bold text-emerald small">{{ $item->total_masuk }}</div>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="p-1.5 rounded-3" style="background: #eff6ff;">
                                        <div style="font-size: 0.65rem; color: #64748b;">Keluar</div>
                                        <div class="fw-bold small" style="color: #2563eb;">{{ $item->total_keluar }}</div>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="p-1.5 rounded-3" style="background: #f8fafd;">
                                        <div style="font-size: 0.65rem; color: #64748b;">Total</div>
                                        <div class="fw-bold text-navy small">{{ $item->total_surat }}</div>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="p-1.5 rounded-3" style="background: #f8fafd;">
                                        <div style="font-size: 0.65rem; color: #64748b;">Lembar</div>
                                        <div class="fw-bold text-secondary small">{{ $item->total_lembar }}</div>
                                    </div>
                                </div>
                            </div>

                            @if($item->total_surat > 0)
                                <button class="btn btn-light btn-sm border w-100 mt-1 d-flex justify-content-between align-items-center px-3 py-1.5" type="button" data-bs-toggle="collapse" data-bs-target="#rincian-mob-{{ $item->id }}" aria-expanded="false" style="font-size: 0.77rem; border-radius: 9px;">
                                    <span class="fw-semibold text-navy">Lihat Rincian ({{ $item->total_surat }} Berkas)</span>
                                    <i class="bi bi-chevron-down"></i>
                                </button>
                            @endif
                        </div>

                        @if($item->total_surat > 0)
                            <div class="collapse border-top" id="rincian-mob-{{ $item->id }}" style="background: #f8fafd; border-color: #e6ecf5 !important;">
                                <div class="p-2.5 d-flex flex-column gap-2">
                                    @foreach($item->surats as $surat)
                                        <div class="bg-white rounded-3 border p-2.5" style="border-color: #e6ecf5 !important;">
                                            <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="d-inline-flex align-items-center justify-content-center fw-bold" style="min-width: 28px; height: 24px; padding: 0 7px; border-radius: 6px; background: #eef2ff; color: #3730a3; font-size: 0.74rem;">
                                                        {{ $surat->no_berkas }}
                                                    </span>
                                                    <span class="text-muted" style="font-size: 0.74rem;">{{ $surat->tanggal_surat->format('d/m/Y') }}</span>
                                                </div>
                                                @if($surat->jenis_surat == 'Masuk')
                                                    <span class="badge badge-masuk" style="font-size: 0.64rem; padding: 3px 7px;">MASUK</span>
                                                @else
                                                    <span class="badge badge-keluar" style="font-size: 0.64rem; padding: 3px 7px;">KELUAR</span>
                                                @endif
                                            </div>
                                            <a href="{{ route('surats.show', $surat) }}" class="text-decoration-none text-navy fw-semibold small d-block mb-1" style="line-height: 1.38;">
                                                {{ $surat->indeks_berkas }}
                                            </a>
                                            <div class="d-flex justify-content-between align-items-center gap-2">
                                                <span class="text-muted text-truncate" style="font-size: 0.73rem;">{{ $surat->pegawai->nama ?? '-' }}</span>
                                                <a href="{{ route('surats.show', $surat) }}" class="small fw-semibold text-emerald text-decoration-none flex-shrink-0" style="font-size: 0.73rem;">Detail &rarr;</a>
                                            </div>
                                        </div>
                                    @endforeach
                                    <a href="{{ route('surats.index', ['kode_klasifikasi_id' => $item->id]) }}" class="btn btn-sm btn-light border w-100 fw-semibold text-emerald" style="font-size: 0.75rem; border-radius: 8px;">
                                        Buka di Agenda Surat &rarr;
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-5 text-muted small bg-white rounded-4 border">
                        <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                        Tidak ada data surat untuk kriteria rekap ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
