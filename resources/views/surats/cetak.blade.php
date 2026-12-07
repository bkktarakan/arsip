<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Buku Agenda Surat | BKK Tarakan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        @page {
            size: landscape A4;
            margin: 12mm 10mm;
        }

        body {
            font-family: 'Inter', Arial, sans-serif;
            color: #1e293b;
            background: #f8fafc;
            margin: 0;
            padding: 20px;
            font-size: 11px;
        }

        .no-print {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-radius: 12px;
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

        .kop-surat-img {
            display: block;
            margin: 0 auto;
            max-width: 100%;
            height: 84px;
            width: auto;
            object-fit: contain;
        }

        .document-title {
            text-align: center;
            margin: 14px 0;
        }

        .document-title h2 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: underline;
        }

        .document-title .meta {
            font-size: 10px;
            color: #64748b;
            margin-top: 4px;
        }

        /* Table Register */
        table.register-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 10.5px;
        }

        table.register-table th, 
        table.register-table td {
            border: 1px solid #334155;
            padding: 6px 8px;
            vertical-align: top;
        }

        table.register-table th {
            background-color: #f1f5f9;
            text-align: center;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 9.5px;
        }

        .badge-print {
            border: 1px solid #64748b;
            padding: 1px 5px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: 600;
            display: inline-block;
        }

        /* Signature block */
        .signature-block {
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
            page-break-inside: avoid;
        }

        .sig-box {
            text-align: center;
            width: 250px;
            font-size: 10.5px;
        }

        .sig-space {
            height: 60px;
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
            <strong>Rekap Register Buku Agenda Surat</strong>
            <span style="color: #64748b; margin-left: 8px;">Ditemukan {{ $surats->count() }} data berkas</span>
        </div>
        <div style="display: flex; gap: 8px;">
            <button onclick="window.print()" class="btn">
                <span>🖨️ Cetak Dokumen</span>
            </button>
            <button onclick="window.close()" class="btn btn-secondary">
                Tutup
            </button>
        </div>
    </div>

    <div class="sheet">
        <div class="document-title" style="margin-top: 0;">
            <h2>Buku Register Agenda Surat & Kearsipan</h2>
            <div class="meta">
                Jenis: <strong>{{ $request->jenis_surat ?: 'Semua (Masuk & Keluar)' }}</strong> | 
                Wilayah Kerja: <strong>{{ $selectedWilker ? $selectedWilker->nama : 'Semua Wilayah Kerja' }}</strong>
                @if($request->tanggal_dari || $request->tanggal_sampai)
                    | Periode: <strong>{{ $request->tanggal_dari ?: 'Awal' }} s/d {{ $request->tanggal_sampai ?: 'Sekarang' }}</strong>
                @endif
            </div>
        </div>

        <!-- Table Data -->
        <table class="register-table">
            <thead>
                <tr>
                    <th style="width: 58px;">Nomor Agenda</th>
                    <th style="width: 72px;">Tanggal Surat</th>
                    <th style="width: 78px;">Kode Klasifikasi</th>
                    <th>Indeks Berkas &amp; Isi Ringkas</th>
                    <th style="width: 95px;">Lokasi Arsip</th>
                    <th style="width: 32px;">Hal</th>
                    <th style="width: 52px;">Sifat</th>
                    <th style="width: 48px;">Jenis</th>
                    <th style="width: 95px;">Wilayah Kerja</th>
                    <th style="width: 115px;">Pencipta / Pengirim</th>
                </tr>
            </thead>
            <tbody>
                @forelse($surats as $index => $surat)
                    <tr>
                        <td style="text-align: center; font-weight: bold;">{{ $surat->no_berkas }}</td>
                        <td style="text-align: center;">{{ $surat->tanggal_surat->format('d/m/Y') }}</td>
                        <td style="text-align: center;">
                            <strong>{{ $surat->kodeKlasifikasi->kode }}</strong>
                        </td>
                        <td>
                            <strong>{{ $surat->indeks_berkas }}</strong>
                            @if($surat->isi_ringkas)
                                <br><span style="color: #475569;">{{ Str::limit($surat->isi_ringkas, 120) }}</span>
                            @endif
                        </td>
                        <td>
                            Cab: {{ $surat->no_filing_cabinet ?: '-' }}<br>
                            Laci: {{ $surat->no_laci ?: '-' }} &bull; Fld: {{ $surat->no_folder ?: '-' }}
                        </td>
                        <td style="text-align: center;">{{ $surat->jumlah_hal }}</td>
                        <td style="text-align: center;">{{ $surat->sifat_surat }}</td>
                        <td style="text-align: center;">
                            <span class="badge-print">{{ $surat->jenis_surat }}</span>
                        </td>
                        <td>{{ $surat->wilayahKerja->nama }}</td>
                        <td>
                            <strong>{{ $surat->pegawai->nama ?? '-' }}</strong>
                            @if($surat->pegawai?->jabatan)
                                <br><small style="color: #64748b;">{{ $surat->pegawai->jabatan }}</small>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align: center; padding: 20px;">Tidak ada data surat untuk kriteria cetak ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Signatures -->
        <div class="signature-block">
            <div class="sig-box">
                <div>Mengetahui,</div>
                <div><strong>Kepala Balai / Koordinator</strong></div>
                <div class="sig-space"></div>
                <div style="border-bottom: 1px solid #1e293b; width: 80%; margin: 0 auto;"></div>
                <div style="margin-top: 4px;">NIP. ........................................</div>
            </div>

            <div class="sig-box">
                <div>Tarakan, {{ now()->translatedFormat('d F Y') }}</div>
                <div><strong>Pengelola Arsip / Petugas Agenda</strong></div>
                <div class="sig-space"></div>
                <div style="border-bottom: 1px solid #1e293b; width: 80%; margin: 0 auto;"></div>
                <div style="margin-top: 4px;">NIP. ........................................</div>
            </div>
        </div>
    </div>

</body>
</html>
