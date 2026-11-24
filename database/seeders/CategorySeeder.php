<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tree = [
            'Боевик' => ['Супергероика', 'Шпионский боевик'],
            'Комедия' => ['Романтическая комедия', 'Чёрная комедия'],
            'Драма' => [],
            'Фантастика' => ['Киберпанк', 'Космическая опера'],
            'Ужасы' => ['Психологический хоррор', 'Слэшер'],
            'Аниме' => ['Сёнэн', 'Исэкай'],
            'Криминал' => [],
            'Детектив' => [],
            'Биография' => [],
        ];

        foreach ($tree as $rootName => $children) {
            $parent = Category::firstOrCreate([
                'name' => $rootName,
                'parent_id' => null,
            ]);

            foreach ($children as $childName) {
                Category::firstOrCreate([
                    'name' => $childName,
                    'parent_id' => $parent->id,
                ]);
            }
        }
    }
}
