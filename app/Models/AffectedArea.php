<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AffectedArea extends Model
{
    protected $table = 'affected_areas';

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'geom', // Polygon WKT
    ];

    // Relasi ke user yang menginput data area terdampak
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
