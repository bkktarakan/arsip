<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Rekap Surat per Kode Klasifikasi | BKK Tarakan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        @page {
            size: portrait A4;
            margin: 15mm 12mm;
        }

        body {
            font-family: 'Inter', Arial, sans-serif;
            color: #0f172a;
            background: #f8fafc;
            margin: 0;
            padding: 20px;
            font-size: 11px;
            line-height: 1.4;
        }

        .no-print {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .btn {
            background: #1ec967;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
        }

        .btn-secondary {
            background: #ffffff;
            color: #1a2e66;
            border: 1px solid #d4def2;
        }

        .sheet {
            background: #fff;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        /* Kop Surat Resmi */
        .kop-surat {
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 16px;
            text-align: center;
        }

        .kop-surat h4 {
            margin: 0;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .kop-surat h3 {
            margin: 2px 0;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        .kop-surat p {
            margin: 2px 0 0;
            font-size: 10px;
            color: #475569;
        }

        .document-title {
            text-align: center;
            margin: 14px 0 18px;
        }

        .document-title h2 {
            margin: 0;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: underline;
        }

        .document-title .meta {
            font-size: 10px;
            color: #475569;
            margin-top: 4px;
        }

        /* Table Register */
        table.register-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 10px;
        }

        table.register-table th, 
        table.register-table td {
            border: 1px solid #334155;
            padding: 5px 7px;
            vertical-align: middle;
        }

        table.register-table th {
            background-color: #f1f5f9;
            text-align: center;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 9px;
        }

        .sub-header {
            background-color: #f8fafc;
            font-weight: 700;
            color: #0f172a;
        }

        /* Signature block */
        .signature-block {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
            page-break-inside: avoid;
        }

        .sig-box {
            text-align: center;
            width: 240px;
            font-size: 10.5px;
        }

        .sig-space {
            height: 55px;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .sheet {
                box-shadow: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <div>
            <strong>Rekapitulasi Surat per Kode Klasifikasi</strong>
            <span style="color: #64748b; margin-left: 8px;">
                {{ $totalKlasifikasiAktif }} Kode Aktif &bull; {{ $grandTotalSurat }} Berkas Terdata
            </span>
        </div>
        <div style="display: flex; gap: 8px;">
            <button onclick="window.print()" class="btn">
                Cetak Dokumen
            </button>
            <a href="{{ route('surats.rekap-klasifikasi') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

    <div class="sheet">

        <!-- Kop Surat -->
        <div class="kop-surat">
            <h4>Kementerian Kesehatan Republik Indonesia</h4>
            <h3>Direktorat Jenderal Pencegahan dan Pengendalian Penyakit</h3>
            <h3>Balai Kekarantinaan Kesehatan Kelas I Tarakan</h3>
            <p>Jalan Yos Sudarso No. 04, Lingkas Ujung, Tarakan, Kalimantan Utara 77126 &bull; Telp/Fax: (0551) 21156 &bull; Email: bkk.tarakan@kemkes.go.id</p>
        </div>

        <!-- Judul Laporan -->
        <div class="document-title">
            <h2>Rekapitulasi Berkas Arsip Surat Berdasarkan Kode Klasifikasi</h2>
            <div class="meta">
                Unit / Wilayah: <strong>{{ $selectedWilker ? $selectedWilker->nama : 'Seluruh Wilayah Kerja & Kantor Induk' }}</strong>
                @if(request('tanggal_dari') || request('tanggal_sampai'))
                    &bull; Periode: <strong>{{ request('tanggal_dari') ? \Carbon\Carbon::parse(request('tanggal_dari'))->format('d/m/Y') : 'Awal' }} s.d. {{ request('tanggal_sampai') ? \Carbon\Carbon::parse(request('tanggal_sampai'))->format('d/m/Y') : 'Sekarang' }}</strong>
                @endif
                &bull; Dicetak: <strong>{{ now()->translatedFormat('d F Y H:i') }} WITA</strong>
            </div>
        </div>

        <!-- Tabel Ringkasan -->
        <h4 style="margin: 12px 0 6px 0; font-size: 11px; text-transform: uppercase;">I. Ringkasan Volume per Kode Klasifikasi</h4>
        <table class="register-table">
            <thead>
                <tr>
                    <th style="width: 30px;">No</th>
                    <th style="width: 100px;">Kode Klasifikasi</th>
                    <th>Uraian / Pokok Masalah</th>
                    <th style="width: 65px;">Surat Masuk</th>
                    <th style="width: 65px;">Surat Keluar</th>
                    <th style="width: 75px;">Total Berkas</th>
                    <th style="width: 65px;">Fisik (Lbr)</th>
                    <th style="width: 55px;">Proporsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapData as $item)
                    @php
                        $persen = $grandTotalSurat > 0 ? round(($item->total_surat / $grandTotalSurat) * 100, 1) : 0;
                    @endphp
                    <tr>
                        <td style="text-align: center;">{{ $loop->iteration }}</td>
                        <td style="font-family: monospace; font-weight: bold; text-align: center;">{{ $item->kode }}</td>
                        <td>{{ $item->deskripsi }}</td>
                        <td style="text-align: center;">{{ $item->total_masuk }}</td>
                        <td style="text-align: center;">{{ $item->total_keluar }}</td>
                        <td style="text-align: center; font-weight: bold;">{{ $item->total_surat }}</td>
                        <td style="text-align: center;">{{ $item->total_lembar }}</td>
                        <td style="text-align: center;">{{ $persen }}%</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 15px;">Tidak ada data arsip untuk kriteria rekap ini.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background-color: #f1f5f9; font-weight: bold;">
                    <td colspan="3" style="text-align: right;">TOTAL KESELURUHAN:</td>
                    <td style="text-align: center;">{{ $grandTotalMasuk }}</td>
                    <td style="text-align: center;">{{ $grandTotalKeluar }}</td>
                    <td style="text-align: center;">{{ $grandTotalSurat }}</td>
                    <td style="text-align: center;">{{ $grandTotalLembar }}</td>
                    <td style="text-align: center;">100%</td>
                </tr>
            </tfoot>
        </table>

        <!-- Tabel Rincian Berkas per Kelompok Kode -->
        <h4 style="margin: 20px 0 6px 0; font-size: 11px; text-transform: uppercase;">II. Rincian Berkas Arsip per Kelompok Kode Klasifikasi</h4>
        <table class="register-table">
            <thead>
                <tr>
                    <th style="width: 65px;">No. Berkas</th>
                    <th style="width: 75px;">Tanggal</th>
                    <th>Indeks / Perihal</th>
                    <th style="width: 140px;">Pengirim</th>
                    <th style="width: 120px;">Wilayah Kerja</th>
                    <th style="width: 60px;">Jenis</th>
                    <th style="width: 85px;">Lokasi Fisik</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapData->filter(fn($k) => $k->total_surat > 0) as $item)
                    <tr class="sub-header">
                        <td colspan="7">
                            <strong>Klasifikasi {{ $item->kode }} &mdash; {{ $item->deskripsi }}</strong>
                            <span style="font-weight: normal; color: #475569; margin-left: 8px;">
                                ({{ $item->total_surat }} Berkas &bull; {{ $item->total_masuk }} Masuk, {{ $item->total_keluar }} Keluar)
                            </span>
                        </td>
                    </tr>
                    @foreach($item->surats as $surat)
                        <tr>
                            <td style="text-align: center; font-family: monospace; font-weight: bold;">{{ $surat->nomor_surat }}</td>
                            <td style="text-align: center;">{{ $surat->tanggal_surat->format('d/m/Y') }}</td>
                            <td>{{ $surat->indeks_berkas }}</td>
                            <td>{{ $surat->pegawai->nama ?? '-' }}</td>
                            <td>{{ $surat->wilayahKerja->nama }}</td>
                            <td style="text-align: center;">{{ $surat->jenis_surat }}</td>
                            <td style="text-align: center;">{{ $surat->no_filing_cabinet ?: '-' }} / {{ $surat->no_folder ?: '-' }}</td>
                        </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 15px;">Tidak ada rincian berkas ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Signature Block -->
        <div class="signature-block">
            <div class="sig-box">
                <div>Mengetahui,</div>
                <div><strong>Kepala Balai Kekarantinaan Kesehatan</strong></div>
                <div>Kelas I Tarakan</div>
                <div class="sig-space"></div>
                @if(!empty($kepalaBalai))
                    <div><strong>{{ $kepalaBalai->nama }}</strong></div>
                    <div>NIP. {{ $kepalaBalai->nip ?: '........................................' }}</div>
                @else
                    <div style="border-bottom: 1px solid #1e293b; width: 80%; margin: 0 auto;"></div>
                    <div style="margin-top: 4px;">NIP. ........................................</div>
                @endif
            </div>
            <div class="sig-box">
                <div>Tarakan, {{ now()->translatedFormat('d F Y') }}</div>
                <div><strong>Pengelola Arsip &amp; Persuratan</strong></div>
                <div>Tata Usaha BKK Kelas I Tarakan</div>
                <div class="sig-space"></div>
                @php
                    $namaPetugas = $petugasPenandatangan->nama ?? auth()->user()?->name;
                    $nipPetugas = $petugasPenandatangan->nip ?? null;
                @endphp
                @if($namaPetugas)
                    <div><strong>{{ $namaPetugas }}</strong></div>
                    <div>NIP. {{ $nipPetugas ?: '........................................' }}</div>
                @else
                    <div style="border-bottom: 1px solid #1e293b; width: 80%; margin: 0 auto;"></div>
                    <div style="margin-top: 4px;">NIP. ........................................</div>
                @endif
            </div>
        </div>

    </div>

</body>
</html>
