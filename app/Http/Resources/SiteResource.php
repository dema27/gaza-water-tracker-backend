<?php

namespace App\Http\Resources;

use App\Services\NeedScoreCalculator;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SiteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // $this->resource is the Site model
        $score = app(NeedScoreCalculator::class)->calculate($this->resource);

        return [
            'id' => $this->slug,
            'isSample' => $this->is_sample,
            'name' => ['en' => $this->name_en, 'ar' => $this->name_ar],
            'area' => ['en' => $this->area_en, 'ar' => $this->area_ar],
            'households' => $this->households,
            'avgHouseholdSize' => $this->avg_household_size,
            'population' => $this->population,
            'targetLpd' => $this->target_lpd,
            'dailySupplyLiters' => $score['dailySupplyLiters'],
            'supplyLpd' => $score['supplyLpd'],
            'needScore' => $score['needScore'],
            'breakdown' => $score['breakdown'],
            'waterPoints' => $this->waterPoints->map(fn ($p) => [
                'id' => 'wp-'.$p->id,
                'type' => $p->type,
                'status' => $p->status,
                'trucksPerDay' => $p->trucks_per_day,
                'lastUpdateHours' => $p->status_updated_at
                    ? (int) floor((now()->timestamp - $p->status_updated_at->timestamp) / 3600)
                    : null,
            ])->values(),
            'deliveries' => $score['deliveries'],
        ];
    }
}
