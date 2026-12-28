<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Seeder;

// FAKE users for development only. Never use these passwords with real data.
class SampleUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('sample.password') ?? (app()->isProduction() ? null : 'password');
        abort_if($password === null, 500, 'Set SEED_PASSWORD first.');
        $orgId = Organization::first()?->id;
        $siteId = Site::where('slug', 'al-fajir')->value('id');

        // email, role, site, approved?
        $users = [
            ['admin@example.test', 'admin', null, true],
            ['ngo@example.test', 'ngo_user', null, true],
            ['focal@example.test', 'focal_person', $siteId, true],
            ['pending@example.test', 'field_coordinator', null, false],
        ];

        foreach ($users as [$email, $role, $site, $approved]) {
            $user = User::firstOrNew(['email' => $email]);
            if ($user->exists) continue; // never overwrite an existing account

            // forceFill: our own code may set role etc. A request form may not.
            $user->forceFill([
                'name' => 'Sample '.$role,
                'password' => $password, // hashed automatically by the model cast
                'role' => $role,
                'organization_id' => $orgId,
                'site_id' => $site,
                'approved_at' => $approved ? now() : null,
            ])->save();
        }

        // Gives the Approvals page a pending organization to show
        Organization::firstOrCreate(['name' => 'Sample Pending Group (FAKE)'], ['type' => 'local_group']);
    }
}
