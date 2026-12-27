<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryConfirmation extends Model
{
    protected $fillable = [
        'delivery_id', 'confirmed_by', 'arrived',
        'received_liters', 'quality', 'confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'arrived' => 'boolean',
            'confirmed_at' => 'datetime',
        ];
    }

    public function delivery(): BelongsTo
    {
        return $this->belongsTo(Delivery::class);
    }

    public function confirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}
