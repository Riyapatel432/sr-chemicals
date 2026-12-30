<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Seed all export locations (About Us cards + full dynamic location pages).
     */
    public function run(): void
    {
        $jsonPath = database_path('data/locations.json');
        if (!file_exists($jsonPath)) {
            $this->command?->warn('database/data/locations.json not found, skipping location seed.');
            return;
        }

        $locations = json_decode(file_get_contents($jsonPath), true);
        if (!is_array($locations)) {
            $this->command?->warn('Invalid database/data/locations.json format.');
            return;
        }

        foreach ($locations as $loc) {
            Location::updateOrCreate(
                ['slug' => $loc['slug']],
                $loc
            );
        }

        $this->command?->info('Seeded ' . count($locations) . ' dynamic export locations.');
    }
}
