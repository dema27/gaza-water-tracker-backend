<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /* $this->call([SampleDataSeeder::class, SampleUserSeeder::class]); */
                if (\App\Models\Site::count() === 0) {
            $this->call(\Database\Seeders\SampleDataSeeder::class);
        }
        $this->call(\Database\Seeders\SampleUserSeeder::class);
    }
}
