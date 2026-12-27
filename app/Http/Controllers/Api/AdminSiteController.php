<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SiteResource;
use App\Models\AuditLog;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminSiteController extends Controller
{
    // GET /api/admin/sites  (includes archived ones)
    public function index(Request $request)
    {
        return Site::with(['waterPoints.statusReports', 'deliveries.confirmation'])
            ->orderBy('id')
            ->get()
            ->map(fn (Site $site) => (new SiteResource($site))->resolve($request)
                + ['archived' => $site->archived_at !== null]);
    }

    // PATCH /api/admin/sites/{slug}  body: { "archived": true }
    public function update(Request $request, string $slug)
    {
        $request->validate(['archived' => ['required', 'boolean']]);
        $archived = $request->boolean('archived');
        $site = Site::where('slug', $slug)->firstOrFail();

        // Transaction: both writes succeed, or neither does
        DB::transaction(function () use ($request, $site, $archived) {
            $site->forceFill(['archived_at' => $archived ? now() : null])->save();

            AuditLog::forceCreate([
                'user_id' => $request->user()->id,
                'action' => $archived ? 'site.archived' : 'site.restored',
                'target_type' => 'site',
                'target_id' => $site->slug,
                'details' => ['target' => ['en' => $site->name_en, 'ar' => $site->name_ar]],
                'created_at' => now(),
            ]);
        });

        return ['id' => $site->slug, 'archived' => $archived];
    }
}
