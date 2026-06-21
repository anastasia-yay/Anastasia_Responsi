<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProvinceSeeder extends Seeder
{
    /**
     * Data provinsi Indonesia beserta koordinat centroid
     * Sumber: BPS Jumlah Kejadian Bencana 2024
     */
    public function run(): void
    {
        $provinces = [
            ['kode' => '11', 'nama' => 'Aceh',
             'lat' =>  4.6951, 'lng' =>  96.9103],
            ['kode' => '12', 'nama' => 'Sumatera Utara',
             'lat' =>  2.1154, 'lng' =>  99.8213],
            ['kode' => '13', 'nama' => 'Sumatera Barat',
             'lat' => -0.7399, 'lng' => 100.4410],
            ['kode' => '14', 'nama' => 'Riau',
             'lat' =>  0.5333, 'lng' => 101.4478],
            ['kode' => '15', 'nama' => 'Jambi',
             'lat' => -1.6101, 'lng' => 103.6131],
            ['kode' => '16', 'nama' => 'Sumatera Selatan',
             'lat' => -3.3194, 'lng' => 104.0957],
            ['kode' => '17', 'nama' => 'Bengkulu',
             'lat' => -3.7928, 'lng' => 102.2655],
            ['kode' => '18', 'nama' => 'Lampung',
             'lat' => -4.5586, 'lng' => 105.4068],
            ['kode' => '19', 'nama' => 'Kepulauan Bangka Belitung',
             'lat' => -2.7411, 'lng' => 106.4406],
            ['kode' => '21', 'nama' => 'Kepulauan Riau',
             'lat' =>  3.9457, 'lng' => 108.1429],
            ['kode' => '31', 'nama' => 'DKI Jakarta',
             'lat' => -6.2088, 'lng' => 106.8456],
            ['kode' => '32', 'nama' => 'Jawa Barat',
             'lat' => -6.8897, 'lng' => 107.6405],
            ['kode' => '33', 'nama' => 'Jawa Tengah',
             'lat' => -7.1509, 'lng' => 110.1403],
            ['kode' => '34', 'nama' => 'Daerah Istimewa Yogyakarta',
             'lat' => -7.7956, 'lng' => 110.3695],
            ['kode' => '35', 'nama' => 'Jawa Timur',
             'lat' => -7.2504, 'lng' => 112.7508],
            ['kode' => '36', 'nama' => 'Banten',
             'lat' => -6.4058, 'lng' => 106.0640],
            ['kode' => '51', 'nama' => 'Bali',
             'lat' => -8.3405, 'lng' => 115.0920],
            ['kode' => '52', 'nama' => 'Nusa Tenggara Barat',
             'lat' => -8.6529, 'lng' => 116.3249],
            ['kode' => '53', 'nama' => 'Nusa Tenggara Timur',
             'lat' => -10.1772, 'lng' => 123.6069],
            ['kode' => '61', 'nama' => 'Kalimantan Barat',
             'lat' =>  0.1218, 'lng' => 111.4730],
            ['kode' => '62', 'nama' => 'Kalimantan Tengah',
             'lat' => -1.6815, 'lng' => 113.3824],
            ['kode' => '63', 'nama' => 'Kalimantan Selatan',
             'lat' => -3.0926, 'lng' => 115.2838],
            ['kode' => '64', 'nama' => 'Kalimantan Timur',
             'lat' =>  0.5247, 'lng' => 117.1230],
            ['kode' => '65', 'nama' => 'Kalimantan Utara',
             'lat' =>  3.0731, 'lng' => 116.0414],
            ['kode' => '71', 'nama' => 'Sulawesi Utara',
             'lat' =>  1.4307, 'lng' => 124.8471],
            ['kode' => '72', 'nama' => 'Sulawesi Tengah',
             'lat' => -1.4300, 'lng' => 121.4456],
            ['kode' => '73', 'nama' => 'Sulawesi Selatan',
             'lat' => -3.6688, 'lng' => 119.9741],
            ['kode' => '74', 'nama' => 'Sulawesi Tenggara',
             'lat' => -4.1436, 'lng' => 122.1746],
            ['kode' => '75', 'nama' => 'Gorontalo',
             'lat' =>  0.5435, 'lng' => 123.0706],
            ['kode' => '76', 'nama' => 'Sulawesi Barat',
             'lat' => -2.8445, 'lng' => 119.2321],
            ['kode' => '81', 'nama' => 'Maluku',
             'lat' => -3.2385, 'lng' => 129.4922],
            ['kode' => '82', 'nama' => 'Maluku Utara',
             'lat' =>  1.5709, 'lng' => 127.8082],
            ['kode' => '91', 'nama' => 'Papua',
             'lat' => -2.5337, 'lng' => 138.0830],
            ['kode' => '92', 'nama' => 'Papua Barat',
             'lat' => -1.3361, 'lng' => 133.1747],
            ['kode' => '93', 'nama' => 'Papua Selatan',
             'lat' => -7.6711, 'lng' => 131.2757],
            ['kode' => '94', 'nama' => 'Papua Tengah',
             'lat' => -3.8549, 'lng' => 136.0142],
            ['kode' => '95', 'nama' => 'Papua Pegunungan',
             'lat' => -4.3924, 'lng' => 138.4683],
            ['kode' => '96', 'nama' => 'Papua Barat Daya',
             'lat' => -1.0156, 'lng' => 132.2680],
        ];

        foreach ($provinces as $prov) {
            DB::table('provinces')->insert([
                'kode_wilayah'  => $prov['kode'],
                'nama_provinsi' => $prov['nama'],
                'latitude'      => $prov['lat'],
                'longitude'     => $prov['lng'],
                // Insert geometri Point via ST_MakePoint
                'geom'          => DB::raw(
                    "ST_SetSRID(
                        ST_MakePoint({$prov['lng']}, {$prov['lat']}),
                        4326
                    )"
                ),
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }

        $this->command->info('✅  ProvinceSeeder: 38 provinsi berhasil diinsert');
    }
}
