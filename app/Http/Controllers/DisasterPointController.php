<?php

namespace App\Http\Controllers;

use App\Models\DisasterPoint;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DisasterPointController extends Controller
{
    // ── INDEX ────────────────────────────────────────────────────────
    public function index()
    {
        $disasters = DisasterPoint::with('province')
                        ->latest()
                        ->paginate(15);

        return view('disaster.index', compact('disasters'));
    }

    // ── CREATE ───────────────────────────────────────────────────────
    public function create()
    {
        $provinces = Province::orderBy('nama_provinsi')->get();
        $jenis     = DisasterPoint::$warna; // array jenis bencana
        return view('disaster.create', compact('provinces', 'jenis'));
    }

    // ── STORE ────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'nama_kejadian'    => 'required|string|max:150',
            'jenis_bencana'    => 'required|in:' . implode(',', array_keys(DisasterPoint::$warna)),
            'tanggal_kejadian' => 'required|date',
            'jumlah_korban'    => 'required|integer|min:0',
            'kerugian_juta'    => 'required|integer|min:0',
            'province_id'      => 'required|exists:provinces,id',
            'geom'             => 'required|string', // WKT dari Leaflet
            'foto'             => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi'        => 'nullable|string',
        ]);

        // Upload foto jika ada
        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')
                            ->store('disaster', 'public');
        }

        // Simpan ke DB — geom dari WKT Leaflet
        DisasterPoint::create([
            'nama_kejadian'    => $request->nama_kejadian,
            'jenis_bencana'    => $request->jenis_bencana,
            'tanggal_kejadian' => $request->tanggal_kejadian,
            'jumlah_korban'    => $request->jumlah_korban,
            'kerugian_juta'    => $request->kerugian_juta,
            'province_id'      => $request->province_id,
            'foto'             => $foto,
            'deskripsi'        => $request->deskripsi,
            'status'           => 'aktif',
            'geom'             => DB::raw(
                "ST_GeomFromText('{$request->geom}', 4326)"
            ),
        ]);

        return redirect()
            ->route('disaster-points.index')
            ->with('success', 'Data kejadian bencana berhasil ditambahkan');
    }

    // ── EDIT ─────────────────────────────────────────────────────────
    public function edit($id)
    {
        // Ambil koordinat dalam format WKT + X/Y terpisah
        // agar bisa di-load kembali ke Leaflet Marker
        $disaster = DisasterPoint::selectRaw(
            "disaster_points.*,
             ST_AsText(geom)  AS geom_wkt,
             ST_X(geom)       AS lng,
             ST_Y(geom)       AS lat"
        )->findOrFail($id);

        $provinces = Province::orderBy('nama_provinsi')->get();
        $jenis     = DisasterPoint::$warna;

        return view('disaster.edit', compact('disaster', 'provinces', 'jenis'));
    }

    // ── UPDATE ───────────────────────────────────────────────────────
    public function update(Request $request, $id)
    {
        $disaster = DisasterPoint::findOrFail($id);

        $request->validate([
            'nama_kejadian'    => 'required|string|max:150',
            'jenis_bencana'    => 'required',
            'tanggal_kejadian' => 'required|date',
            'jumlah_korban'    => 'required|integer|min:0',
            'kerugian_juta'    => 'required|integer|min:0',
            'province_id'      => 'required|exists:provinces,id',
            'geom'             => 'required|string',
            'foto'             => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Ganti foto jika ada upload baru
        if ($request->hasFile('foto')) {
            if ($disaster->foto) {
                Storage::disk('public')->delete($disaster->foto);
            }
            $disaster->foto = $request->file('foto')
                                      ->store('disaster', 'public');
        }

        $disaster->nama_kejadian    = $request->nama_kejadian;
        $disaster->jenis_bencana    = $request->jenis_bencana;
        $disaster->tanggal_kejadian = $request->tanggal_kejadian;
        $disaster->jumlah_korban    = $request->jumlah_korban;
        $disaster->kerugian_juta    = $request->kerugian_juta;
        $disaster->province_id      = $request->province_id;
        $disaster->deskripsi        = $request->deskripsi;
        $disaster->geom             = DB::raw(
            "ST_GeomFromText('{$request->geom}', 4326)"
        );
        $disaster->save();

        return redirect()
            ->route('disaster-points.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    // ── DESTROY ──────────────────────────────────────────────────────
    public function destroy($id)
    {
        $disaster = DisasterPoint::findOrFail($id);

        // Hapus foto dari storage
        if ($disaster->foto) {
            Storage::disk('public')->delete($disaster->foto);
        }

        $disaster->delete();

        return redirect()
            ->route('disaster-points.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
