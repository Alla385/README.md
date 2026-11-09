<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                \Illuminate\Support\Facades\DB::table('cities')->insert([
            ['name' => 'Москва', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Санкт-Петербург', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Казань', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Новосибирск', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Екатеринбург', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
