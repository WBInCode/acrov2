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
                'name' => 'Acro',
                'description' => 'Akrobatyka – precyzja, siła i kontrola ciała. Treningi krok po kroku, budujące pewność siebie i bezpieczeństwo.',
                'icon' => '🤸',
            ],
            [
                'name' => 'Fit Kid',
                'description' => 'Akrobatyka, taniec i ekspresja sceniczna. Rozwój kondycji, kreatywności i charakteru dla najmłodszych.',
                'icon' => '🧒',
            ],
            [
                'name' => 'Taniec',
                'description' => 'Od technik podstawowych po choreografie sceniczne. Taniec jako narzędzie rozwoju emocji i wrażliwości.',
                'icon' => '💃',
            ],
            [
                'name' => 'Warsztaty szkoleniowe',
                'description' => 'Specjalistyczne zajęcia rozwijające technikę, świadomość ruchu i umiejętność pracy z emocjami. Prowadzone w duchu IMOPEKSIS.',
                'icon' => '📋',
            ],
            [
                'name' => 'Zajęcia wspierające',
                'description' => 'Fizjoterapia, psychologia, teatr — dbamy o ciało, emocje i ekspresję artystyczną.',
                'icon' => '🧘',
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
