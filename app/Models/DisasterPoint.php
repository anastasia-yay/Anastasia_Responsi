<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DisasterPoint extends Model
{
    protected $table = 'disaster_points';

    protected $fillable = [
        'nama_kejadian', 'jenis_bencana', 'tanggal_kejadian',
        'jumlah_korban', 'kerugian_juta', 'foto',
        'deskripsi', 'status', 'province_id', 'geom',
    ];

    protected $casts = [
        'tanggal_kejadian' => 'date',
    ];

    // Warna marker per jenis bencana (untuk Leaflet)
    public static array $warna = [
        'banjir'                  => '#3498db',
        'cuaca_ekstrem'           => '#9b59b6',
        'erupsi_gunung_api'       => '#e74c3c',
        'gelombang_pasang_abrasi' => '#1abc9c',
        'gempa_bumi'              => '#e67e22',
        'kebakaran_hutan_lahan'   => '#c0392b',
        'kekeringan'              => '#f39c12',
        'tanah_longsor'           => '#795548',
        'tsunami'                 => '#2980b9',
    ];

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class, 'province_id');
    }

    // Accessor untuk URL foto
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto
            ? asset('storage/' . $this->foto)
            : null;
    }

    // Format kerugian rupiah
    public function getKerugianRupiahAttribute(): string
    {
        return 'Rp ' . number_format($this->kerugian_juta * 1_000_000, 0, ',', '.');
    }
}
