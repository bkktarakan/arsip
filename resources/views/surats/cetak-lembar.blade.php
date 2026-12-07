<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Disposisi Surat #{{ $surat->no_berkas }} | BKK Tarakan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        @page {
            size: portrait A4;
            margin: 15mm 15mm;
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
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border: 2px solid #0f172a;
        }

        .kop {
            text-align: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .kop h4 {
            margin: 0;
            font-size: 13px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .kop h3 {
            margin: 2px 0;
            font-size: 16px;
            text-transform: uppercase;
            font-weight: 800;
        }

        .kop p {
            margin: 0;
            font-size: 10px;
            color: #475569;
        }

        .title {
            text-align: center;
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin: 12px 0 16px;
            background: #f1f5f9;
            padding: 6px;
            border: 1px solid #334155;
        }

        table.form-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        table.form-table th, table.form-table td {
            border: 1px solid #334155;
            padding: 6px 10px;
            vertical-align: top;
            font-size: 11px;
        }

        table.form-table th {
            background-color: #f8fafc;
            width: 130px;
            font-weight: 600;
        }

        .disposisi-grid {
            display: flex;
            border: 1px solid #334155;
            margin-bottom: 14px;
        }

        .disposisi-col {
            flex: 1;
            padding: 10px;
        }

        .disposisi-col:first-child {
            border-right: 1px solid #334155;
        }

        .section-header {
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 8px;
            border-bottom: 1px dashed #94a3b8;
            padding-bottom: 4px;
        }

        .checkbox-item {
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .box {
            width: 13px;
            height: 13px;
            border: 1px solid #1e293b;
            display: inline-block;
        }

        .catatan-box {
            border: 1px solid #334155;
            min-height: 110px;
            padding: 10px;
            margin-bottom: 14px;
        }

        .footer-sig {
            display: flex;
            justify-content: flex-end;
            margin-top: 15px;
        }

        .sig {
            width: 250px;
            text-align: center;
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
                border: 2px solid #000;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <div>
            <strong>Lembar Disposisi / Kartu Kendali Surat #{{ $surat->no_berkas }}</strong>
        </div>
        <div style="display: flex; gap: 8px;">
            <button onclick="window.print()" class="btn">
                <span>🖨️ Cetak Lembar Disposisi</span>
            </button>
            <button onclick="window.close()" class="btn btn-secondary">
                Tutup
            </button>
        </div>
    </div>

    <div class="sheet">
        <div class="kop">
            <h4>Kementerian Kesehatan Republik Indonesia</h4>
            <h3>Balai Kekarantinaan Kesehatan Kelas I Tarakan</h3>
            <p>Jalan Kusuma Bangsa, Kota Tarakan, Kalimantan Utara</p>
        </div>

        <div class="title">
            LEMBAR DISPOSISI SURAT
        </div>

        <table class="form-table">
            <tr>
                <th>Nomor Surat</th>
                <td><strong>{{ $surat->nomor_surat }}</strong></td>
                <th style="width: 120px;">Jenis Surat</th>
                <td style="width: 180px;"><strong>SURAT {{ strtoupper($surat->jenis_surat) }}</strong></td>
            </tr>
            <tr>
                <th>Tanggal Surat</th>
                <td>{{ $surat->tanggal_surat->translatedFormat('d F Y') }}</td>
                <th>Tgl Diterima</th>
                <td>{{ $surat->tanggal_surat_diterima?->translatedFormat('d F Y') ?? '-' }}</td>
            </tr>
            <tr>
                <th>Wilayah Kerja</th>
                <td><strong>{{ $surat->wilayahKerja->nama }}</strong></td>
                <th>Sifat Surat</th>
                <td><strong>{{ strtoupper($surat->sifat_surat) }}</strong></td>
            </tr>
            <tr>
                <th>Pencipta / Pengirim</th>
                <td>{{ $surat->pegawai->nama ?? '-' }}</td>
                <th>Klasifikasi</th>
                <td><strong>{{ $surat->kodeKlasifikasi->kode }}</strong> ({{ $surat->kodeKlasifikasi->deskripsi }})</td>
            </tr>
            <tr>
                <th>Indeks / Perihal</th>
                <td colspan="3">
                    <strong>{{ $surat->indeks_berkas }}</strong>
                </td>
            </tr>
            <tr>
                <th>Isi Ringkas</th>
                <td colspan="3">
                    {!! nl2br(e($surat->isi_ringkas ?: '-')) !!}
                </td>
            </tr>
            <tr>
                <th>Lokasi Fisik Arsip</th>
                <td colspan="3">
                    Filing Cabinet: <strong>{{ $surat->no_filing_cabinet ?: '-' }}</strong> &bull; 
                    Laci: <strong>{{ $surat->no_laci ?: '-' }}</strong> &bull; 
                    Folder: <strong>{{ $surat->no_folder ?: '-' }}</strong> &bull; 
                    Jumlah Halaman: <strong>{{ $surat->jumlah_hal }} lembar ({{ $surat->tingkat_perkembangan }})</strong>
                </td>
            </tr>
        </table>

        <!-- Disposisi Options -->
        <div class="disposisi-grid">
            <div class="disposisi-col">
                <div class="section-header">DITERUSKAN KEPADA:</div>
                <div class="checkbox-item"><span class="box"></span> Kasubag Adum / Tata Usaha</div>
                <div class="checkbox-item"><span class="box"></span> Tim Kerja Pengendalian Karantina & Surveilans</div>
                <div class="checkbox-item"><span class="box"></span> Tim Kerja Pengendalian Risiko Lingkungan</div>
                <div class="checkbox-item"><span class="box"></span> Koordinator Wilayah Kerja Terkait</div>
                <div class="checkbox-item"><span class="box"></span> Bendahara Pengeluaran / Keuangan</div>
                <div class="checkbox-item"><span class="box"></span> Petugas Arsip / Pengelola Dokumen</div>
            </div>

            <div class="disposisi-col">
                <div class="section-header">PETUNJUK / INSTRUKSI:</div>
                <div class="checkbox-item"><span class="box"></span> Mohon ditindaklanjuti / selesaikan</div>
                <div class="checkbox-item"><span class="box"></span> Mohon pelajari & buat telaahan</div>
                <div class="checkbox-item"><span class="box"></span> Siapkan bahan rapat / koordinasi</div>
                <div class="checkbox-item"><span class="box"></span> Hadiri / wakili pimpinan</div>
                <div class="checkbox-item"><span class="box"></span> Untuk diketahui / arsip</div>
                <div class="checkbox-item"><span class="box"></span> Laporkan perkembangannya</div>
            </div>
        </div>

        <!-- Catatan Pimpinan -->
        <div class="catatan-box">
            <div class="section-header">CATATAN / INSTRUKSI KHUSUS PIMPINAN:</div>
        </div>

        <div class="footer-sig">
            <div class="sig">
                <div>Tarakan, .................................... {{ $surat->tanggal_surat?->year ?? date('Y') }}</div>
                <div style="font-weight: 700; margin-top: 4px;">Kepala Balai / Pejabat Berwenang</div>
                <div style="height: 65px;"></div>
                <div style="border-bottom: 1px solid #000; width: 85%; margin: 0 auto;"></div>
                <div style="margin-top: 4px;">NIP. ....................................................</div>
            </div>
        </div>
    </div>

</body>
</html>
