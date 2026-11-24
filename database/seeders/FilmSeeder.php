<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = Country::pluck('id', 'name');
        $categories = Category::pluck('id', 'name');

        $films = [
            [
                'name' => 'Интерстеллар',
                'country' => 'США',
                'duration' => 169,
                'year_of_issue' => 2014,
                'age' => 16,
                'link_img' => '/images/posters/interstellar.svg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/258687/',
                'link_video' => 'https://www.youtube.com/watch?v=zSWdZVtXT7E',
                'categories' => ['Фантастика', 'Космическая опера', 'Драма'],
            ],
            [
                'name' => 'Начало',
                'country' => 'США',
                'duration' => 148,
                'year_of_issue' => 2010,
                'age' => 12,
                'link_img' => '/images/posters/inception.svg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/447301/',
                'link_video' => 'https://www.youtube.com/watch?v=YoHD9XEInc0',
                'categories' => ['Фантастика', 'Боевик', 'Детектив'],
            ],
            [
                'name' => 'Матрица',
                'country' => 'США',
                'duration' => 136,
                'year_of_issue' => 1999,
                'age' => 16,
                'link_img' => '/images/posters/matrix.svg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/301/',
                'link_video' => 'https://www.youtube.com/watch?v=vKQi3bBA1y8',
                'categories' => ['Фантастика', 'Киберпанк', 'Боевик'],
            ],
            [
                'name' => 'Зелёная миля',
                'country' => 'США',
                'duration' => 189,
                'year_of_issue' => 1999,
                'age' => 16,
                'link_img' => '/images/posters/green-mile.svg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/435/',
                'link_video' => 'https://www.youtube.com/watch?v=Ki4haFrqSrw',
                'categories' => ['Драма', 'Криминал', 'Фантастика'],
            ],
            [
                'name' => 'Побег из Шоушенка',
                'country' => 'США',
                'duration' => 142,
                'year_of_issue' => 1994,
                'age' => 16,
                'link_img' => '/images/posters/shawshank.svg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/326/',
                'link_video' => 'https://www.youtube.com/watch?v=6hB3S9bIaco',
                'categories' => ['Драма', 'Криминал'],
            ],
            [
                'name' => 'Бойцовский клуб',
                'country' => 'США',
                'duration' => 139,
                'year_of_issue' => 1999,
                'age' => 18,
                'link_img' => '/images/posters/fight-club.svg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/361/',
                'link_video' => 'https://www.youtube.com/watch?v=qtRKdVHc-cE',
                'categories' => ['Драма', 'Криминал', 'Чёрная комедия'],
            ],
            [
                'name' => 'Дюна',
                'country' => 'США',
                'duration' => 155,
                'year_of_issue' => 2021,
                'age' => 12,
                'link_img' => '/images/posters/dune.svg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/409424/',
                'link_video' => 'https://www.youtube.com/watch?v=8g18jFHCLXk',
                'categories' => ['Фантастика', 'Космическая опера', 'Боевик'],
            ],
            [
                'name' => 'Оппенгеймер',
                'country' => 'США',
                'duration' => 180,
                'year_of_issue' => 2023,
                'age' => 18,
                'link_img' => '/images/posters/oppenheimer.svg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/4664634/',
                'link_video' => 'https://www.youtube.com/watch?v=uYPbbksJxIg',
                'categories' => ['Драма', 'Биография'],
            ],
            [
                'name' => 'Паразиты',
                'country' => 'Южная Корея',
                'duration' => 132,
                'year_of_issue' => 2019,
                'age' => 18,
                'link_img' => '/images/posters/parasite.svg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/1043758/',
                'link_video' => 'https://www.youtube.com/watch?v=5xH0HfJHsaY',
                'categories' => ['Драма', 'Комедия', 'Чёрная комедия'],
            ],
            [
                'name' => 'Унесённые призраками',
                'country' => 'Япония',
                'duration' => 125,
                'year_of_issue' => 2001,
                'age' => 12,
                'link_img' => '/images/posters/spirited-away.svg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/370/',
                'link_video' => 'https://www.youtube.com/watch?v=ByXuk9QqQkk',
                'categories' => ['Аниме', 'Исэкай', 'Драма'],
            ],
            [
                'name' => 'Тёмный рыцарь',
                'country' => 'США',
                'duration' => 152,
                'year_of_issue' => 2008,
                'age' => 16,
                'link_img' => '/images/posters/dark-knight.svg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/111543/',
                'link_video' => 'https://www.youtube.com/watch?v=EXeTwQWrcwY',
                'categories' => ['Боевик', 'Супергероика', 'Криминал'],
            ],
            [
                'name' => 'Форрест Гамп',
                'country' => 'США',
                'duration' => 142,
                'year_of_issue' => 1994,
                'age' => 12,
                'link_img' => '/images/posters/forrest-gump.svg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/448/',
                'link_video' => 'https://www.youtube.com/watch?v=bLvqoHBptjg',
                'categories' => ['Драма', 'Комедия', 'Романтическая комедия'],
            ],
            [
                'name' => 'Криминальное чтиво',
                'country' => 'США',
                'duration' => 154,
                'year_of_issue' => 1994,
                'age' => 18,
                'link_img' => '/images/posters/pulp-fiction.svg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/342/',
                'link_video' => 'https://www.youtube.com/watch?v=s7EdQ4FqbhY',
                'categories' => ['Криминал', 'Чёрная комедия', 'Драма'],
            ],
            [
                'name' => 'Джентльмены',
                'country' => 'Великобритания',
                'duration' => 113,
                'year_of_issue' => 2019,
                'age' => 18,
                'link_img' => '/images/posters/gentlemen.svg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/1143242/',
                'link_video' => 'https://www.youtube.com/watch?v=Ify9S7hj480',
                'categories' => ['Криминал', 'Боевик', 'Комедия'],
            ],
            [
                'name' => 'Брат',
                'country' => 'Россия',
                'duration' => 100,
                'year_of_issue' => 1997,
                'age' => 18,
                'link_img' => '/images/posters/brother.svg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/41519/',
                'link_video' => 'https://www.youtube.com/watch?v=kG7d_4LeP48',
                'categories' => ['Криминал', 'Боевик', 'Драма'],
            ],
        ];

        foreach ($films as $item) {
            $film = Film::firstOrCreate(
                ['name' => $item['name']],
                [
                    'country_id' => $countries[$item['country']],
                    'duration' => $item['duration'],
                    'year_of_issue' => $item['year_of_issue'],
                    'age' => $item['age'],
                    'link_img' => $item['link_img'],
                    'link_kinopoisk' => $item['link_kinopoisk'],
                    'link_video' => $item['link_video'],
                ]
            );

            if ($film->categories()->doesntExist()) {
                $categoryIds = collect($item['categories'])
                    ->map(fn (string $name) => $categories[$name])
                    ->all();

                $film->categories()->attach($categoryIds);
            }
        }
    }
}
