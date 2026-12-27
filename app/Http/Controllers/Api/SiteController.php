<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SiteResource;
use App\Models\Site;

class SiteController extends Controller
{
    // GET /api/sites
    public function index()
    {
        return SiteResource::collection(
            Site::with($this->relations())->whereNull('archived_at')->orderBy('id')->get()
        );
    }

    // GET /api/sites/{slug}   (404 automatically when the slug doesn't exist)
    public function show(string $slug)
    {
        $site = Site::with($this->relations())->whereNull('archived_at')->where('slug', $slug)->firstOrFail();

        return new SiteResource($site);
    }

    // "Eager loading": fetch all related rows in a few queries, instead of
    // running new queries inside a loop (the "N+1 problem").
    private function relations(): array
    {
        return ['waterPoints.statusReports', 'deliveries.confirmation'];
    }
}
