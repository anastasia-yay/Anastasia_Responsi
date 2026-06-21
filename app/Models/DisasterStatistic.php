<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DisasterStatistic extends Model
{
    protected $table = 'disaster_statistics';

    protected $fillable = [
        'province_id', 'tahun',
        'banjir', 'cuaca_ekstrem', 'erupsi_gunung_api',
        'gelombang_pasang_abrasi', 'gempa_bumi',
        'kebakaran_hutan_lahan', 'kekeringan',
        'tanah_longsor', 'tsunami',
    ];

    protected $casts = [
        'tahun' => 'integer',
    ];

    // Jenis bencana untuk iterasi di blade
    public static array $jenisList = [
        'banjir'                  => 'Banjir',
        'cuaca_ekstrem'           => 'Cuaca Ekstrem',
        'erupsi_gunung_api'       => 'Erupsi Gunung Api',
        'gelombang_pasang_abrasi' => 'Gelombang Pasang & Abrasi',
        'gempa_bumi'              => 'Gempa Bumi',
        'kebakaran_hutan_lahan'   => 'Kebakaran Hutan & Lahan',
        'kekeringan'              => 'Kekeringan',
        'tanah_longsor'           => 'Tanah Longsor',
        'tsunami'                 => 'Tsunami',
    ];

    // Relasi ke provinsi
    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class, 'province_id');
    }

    // Hitung total di PHP jika kolom generated tidak tersedia
    public function getTotalKejadianAttribute(): int
    {
        return $this->banjir
             + $this->cuaca_ekstrem
             + $this->erupsi_gunung_api
             + $this->gelombang_pasang_abrasi
             + $this->gempa_bumi
             + $this->kebakaran_hutan_lahan
             + $this->kekeringan
             + $this->tanah_longsor
             + $this->tsunami;
    }
}
