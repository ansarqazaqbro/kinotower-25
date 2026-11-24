<?php

namespace Database\Seeders;

use App\Models\Film;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $films = Film::pluck('id', 'name');
        $users = User::pluck('id', 'email');

        $reviews = [
            ['film' => 'Интерстеллар', 'email' => 'alikhan.nurlanov@example.kz', 'is_approved' => 1, 'message' => 'Невероятная научная фантастика с сильной семейной историей и музыкой Ханса Циммера.'],
            ['film' => 'Интерстеллар', 'email' => 'aigerim.satpaeva@example.kz', 'is_approved' => 1, 'message' => 'Сцена у чёрной дыры Гаргантюа и финал до сих пор вызывают мурашки.'],
            ['film' => 'Интерстеллар', 'email' => 'dmitry.sokolov@example.ru', 'is_approved' => 0, 'message' => 'Местами затянуто в середине, но визуально и эмоционально фильм просто космос.'],

            ['film' => 'Начало', 'email' => 'elena.morozova@example.ru', 'is_approved' => 1, 'message' => 'Блестящий сценарий с многослойными снами, где важно следить за каждой деталью.'],
            ['film' => 'Начало', 'email' => 'timur.kasymov@example.kz', 'is_approved' => 1, 'message' => 'Открытый финал с волчком заставляет пересматривать картину снова и снова.'],

            ['film' => 'Матрица', 'email' => 'alexey.volkov@example.ru', 'is_approved' => 1, 'message' => 'Революционный киберпанк, который определил визуальный стиль боевиков на годы вперёд.'],
            ['film' => 'Матрица', 'email' => 'dinara.zhumabaeva@example.kz', 'is_approved' => 0, 'message' => 'Философия выбора между синей и красной таблеткой звучит актуально и сегодня.'],

            ['film' => 'Зелёная миля', 'email' => 'maria.petrova@example.ru', 'is_approved' => 1, 'message' => 'Глубокая и очень трогательная драма, без слёз досмотреть невозможно.'],
            ['film' => 'Зелёная миля', 'email' => 'nursultan.bekov@example.kz', 'is_approved' => 1, 'message' => 'Потрясающая актёрская игра Тома Хэнкса и Майкла Кларка Дункана.'],

            ['film' => 'Побег из Шоушенка', 'email' => 'ivan.kuznetsov@example.ru', 'is_approved' => 1, 'message' => 'История о надежде и силе духа, которая заслуженно занимает первые строчки рейтингов.'],
            ['film' => 'Побег из Шоушенка', 'email' => 'assel.omarova@example.kz', 'is_approved' => 1, 'message' => 'Каждый раз поражает, как терпеливо и точно главный герой шёл к свободе.'],

            ['film' => 'Бойцовский клуб', 'email' => 'erlan.toktarov@example.kz', 'is_approved' => 1, 'message' => 'Жёсткая сатира на общество потребления с неожиданным сюжетным поворотом.'],
            ['film' => 'Бойцовский клуб', 'email' => 'anna.smirnova@example.ru', 'is_approved' => 0, 'message' => 'Мрачная атмосфера и культовые диалоги, но фильм явно не для каждого настроения.'],

            ['film' => 'Дюна', 'email' => 'kamila.akhmetova@example.kz', 'is_approved' => 1, 'message' => 'Масштабная космическая опера с гипнотическим саундтреком и шикарными пейзажами Арракиса.'],
            ['film' => 'Дюна', 'email' => 'sergey.pavlov@example.ru', 'is_approved' => 1, 'message' => 'Очень бережная экранизация романа Герберта, смотрится на одном дыхании.'],
            ['film' => 'Дюна', 'email' => 'olga.novikova@example.ru', 'is_approved' => 0, 'message' => 'Красиво и атмосферно, но хочется сразу включать продолжение, так как это лишь первая часть.'],

            ['film' => 'Оппенгеймер', 'email' => 'daniyar.suleimenov@example.kz', 'is_approved' => 1, 'message' => 'Напряжённая биографическая драма, где даже судебные слушания держат как триллер.'],
            ['film' => 'Оппенгеймер', 'email' => 'viktoriya.lebedeva@example.ru', 'is_approved' => 1, 'message' => 'Киллиан Мёрфи великолепен в роли физика, переживающего моральный кризис.'],

            ['film' => 'Паразиты', 'email' => 'aigerim.satpaeva@example.kz', 'is_approved' => 1, 'message' => 'Острая социальная сатира, которая за два часа меняет жанр от комедии к трагедии.'],
            ['film' => 'Паразиты', 'email' => 'dmitry.sokolov@example.ru', 'is_approved' => 1, 'message' => 'Безупречная режиссура Пон Джун-хо, ни одной лишней сцены в кадре.'],
            ['film' => 'Паразиты', 'email' => 'elena.morozova@example.ru', 'is_approved' => 0, 'message' => 'Финал в подвале оставил тяжёлое впечатление, но как кино — абсолютный шедевр.'],

            ['film' => 'Унесённые призраками', 'email' => 'dinara.zhumabaeva@example.kz', 'is_approved' => 1, 'message' => 'Волшебный мир Хаяо Миядзаки, куда хочется возвращаться в любом возрасте.'],
            ['film' => 'Унесённые призраками', 'email' => 'maria.petrova@example.ru', 'is_approved' => 1, 'message' => 'Поездка на поезде по воде — одна из самых поэтичных сцен в мировой анимации.'],

            ['film' => 'Тёмный рыцарь', 'email' => 'timur.kasymov@example.kz', 'is_approved' => 1, 'message' => 'Хит Леджер в роли Джокера создал образ злодея, который невозможно превзойти.'],
            ['film' => 'Тёмный рыцарь', 'email' => 'alikhan.nurlanov@example.kz', 'is_approved' => 1, 'message' => 'Редкий супергеройский фильм, который работает как серьёзная криминальная драма.'],
            ['film' => 'Тёмный рыцарь', 'email' => 'nursultan.bekov@example.kz', 'is_approved' => 0, 'message' => 'Экшен со сценой с грузовиком и музыка держат в напряжении до самого конца.'],

            ['film' => 'Форрест Гамп', 'email' => 'assel.omarova@example.kz', 'is_approved' => 1, 'message' => 'Светлый, добрый и мудрый фильм о жизни, любви и простых человеческих ценностях.'],
            ['film' => 'Форрест Гамп', 'email' => 'ivan.kuznetsov@example.ru', 'is_approved' => 0, 'message' => 'Жизнь как коробка шоколадных конфет — цитата, которую знаешь с детства.'],

            ['film' => 'Криминальное чтиво', 'email' => 'alexey.volkov@example.ru', 'is_approved' => 1, 'message' => 'Фирменные диалоги Тарантино, нелинейный монтаж и культовый саундтрек.'],
            ['film' => 'Криминальное чтиво', 'email' => 'kamila.akhmetova@example.kz', 'is_approved' => 0, 'message' => 'Сцена танца в ресторане и разговор про роял с сыром стали настоящей классикой.'],

            ['film' => 'Джентльмены', 'email' => 'sergey.pavlov@example.ru', 'is_approved' => 1, 'message' => 'Гай Ричи вернулся к своим лучшим криминальным комедиям с потрясающим юмором.'],
            ['film' => 'Джентльмены', 'email' => 'olga.novikova@example.ru', 'is_approved' => 1, 'message' => 'Хью Грант и Колин Фаррелл украли каждую сцену, очень стильное кино.'],
            ['film' => 'Джентльмены', 'email' => 'erlan.toktarov@example.kz', 'is_approved' => 0, 'message' => 'Динамичный сюжет, отличные костюмы и британский юмор на высшем уровне.'],

            ['film' => 'Брат', 'email' => 'daniyar.suleimenov@example.kz', 'is_approved' => 1, 'message' => 'Атмосферное кино девяностых с незабываемым Сергеем Бодровым и музыкой Наутилуса.'],
            ['film' => 'Брат', 'email' => 'viktoriya.lebedeva@example.ru', 'is_approved' => 0, 'message' => 'Суровая, честная и при этом очень точная картина своего времени.'],
        ];

        foreach ($reviews as $item) {
            Review::firstOrCreate(
                [
                    'film_id' => $films[$item['film']],
                    'user_id' => $users[$item['email']],
                    'message' => $item['message'],
                ],
                [
                    'is_approved' => $item['is_approved'],
                ]
            );
        }
    }
}
