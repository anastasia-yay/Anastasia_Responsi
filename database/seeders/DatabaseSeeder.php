<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Urutan seeder PENTING karena ada foreign key
     * provinces harus diisi dulu sebelum yang lain
     */
    public function run(): void
    {
        $this->call([
            // 1. Master data provinsi (FK utama)
            ProvinceSeeder::class,

            // 2. Statistik bencana per provinsi (butuh province_id)
            DisasterStatisticSeeder::class,

            // 3. Titik kejadian bencana (butuh province_id)
            DisasterPointSeeder::class,

            // 4. Jalur evakuasi & area terdampak
            //    diisi manual via form WebGIS
            //    karena butuh Leaflet Draw untuk input geometri
        ]);
    }
}
