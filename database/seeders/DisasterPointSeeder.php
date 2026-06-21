<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DisasterPointSeeder extends Seeder
{
    /**
     * Contoh data titik kejadian bencana
     * Koordinat mendekati lokasi nyata, bukan presisi lapangan
     * Untuk keperluan demo WebGIS
     */
    public function run(): void
    {
        $provinces = DB::table('provinces')
                        ->pluck('id', 'kode_wilayah');

        $points = [
            // [ nama_kejadian, jenis, tgl, korban, kerugian_juta,
            //   deskripsi, kode_provinsi, lng, lat ]

            // SUMATERA UTARA - Banjir (120 kejadian, terbanyak ke-2)
            [
                'Banjir Deli Serdang',
                'banjir',
                '2024-02-15',
                12, 5000,
                'Banjir merendam 500 rumah di kawasan Deli Serdang',
                '12', 98.6722, 3.5896
            ],
            [
                'Banjir Medan Utara',
                'banjir',
                '2024-03-10',
                0, 2500,
                'Genangan air setinggi 80cm di wilayah Medan Utara',
                '12', 98.6650, 3.6200
            ],

            // JAWA BARAT - Cuaca Ekstrem (193 kejadian, terbanyak nasional)
            [
                'Puting Beliung Bandung',
                'cuaca_ekstrem',
                '2024-01-20',
                3, 1200,
                'Angin puting beliung merusak atap 200 rumah',
                '32', 107.6191, -6.9175
            ],
            [
                'Banjir Karawang',
                'banjir',
                '2024-04-05',
                5, 3000,
                'Sungai Citarum meluap menggenangi lahan pertanian',
                '32', 107.3011, -6.3214
            ],
            [
                'Tanah Longsor Cianjur',
                'tanah_longsor',
                '2024-05-12',
                8, 4500,
                'Longsor menimpa 15 rumah di lereng perbukitan Cianjur',
                '32', 107.1428, -6.8216
            ],

            // JAWA TENGAH - Banjir + Cuaca Ekstrem
            [
                'Banjir Demak',
                'banjir',
                '2024-02-01',
                0, 8000,
                'Banjir besar merendam ribuan hektar sawah di Demak',
                '33', 110.6386, -6.8942
            ],
            [
                'Angin Kencang Semarang',
                'cuaca_ekstrem',
                '2024-01-15',
                1, 800,
                'Angin kencang merobohkan pohon dan tiang listrik',
                '33', 110.4203, -6.9932
            ],

            // JAWA TIMUR - Karhutla (145 kejadian)
            [
                'Karhutla Gunung Bromo',
                'kebakaran_hutan_lahan',
                '2024-07-20',
                0, 15000,
                'Kebakaran savana Bromo akibat kiriman api wisatawan',
                '35', 112.9503, -7.9425
            ],
            [
                'Banjir Pasuruan',
                'banjir',
                '2024-03-18',
                2, 2000,
                'Banjir merendam jalan utama Pasuruan',
                '35', 112.9061, -7.6453
            ],

            // SUMATERA SELATAN - Karhutla (192 kejadian, terbanyak nasional)
            [
                'Karhutla OKI Sumatera Selatan',
                'kebakaran_hutan_lahan',
                '2024-08-10',
                0, 25000,
                'Kebakaran gambut di OKI seluas ratusan hektar',
                '16', 105.3478, -3.4573
            ],
            [
                'Karhutla Musi Banyuasin',
                'kebakaran_hutan_lahan',
                '2024-08-25',
                0, 18000,
                'Lahan gambut terbakar di Musi Banyuasin',
                '16', 103.8869, -2.3530
            ],

            // BENGKULU - Gempa
            [
                'Gempa Bengkulu Utara',
                'gempa_bumi',
                '2024-06-15',
                0, 500,
                'Gempa M5.2 mengguncang Bengkulu Utara',
                '17', 102.0869, -3.0562
            ],

            // JAWA BARAT - Gempa
            [
                'Gempa Sukabumi',
                'gempa_bumi',
                '2024-09-03',
                1, 300,
                'Gempa M4.8 di Sukabumi, beberapa bangunan retak',
                '32', 106.9277, -6.9277
            ],

            // SULAWESI TENGAH - Banjir (85 kejadian)
            [
                'Banjir Palu',
                'banjir',
                '2024-04-22',
                3, 1500,
                'Banjir bandang dari Sungai Palu merendam permukiman',
                '72', 119.8707, -0.8917
            ],

            // SULAWESI SELATAN - Banjir + Cuaca Ekstrem
            [
                'Banjir Makassar',
                'banjir',
                '2024-02-28',
                0, 3500,
                'Genangan air di 10 kecamatan Kota Makassar',
                '73', 119.4327, -5.1477
            ],
            [
                'Puting Beliung Bone',
                'cuaca_ekstrem',
                '2024-03-05',
                2, 900,
                'Angin puting beliung menghancurkan rumah warga',
                '73', 120.3305, -4.5388
            ],

            // NUSA TENGGARA TIMUR - Erupsi + Cuaca Ekstrem
            [
                'Erupsi Gunung Lewotobi',
                'erupsi_gunung_api',
                '2024-11-04',
                10, 50000,
                'Erupsi Lewotobi Laki-laki menyebabkan ribuan pengungsi',
                '53', 122.7750, -8.5283
            ],

            // MALUKU UTARA - Erupsi Gunung Ibu
            [
                'Erupsi Gunung Ibu',
                'erupsi_gunung_api',
                '2024-05-18',
                0, 8000,
                'Gunung Ibu meletus dengan kolom abu setinggi 5km',
                '82', 127.6297, 1.4878
            ],

            // DKI JAKARTA - Banjir
            [
                'Banjir Jakarta Utara',
                'banjir',
                '2024-02-10',
                0, 5000,
                'Banjir rob dan hujan deras merendam Jakarta Utara',
                '31', 106.8451, -6.1235
            ],

            // KALIMANTAN TIMUR - Karhutla (107 kejadian)
            [
                'Karhutla Kutai Kartanegara',
                'kebakaran_hutan_lahan',
                '2024-09-15',
                0, 20000,
                'Kebakaran lahan gambut di Kutai Kartanegara meluas',
                '64', 116.9989, -0.4395
            ],

            // GORONTALO - Banjir
            [
                'Banjir Gorontalo Kota',
                'banjir',
                '2024-06-10',
                1, 800,
                'Banjir akibat luapan Danau Limboto',
                '75', 123.0609, 0.5436
            ],
        ];

        foreach ($points as $row) {
            $kode = $row[6];
            if (!isset($provinces[$kode])) {
                $this->command->warn("⚠️  Kode {$kode} tidak ditemukan");
                continue;
            }

            DB::table('disaster_points')->insert([
                'nama_kejadian'    => $row[0],
                'jenis_bencana'    => $row[1],
                'tanggal_kejadian' => $row[2],
                'jumlah_korban'    => $row[3],
                'kerugian_juta'    => $row[4],
                'deskripsi'        => $row[5],
                'province_id'      => $provinces[$kode],
                'foto'             => null,
                'status'           => 'aktif',
                'geom'             => DB::raw(
                    "ST_SetSRID(ST_MakePoint({$row[7]}, {$row[8]}), 4326)"
                ),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
        }

        $this->command->info('✅  DisasterPointSeeder: ' . count($points) . ' titik berhasil diinsert');
    }
}
