<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('cities')->insert([
            ['name' => 'Москва'],
            ['name' => 'Санкт-Петербург'],
            ['name' => 'Казань'],
            ['name' => 'Новосибирск'],
            ['name' => 'Екатеринбург'],
        ]);
    }
}