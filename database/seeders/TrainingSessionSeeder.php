<?php

namespace Database\Seeders;

use App\Models\ClassType;
use App\Models\TrainingSession;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TrainingSessionSeeder extends Seeder
{
    public function run(): void
    {
        $coach = User::where('role', 'msc_moderator')->first();
        $classTypes = ClassType::all();
        
        if ($classTypes->isEmpty()) {
            $this->command->error('Brak typów zajęć! Uruchom najpierw ClassTypeSeeder.');
            return;
        }

        // Generuj sesje na bieżący tydzień
        $startOfWeek = Carbon::now()->startOfWeek(); // Poniedziałek
        $sessions = [];

        // Harmonogram tygodniowy
        $schedule = [
            // Poniedziałek
            ['day' => 0, 'start' => '16:00', 'end' => '17:30', 'type' => 'AKR'],
            ['day' => 0, 'start' => '17:30', 'end' => '19:00', 'type' => 'GIM'],
            ['day' => 0, 'start' => '19:00', 'end' => '20:30', 'type' => 'AKR+'],
            
            // Wtorek
            ['day' => 1, 'start' => '16:00', 'end' => '17:30', 'type' => 'TOR'],
            ['day' => 1, 'start' => '17:30', 'end' => '19:00', 'type' => 'PKR'],
            
            // Środa
            ['day' => 2, 'start' => '16:00', 'end' => '17:30', 'type' => 'AKR'],
            ['day' => 2, 'start' => '17:30', 'end' => '19:00', 'type' => 'GIM'],
            ['day' => 2, 'start' => '19:00', 'end' => '20:30', 'type' => 'AKR+'],
            
            // Czwartek
            ['day' => 3, 'start' => '16:00', 'end' => '17:30', 'type' => 'TOR'],
            ['day' => 3, 'start' => '17:30', 'end' => '19:00', 'type' => 'PKR'],
            
            // Piątek
            ['day' => 4, 'start' => '16:00', 'end' => '17:30', 'type' => 'AKR'],
            ['day' => 4, 'start' => '17:30', 'end' => '19:00', 'type' => 'GIM'],
            
            // Sobota
            ['day' => 5, 'start' => '10:00', 'end' => '12:00', 'type' => 'AKR+'],
            ['day' => 5, 'start' => '12:00', 'end' => '14:00', 'type' => 'TOR'],
        ];

        foreach ($schedule as $slot) {
            $classType = $classTypes->where('code', $slot['type'])->first();
            if (!$classType) continue;

            $date = $startOfWeek->copy()->addDays($slot['day']);
            
            TrainingSession::updateOrCreate(
                [
                    'class_type_id' => $classType->id,
                    'start_time' => $date->copy()->setTimeFromTimeString($slot['start']),
                ],
                [
                    'coach_id' => $coach?->id,
                    'end_time' => $date->copy()->setTimeFromTimeString($slot['end']),
                    'status' => 'scheduled',
                ]
            );
            $sessions[] = $slot;
        }

        $this->command->info('✅ Utworzono ' . count($sessions) . ' sesji treningowych na ten tydzień');
    }
}
