@extends('layouts.app')

@section('title', 'Petunjuk Kearsipan')
@section('page_title', 'Petunjuk & JRA')

@section('content')
<div class="d-flex flex-column gap-4">

    <!-- Clean Header -->
    <div>
        <h4 class="fw-bold mb-1 text-slate-800">Petunjuk Teknis Kearsipan</h4>
        <p class="text-muted small mb-0">Panduan tata kelola alur surat masuk, surat keluar, dan penataan fisik arsip BKK Tarakan</p>
    </div>

    <!-- 3 Guide Cards Grid -->
    <div class="row g-4">
        <!-- Card 1: Alur Surat Masuk -->
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 p-2 text-white" style="background: linear-gradient(135deg, #22c55e, #16a34a);">
                            <i class="bi bi-box-arrow-in-down-right fs-5"></i>
                        </div>
                        <h6 class="fw-bold mb-0 text-navy">Alur Surat Masuk</h6>
                    </div>
                </div>
                <div class="card-body p-3">
                    <ol class="small text-slate-700 ps-3 mb-0" style="line-height: 1.8;">
                        <li><strong>Penerimaan:</strong> Surat fisik/digital diterima oleh petugas loket/agenda.</li>
                        <li><strong>Pencatatan:</strong> Input data pada menu <em>Catat Surat Baru</em> (pilih jenis <em>Masuk</em>).</li>
                        <li><strong>Penomoran Berkas:</strong> Sistem secara otomatis menetapkan Nomor Berkas berurutan.</li>
                        <li><strong>Lembar Disposisi:</strong> Cetak lembar disposisi dan sematkan di muka surat asli.</li>
                        <li><strong>Penyampaian ke Pimpinan:</strong> Teruskan kepada Kepala Balai / Koordinator untuk instruksi.</li>
                        <li><strong>Penyimpanan Fisik:</strong> Arsipkan salinan/asli ke lemari filing sesuai nomor laci & folder.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Card 2: Alur Surat Keluar -->
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 p-2 text-white" style="background: linear-gradient(135deg, #38bdf8, #2563eb);">
                            <i class="bi bi-box-arrow-up-right fs-5"></i>
                        </div>
                        <h6 class="fw-bold mb-0 text-navy">Alur Surat Keluar</h6>
                    </div>
                </div>
                <div class="card-body p-3">
                    <ol class="small text-slate-700 ps-3 mb-0" style="line-height: 1.8;">
                        <li><strong>Konsep / Net:</strong> Staf/tim kerja menyusun konsep naskah dinas.</li>
                        <li><strong>Persetujuan:</strong> Penandatanganan oleh pejabat berwenang secara fisik/elektronik (Srikandi).</li>
                        <li><strong>Registrasi Agenda:</strong> Input data surat keluar pada aplikasi Agenda Arsip.</li>
                        <li><strong>Penomoran Berkas:</strong> Diberikan nomor berkas untuk arsip pertinggal/file dinas.</li>
                        <li><strong>Pengiriman:</strong> Surat asli dikirim ke instansi/tujuan eksternal.</li>
                        <li><strong>Penyimpanan Pertinggal:</strong> Arsip pertinggal disimpan rapi pada folder arsip aktif.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Card 3: Penataan Arsip Fisik -->
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 p-2 text-white" style="background: linear-gradient(135deg, #fbbf24, #f97316);">
                            <i class="bi bi-archive-fill fs-5"></i>
                        </div>
                        <h6 class="fw-bold mb-0 text-navy">Penataan Fisik Berkas</h6>
                    </div>
                </div>
                <div class="card-body p-3">
                    <div class="small text-slate-700 mb-3" style="line-height: 1.7;">
                        Sistem penataan arsip di BKK Tarakan menggunakan hierarki 3 tingkat lokasi penyimpanan:
                    </div>
                    <div class="d-flex flex-column gap-2 small">
                        <div class="p-2 rounded bg-light border">
                            <strong class="text-slate-900">1. Filing Cabinet / Lemari:</strong> Tempat penyimpanan utama (mis: <em>Lemari A1</em>, <em>Srikandi</em>).
                        </div>
                        <div class="p-2 rounded bg-light border">
                            <strong class="text-slate-900">2. Nomor Laci / Rak:</strong> Sekat horizontal pada lemari (mis: <em>Laci 01</em>, <em>Laci 02</em>).
                        </div>
                        <div class="p-2 rounded bg-light border">
                            <strong class="text-slate-900">3. Folder / Map:</strong> Kantong map gantung berlabel (mis: <em>Folder F-01</em>).
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Master Classification Table Reference -->
    <div class="card border-0 card-accent-colorful kardus-surface-card">
        <div class="card-body p-3 p-xl-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h6 class="fw-bold mb-0 text-navy">
                        <i class="bi bi-tags-fill text-emerald me-1"></i> Referensi Kode Klasifikasi Arsip Aktif
                    </h6>
                    <small class="text-muted">Kode pola klasifikasi yang telah terdaftar di sistem</small>
                </div>
                <a href="{{ route('kode-klasifikasi.index') }}" class="btn btn-light btn-sm border" style="border-radius: 9px;">
                    Kelola Kode Klasifikasi <i class="bi bi-chevron-right"></i>
                </a>
            </div>
            <div class="table-responsive kardus-table-shell mobile-card-table-wrap">
                <table class="table table-hover align-middle mb-0 mobile-card-table" style="width: 100%;">
                <thead>
                    <tr>
                        <th style="width: 140px;">Kode</th>
                        <th>Deskripsi Urusan Masalah</th>
                        <th>Contoh Penggunaan Dokumen</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kodeKlasifikasis as $kk)
                        <tr>
                            <td data-label="Kode">
                                <span class="badge" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe; font-size: 0.75rem; font-weight: 700; padding: 4px 9px; border-radius: 7px;">
                                    {{ $kk->kode }}
                                </span>
                            </td>
                            <td class="fw-semibold text-navy cell-primary-mobile">{{ $kk->deskripsi }}</td>
                            <td class="text-muted small" data-label="Contoh">
                                @if(str_contains($kk->kode, 'SR'))
                                    Pemeriksaan kapal laut, Port Health Clearance, sertifikat sanitasi kapal.
                                @elseif(str_contains($kk->kode, 'KU'))
                                    Nota dinas lembur, pencairan anggaran, pertanggungjawaban keuangan (LPJ).
                                @elseif(str_contains($kk->kode, 'TU'))
                                    Undangan rapat koordinasi, notula, surat tugas menghadiri kegiatan dinas.
                                @else
                                    Naskah dinas umum, surat edaran, laporan berkala karantina.
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted small cell-empty-mobile">
                                Belum ada kode klasifikasi arsip terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
