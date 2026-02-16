<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    public function run(): void
    {
        $groups = Group::all();
        $users = User::where('role', 'msc_user')->get();

        if ($groups->isEmpty() || $users->isEmpty()) {
            $this->command->error('Brak danych! Uruchom najpierw UserSeeder i upewnij się, że masz grupy.');
            return;
        }

        $count = 0;

        // Przypisz każdego użytkownika do 1-3 losowych grup
        foreach ($users as $user) {
            $randomGroups = $groups->random(min(3, $groups->count()));
            $randomGroups = is_array($randomGroups) || $randomGroups instanceof \Traversable ? $randomGroups : [$randomGroups];
            
            foreach ($randomGroups as $group) {
                Enrollment::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'group_id' => $group->id,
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
        if ($count > 0) {
            $this->command->table(
                ['Grupa', 'Liczba uczestników'],
                $groups->map(fn($g) => [$g->name, Enrollment::where('group_id', $g->id)->count()])->toArray()
            );
        }
    }
}
