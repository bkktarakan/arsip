<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surats', function (Blueprint $table) {
            $table->id();
            $table->integer('no_berkas')->nullable();
            $table->date('tanggal_surat');
            $table->foreignId('wilayah_kerja_id')->constrained('wilayah_kerjas')->onDelete('cascade');
            $table->string('pencipta_surat')->nullable();
            $table->foreignId('kode_klasifikasi_id')->constrained('kode_klasifikasis')->onDelete('cascade');
            $table->text('indeks_berkas');
            $table->text('isi_ringkas')->nullable();
            $table->date('tanggal_surat_diterima')->nullable();
            $table->enum('tingkat_perkembangan', ['Asli', 'Copy', 'Salinan'])->default('Asli');
            $table->integer('jumlah_hal')->default(1);
            $table->string('no_filing_cabinet')->nullable();
            $table->string('no_folder')->nullable();
            $table->enum('sifat_surat', ['Biasa', 'Terbatas', 'Rahasia', 'Sangat Rahasia'])->default('Biasa');
            $table->enum('jenis_surat', ['Masuk', 'Keluar'])->default('Masuk');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};
