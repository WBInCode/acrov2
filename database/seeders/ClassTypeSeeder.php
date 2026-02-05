<?php

namespace Database\Seeders;

use App\Models\ClassType;
use Illuminate\Database\Seeder;

class ClassTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'name' => 'Akrobatyka',
                'code' => 'AKR',
                'color' => '#f59e0b',
                'capacity' => 12,
            ],
            [
                'name' => 'Gimnastyka Artystyczna',
                'code' => 'GIM',
                'color' => '#ec4899',
                'capacity' => 10,
            ],
            [
                'name' => 'Parkour',
                'code' => 'PKR',
                'color' => '#10b981',
                'capacity' => 15,
            ],
            [
                'name' => 'Trening Ogólnorozwojowy',
                'code' => 'TOR',
                'color' => '#3b82f6',
                'capacity' => 20,
            ],
            [
                'name' => 'Akrobatyka Zaawansowana',
                'code' => 'AKR+',
                'color' => '#d97706',
                'capacity' => 8,
            ],
        ];

        foreach ($types as $type) {
            ClassType::updateOrCreate(
                ['code' => $type['code']],
                $type
            );
        }

        $this->command->info('✅ Utworzono ' . count($types) . ' typów zajęć');
    }
}
