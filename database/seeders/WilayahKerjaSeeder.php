<?php

namespace Database\Seeders;

use App\Models\WilayahKerja;
use Illuminate\Database\Seeder;

class WilayahKerjaSeeder extends Seeder
{
    public function run(): void
    {
        $wilayahKerjas = [
            ['nama' => 'Kantor Induk', 'kode' => 'IDK'],
            ['nama' => 'Layanan Bandara Juwata Tarakan', 'kode' => 'BJT'],
            ['nama' => 'Layanan Pelabuhan Malundung', 'kode' => 'PMD'],
            ['nama' => 'Wilker Tanjung Selor', 'kode' => 'WTS'],
            ['nama' => 'Wilker Berau', 'kode' => 'WBR'],
            ['nama' => 'Wilker Bunyu', 'kode' => 'WBN'],
            ['nama' => 'Wilker Nunukan', 'kode' => 'WNN'],
            ['nama' => 'Wilker Sebatik', 'kode' => 'WSB'],
            ['nama' => 'Pos Malinau', 'kode' => 'PML'],
        ];

        foreach ($wilayahKerjas as $item) {
            WilayahKerja::updateOrCreate(
                ['nama' => $item['nama']],
                ['kode' => $item['kode']]
            );
        }
    }
}
