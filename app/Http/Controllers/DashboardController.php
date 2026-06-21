<?php

namespace App\Http\Controllers;

use App\Models\DisasterStatistic;
use App\Models\DisasterPoint;
use App\Models\EvacuationRoute;
use App\Models\AffectedArea;
use App\Models\Province;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Card Statistik Utama ─────────────────────────────────────
        $totalBencana = DisasterStatistic::where('tahun', 2024)
                            ->sum('total_kejadian');

        $totalBanjir  = DisasterStatistic::where('tahun', 2024)
                            ->sum('banjir');
        $totalLongsor = DisasterStatistic::where('tahun', 2024)
                            ->sum('tanah_longsor');
        $totalKarhutla= DisasterStatistic::where('tahun', 2024)
                            ->sum('kebakaran_hutan_lahan');
        $totalGempa   = DisasterStatistic::where('tahun', 2024)
                            ->sum('gempa_bumi');

        // ── Jumlah Data Spasial yang Diinput User ───────────────────
        $totalTitik   = DisasterPoint::count();
        $totalJalur   = EvacuationRoute::count();
        $totalArea    = AffectedArea::count();

        // ── 10 Provinsi dengan Kejadian Terbanyak ───────────────────
        // Digunakan untuk Bar Chart di dashboard
        $top10Provinsi = DB::table('disaster_statistics as ds')
            ->join('provinces as p', 'ds.province_id', '=', 'p.id')
            ->where('ds.tahun', 2024)
            ->select(
                'p.nama_provinsi',
                DB::raw('ds.total_kejadian as total')
            )
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // ── Distribusi per Jenis Bencana ─────────────────────────────
        // Digunakan untuk Pie Chart
        $perJenis = DB::table('disaster_statistics')
            ->where('tahun', 2024)
            ->select(
                DB::raw('SUM(banjir)                  as banjir'),
                DB::raw('SUM(cuaca_ekstrem)            as cuaca_ekstrem'),
                DB::raw('SUM(erupsi_gunung_api)        as erupsi_gunung_api'),
                DB::raw('SUM(gelombang_pasang_abrasi)  as gelombang_pasang_abrasi'),
                DB::raw('SUM(gempa_bumi)               as gempa_bumi'),
                DB::raw('SUM(kebakaran_hutan_lahan)    as kebakaran_hutan_lahan'),
                DB::raw('SUM(kekeringan)               as kekeringan'),
                DB::raw('SUM(tanah_longsor)            as tanah_longsor'),
                DB::raw('SUM(tsunami)                  as tsunami')
            )
            ->first();

        // ── Sebaran per Pulau ────────────────────────────────────────
        // Kelompokkan kode provinsi ke pulau
        $perPulau = $this->hitungPerPulau();

        return view('dashboard', compact(
            'totalBencana', 'totalBanjir', 'totalLongsor',
            'totalKarhutla', 'totalGempa',
            'totalTitik', 'totalJalur', 'totalArea',
            'top10Provinsi', 'perJenis', 'perPulau'
        ));
    }

    // ── Helper: Kelompokkan statistik per pulau ──────────────────────
    private function hitungPerPulau(): array
    {
        // Mapping kode provinsi ke pulau
        $peta = [
            'Sumatera'   => ['11','12','13','14','15','16','17','18','19','21'],
            'Jawa'       => ['31','32','33','34','35','36'],
            'Bali & NT'  => ['51','52','53'],
            'Kalimantan' => ['61','62','63','64','65'],
            'Sulawesi'   => ['71','72','73','74','75','76'],
            'Maluku'     => ['81','82'],
            'Papua'      => ['91','92','93','94','95','96'],
        ];

        $hasil = [];
        foreach ($peta as $pulau => $kodes) {
            $total = DB::table('disaster_statistics as ds')
                ->join('provinces as p', 'ds.province_id', '=', 'p.id')
                ->whereIn('p.kode_wilayah', $kodes)
                ->where('ds.tahun', 2024)
                ->sum('ds.total_kejadian');

            $hasil[$pulau] = $total;
        }

        return $hasil;
    }
}
