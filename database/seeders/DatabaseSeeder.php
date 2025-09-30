<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Cage;
use App\Models\Animal;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // default user
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => Hash::make('password')]
        );

        // пример клеток
        $c1 = Cage::create(['name' => 'Клетка №1 — Хищники', 'capacity' => 3]);
        $c2 = Cage::create(['name' => 'Клетка №2 — Птицы', 'capacity' => 5]);

        // пример животных
        Animal::create([
            'species' => 'Тигр',
            'name' => 'Шерхан',
            'age' => 5,
            'description' => 'Спокойный тигр',
            'cage_id' => $c1->id
        ]);

        Animal::create([
            'species' => 'Попугай',
            'name' => 'Кеша',
            'age' => 2,
            'description' => 'Весёлый попугай',
            'cage_id' => $c2->id
        ]);
    }
}
