<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = [
            'Казахстан',
            'Россия',
            'США',
            'Великобритания',
            'Франция',
            'Япония',
            'Южная Корея',
            'Германия',
            'Италия',
            'Испания',
            'Канада',
            'Индия',
            'Австралия',
        ];

        foreach ($countries as $name) {
            Country::firstOrCreate(['name' => $name]);
        }
    }
}
