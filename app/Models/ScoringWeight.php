<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScoringWeight extends Model
{
    protected $fillable = ['gap', 'distance', 'unreliability', 'shortfall'];

    protected function casts(): array
    {
        return array_fill_keys($this->fillable, 'float');
    }

    // Latest saved weights, or the defaults from config
    public static function current(): array
    {
        return static::latest('id')->first()?->only(['gap', 'distance', 'unreliability', 'shortfall'])
            ?? config('scoring.weights');
    }
}
