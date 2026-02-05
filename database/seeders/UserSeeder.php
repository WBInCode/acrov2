<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@acroclinic.pl'],
            [
                'first_name' => 'Jan',
                'last_name' => 'Kowalski',
                'password' => Hash::make('password'),
                'role' => 'msc_admin',
                'is_active' => true,
            ]
        );

        // Trener (Moderator)
        User::updateOrCreate(
            ['email' => 'trener@acroclinic.pl'],
            [
                'first_name' => 'Anna',
                'last_name' => 'Nowak',
                'password' => Hash::make('password'),
                'role' => 'msc_moderator',
                'is_active' => true,
            ]
        );

        // Uczestnicy testowi
        $participants = [
            ['first_name' => 'Mateusz', 'last_name' => 'Wiśniewski'],
            ['first_name' => 'Julia', 'last_name' => 'Kowalczyk'],
            ['first_name' => 'Kacper', 'last_name' => 'Wójcik'],
            ['first_name' => 'Zuzanna', 'last_name' => 'Kamińska'],
            ['first_name' => 'Michał', 'last_name' => 'Lewandowski'],
            ['first_name' => 'Amelia', 'last_name' => 'Zielińska'],
            ['first_name' => 'Filip', 'last_name' => 'Szymański'],
            ['first_name' => 'Lena', 'last_name' => 'Woźniak'],
            ['first_name' => 'Szymon', 'last_name' => 'Dąbrowski'],
            ['first_name' => 'Maja', 'last_name' => 'Kozłowska'],
            ['first_name' => 'Aleksander', 'last_name' => 'Jankowski'],
            ['first_name' => 'Hanna', 'last_name' => 'Mazur'],
        ];

        foreach ($participants as $p) {
            $email = strtolower($p['first_name']) . '.' . strtolower($p['last_name']) . '@test.pl';
            User::updateOrCreate(
                ['email' => $email],
                [
                    'first_name' => $p['first_name'],
                    'last_name' => $p['last_name'],
                    'password' => Hash::make('password'),
                    'role' => 'msc_user',
                    'is_active' => true,
                ]
            );
        }

        $this->command->info('✅ Utworzono ' . (count($participants) + 2) . ' użytkowników');
    }
}
