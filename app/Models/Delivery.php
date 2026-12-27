<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Delivery extends Model
{
    protected $fillable = [
        'site_id', 'water_point_id', 'organization_id',
        'planned_liters', 'delivery_date',
    ];

    protected function casts(): array
    {
        return ['delivery_date' => 'date'];
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function waterPoint(): BelongsTo
    {
        return $this->belongsTo(WaterPoint::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    // at most one confirmation per delivery (unique index in the migration)
    public function confirmation(): HasOne
    {
        return $this->hasOne(DeliveryConfirmation::class);
    }
}
