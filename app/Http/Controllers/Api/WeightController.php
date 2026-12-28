<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ScoringWeight;
use Illuminate\Http\Request;

class WeightController extends Controller
{
    public function show()
    {
        return ScoringWeight::current() + ['status' => 'active'];
    }

    public function update(Request $request)
    {
        $rule = ['required', 'numeric', 'between:0,1'];
        $data = $request->validate([
            'gap' => $rule, 'distance' => $rule, 'unreliability' => $rule, 'shortfall' => $rule,
        ]);
        abort_if(round(array_sum($data), 2) != 1, 422, 'Weights must add up to 1.');

        ScoringWeight::create($data);
        AuditLog::forceCreate([
            'user_id' => $request->user()->id, 'action' => 'weights.update', 'target_type' => 'weights',
            'details' => ['detail' => "{$data['gap']} / {$data['distance']} / {$data['unreliability']} / {$data['shortfall']}"],
            'created_at' => now(),
        ]);

        return $this->show(); // scores are calculated live, so they apply at once
    }
}
