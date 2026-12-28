<?php

namespace App\Services;

use App\Models\Site;
use App\Models\WaterPoint;
use Carbon\CarbonInterface;

class NeedScoreCalculator
{
    /**
     * Returns the calculated parts of the API contract for one site.
     */
    public function calculate(Site $site): array
    {
        // Load the related rows once, so we don't run one query per water point.
        $site->loadMissing(['waterPoints.statusReports', 'deliveries.confirmation']);
        $now = now();

        $dailySupply = $this->dailySupplyLiters($site);
        $population = $site->population;
        $supplyLpd = $population > 0 ? $dailySupply / $population : 0;
        $deliveries = $this->deliveryCounts($site);

        $values = [
            'gap' => $this->gap($supplyLpd, $site->target_lpd),
            'distance' => $this->distance($site),
            'unreliability' => $this->unreliability($site, $now),
            'shortfall' => $this->shortfall($deliveries['logged'], $deliveries['confirmed']),
        ];

        $weights = \App\Models\ScoringWeight::current();
        $total = 0;
        $breakdown = [];

        foreach ($values as $key => $value) {
            $total += $weights[$key] * $value;
            $breakdown[] = [
                'key' => $key,
                'value' => round($value, 2),
                'weight' => $weights[$key],
            ];
        }

        return [
            'dailySupplyLiters' => $dailySupply,
            'supplyLpd' => round($supplyLpd, 2),
            'needScore' => (int) round(100 * $total),
            'breakdown' => $breakdown,
            'deliveries' => $deliveries,
        ];
    }

    // PLACEHOLDER (agreed earlier): trucks per day x litres per delivery.
    // Later this will use confirmed volumes (SRS FR-D5). It counts every water
    // point whatever its status, to match the mock data.
    private function dailySupplyLiters(Site $site): int
    {
        return (int) $site->waterPoints->sum(
            fn ($point) => $point->trucks_per_day * $point->liters_per_delivery
        );
    }

    // G = max(0, 1 - supply / target)
    private function gap(float $supplyLpd, int $targetLpd): float
    {
        if ($targetLpd <= 0) {
            return 0.0;
        }

        return max(0.0, 1 - $supplyLpd / $targetLpd);
    }

    // D = min(1, distance / reference distance). A missing distance counts as 0.
    private function distance(Site $site): float
    {
        $meters = $site->distance_to_working_point_m ?? 0;

        return min(1.0, $meters / config('scoring.reference_distance_m'));
    }

    // R = average over the site's water points of the share of the window not working
    private function unreliability(Site $site, CarbonInterface $now): float
    {
        if ($site->waterPoints->isEmpty()) {
            return 1.0; // no water point at all
        }

        return (float) $site->waterPoints->avg(
            fn ($point) => $this->downShare($point, $now)
        );
    }

    // Walk through the status history and add up how long the point was working.
    private function downShare(WaterPoint $point, CarbonInterface $now): float
    {
        $nowTs = $now->timestamp;
        $windowStart = $now->copy()->subDays(config('scoring.window_days'))->timestamp;

        $reports = $point->statusReports->sortBy('reported_at')->values();

        // The status in force when the window began = the last report before it
        $status = $reports
            ->last(fn ($r) => $r->reported_at->timestamp <= $windowStart)
            ?->status;

        $inWindow = $reports->filter(fn ($r) => $r->reported_at->timestamp > $windowStart);

        $cursor = $windowStart;
        $known = 0; // seconds we know the status of
        $down = 0;  // seconds not working

        foreach ($inWindow as $report) {
            $until = $report->reported_at->timestamp;

            if ($status !== null) {
                $known += $until - $cursor;
                if (! $this->isWorking($status)) {
                    $down += $until - $cursor;
                }
            }

            $cursor = $until;
            $status = $report->status;
        }

        // The last stretch: from the latest change until now
        if ($status !== null) {
            $known += $nowTs - $cursor;
            if (! $this->isWorking($status)) {
                $down += $nowTs - $cursor;
            }
        }

        // No history at all: fall back to the point's current status
        if ($known === 0) {
            return $this->isWorking($point->status) ? 0.0 : 1.0;
        }

        return $down / $known;
    }

    private function isWorking(?string $status): bool
    {
        return in_array($status, config('scoring.working_statuses'), true);
    }

    // "Confirmed" = the focal person answered that the water arrived.
    private function deliveryCounts(Site $site): array
    {
        return [
            'logged' => $site->deliveries->count(),
            'confirmed' => $site->deliveries
                ->filter(fn ($d) => $d->confirmation?->arrived === true)
                ->count(),
        ];
    }

    // C = 1 - confirmed / logged (0 when nothing has been logged yet)
    private function shortfall(int $logged, int $confirmed): float
    {
        return $logged === 0 ? 0.0 : 1 - $confirmed / $logged;
    }
}
