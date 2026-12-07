<?php

namespace Database\Seeders;

use App\Models\KodeKlasifikasi;
use App\Models\Pegawai;
use App\Models\Surat;
use App\Models\User;
use App\Models\WilayahKerja;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $induk = WilayahKerja::firstOrCreate(['nama' => 'INDUK'], ['kode' => 'IDK']);
        $sebatik = WilayahKerja::firstOrCreate(['nama' => 'Wilker Sebatik'], ['kode' => 'WSB']);
        $pelabuhan = WilayahKerja::firstOrCreate(['nama' => 'Wilker Pelabuhan Laut Tarakan'], ['kode' => 'WPL']);
        $bandara = WilayahKerja::firstOrCreate(['nama' => 'Wilker Bandara Juwata Tarakan'], ['kode' => 'WBJ']);
        $nunukan = WilayahKerja::firstOrCreate(['nama' => 'Wilker Nunukan'], ['kode' => 'WNN']);

        $sr0402 = KodeKlasifikasi::firstOrCreate(['kode' => 'SR.04.02'], ['deskripsi' => 'Surat Tugas Pemeriksaan Kapal']);
        $ku0201 = KodeKlasifikasi::firstOrCreate(['kode' => 'KU.02.01'], ['deskripsi' => 'Nota Dinas / Lembur']);
        $um0101 = KodeKlasifikasi::firstOrCreate(['kode' => 'UM.01.01'], ['deskripsi' => 'Surat Edaran / Informasi Umum']);
        $tu0202 = KodeKlasifikasi::firstOrCreate(['kode' => 'TU.02.02'], ['deskripsi' => 'Undangan Kedinasan & Rapat']);
        $kk0103 = KodeKlasifikasi::firstOrCreate(['kode' => 'KK.01.03'], ['deskripsi' => 'Pengawasan Kekarantinaan Kesehatan']);

        $aryanti = Pegawai::firstOrCreate(['nama' => 'dr. Aryanti, MM, MKM'], [
            'nip' => '197508122002122001',
            'jabatan' => 'Kepala Balai',
            'wilayah_kerja_id' => $induk->id,
        ]);
        $sukri = Pegawai::firstOrCreate(['nama' => 'Sukri, S.ST'], [
            'nip' => '198205102008011005',
            'jabatan' => 'Koordinator Wilayah Kerja',
            'wilayah_kerja_id' => $sebatik->id,
        ]);
        $adhy = Pegawai::firstOrCreate(['nama' => 'Adhy Prasetyo, S.Tr.Kes'], [
            'nip' => '199103142019031002',
            'jabatan' => 'Staf Pengendalian Karantina & Surveilans',
            'wilayah_kerja_id' => $pelabuhan->id,
        ]);
        $salim = Pegawai::firstOrCreate(['nama' => 'Salim Akhmadi, SKM'], [
            'nip' => '198709212010121003',
            'jabatan' => 'Epidemiolog Kesehatan Ahli Muda',
            'wilayah_kerja_id' => $pelabuhan->id,
        ]);
        $habibah = Pegawai::firstOrCreate(['nama' => 'Nur Habibah Fatma Bakhtiar, A.Md.Kes'], [
            'nip' => '199604182020122007',
            'jabatan' => 'Sanitarian Pelaksana',
            'wilayah_kerja_id' => $bandara->id,
        ]);

        // Link existing surats
        Surat::where('no_berkas', 2)->update(['pegawai_id' => $adhy->id]);
        Surat::where('no_berkas', 3)->update(['pegawai_id' => $aryanti->id]);
        Surat::where('no_berkas', 4)->update(['pegawai_id' => $sukri->id]);
        Surat::where('no_berkas', 5)->update(['pegawai_id' => $sukri->id]);
        Surat::where('no_berkas', 6)->update(['pegawai_id' => $sukri->id]);

        // Ensure we have a few more sample records if count is small
        if (Surat::count() <= 5) {
            Surat::firstOrCreate(['no_berkas' => 7], [
                'tanggal_surat' => '2026-01-05',
                'wilayah_kerja_id' => $pelabuhan->id,
                'pegawai_id' => $salim->id,
                'kode_klasifikasi_id' => $sr0402->id,
                'indeks_berkas' => 'Pemeriksaan Kekarantinaan Kapal TB. TRANS PACIFIC 09',
                'isi_ringkas' => 'Penerbitan Surat Persetujuan Karantina Kesehatan (Port Health Quarantine Clearance) Kapal TB. TRANS PACIFIC 09 tiba dari Tawau, Sabah.',
                'tanggal_surat_diterima' => '2026-01-05',
                'tingkat_perkembangan' => 'Asli',
                'jumlah_hal' => 2,
                'no_filing_cabinet' => 'Lemari A1',
                'no_laci' => 'Laci 02',
                'no_folder' => 'F-04',
                'sifat_surat' => 'Biasa',
                'jenis_surat' => 'Keluar',
                'keterangan' => 'Arsip operasional wilker pelabuhan',
            ]);

            Surat::firstOrCreate(['no_berkas' => 8], [
                'tanggal_surat' => '2026-01-08',
                'wilayah_kerja_id' => $induk->id,
                'pegawai_id' => $aryanti->id,
                'kode_klasifikasi_id' => $tu0202->id,
                'indeks_berkas' => 'Undangan Rapat Koordinasi Kesiapsiagaan Pos Lintas Batas',
                'isi_ringkas' => 'Undangan Rapat Koordinasi Penguatan Pintu Masuk Negara di Wilayah Perbatasan RI-Malaysia bersama stakeholder maritim dan karantina.',
                'tanggal_surat_diterima' => '2026-01-09',
                'tingkat_perkembangan' => 'Asli',
                'jumlah_hal' => 3,
                'no_filing_cabinet' => 'Lemari B2',
                'no_laci' => 'Laci 01',
                'no_folder' => 'F-12',
                'sifat_surat' => 'Terbatas',
                'jenis_surat' => 'Keluar',
                'keterangan' => 'Disertai lampiran susunan acara & daftar undangan',
            ]);
        }

        // Seed default users for multi-role access
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@bkk-tarakan.go.id',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'pegawai_id' => null,
            ]
        );

        User::updateOrCreate(
            ['username' => 'petugas'],
            [
                'name' => 'Petugas Arsip BKK',
                'email' => 'petugas@bkk-tarakan.go.id',
                'password' => Hash::make('password'),
                'role' => 'petugas_arsip',
                'pegawai_id' => null,
            ]
        );

        User::updateOrCreate(
            ['username' => 'pegawai'],
            [
                'name' => 'dr. Aryanti, MM, MKM',
                'email' => 'pegawai@bkk-tarakan.go.id',
                'password' => Hash::make('password'),
                'role' => 'pegawai',
                'pegawai_id' => $aryanti->id,
            ]
        );

        User::updateOrCreate(
            ['username' => 'adhy'],
            [
                'name' => 'Adhy Prasetyo, S.Tr.Kes',
                'email' => 'adhy@bkk-tarakan.go.id',
                'password' => Hash::make('password'),
                'role' => 'pegawai',
                'pegawai_id' => $adhy->id,
            ]
        );
    }
}
