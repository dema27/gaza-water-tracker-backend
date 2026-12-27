<?php

namespace Database\Seeders;

use App\Models\Delivery;
use App\Models\Organization;
use App\Models\Site;
use Illuminate\Database\Seeder;

// FAKE SAMPLE DATA. Not real. Mirrors src/api/mock/sites.mock.js in the front end.
class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $org = Organization::create([
            'name' => 'Sample Organization (FAKE)',
            'type' => 'ngo',
            'approved_at' => now(),
        ]);

        foreach ($this->sites() as $data) {
            $site = Site::create($data['site']);

            foreach ($data['points'] as $p) {
                // Each history entry is [status, minutes ago]. The last one is the current status.
                $last = collect($p['history'])->last();

                $point = $site->waterPoints()->create([
                    'type' => $p['type'],
                    'status' => $last[0],
                    'trucks_per_day' => $p['trucks_per_day'],
                    'liters_per_delivery' => $p['liters_per_delivery'],
                    'status_updated_at' => now()->subMinutes($last[1]),
                ]);

                foreach ($p['history'] as [$status, $minutesAgo]) {
                    $point->statusReports()->create([
                        'status' => $status,
                        'verified' => true,
                        'reported_at' => now()->subMinutes($minutesAgo),
                    ]);
                }
            }

            // First water point of the site receives the logged deliveries.
            $firstPoint = $site->waterPoints()->first();

            for ($i = 0; $i < $data['logged']; $i++) {
                $delivery = Delivery::create([
                    'site_id' => $site->id,
                    'water_point_id' => $firstPoint->id,
                    'organization_id' => $org->id,
                    'planned_liters' => 10000,
                    'delivery_date' => now()->subDays($i + 1)->toDateString(),
                ]);

                if ($i < $data['confirmed']) {
                    $delivery->confirmation()->create([
                        'arrived' => true,
                        'received_liters' => 10000,
                        'quality' => 'clear',
                        'confirmed_at' => now()->subDays($i + 1),
                    ]);
                }
            }
        }
    }

    private function sites(): array
    {
        // Minutes: 20160 = 14 days, 15120 = 10.5 days, 10080 = 7 days, 5040 = 3.5 days
        return [
            [
                'site' => [
                    'slug' => 'al-fajir',
                    'name_en' => 'Al-Fajir',
                    'name_ar' => 'الفجر',
                    'area_en' => 'Sample area A (approximate)',
                    'area_ar' => 'منطقة تجريبية أ (تقريبي)',
                    'households' => 1200,
                    'avg_household_size' => 5,
                    'target_lpd' => 15,
                    'distance_to_working_point_m' => 700,
                    'is_sample' => true,
                ],
                // 2 points x 2 trucks x 10,000 L = 40,000 L/day. Down 3.5 of 14 days = 0.25
                'points' => [
                    [
                        'type' => 'truck', 'trucks_per_day' => 2, 'liters_per_delivery' => 10000,
                        'history' => [['working', 20160], ['broken', 15120], ['working', 10080], ['working', 300]],
                    ],
                    [
                        'type' => 'truck', 'trucks_per_day' => 2, 'liters_per_delivery' => 10000,
                        'history' => [['working', 20160], ['broken', 15120], ['working', 10080], ['working', 300]],
                    ],
                ],
                'logged' => 4,
                'confirmed' => 3,
            ],
            [
                'site' => [
                    'slug' => 'sample-b',
                    'name_en' => 'Sample Site B',
                    'name_ar' => 'موقع تجريبي ب',
                    'area_en' => 'Sample area B (approximate)',
                    'area_ar' => 'منطقة تجريبية ب (تقريبي)',
                    'households' => 1040,
                    'avg_household_size' => 5,
                    'target_lpd' => 15,
                    'distance_to_working_point_m' => 900,
                    'is_sample' => true,
                ],
                // 1 truck x 16,120 L. Broken for 8.4 of 14 days = 0.6. Last update 60 h ago.
                'points' => [
                    [
                        'type' => 'truck', 'trucks_per_day' => 1, 'liters_per_delivery' => 16120,
                        'history' => [['working', 20160], ['broken', 12096], ['broken', 3600]],
                    ],
                ],
                'logged' => 2,
                'confirmed' => 1,
            ],
            [
                'site' => [
                    'slug' => 'sample-c',
                    'name_en' => 'Sample Site C',
                    'name_ar' => 'موقع تجريبي ج',
                    'area_en' => 'Sample area C (approximate)',
                    'area_ar' => 'منطقة تجريبية ج (تقريبي)',
                    'households' => 480,
                    'avg_household_size' => 5,
                    'target_lpd' => 15,
                    'distance_to_working_point_m' => 400,
                    'is_sample' => true,
                ],
                // Reduced for 3.5 of 14 days = 0.25. Last update 72 h ago.
                'points' => [
                    [
                        'type' => 'well', 'trucks_per_day' => 1, 'liters_per_delivery' => 25200,
                        'history' => [['working', 20160], ['reduced', 5040], ['reduced', 4320]],
                    ],
                ],
                'logged' => 2,
                'confirmed' => 2,
            ],
        ];
    }
}
