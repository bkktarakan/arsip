@extends('layouts.app')

@section('title', $surat->nomor_surat . ' - ' . $surat->indeks_berkas)
@section('page_title', 'Detail Agenda Surat')

@section('content')
<div class="d-flex flex-column gap-3">

    <!-- Clean Header & Actions -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <span class="badge badge-navy-soft px-2.5 py-1" style="font-family: var(--code-font); font-size: 0.78rem;">{{ $surat->nomor_surat }}</span>
                <span class="text-muted">&bull;</span>
                @php
                    $sifatClass = match ($surat->sifat_surat) {
                        'Terbatas' => 'badge-sifat-terbatas',
                        'Rahasia' => 'badge-sifat-rahasia',
                        'Sangat Rahasia' => 'badge-sifat-sangat-rahasia',
                        default => 'badge-sifat-biasa',
                    };
                @endphp
                @if($surat->jenis_surat === 'Masuk')
                    <span class="badge badge-masuk d-inline-flex align-items-center gap-1" style="font-size: 0.7rem; padding: 4px 10px;"><i class="bi bi-arrow-down-left"></i> Naskah Masuk</span>
                @else
                    <span class="badge badge-keluar d-inline-flex align-items-center gap-1" style="font-size: 0.7rem; padding: 4px 10px;"><i class="bi bi-arrow-up-right"></i> Naskah Keluar</span>
                @endif
                <span class="text-muted">&bull;</span>
                <span class="badge {{ $sifatClass }}" style="font-size: 0.7rem; padding: 4px 9px;">{{ $surat->sifat_surat }}</span>
            </div>
            <h4 class="fw-bold text-navy mb-0">{{ $surat->indeks_berkas }}</h4>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if(isset($prevSurat))
                <a href="{{ route('surats.show', $prevSurat) }}" class="btn btn-light btn-sm border" title="Berkas Sebelumnya (#{{ $prevSurat->no_berkas }})">
                    <i class="bi bi-chevron-left"></i>
                </a>
            @endif
            @if(isset($nextSurat))
                <a href="{{ route('surats.show', $nextSurat) }}" class="btn btn-light btn-sm border" title="Berkas Berikutnya (#{{ $nextSurat->no_berkas }})">
                    <i class="bi bi-chevron-right"></i>
                </a>
            @endif
            <a href="{{ route('surats.cetak-lembar', $surat) }}" target="_blank" class="btn btn-light btn-sm border">
                <i class="bi bi-printer"></i> Disposisi
            </a>
            <a href="{{ route('surats.edit', $surat) }}" class="btn btn-light btn-sm border">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('surats.index') }}" class="btn btn-light btn-sm border">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Main Dossier Card -->
    <div class="row g-3">
        <!-- Main Content Column -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    <!-- Key Data Metrics Row -->
                    @php $metricColClass = $surat->jenis_surat === 'Masuk' ? 'col-6 col-sm-3' : 'col-6 col-sm-4'; @endphp
                    <div class="row g-3 pb-3 mb-4 border-bottom">
                        <div class="{{ $metricColClass }}">
                            <span class="text-muted small d-block">Tanggal Surat</span>
                            <span class="fw-semibold text-slate-800">{{ $surat->tanggal_surat->format('d/m/Y') }}</span>
                        </div>
                        @if($surat->jenis_surat === 'Masuk')
                        <div class="{{ $metricColClass }}">
                            <span class="text-muted small d-block">Tanggal Diterima</span>
                            <span class="fw-semibold text-slate-800">{{ $surat->tanggal_surat_diterima ? $surat->tanggal_surat_diterima->format('d/m/Y') : '-' }}</span>
                        </div>
                        @endif
                        <div class="{{ $metricColClass }}">
                            <span class="text-muted small d-block">Jumlah Fisik</span>
                            <span class="fw-semibold text-slate-800">{{ $surat->jumlah_hal }} lembar</span>
                        </div>
                        <div class="{{ $metricColClass }}">
                            <span class="text-muted small d-block">Perkembangan</span>
                            <span class="fw-semibold text-slate-800">{{ $surat->tingkat_perkembangan }}</span>
                        </div>
                    </div>

                    <!-- Isi Ringkas -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-slate-800 small text-uppercase mb-2">Isi Ringkas / Perihal</h6>
                        <div class="p-3 rounded-3 bg-light border text-slate-700" style="line-height: 1.6; white-space: pre-line; font-size: 0.95rem;">
                            {{ $surat->isi_ringkas ?: 'Tidak ada uraian ringkasan isi surat.' }}
                        </div>
                    </div>

                    @if($surat->keterangan)
                        <div class="mb-4">
                            <h6 class="fw-bold text-slate-800 small text-uppercase mb-2">Catatan Tambahan</h6>
                            <div class="p-3 rounded-3 bg-light border text-muted small">
                                {{ $surat->keterangan }}
                            </div>
                        </div>
                    @endif

                    <!-- Detailed Metadata Table -->
                    <h6 class="fw-bold text-slate-800 small text-uppercase mb-3">Rincian Arsip</h6>
                    <div class="table-responsive kardus-table-shell">
                        <table class="table table-sm table-bordered align-middle mb-0 small meta-kv-table">
                            <tbody>
                                <tr>
                                    <th class="bg-light text-muted w-25">Wilayah Kerja</th>
                                    <td class="fw-medium text-slate-800">
                                        {{ $surat->wilayahKerja->nama }}
                                        @if($surat->wilayahKerja->kode)
                                            <span class="text-muted ms-1">({{ $surat->wilayahKerja->kode }})</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-muted">Pencipta Surat</th>
                                    <td>
                                        <div class="fw-medium text-slate-800">{{ $surat->pegawai->nama ?? 'Tidak ditentukan' }}</div>
                                        @if($surat->pegawai)
                                            <div class="text-muted small">
                                                NIP: {{ $surat->pegawai->nip ?? '-' }} &bull; Jabatan: {{ $surat->pegawai->jabatan ?? '-' }}
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-muted">Kode Klasifikasi</th>
                                    <td>
                                        <span class="fw-semibold text-emerald" style="font-family: var(--code-font);">
                                            {{ $surat->kodeKlasifikasi->kode }}
                                        </span>
                                        <span class="ms-2 text-slate-700">{{ $surat->kodeKlasifikasi->deskripsi }}</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Digital Attachment, Physical Archive Location & Audit -->
        <div class="col-lg-4 d-flex flex-column gap-3">

            <!-- Digital Attachment Card -->
            <div class="card border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0 text-navy">Lampiran Digital</h6>
                        <small class="text-muted">Arsip file PDF / hasil pindai</small>
                    </div>
                    <span class="badge" style="background: #f5f3ff; color: #7c3aed; border: 1px solid #ddd6fe;">
                        <i class="bi bi-paperclip"></i>
                    </span>
                </div>
                <div class="card-body p-3">
                    @if($surat->file_path)
                        @php
                            $ext = strtolower(pathinfo($surat->file_original_name ?: $surat->file_path, PATHINFO_EXTENSION));
                            $isImage = in_array($ext, ['jpg', 'jpeg', 'png'], true);
                        @endphp
                        @if($isImage)
                            <div class="mb-2 rounded-3 overflow-hidden border">
                                <img src="{{ route('surats.lampiran', $surat) }}" alt="Lampiran {{ $surat->nomor_surat }}" class="img-fluid w-100" style="max-height: 200px; object-fit: cover;">
                            </div>
                        @endif
                        <div class="p-2 px-3 rounded-3 border mb-2 small d-flex align-items-center gap-2" style="background: #f8fafd;">
                            <i class="bi {{ $ext === 'pdf' ? 'bi-file-earmark-pdf-fill text-danger' : 'bi-file-earmark-image-fill text-primary' }} fs-5 flex-shrink-0"></i>
                            <span class="fw-semibold text-navy text-truncate" title="{{ $surat->file_original_name }}">{{ $surat->file_original_name ?: basename($surat->file_path) }}</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('surats.lampiran', $surat) }}" target="_blank" class="btn btn-sm btn-navy flex-grow-1 d-inline-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-eye"></i> Pratinjau
                            </a>
                            <a href="{{ route('surats.lampiran', ['surat' => $surat, 'download' => 1]) }}" class="btn btn-sm btn-light border flex-grow-1 d-inline-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-download"></i> Unduh
                            </a>
                        </div>
                    @else
                        <div class="text-center py-2 text-muted small mb-3">
                            <i class="bi bi-file-earmark fs-4 d-block mb-1 opacity-50"></i>
                            <div class="fw-semibold text-navy">Belum ada lampiran digital</div>
                            <div style="font-size: 0.72rem;">Anda dapat menambahkan file PDF atau gambar melalui halaman edit.</div>
                        </div>
                        <a href="{{ route('surats.edit', $surat) }}" class="btn btn-sm btn-light border w-100 d-inline-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-upload"></i>
                            <span>Unggah Lampiran</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Physical Storage Location Card -->
            <div class="card border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-navy">Lokasi Fisik Berkas</h6>
                    <small class="text-muted">Posisi penataan di ruang arsip</small>
                </div>
                <div class="card-body p-3">
                    <div class="d-flex flex-column gap-2">
                        <div class="p-2 px-3 rounded bg-light border d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Filing Cabinet</span>
                            <span class="fw-bold text-navy">{{ $surat->no_filing_cabinet ?: '-' }}</span>
                        </div>
                        <div class="p-2 px-3 rounded bg-light border d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Nomor Laci</span>
                            <span class="fw-bold text-navy">{{ $surat->no_laci ?: '-' }}</span>
                        </div>
                        <div class="p-2 px-3 rounded bg-light border d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Nomor Folder</span>
                            <span class="fw-bold text-navy">{{ $surat->no_folder ?: '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Management & Audit -->
            <div class="card border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-navy">Informasi Berkas &amp; Jejak Audit</h6>
                </div>
                <div class="card-body p-3">
                    <div class="small mb-3 d-flex flex-column gap-1.5" style="color: var(--text-secondary);">
                        <div class="d-flex justify-content-between gap-2">
                            <span class="text-muted">Dicatat oleh</span>
                            <span class="fw-semibold text-navy text-end">{{ $surat->creator->name ?? 'Sistem' }}</span>
                        </div>
                        <div class="d-flex justify-content-between gap-2">
                            <span class="text-muted">Waktu catat</span>
                            <span>{{ $surat->created_at?->format('d/m/Y H:i') ?? '-' }}</span>
                        </div>
                        <div class="d-flex justify-content-between gap-2 pt-1 border-top">
                            <span class="text-muted">Diubah oleh</span>
                            <span class="fw-semibold text-navy text-end">{{ $surat->updater->name ?? ($surat->creator->name ?? 'Sistem') }}</span>
                        </div>
                        <div class="d-flex justify-content-between gap-2">
                            <span class="text-muted">Terakhir diubah</span>
                            <span>{{ $surat->updated_at?->format('d/m/Y H:i') ?? '-' }}</span>
                        </div>
                    </div>
                    @if(Auth::check() && Auth::user()->canManageLokasiFisik())
                    <form action="{{ route('surats.destroy', $surat) }}" method="POST" onsubmit="return confirm('Hapus data berkas arsip {{ $surat->nomor_surat }} secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-light btn-sm text-danger border w-100">
                            <i class="bi bi-trash me-1"></i> Hapus Berkas
                        </button>
                    </form>
                    @endif
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
