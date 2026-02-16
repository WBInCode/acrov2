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
                'description' => 'Zajęcia akrobatyczne dla wszystkich poziomów zaawansowania',
                'icon' => '🤸',
            ],
            [
                'name' => 'Gimnastyka Artystyczna',
                'description' => 'Zajęcia gimnastyki artystycznej z elementami akrobatyki',
                'icon' => '🤸‍♀️',
            ],
            [
                'name' => 'Parkour',
                'description' => 'Trening parkour i freerunning',
                'icon' => '🏃',
            ],
            [
                'name' => 'Trening Ogólnorozwojowy',
                'description' => 'Kompleksowy trening rozwoju fizycznego',
                'icon' => '💪',
            ],
            [
                'name' => 'Akrobatyka Zaawansowana',
                'description' => 'Zaawansowane zajęcia akrobatyczne dla doświadczonych uczestników',
                'icon' => '⭐',
            ],
        ];

        foreach ($types as $type) {
            ClassType::updateOrCreate(
                ['name' => $type['name']],
                $type
            );
        }

        $this->command->info('✅ Utworzono ' . count($types) . ' typów zajęć');
    }
}
