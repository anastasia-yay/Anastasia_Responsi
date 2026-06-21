<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\DisasterPoint;
use App\Models\EvacuationRoute;
use App\Models\AffectedArea;
use App\Models\Province;
use App\Models\DisasterStatistic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// ════════════════════════════════════════════════════════════════════
// API: GeoJSON Titik Bencana
// Endpoint: GET /api/disaster-points
// Filter opsional: ?jenis=banjir&province_id=12&tahun=2024
// ════════════════════════════════════════════════════════════════════

class DisasterPointApiController extends Controller
{
    public function geojson(Request $request)
    {
        $query = DB::table('disaster_points as dp')
            ->join('provinces as p', 'dp.province_id', '=', 'p.id')
            ->select(
                'dp.id', 'dp.nama_kejadian', 'dp.jenis_bencana',
                'dp.tanggal_kejadian', 'dp.jumlah_korban',
                'dp.kerugian_juta', 'dp.deskripsi', 'dp.foto',
                'p.nama_provinsi',
                DB::raw('ST_AsGeoJSON(dp.geom) as geometry')
            )
            ->whereNotNull('dp.geom');

        // Filter jenis bencana
        if ($request->filled('jenis')) {
            $query->where('dp.jenis_bencana', $request->jenis);
        }

        // Filter provinsi
        if ($request->filled('province_id')) {
            $query->where('dp.province_id', $request->province_id);
        }

        // Filter tahun dari tanggal kejadian
        if ($request->filled('tahun')) {
            $query->whereYear('dp.tanggal_kejadian', $request->tahun);
        }

        $data = $query->get();

        // Warna per jenis untuk dipakai di Leaflet
        $warna = DisasterPoint::$warna;

        $features = $data->map(function ($item) use ($warna) {
            return [
                'type'     => 'Feature',
                'geometry' => json_decode($item->geometry),
                'properties' => [
                    'id'            => $item->id,
                    'nama'          => $item->nama_kejadian,
                    'jenis'         => $item->jenis_bencana,
                    'tanggal'       => $item->tanggal_kejadian,
                    'korban'        => $item->jumlah_korban,
                    'kerugian'      => 'Rp ' . number_format($item->kerugian_juta * 1_000_000, 0, ',', '.'),
                    'deskripsi'     => $item->deskripsi,
                    'provinsi'      => $item->nama_provinsi,
                    'warna'         => $warna[$item->jenis_bencana] ?? '#888888',
                    'foto'          => $item->foto
                                        ? asset('storage/' . $item->foto)
                                        : null,
                    'edit_url'      => route('disaster-points.edit', $item->id),
                ],
            ];
        });

        return response()->json([
            'type'     => 'FeatureCollection',
            'features' => $features,
            'meta'     => [
                'total'  => $features->count(),
                'filter' => $request->only(['jenis', 'province_id', 'tahun']),
            ],
        ]);
    }
}


// ════════════════════════════════════════════════════════════════════
// API: GeoJSON Jalur Evakuasi
// Endpoint: GET /api/evacuation-routes
// ════════════════════════════════════════════════════════════════════

class EvacuationRouteApiController extends Controller
{
    public function geojson(Request $request)
    {
        $query = DB::table('evacuation_routes as er')
            ->join('provinces as p', 'er.province_id', '=', 'p.id')
            ->select(
                'er.id', 'er.nama_jalur', 'er.jenis_bencana',
                'er.status', 'er.panjang_km', 'er.keterangan',
                'p.nama_provinsi',
                // Hitung panjang dari geometri secara real-time
                DB::raw('ST_Length(er.geom::geography)/1000 as panjang_km_calc'),
                DB::raw('ST_AsGeoJSON(er.geom) as geometry')
            )
            ->whereNotNull('er.geom');

        if ($request->filled('jenis')) {
            $query->where('er.jenis_bencana', $request->jenis);
        }

        $data = $query->get();

        // Warna jalur berdasarkan status
        $warnaStatus = [
            'baik'  => '#2ecc71',
            'sedang'=> '#f39c12',
            'rusak' => '#e74c3c',
        ];

        $features = $data->map(function ($item) use ($warnaStatus) {
            return [
                'type'     => 'Feature',
                'geometry' => json_decode($item->geometry),
                'properties' => [
                    'id'       => $item->id,
                    'nama'     => $item->nama_jalur,
                    'jenis'    => $item->jenis_bencana,
                    'status'   => $item->status,
                    'panjang'  => round($item->panjang_km_calc, 2) . ' km',
                    'provinsi' => $item->nama_provinsi,
                    'warna'    => $warnaStatus[$item->status] ?? '#888',
                ],
            ];
        });

        return response()->json([
            'type'     => 'FeatureCollection',
            'features' => $features,
        ]);
    }
}


// ════════════════════════════════════════════════════════════════════
// API: GeoJSON Area Terdampak
// Endpoint: GET /api/affected-areas
// ════════════════════════════════════════════════════════════════════

class AffectedAreaApiController extends Controller
{
    public function geojson(Request $request)
    {
        $query = DB::table('affected_areas as aa')
            ->join('provinces as p', 'aa.province_id', '=', 'p.id')
            ->select(
                'aa.id', 'aa.nama_area', 'aa.jenis_bencana',
                'aa.tingkat_risiko', 'aa.deskripsi',
                'p.nama_provinsi',
                // Hitung luas dari geometri secara real-time (m²→ha)
                DB::raw('ST_Area(aa.geom::geography)/10000 as luas_ha_calc'),
                // Centroid untuk heatmap
                DB::raw('ST_X(ST_Centroid(aa.geom)) as centroid_lng'),
                DB::raw('ST_Y(ST_Centroid(aa.geom)) as centroid_lat'),
                DB::raw('ST_AsGeoJSON(aa.geom) as geometry')
            )
            ->whereNotNull('aa.geom');

        if ($request->filled('risiko')) {
            $query->where('aa.tingkat_risiko', $request->risiko);
        }

        $data = $query->get();

        // Warna per tingkat risiko (untuk choropleth-style polygon)
        $warnaRisiko = [
            'rendah' => '#FFFF00',
            'sedang' => '#FF7700',
            'tinggi' => '#FF0000',
        ];

        $features = $data->map(function ($item) use ($warnaRisiko) {
            return [
                'type'     => 'Feature',
                'geometry' => json_decode($item->geometry),
                'properties' => [
                    'id'           => $item->id,
                    'nama'         => $item->nama_area,
                    'jenis'        => $item->jenis_bencana,
                    'risiko'       => $item->tingkat_risiko,
                    'luas'         => round($item->luas_ha_calc, 2) . ' ha',
                    'provinsi'     => $item->nama_provinsi,
                    'warna'        => $warnaRisiko[$item->tingkat_risiko] ?? '#888',
                    'centroid_lng' => $item->centroid_lng,
                    'centroid_lat' => $item->centroid_lat,
                ],
            ];
        });

        return response()->json([
            'type'     => 'FeatureCollection',
            'features' => $features,
        ]);
    }
}


// ════════════════════════════════════════════════════════════════════
// API: Choropleth Provinsi
// Endpoint: GET /api/choropleth
// Digunakan untuk mewarnai polygon provinsi
// berdasarkan total kejadian bencana
// ════════════════════════════════════════════════════════════════════

class ChoroplethApiController extends Controller
{
    public function geojson(Request $request)
    {
        $tahun = $request->input('tahun', 2024);

        // Ambil polygon provinsi + statistik bencana
        $data = DB::table('provinces as p')
            ->leftJoin('disaster_statistics as ds', function ($join) use ($tahun) {
                $join->on('ds.province_id', '=', 'p.id')
                     ->where('ds.tahun', $tahun);
            })
            ->select(
                'p.id', 'p.kode_wilayah', 'p.nama_provinsi',
                DB::raw('COALESCE(ds.total_kejadian, 0) as total'),
                DB::raw('COALESCE(ds.banjir, 0)                 as banjir'),
                DB::raw('COALESCE(ds.cuaca_ekstrem, 0)           as cuaca_ekstrem'),
                DB::raw('COALESCE(ds.kebakaran_hutan_lahan, 0)   as karhutla'),
                DB::raw('COALESCE(ds.tanah_longsor, 0)           as longsor'),
                DB::raw('COALESCE(ds.gempa_bumi, 0)              as gempa'),
                // Centroid point untuk label & heatmap fallback
                DB::raw('ST_AsGeoJSON(p.geom) as geom_point'),
                // Polygon batas provinsi (jika sudah diisi via QGIS)
                DB::raw('ST_AsGeoJSON(p.geom_polygon) as geometry')
            )
            ->get();

        $features = $data->map(function ($item) use ($tahun) {
            return [
                'type'     => 'Feature',
                // Gunakan polygon jika ada, fallback ke null
                'geometry' => $item->geometry
                                ? json_decode($item->geometry)
                                : null,
                'properties' => [
                    'id'           => $item->id,
                    'kode'         => $item->kode_wilayah,
                    'nama'         => $item->nama_provinsi,
                    'total'        => (int)$item->total,
                    'banjir'       => (int)$item->banjir,
                    'cuaca_ekstrem'=> (int)$item->cuaca_ekstrem,
                    'karhutla'     => (int)$item->karhutla,
                    'longsor'      => (int)$item->longsor,
                    'gempa'        => (int)$item->gempa,
                    'tahun'        => $tahun,
                    // Centroid point untuk fallback heatmap
                    'geom_point'   => json_decode($item->geom_point),
                ],
            ];
        });

        return response()->json([
            'type'     => 'FeatureCollection',
            'features' => $features,
        ]);
    }
}


// ════════════════════════════════════════════════════════════════════
// API: Heatmap Data
// Endpoint: GET /api/heatmap
// Format: array of [lat, lng, intensity]
// ════════════════════════════════════════════════════════════════════

class HeatmapApiController extends Controller
{
        public function data(Request $request)
    {
        $jenis = $request->input('jenis');

        // Ambil dari titik kejadian yang diinput user
        $query = DB::table('disaster_points')
            ->select(
                DB::raw('ST_Y(geom) as lat'),
                DB::raw('ST_X(geom) as lng'),
                DB::raw('GREATEST(jumlah_korban::float / 10.0, 0.5) as intensity')
            )
            ->whereNotNull('geom');

        if ($jenis) {
            $query->where('jenis_bencana', $jenis);
        }

        $points = $query->get()
            ->map(fn($p) => [(float)$p->lat, (float)$p->lng, (float)$p->intensity])
            ->values();

        // Fallback ke data statistik BPS (pakai SUM kolom individual)
        // karena total_kejadian mungkin 0
        $fallback = DB::table('disaster_statistics as ds')
            ->join('provinces as p', 'ds.province_id', '=', 'p.id')
            ->where('ds.tahun', 2024)
            ->select(
                'p.latitude as lat',
                'p.longitude as lng',
                DB::raw('(ds.banjir + ds.cuaca_ekstrem + ds.erupsi_gunung_api +
                        ds.gelombang_pasang_abrasi + ds.gempa_bumi +
                        ds.kebakaran_hutan_lahan + ds.kekeringan +
                        ds.tanah_longsor + ds.tsunami)::float / 100.0 as intensity')
            )
            ->get()
            ->map(fn($p) => [(float)$p->lat, (float)$p->lng, max((float)$p->intensity, 0.1)])
            ->values();

        // Gabungkan titik user + data statistik provinsi
        $allPoints = $points->merge($fallback)->values();

        return response()->json($allPoints);
    }
}
