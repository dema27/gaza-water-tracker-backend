<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StatusReport extends Model
{
    protected $fillable = [
        'water_point_id', 'status', 'queue_minutes', 'note',
        'reported_by', 'verified', 'reported_at',
    ];

    protected function casts(): array
    {
        return [
            'verified' => 'boolean',
            'reported_at' => 'datetime',
        ];
    }

    public function waterPoint(): BelongsTo
    {
        return $this->belongsTo(WaterPoint::class);
    }

    // the foreign key is "reported_by", not "reporter_id", so we name it
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}
