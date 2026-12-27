<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Site extends Model
{
    protected $fillable = [
        'slug', 'name_en', 'name_ar', 'area_en', 'area_ar',
        'households', 'avg_household_size', 'target_lpd',
        'distance_to_working_point_m', 'is_sample',
    ];

    protected function casts(): array
    {

        return [
            'avg_household_size' => 'float',
            'is_sample' => 'boolean',
            'archived_at' => 'datetime',
        ];
    }

    // Calculated, never stored (SRS FR-S1). Use it as $site->population
    protected function population(): Attribute
    {
        return Attribute::get(
            fn () => (int) round($this->households * $this->avg_household_size)
        );
    }

    public function waterPoints(): HasMany
    {
        return $this->hasMany(WaterPoint::class);
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class);
    }

    public function scoreSnapshots(): HasMany
    {
        return $this->hasMany(ScoreSnapshot::class);
    }
}
