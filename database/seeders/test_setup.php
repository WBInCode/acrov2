<?php

use App\Models\User;
use App\Models\Group;
use App\Models\ClassType;
use App\Models\Document;
use App\Models\Child;
use App\Models\ChildEnrollment;
use App\Models\Enrollment;

// 1. Utwórz grupy testowe
$types = ClassType::all();
foreach ($types as $type) {
    Group::firstOrCreate(
        ['name' => $type->name . ' - Grupa A'],
        ['class_type_id' => $type->id, 'color' => '#D4AF37', 'capacity' => 20, 'code' => strtoupper(substr($type->name,0,3)) . 'A']
    );
}
echo 'Grupy: ' . Group::count() . PHP_EOL;

// 2. Przypisz user1 do 2 grup
$user1 = User::where('email','user1@acroclinic.pl')->first();
if ($user1) {
    $groups = Group::take(2)->get();
    foreach ($groups as $g) {
        Enrollment::firstOrCreate(
            ['user_id' => $user1->id, 'group_id' => $g->id],
            ['is_active' => true, 'enrolled_at' => now()->subDays(30)]
        );
    }
    echo 'User1 zapisany do ' . $user1->enrollments()->count() . ' grup' . PHP_EOL;
}

// 3. Utwórz dokumenty testowe
Document::firstOrCreate(['title' => 'Deklaracja uczestnictwa'], [
    'description' => 'Deklaracja przystąpienia do zajęć. Wymagana dla każdego uczestnika.',
    'category' => 'declaration', 'is_active' => true,
]);
Document::firstOrCreate(['title' => 'Zgoda na przetwarzanie wizerunku'], [
    'description' => 'Zgoda na wykorzystanie zdjęć i nagrań z zajęć w celach promocyjnych.',
    'category' => 'declaration', 'is_active' => true,
]);
Document::firstOrCreate(['title' => 'Karta zdrowia dziecka'], [
    'description' => 'Formularz informacji zdrowotnych — alergie, przeciwwskazania.',
    'category' => 'form', 'is_active' => true,
]);
Document::firstOrCreate(['title' => 'Regulamin zajęć'], [
    'description' => 'Regulamin uczestnictwa w zajęciach AcroClinic.',
    'category' => 'info', 'is_active' => true,
]);
echo 'Dokumenty: ' . Document::count() . PHP_EOL;

// 4. Dodaj dzieci testowe do user1 (rodzic)
if ($user1) {
    Child::firstOrCreate(
        ['parent_id' => $user1->id, 'first_name' => 'Zosia'],
        ['last_name' => 'Wiśniewska', 'birth_date' => '2018-05-15', 'notes' => 'Lekka alergia na kurz']
    );
    Child::firstOrCreate(
        ['parent_id' => $user1->id, 'first_name' => 'Kuba'],
        ['last_name' => 'Wiśniewski', 'birth_date' => '2016-09-22']
    );
    echo 'Dzieci user1: ' . $user1->children()->count() . PHP_EOL;

    // Zapisz Zosię do grupy
    $zosia = Child::where('first_name','Zosia')->where('parent_id', $user1->id)->first();
    if ($zosia) {
        $g = Group::first();
        ChildEnrollment::firstOrCreate(
            ['child_id' => $zosia->id, 'group_id' => $g->id],
            ['is_active' => true, 'enrolled_at' => now()->subDays(14)]
        );
        echo 'Zosia zapisana do grupy: ' . $g->name . PHP_EOL;
    }
}

echo PHP_EOL . 'GOTOWE!' . PHP_EOL;
