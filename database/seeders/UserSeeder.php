<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // HASŁA DO WSZYSTKICH KONT: Admin123!
        // (zahashowane w bazie przez bcrypt)
        
        $this->command->info('🔐 Tworę użytkowników testowych (hasło dla wszystkich: Admin123!)');

        // 1 ADMINISTRATOR
        User::updateOrCreate(
            ['email' => 'admin@acroclinic.pl'],
            [
                'first_name' => 'Admin',
                'last_name' => 'System',
                'password' => Hash::make('Admin123!'),
                'role' => 'msc_admin',
                'is_active' => true,
            ]
        );
        $this->command->info('✅ Admin: admin@acroclinic.pl');

        // 2 TRENERÓW (Moderators)
        User::updateOrCreate(
            ['email' => 'trener1@acroclinic.pl'],
            [
                'first_name' => 'Anna',
                'last_name' => 'Kowalska',
                'password' => Hash::make('Admin123!'),
                'role' => 'msc_moderator',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'trener2@acroclinic.pl'],
            [
                'first_name' => 'Piotr',
                'last_name' => 'Nowak',
                'password' => Hash::make('Admin123!'),
                'role' => 'msc_moderator',
                'is_active' => true,
            ]
        );
        $this->command->info('✅ Trenerzy: trener1@acroclinic.pl, trener2@acroclinic.pl');

        // 10 ZWYKŁYCH UŻYTKOWNIKÓW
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
        ];

        foreach ($participants as $i => $p) {
            $email = 'user' . ($i + 1) . '@acroclinic.pl';
            User::updateOrCreate(
                ['email' => $email],
                [
                    'first_name' => $p['first_name'],
                    'last_name' => $p['last_name'],
                    'password' => Hash::make('Admin123!'),
                    'role' => 'msc_user',
                    'is_active' => true,
                ]
            );
        }
        $this->command->info('✅ Użytkownicy: user1@acroclinic.pl - user10@acroclinic.pl');
        
        $this->command->info('');
        $this->command->info('📋 PODSUMOWANIE - utworzono 13 użytkowników:');
        $this->command->info('   👤 1 Admin: admin@acroclinic.pl');
        $this->command->info('   🏃 2 Trenerów: trener1@acroclinic.pl, trener2@acroclinic.pl');
        $this->command->info('   👥 10 Użytkowników: user1-user10@acroclinic.pl');
        $this->command->info('   🔑 Hasło dla wszystkich: Admin123!');
    }
}
