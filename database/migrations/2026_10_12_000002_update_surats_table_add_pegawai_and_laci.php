<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surats', function (Blueprint $table) {
            $table->foreignId('pegawai_id')->nullable()->after('wilayah_kerja_id')->constrained('pegawais')->nullOnDelete();
            $table->string('no_laci')->nullable()->after('no_filing_cabinet');
        });

        Schema::table('surats', function (Blueprint $table) {
            $table->dropColumn('pencipta_surat');
        });
    }

    public function down(): void
    {
        Schema::table('surats', function (Blueprint $table) {
            $table->string('pencipta_surat')->nullable()->after('wilayah_kerja_id');
        });

        Schema::table('surats', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pegawai_id');
            $table->dropColumn('no_laci');
        });
    }
};
