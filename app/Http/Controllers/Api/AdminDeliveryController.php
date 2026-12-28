<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Delivery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDeliveryController extends Controller
{
    // GET /api/admin/deliveries  (newest first)
    public function index()
    {
        return Delivery::with(['site', 'organization', 'confirmation'])
            ->orderByDesc('delivery_date')
            ->orderByDesc('id')
            ->get()
            ->map(function (Delivery $d) {
                $c = $d->confirmation;
                // null = not confirmed yet; "did not arrive" = 0 litres
                $received = $c === null ? null : ($c->arrived ? $c->received_liters : 0);
                $org = $d->organization->name;

                return [
                    'id' => 'dl-'.$d->id,
                    'siteId' => $d->site->slug,
                    'siteName' => ['en' => $d->site->name_en, 'ar' => $d->site->name_ar],
                    'organization' => ['en' => $org, 'ar' => $org],
                    'date' => $d->delivery_date->toIso8601ZuluString(),
                    'plannedLiters' => $d->planned_liters,
                    'receivedLiters' => $received,
                    'reviewed' => $d->reviewed_at !== null,
                    // FR-D3: more than 20% away from the plan
                    'flagged' => $received !== null && $d->planned_liters > 0
                        && abs($received - $d->planned_liters) / $d->planned_liters > 0.2,
                ];
            });
    }

    // POST /api/admin/deliveries/dl-5/review
    public function review(Request $request, string $id)
    {
        $delivery = Delivery::with('site')->findOrFail((int) str_replace('dl-', '', $id));

        DB::transaction(function () use ($request, $delivery) {
            $delivery->forceFill(['reviewed_at' => now()])->save();

            AuditLog::forceCreate([
                'user_id' => $request->user()->id,
                'action' => 'delivery.reviewed',
                'target_type' => 'delivery',
                'target_id' => (string) $delivery->id,
                'details' => ['target' => [
                    'en' => $delivery->site->name_en,
                    'ar' => $delivery->site->name_ar,
                ]],
                'created_at' => now(),
            ]);
        });

        return ['id' => 'dl-'.$delivery->id, 'reviewed' => true];
    }
}
