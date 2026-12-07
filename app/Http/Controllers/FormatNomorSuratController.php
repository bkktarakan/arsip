<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\KodeKlasifikasi;
use Illuminate\Http\Request;

class FormatNomorSuratController extends Controller
{
    public function edit()
    {
        if (!auth()->check() || !auth()->user()->canManageFormatNomorSurat()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Fitur Pengaturan Format Nomor Surat hanya dapat diakses oleh Petugas Arsip dan Administrator.');
        }

        $setting = AppSetting::with('updater')->where('key', AppSetting::KEY_NOMOR_SURAT_FORMAT)->first();
        $currentFormat = $setting?->value ?: AppSetting::DEFAULT_NOMOR_SURAT_FORMAT;
        $defaultFormat = AppSetting::DEFAULT_NOMOR_SURAT_FORMAT;
        $sampleKodes = KodeKlasifikasi::orderBy('kode')->limit(12)->get(['kode', 'deskripsi']);

        return view('pengaturan.format-nomor', compact('setting', 'currentFormat', 'defaultFormat', 'sampleKodes'));
    }

    public function update(Request $request)
    {
        if (!auth()->check() || !auth()->user()->canManageFormatNomorSurat()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Fitur Pengaturan Format Nomor Surat hanya dapat diakses oleh Petugas Arsip dan Administrator.');
        }

        if ($request->boolean('reset_default')) {
            AppSetting::setValue(
                AppSetting::KEY_NOMOR_SURAT_FORMAT,
                AppSetting::DEFAULT_NOMOR_SURAT_FORMAT,
                auth()->id()
            );

            return redirect()
                ->route('format-nomor.edit')
                ->with('success', 'Format nomor surat berhasil dikembalikan ke pengaturan default.');
        }

        $validated = $request->validate([
            'format_nomor_surat' => [
                'required',
                'string',
                'max:120',
                'regex:/^[A-Za-z0-9\/\.\-_ \{\}]+$/',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $str = (string) $value;
                    if (!str_contains($str, '{no}') && !str_contains($str, '{no3}')) {
                        $fail('Format nomor surat wajib menyertakan variabel nomor urut {no} atau {no3}.');
                    }
                },
            ],
        ], [
            'format_nomor_surat.required' => 'Format nomor surat wajib diisi.',
            'format_nomor_surat.max' => 'Format nomor surat maksimal 120 karakter.',
            'format_nomor_surat.regex' => 'Format hanya boleh berisi huruf, angka, tanda /, ., -, _, spasi, serta variabel {kode}, {no}, {no3}, {tahun}, {bulan}, {bulan_romawi}.',
        ]);

        $cleanFormat = trim($validated['format_nomor_surat']);

        AppSetting::setValue(
            AppSetting::KEY_NOMOR_SURAT_FORMAT,
            $cleanFormat,
            auth()->id()
        );

        $contoh = AppSetting::formatNomorSurat('SR.04.02', 1, now(), $cleanFormat);

        return redirect()
            ->route('format-nomor.edit')
            ->with('success', "Format nomor surat berhasil disimpan. Contoh hasil: {$contoh}");
    }
}
