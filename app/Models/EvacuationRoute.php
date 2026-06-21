<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvacuationRoute extends Model
{
    protected $table = 'evacuation_routes';

    protected $fillable = [
        'nama_jalur', 'jenis_bencana', 'status',
        'panjang_km', 'keterangan', 'province_id', 'geom',
    ];

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class, 'province_id');
    }
}
