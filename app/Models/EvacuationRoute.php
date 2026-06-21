<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvacuationRoute extends Model
{
    protected $table = 'evacuation_routes';

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'geom', // LineString WKT
    ];

    // Relasi ke user yang menginput data jalur evakuasi
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
