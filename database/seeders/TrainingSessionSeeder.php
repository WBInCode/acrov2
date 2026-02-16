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
        $this->command->info('⏭ Pomijam tworzenie sesji treningowych - brak grup w systemie');
        $this->command->info('💡 Utworz grupy i sesje ręcznie przez panel admina');
    }
}
