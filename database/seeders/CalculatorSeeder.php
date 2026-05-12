<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CalculatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Calculator::create([
    'name' => 'Ипотека',
    'rate' => 9.6
]);

\App\Models\Calculator::create([
    'name' => 'Автокредит',
    'rate' => 3.5
]);

\App\Models\Calculator::create([
    'name' => 'Потребительский',
    'rate' => 14.5
]);
    }
}
