<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Province extends Model
{
    protected $table = 'provinces';

    protected $fillable = [
        'kode_wilayah',
        'nama_provinsi',
        'latitude',
        'longitude',
        'geom',
        'geom_polygon',
    ];

    // Relasi ke statistik bencana
    public function statistics(): HasMany
    {
        return $this->hasMany(DisasterStatistic::class, 'province_id');
    }

    // Relasi ke statistik tahun tertentu (default 2024)
    public function statistic2024(): HasOne
    {
        return $this->hasOne(DisasterStatistic::class, 'province_id')
                    ->where('tahun', 2024);
    }

    // Relasi ke titik bencana
    public function disasterPoints(): HasMany
    {
        return $this->hasMany(DisasterPoint::class, 'province_id');
    }

    // Relasi ke jalur evakuasi
    public function evacuationRoutes(): HasMany
    {
        return $this->hasMany(EvacuationRoute::class, 'province_id');
    }

    // Relasi ke area terdampak
    public function affectedAreas(): HasMany
    {
        return $this->hasMany(AffectedArea::class, 'province_id');
    }
}
