<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScoreSnapshot extends Model
{
    public $timestamps = false; // the table has calculated_at, not created_at/updated_at

    protected $fillable = ['site_id', 'inputs', 'weights', 'score', 'calculated_at'];

    protected function casts(): array
    {
        return [
            'inputs' => 'array',   // JSON in the database <-> PHP array in code
            'weights' => 'array',
            'calculated_at' => 'datetime',
        ];
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }
}
