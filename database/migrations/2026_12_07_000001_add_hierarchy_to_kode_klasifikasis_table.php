<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kode_klasifikasis', function (Blueprint $table) {
            $table->string('kode_pokok', 20)->nullable()->after('kode');
            $table->string('pokok_masalah')->nullable()->after('kode_pokok');
            $table->string('kode_sub', 20)->nullable()->after('pokok_masalah');
            $table->string('sub_masalah')->nullable()->after('kode_sub');
            $table->string('kode_sub_sub', 30)->nullable()->after('sub_masalah');
            $table->string('sub_sub_masalah')->nullable()->after('kode_sub_sub');
        });

        // Backfill existing kode_klasifikasis records into 3-level hierarchy
        $knownPokokLabels = [
            'KP' => 'Kepegawaian',
            'KU' => 'Keuangan',
            'TU' => 'Ketatausahaan',
            'UM' => 'Umum',
            'SR' => 'Surveilans & Kekarantinaan',
            'KK' => 'Kekarantinaan Kesehatan',
            'HK' => 'Hukum',
            'PR' => 'Perencanaan',
            'KS' => 'Kesehatan',
            'PL' => 'Perlengkapan',
            'OT' => 'Organisasi dan Tata Laksana',
            'PW' => 'Pengawasan',
        ];

        $rows = DB::table('kode_klasifikasis')->get();
        foreach ($rows as $row) {
            $parts = array_values(array_filter(
                array_map('trim', explode('.', (string) $row->kode)),
                fn (string $p) => $p !== ''
            ));

            $kodePokok = isset($parts[0]) ? strtoupper($parts[0]) : null;
            $kodeSub = $parts[1] ?? null;
            $kodeSubSub = isset($parts[2])
                ? ($kodeSub . '.' . implode('.', array_slice($parts, 2)))
                : null;

            DB::table('kode_klasifikasis')
                ->where('id', $row->id)
                ->update([
                    'kode_pokok' => $kodePokok,
                    'pokok_masalah' => $kodePokok ? ($knownPokokLabels[$kodePokok] ?? null) : null,
                    'kode_sub' => $kodeSub,
                    'sub_masalah' => ($kodeSub && !$kodeSubSub) ? $row->deskripsi : null,
                    'kode_sub_sub' => $kodeSubSub,
                    'sub_sub_masalah' => $kodeSubSub ? $row->deskripsi : null,
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('kode_klasifikasis', function (Blueprint $table) {
            $table->dropColumn([
                'kode_pokok',
                'pokok_masalah',
                'kode_sub',
                'sub_masalah',
                'kode_sub_sub',
                'sub_sub_masalah',
            ]);
        });
    }
};
