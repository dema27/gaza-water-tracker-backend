<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WaterPoint extends Model
{
    protected $fillable = [
        'site_id', 'type', 'status', 'trucks_per_day',
        'liters_per_delivery', 'status_updated_at',
    ];

    protected function casts(): array
    {
        return ['status_updated_at' => 'datetime'];
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function statusReports(): HasMany
    {
        return $this->hasMany(StatusReport::class);
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class);
    }
}
