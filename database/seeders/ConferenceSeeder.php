<?php

namespace Database\Seeders;

use App\Models\Conference;
use Illuminate\Database\Seeder;

class ConferenceSeeder extends Seeder
{
    public function run(): void
    {
        Conference::factory()->createMany([
            [
                'title' => 'Future Web Architecture',
                'description' => 'A practical conference about scalable web systems, developer experience, and performance.',
                'speakers' => 'Emma Clarke, Noah Bennett',
                'conference_date' => now()->addDays(10)->toDateString(),
                'conference_time' => '10:00:00',
                'address' => 'Gedimino pr. 1',
                'city' => 'Vilnius',
                'capacity' => 120,
            ],
            [
                'title' => 'AI in Public Services',
                'description' => 'Discussions on responsible AI adoption, data quality, and public sector digitalization.',
                'speakers' => 'Sophie Martin, Daniel Green',
                'conference_date' => now()->addDays(25)->toDateString(),
                'conference_time' => '09:30:00',
                'address' => 'Laisves al. 15',
                'city' => 'Kaunas',
                'capacity' => 180,
            ],
            [
                'title' => 'Legacy Systems Summit',
                'description' => 'Review of modernization strategies, technical debt control, and gradual migration patterns.',
                'speakers' => 'Lucas White, Olivia Hall',
                'conference_date' => now()->subDays(20)->toDateString(),
                'conference_time' => '14:00:00',
                'address' => 'Taikos pr. 44',
                'city' => 'Klaipeda',
                'capacity' => 90,
            ],
        ]);
    }
}
