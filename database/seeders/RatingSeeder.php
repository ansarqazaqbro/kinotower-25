<?php

namespace Database\Seeders;

use App\Models\Film;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\Seeder;

class RatingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $films = Film::pluck('id', 'name');
        $users = User::pluck('id', 'email');

        $ratings = [
            ['film' => 'Интерстеллар', 'email' => 'alikhan.nurlanov@example.kz', 'ball' => 10],
            ['film' => 'Интерстеллар', 'email' => 'aigerim.satpaeva@example.kz', 'ball' => 9],
            ['film' => 'Интерстеллар', 'email' => 'dmitry.sokolov@example.ru', 'ball' => 8],
            ['film' => 'Интерстеллар', 'email' => 'maria.petrova@example.ru', 'ball' => 10],

            ['film' => 'Начало', 'email' => 'elena.morozova@example.ru', 'ball' => 10],
            ['film' => 'Начало', 'email' => 'timur.kasymov@example.kz', 'ball' => 9],
            ['film' => 'Начало', 'email' => 'ivan.kuznetsov@example.ru', 'ball' => 9],
            ['film' => 'Начало', 'email' => 'anna.smirnova@example.ru', 'ball' => 8],

            ['film' => 'Матрица', 'email' => 'alexey.volkov@example.ru', 'ball' => 10],
            ['film' => 'Матрица', 'email' => 'dinara.zhumabaeva@example.kz', 'ball' => 9],
            ['film' => 'Матрица', 'email' => 'erlan.toktarov@example.kz', 'ball' => 8],

            ['film' => 'Зелёная миля', 'email' => 'maria.petrova@example.ru', 'ball' => 10],
            ['film' => 'Зелёная миля', 'email' => 'nursultan.bekov@example.kz', 'ball' => 9],
            ['film' => 'Зелёная миля', 'email' => 'assel.omarova@example.kz', 'ball' => 10],

            ['film' => 'Побег из Шоушенка', 'email' => 'ivan.kuznetsov@example.ru', 'ball' => 10],
            ['film' => 'Побег из Шоушенка', 'email' => 'assel.omarova@example.kz', 'ball' => 10],
            ['film' => 'Побег из Шоушенка', 'email' => 'sergey.pavlov@example.ru', 'ball' => 9],

            ['film' => 'Бойцовский клуб', 'email' => 'erlan.toktarov@example.kz', 'ball' => 9],
            ['film' => 'Бойцовский клуб', 'email' => 'anna.smirnova@example.ru', 'ball' => 7],
            ['film' => 'Бойцовский клуб', 'email' => 'daniyar.suleimenov@example.kz', 'ball' => 9],

            ['film' => 'Дюна', 'email' => 'kamila.akhmetova@example.kz', 'ball' => 9],
            ['film' => 'Дюна', 'email' => 'sergey.pavlov@example.ru', 'ball' => 8],
            ['film' => 'Дюна', 'email' => 'olga.novikova@example.ru', 'ball' => 5],
            ['film' => 'Дюна', 'email' => 'alikhan.nurlanov@example.kz', 'ball' => 9],

            ['film' => 'Оппенгеймер', 'email' => 'daniyar.suleimenov@example.kz', 'ball' => 9],
            ['film' => 'Оппенгеймер', 'email' => 'viktoriya.lebedeva@example.ru', 'ball' => 8],
            ['film' => 'Оппенгеймер', 'email' => 'dmitry.sokolov@example.ru', 'ball' => 7],

            ['film' => 'Паразиты', 'email' => 'aigerim.satpaeva@example.kz', 'ball' => 10],
            ['film' => 'Паразиты', 'email' => 'dmitry.sokolov@example.ru', 'ball' => 9],
            ['film' => 'Паразиты', 'email' => 'elena.morozova@example.ru', 'ball' => 8],

            ['film' => 'Унесённые призраками', 'email' => 'dinara.zhumabaeva@example.kz', 'ball' => 10],
            ['film' => 'Унесённые призраками', 'email' => 'maria.petrova@example.ru', 'ball' => 9],
            ['film' => 'Унесённые призраками', 'email' => 'kamila.akhmetova@example.kz', 'ball' => 10],

            ['film' => 'Тёмный рыцарь', 'email' => 'timur.kasymov@example.kz', 'ball' => 10],
            ['film' => 'Тёмный рыцарь', 'email' => 'alikhan.nurlanov@example.kz', 'ball' => 9],
            ['film' => 'Тёмный рыцарь', 'email' => 'nursultan.bekov@example.kz', 'ball' => 9],
            ['film' => 'Тёмный рыцарь', 'email' => 'alexey.volkov@example.ru', 'ball' => 8],

            ['film' => 'Форрест Гамп', 'email' => 'assel.omarova@example.kz', 'ball' => 10],
            ['film' => 'Форрест Гамп', 'email' => 'ivan.kuznetsov@example.ru', 'ball' => 9],
            ['film' => 'Форрест Гамп', 'email' => 'viktoriya.lebedeva@example.ru', 'ball' => 8],

            ['film' => 'Криминальное чтиво', 'email' => 'alexey.volkov@example.ru', 'ball' => 9],
            ['film' => 'Криминальное чтиво', 'email' => 'kamila.akhmetova@example.kz', 'ball' => 8],
            ['film' => 'Криминальное чтиво', 'email' => 'elena.morozova@example.ru', 'ball' => 4],

            ['film' => 'Джентльмены', 'email' => 'sergey.pavlov@example.ru', 'ball' => 9],
            ['film' => 'Джентльмены', 'email' => 'olga.novikova@example.ru', 'ball' => 8],
            ['film' => 'Джентльмены', 'email' => 'erlan.toktarov@example.kz', 'ball' => 8],
            ['film' => 'Джентльмены', 'email' => 'timur.kasymov@example.kz', 'ball' => 7],

            ['film' => 'Брат', 'email' => 'daniyar.suleimenov@example.kz', 'ball' => 9],
            ['film' => 'Брат', 'email' => 'viktoriya.lebedeva@example.ru', 'ball' => 8],
            ['film' => 'Брат', 'email' => 'nursultan.bekov@example.kz', 'ball' => 6],
        ];

        foreach ($ratings as $item) {
            Rating::updateOrCreate(
                [
                    'film_id' => $films[$item['film']],
                    'user_id' => $users[$item['email']],
                ],
                [
                    'ball' => $item['ball'],
                ]
            );
        }
    }
}
