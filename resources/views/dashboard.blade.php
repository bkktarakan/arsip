@extends('layouts.app')

@section('title', 'Beranda - KARDUS')
@section('page_title', 'Beranda')

@push('styles')
<style>
    @media (max-width: 575.98px) {
        .dash-kpi-body {
            padding: 12px !important;
            gap: 10px !important;
        }
        .dash-kpi-icon {
            width: 38px !important;
            height: 38px !important;
            border-radius: 11px !important;
        }
        .dash-kpi-icon i {
            font-size: 1.1rem !important;
        }
        .dash-kpi-label {
            font-size: 0.7rem !important;
        }
        .dash-kpi-value {
            font-size: 1.3rem !important;
        }
    }

    @media (max-width: 991.98px) {
        .dash-recent-shell {
            border: 0 !important;
            background: transparent !important;
            overflow: visible !important;
        }
        .dash-recent-table {
            display: block !important;
            min-width: 0 !important;
            width: 100% !important;
        }
        .dash-recent-table colgroup,
        .dash-recent-table thead {
            display: none !important;
        }
        .dash-recent-table tbody {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 2px 0;
            background: transparent;
        }
        .dash-recent-table tbody tr {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 6px 10px;
            background: #ffffff;
            border: 1px solid #e6ecf5;
            border-radius: 12px;
            padding: 12px 14px;
            box-shadow: 0 2px 8px -4px rgba(15, 23, 42, 0.05);
        }
        .dash-recent-table tbody td {
            display: block !important;
            padding: 0 !important;
            border: 0 !important;
            text-align: left !important;
        }
        .dash-recent-table td.dash-cell-nomor {
            grid-column: 1;
            grid-row: 1;
            align-self: center;
        }
        .dash-recent-table td.dash-cell-jenis {
            grid-column: 2;
            grid-row: 1;
            align-self: center;
            text-align: right !important;
        }
        .dash-recent-table td.dash-cell-perihal {
            grid-column: 1 / -1;
            grid-row: 2;
        }
        .dash-recent-table td.dash-cell-perihal a {
            max-width: 100% !important;
            white-space: normal !important;
        }
        .dash-recent-table td.dash-cell-petugas {
            grid-column: 1;
            grid-row: 3;
            align-self: center;
            font-size: 0.75rem;
        }
        .dash-recent-table td.dash-cell-tgl {
            grid-column: 2;
            grid-row: 3;
            align-self: center;
            text-align: right !important;
            font-size: 0.73rem;
        }
        .dash-recent-table tbody tr.dash-empty-row {
            display: block;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-column gap-4">

    <!-- 1. HEADER ROW (EXACT REFERENCE MATCH) -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <h3 class="fw-bold text-navy mb-0" style="font-size: 1.5rem; letter-spacing: -0.025em;">
            Ringkasan Agenda Surat
        </h3>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <form method="GET" action="{{ route('dashboard') }}" class="d-inline-flex align-items-center">
                <select name="tahun" class="form-select form-select-sm bg-white" style="height: 38px; min-width: 132px; font-size: 0.82rem; border-color: #e2e8f0; border-radius: 10px;" onchange="this.form.submit()" title="Filter Tahun Arsip">
                    <option value="">Semua Tahun</option>
                    @foreach($availableYears as $yr)
                        <option value="{{ $yr }}" {{ $selectedYear == $yr ? 'selected' : '' }}>Tahun {{ $yr }}</option>
                    @endforeach
                </select>
            </form>
            @if(auth()->check() && auth()->user()->canViewAllSurats())
            <a href="{{ route('surats.cetak') }}" target="_blank" class="btn btn-sm btn-light border px-3 py-2 d-inline-flex align-items-center gap-2" style="height: 38px; font-size: 0.84rem; font-weight: 500; color: #1f2937;">
                <span>Cetak Agenda</span>
            </a>
            @endif
            <a href="{{ route('surats.create') }}" class="btn btn-sm btn-navy px-3 py-2 d-inline-flex align-items-center gap-2" style="height: 38px; font-size: 0.84rem;">
                <i class="bi bi-plus-lg"></i>
                <span>Input Agenda Surat</span>
            </a>
        </div>
    </div>

    <!-- 2. HORIZONTAL COMPACT KPI CARDS (2x2 GRID ON MOBILE) -->
    <div class="row g-2 g-md-3">
        <!-- Card 1: Total Naskah Dinas (Amber/Orange) -->
        <div class="col-6 col-xl-3">
            <a href="{{ route('surats.index') }}" class="text-decoration-none d-block h-100">
                <div class="card h-100 border-0 kpi-card kpi-accent-amber">
                    <div class="card-body px-3 px-md-4 py-3 d-flex align-items-center gap-3 dash-kpi-body">
                        <div class="rounded-4 d-flex align-items-center justify-content-center text-white flex-shrink-0 dash-kpi-icon" style="width: 50px; height: 50px; background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); box-shadow: 0 8px 18px -6px rgba(245, 158, 11, 0.5);">
                            <i class="bi bi-file-earmark-text-fill fs-4"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="small fw-medium text-truncate dash-kpi-label" style="font-size: 0.78rem; color: #4b5563;">Total Naskah Dinas</div>
                            <div class="fw-extrabold text-navy lh-sm mt-1 dash-kpi-value" style="font-size: 1.65rem; font-weight: 800; letter-spacing: -0.02em;" data-vue-counter="{{ $totalSurat }}">
                                {{ number_format($totalSurat) }}
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card 2: Naskah Masuk (Sky Blue) -->
        <div class="col-6 col-xl-3">
            <a href="{{ route('surats.index', ['jenis_surat' => 'Masuk']) }}" class="text-decoration-none d-block h-100">
                <div class="card h-100 border-0 kpi-card kpi-accent-blue">
                    <div class="card-body px-3 px-md-4 py-3 d-flex align-items-center gap-3 dash-kpi-body">
                        <div class="rounded-4 d-flex align-items-center justify-content-center text-white flex-shrink-0 dash-kpi-icon" style="width: 50px; height: 50px; background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%); box-shadow: 0 8px 18px -6px rgba(59, 130, 246, 0.5);">
                            <i class="bi bi-box-arrow-in-left fs-4"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="small fw-medium text-truncate dash-kpi-label" style="font-size: 0.78rem; color: #4b5563;">Naskah Masuk</div>
                            <div class="fw-extrabold text-navy lh-sm mt-1 dash-kpi-value" style="font-size: 1.65rem; font-weight: 800; letter-spacing: -0.02em;" data-vue-counter="{{ $totalMasuk }}">
                                {{ number_format($totalMasuk) }}
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card 3: Naskah Keluar (Purple) -->
        <div class="col-6 col-xl-3">
            <a href="{{ route('surats.index', ['jenis_surat' => 'Keluar']) }}" class="text-decoration-none d-block h-100">
                <div class="card h-100 border-0 kpi-card kpi-accent-purple">
                    <div class="card-body px-3 px-md-4 py-3 d-flex align-items-center gap-3 dash-kpi-body">
                        <div class="rounded-4 d-flex align-items-center justify-content-center text-white flex-shrink-0 dash-kpi-icon" style="width: 50px; height: 50px; background: linear-gradient(135deg, #c084fc 0%, #9333ea 100%); box-shadow: 0 8px 18px -6px rgba(147, 51, 234, 0.5);">
                            <i class="bi bi-box-arrow-right fs-4"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="small fw-medium text-truncate dash-kpi-label" style="font-size: 0.78rem; color: #4b5563;">Naskah Keluar</div>
                            <div class="fw-extrabold text-navy lh-sm mt-1 dash-kpi-value" style="font-size: 1.65rem; font-weight: 800; letter-spacing: -0.02em;" data-vue-counter="{{ $totalKeluar }}">
                                {{ number_format($totalKeluar) }}
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card 4: Total Lembar Fisik (Emerald Green) -->
        <div class="col-6 col-xl-3">
            <a href="{{ route('surats.rekap-klasifikasi') }}" class="text-decoration-none d-block h-100">
                <div class="card h-100 border-0 kpi-card kpi-accent-green">
                    <div class="card-body px-3 px-md-4 py-3 d-flex align-items-center gap-3 dash-kpi-body">
                        <div class="rounded-4 d-flex align-items-center justify-content-center text-white flex-shrink-0 dash-kpi-icon" style="width: 50px; height: 50px; background: linear-gradient(135deg, #34d399 0%, #16a34a 100%); box-shadow: 0 8px 18px -6px rgba(22, 163, 74, 0.5);">
                            <i class="bi bi-file-earmark-fill fs-4"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="small fw-medium text-truncate dash-kpi-label" style="font-size: 0.78rem; color: #4b5563;">Total Lembar Fisik</div>
                            <div class="fw-extrabold text-navy lh-sm mt-1 dash-kpi-value" style="font-size: 1.65rem; font-weight: 800; letter-spacing: -0.02em;" data-vue-counter="{{ $totalLembar }}">
                                {{ number_format($totalLembar) }}
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- 3. VISUAL CHARTS (EXACT REFERENCE MATCH) -->
    <div class="row g-3">
        <!-- Left 8 cols: Tren Naskah Bulanan -->
        <div class="col-lg-8">
            <div class="card border-0 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <h6 class="fw-bold mb-0 text-navy" style="font-size: 1rem;">Tren Naskah Bulanan <span class="fw-normal small ms-1" style="color: #6b7280;">({{ $chartYear }})</span></h6>
                        <div class="d-flex align-items-center gap-3 small" style="font-size: 0.76rem; color: #4b5563;">
                            <span class="d-inline-flex align-items-center gap-1">
                                <span style="width: 9px; height: 9px; border-radius: 50%; background: #22c55e; display: inline-block;"></span> Masuk
                            </span>
                            <span class="d-inline-flex align-items-center gap-1">
                                <span style="width: 9px; height: 9px; border-radius: 50%; background: #2563eb; display: inline-block;"></span> Keluar
                            </span>
                        </div>
                    </div>
                    <div style="height: 235px; position: relative;">
                        <canvas id="monthlyTrendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right 4 cols: Distribusi Klasifikasi -->
        <div class="col-lg-4">
            <div class="card border-0 h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <h6 class="fw-bold mb-2 text-navy" style="font-size: 1rem;">Distribusi Klasifikasi</h6>
                    <div style="height: 175px; position: relative;" class="my-auto">
                        <canvas id="klasifikasiDoughnutChart"></canvas>
                    </div>
                    @php
                        $doughnutColors = ['#60a5fa', '#f59e0b', '#a855f7', '#f87171'];
                    @endphp
                    <div class="d-flex flex-wrap justify-content-center gap-3 pt-2" style="font-size: 0.75rem; color: #4b5563;">
                        @if(isset($klasifikasiDistribution) && $klasifikasiDistribution->count() > 0)
                            @foreach($klasifikasiDistribution as $kIdx => $item)
                                <span class="d-inline-flex align-items-center gap-1" title="{{ $item->deskripsi }} ({{ $item->surats_count }})">
                                    <span style="width: 9px; height: 9px; border-radius: 50%; background: {{ $doughnutColors[$kIdx % 4] }}; display: inline-block;"></span>
                                    <span>{{ $item->kode }}</span>
                                </span>
                            @endforeach
                        @else
                            <span class="text-muted small">Belum ada data klasifikasi</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. LOG NASKAH TERDAFTAR TERKINI -->
    <div class="card border-0 card-accent-colorful kardus-surface-card">
        <div class="card-body p-3 p-xl-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0 text-navy" style="font-size: 1.05rem; letter-spacing: -0.01em;">Log Naskah Terdaftar Terkini</h6>
                <a href="{{ route('surats.index') }}" class="text-decoration-none small fw-semibold text-emerald d-inline-flex align-items-center gap-1">
                    <span>Lihat Semua</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="table-responsive kardus-table-shell dash-recent-shell">
                <table class="table table-hover align-middle mb-0 dash-recent-table kardus-table-fixed" style="width: 100%;">
                    <colgroup>
                        <col style="width: 126px;">
                        <col style="width: 118px;">
                        <col>
                        <col style="width: 112px;">
                        <col style="width: 22%;">
                    </colgroup>
                    <thead>
                        <tr>
                            <th class="text-center">Nomor Agenda</th>
                            <th>Tanggal Surat</th>
                            <th>Perihal</th>
                            <th class="text-center">Jenis Surat</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                <tbody>
                    @forelse($recentSurats as $surat)
                        @php
                            $senderName = $surat->pegawai->nama ?? 'Instansi Eksternal';
                        @endphp
                        <tr>
                            <td class="text-center text-nowrap dash-cell-nomor">
                                <a href="{{ route('surats.show', $surat) }}" class="text-decoration-none d-inline-flex align-items-center justify-content-center fw-bold" style="min-width: 34px; height: 28px; padding: 0 10px; border-radius: 8px; background: #eef2ff; color: #3730a3; border: 1px solid #dbe4ff; font-size: 0.8rem;" title="{{ $surat->nomor_surat }}">
                                    {{ $surat->no_berkas }}
                                </a>
                            </td>
                            <td class="text-nowrap small dash-cell-tgl" style="color: #4b5563;">
                                {{ $surat->tanggal_surat->format('d/m/Y') }}
                            </td>
                            <td class="dash-cell-perihal">
                                <a href="{{ route('surats.show', $surat) }}" class="text-decoration-none small fw-medium text-truncate d-block" style="color: #111827;" title="{{ $surat->indeks_berkas }}">
                                    {{ $surat->indeks_berkas }}
                                </a>
                            </td>
                            <td class="text-center text-nowrap dash-cell-jenis">
                                @if($surat->jenis_surat === 'Masuk')
                                    <span class="badge badge-masuk" style="font-size: 0.68rem; padding: 4px 11px; letter-spacing: 0.03em;">
                                        MASUK
                                    </span>
                                @else
                                    <span class="badge badge-keluar" style="font-size: 0.68rem; padding: 4px 11px; letter-spacing: 0.03em;">
                                        KELUAR
                                    </span>
                                @endif
                            </td>
                            <td class="dash-cell-petugas">
                                <span class="small fw-medium text-navy text-truncate d-block" title="{{ $senderName }}">
                                    {{ $senderName }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr class="dash-empty-row">
                            <td colspan="5" class="text-center py-4 small" style="color: var(--text-muted);">Belum ada arsip surat terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctxMonthly = document.getElementById('monthlyTrendChart');
        if (ctxMonthly) {
            new Chart(ctxMonthly, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($months) !!},
                    datasets: [
                        {
                            label: 'Naskah Masuk',
                            data: {!! json_encode(array_values($monthlyMasuk)) !!},
                            backgroundColor: '#22c55e',
                            borderRadius: { topLeft: 5, topRight: 5 },
                            barPercentage: 0.72,
                            categoryPercentage: 0.68
                        },
                        {
                            label: 'Naskah Keluar',
                            data: {!! json_encode(array_values($monthlyKeluar)) !!},
                            backgroundColor: '#2563eb',
                            borderRadius: { topLeft: 5, topRight: 5 },
                            barPercentage: 0.72,
                            categoryPercentage: 0.68
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            border: { display: false },
                            ticks: { font: { family: "'Inter', sans-serif", size: 11 }, color: '#6b7280' }
                        },
                        y: {
                            beginAtZero: true,
                            border: { display: false },
                            ticks: { precision: 0, font: { family: "'Inter', sans-serif", size: 11 }, color: '#6b7280' },
                            grid: { color: '#f1f5f9' }
                        }
                    }
                }
            });
        }

        const ctxKlas = document.getElementById('klasifikasiDoughnutChart');
        if (ctxKlas) {
            const klasLabels = {!! json_encode(($klasifikasiDistribution ?? collect())->pluck('kode')->values()) !!};
            const klasValues = {!! json_encode(($klasifikasiDistribution ?? collect())->pluck('surats_count')->values()) !!};
            const hasData = klasValues.length > 0;

            new Chart(ctxKlas, {
                type: 'doughnut',
                data: {
                    labels: hasData ? klasLabels : ['Belum ada data'],
                    datasets: [{
                        data: hasData ? klasValues : [1],
                        backgroundColor: hasData
                            ? ['#60a5fa', '#f59e0b', '#a855f7', '#f87171']
                            : ['#e5e7eb'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }
    });
</script>
@endpush
