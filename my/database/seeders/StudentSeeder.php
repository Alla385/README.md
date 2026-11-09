<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // Ваш исправленный список фамилий
        $students = [
            'Березовская',
            'Васильев',
            'Величковский',
            'Заяц',
            'Зыков',
            'Калмыкова',
            'Кононенко',
            'Лапков',
            'Малафеев',
            'Мартынова',
            'Матяш',
            'Смовжев',
            'Стадник',
            'Шабовта'
        ];

        // Заполняем базу
        foreach ($students as $name) {
            DB::table('students')->insert([
                'name' => $name,
                'email' => $faker->unique()->safeEmail, // Генерируем случайный email
                'phone' => $faker->numerify('7##########'), // Генерируем случайный телефон
                'address' => $faker->address, // Случайный адрес
                'city_id' => rand(1, 5), // Случайный город из тех 5, что мы добавили
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}