<?php

namespace Database\Seeders;

use App\Models\ClassType;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    public function run(): void
    {
        $classTypes = ClassType::all();
        $users = User::where('role', 'msc_user')->get();

        if ($classTypes->isEmpty() || $users->isEmpty()) {
            $this->command->error('Brak danych! Uruchom najpierw ClassTypeSeeder i UserSeeder.');
            return;
        }

        $count = 0;

        // Przypisz każdego użytkownika do 1-3 losowych grup
        foreach ($users as $user) {
            $randomTypes = $classTypes->random(rand(1, 3));
            
            foreach ($randomTypes as $type) {
                Enrollment::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'class_type_id' => $type->id,
                    ],
                    [
                        'enrolled_at' => now()->subDays(rand(7, 90)),
                        'valid_until' => now()->addDays(rand(30, 180)),
                        'is_active' => true,
                    ]
                );
                $count++;
            }
        }

        $this->command->info('✅ Utworzono ' . $count . ' zapisów do grup');
        
        // Podsumowanie
        $this->command->table(
            ['Grupa', 'Liczba uczestników'],
            $classTypes->map(fn($t) => [$t->name, Enrollment::where('class_type_id', $t->id)->count()])->toArray()
        );
    }
}
