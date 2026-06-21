<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AffectedArea extends Model
{
    protected $table = 'affected_areas';

    protected $fillable = [
        'nama_area', 'jenis_bencana', 'tingkat_risiko',
        'luas_ha', 'deskripsi', 'province_id', 'geom',
    ];

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class, 'province_id');
    }
}
