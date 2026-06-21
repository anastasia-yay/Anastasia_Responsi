<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DisasterStatisticSeeder extends Seeder
{
    /**
     * Data statistik bencana per provinsi tahun 2024
     * Sumber: BPS - Jumlah Kejadian Bencana Menurut Provinsi 2024
     *
     * Urutan kolom:
     * kode | banjir | cuaca_ekstrem | erupsi | gelombang_pasang |
     * gempa | karhutla | kekeringan | longsor | tsunami
     */
    public function run(): void
    {
        // Ambil mapping kode -> id dari tabel provinces
        $provinces = DB::table('provinces')
                        ->pluck('id', 'kode_wilayah');

        $data = [
            // kode  | banjir|cext|erupsi|gelombang|gempa|karhutla|kering|longsor|tsunami
            ['11',   47,  14,  0,  0,  0,  35,  1,  2,  0],
            ['12',  120,  43,  0,  0,  0, 170,  2, 15,  0],
            ['13',   64,  10,  3,  3,  0,   7,  1, 10,  0],
            ['14',   53,   2,  0,  2,  0,  10,  0,  1,  0],
            ['15',   44,   7,  0,  0,  0,  79,  0,  2,  0],
            ['16',   69,   9,  0,  0,  0, 192,  0,  1,  0],
            ['17',    9,   3,  0,  0,  1,   1,  0,  4,  0],
            ['18',   28,  24,  0,  0,  0,   7,  1,  0,  0],
            ['19',    2,   3,  0,  0,  0,  19,  0,  0,  0],
            ['21',    4,  16,  0,  0,  0,  58,  0,  1,  0],
            ['31',   17,   5,  0,  0,  0,   0,  0,  1,  0],
            ['32',  140, 193,  0,  1,  5,  16, 25, 77,  0],
            ['33',   78,  71,  0,  0,  3,  38, 22, 19,  0],
            ['34',    0,  38,  0,  0,  1,  15,  3,  5,  0],
            ['35',  121, 141,  0,  0,  2, 145, 11, 14,  0],
            ['36',   66,  17,  0,  0,  1,   4,  2,  7,  0],
            ['51',    2,  17,  0,  0,  1,  11,  0,  4,  0],
            ['52',   44,  17,  0,  2,  1,   3,  9,  1,  0],
            ['53',   13,  13,  3,  4,  0,  14,  1,  5,  0],
            ['61',   56,   3,  0,  0,  0,  10,  0,  0,  0],
            ['62',   39,   0,  0,  0,  0,  17,  0,  0,  0],
            ['63',   15,   4,  0,  0,  0,   6,  0,  1,  0],
            ['64',   29,   4,  0,  1,  0, 107,  0,  3,  0],
            ['65',    5,   0,  0,  0,  0,   3,  0,  2,  0],
            ['71',   17,   3,  1,  1,  0,   0,  0,  1,  0],
            ['72',   85,   4,  0,  0,  2,   2,  0,  1,  0],
            ['73',   91,  45,  0,  2,  0,   3, 10, 14,  0],
            ['74',   17,   3,  0,  0,  0,   0,  0,  0,  0],
            ['75',   31,   1,  0,  0,  0,   0,  1,  2,  0],
            ['76',   15,   4,  0,  0,  0,   0,  0,  3,  0],
            ['81',   18,  11,  0,  3,  0,   1,  0,  3,  0],
            ['82',   40,   6,  1,  3,  1,   0,  0,  4,  0],
            ['91',   15,   2,  0,  2,  0,   0,  0,  0,  0],
            ['92',   15,   0,  0,  2,  0,   0,  0,  1,  0],
            ['93',    2,   0,  0,  1,  0,   0,  0,  0,  0],
            ['94',    5,   0,  0,  0,  0,   0,  0,  0,  0],
            ['95',    0,   0,  0,  0,  0,   0,  0,  3,  0],
            ['96',    4,   0,  0,  0,  0,   0,  0,  0,  0],
        ];

        foreach ($data as $row) {
            $kode = $row[0];

            if (!isset($provinces[$kode])) {
                $this->command->warn("⚠️  Kode provinsi {$kode} tidak ditemukan, dilewati.");
                continue;
            }

            DB::table('disaster_statistics')->insert([
                'province_id'              => $provinces[$kode],
                'tahun'                    => 2024,
                'banjir'                   => $row[1],
                'cuaca_ekstrem'            => $row[2],
                'erupsi_gunung_api'        => $row[3],
                'gelombang_pasang_abrasi'  => $row[4],
                'gempa_bumi'               => $row[5],
                'kebakaran_hutan_lahan'    => $row[6],
                'kekeringan'               => $row[7],
                'tanah_longsor'            => $row[8],
                'tsunami'                  => $row[9],
                'created_at'               => now(),
                'updated_at'               => now(),
            ]);
        }

        $this->command->info('✅  DisasterStatisticSeeder: 38 record berhasil diinsert');
    }
}
