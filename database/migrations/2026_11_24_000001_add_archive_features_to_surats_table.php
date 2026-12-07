<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surats', function (Blueprint $table) {
            $table->string('nomor_surat')->nullable()->after('no_berkas')->index();
            $table->string('file_path')->nullable()->after('keterangan');
            $table->string('file_original_name')->nullable()->after('file_path');
            $table->foreignId('created_by')->nullable()->after('file_original_name')->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->after('created_by')->constrained('users')->nullOnDelete();
        });

        // Backfill nomor_surat untuk data arsip yang sudah ada
        $rows = DB::table('surats')
            ->leftJoin('kode_klasifikasis', 'surats.kode_klasifikasi_id', '=', 'kode_klasifikasis.id')
            ->select('surats.id', 'surats.no_berkas', 'surats.tanggal_surat', 'kode_klasifikasis.kode')
            ->whereNull('surats.nomor_surat')
            ->get();

        foreach ($rows as $row) {
            $kode = $row->kode ?: '-';
            $nomor = $row->no_berkas ?? 0;
            $tahun = $row->tanggal_surat ? date('Y', strtotime($row->tanggal_surat)) : date('Y');
            DB::table('surats')
                ->where('id', $row->id)
                ->update(['nomor_surat' => "{$kode}/C.X.16/{$nomor}/{$tahun}"]);
        }
    }

    public function down(): void
    {
        Schema::table('surats', function (Blueprint $table) {
            $table->dropConstrainedForeignId('updated_by');
            $table->dropConstrainedForeignId('created_by');
            $table->dropColumn(['nomor_surat', 'file_path', 'file_original_name']);
        });
    }
};
