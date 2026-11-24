<?php

namespace Database\Seeders;

use App\Models\Gender;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $maleId = Gender::where('name', 'Мужской')->value('id');
        $femaleId = Gender::where('name', 'Женский')->value('id');

        $passwordHash = Hash::make('password123');

        $users = [
            ['fio' => 'Алихан Нурланов', 'email' => 'alikhan.nurlanov@example.kz', 'birthday' => '1993-04-12', 'gender_id' => $maleId],
            ['fio' => 'Айгерим Сатпаева', 'email' => 'aigerim.satpaeva@example.kz', 'birthday' => '1996-08-23', 'gender_id' => $femaleId],
            ['fio' => 'Дмитрий Соколов', 'email' => 'dmitry.sokolov@example.ru', 'birthday' => '1989-11-05', 'gender_id' => $maleId],
            ['fio' => 'Елена Морозова', 'email' => 'elena.morozova@example.ru', 'birthday' => '1994-02-18', 'gender_id' => $femaleId],
            ['fio' => 'Тимур Касымов', 'email' => 'timur.kasymov@example.kz', 'birthday' => '1991-07-30', 'gender_id' => $maleId],
            ['fio' => 'Динара Жумабаева', 'email' => 'dinara.zhumabaeva@example.kz', 'birthday' => '1998-05-14', 'gender_id' => $femaleId],
            ['fio' => 'Алексей Волков', 'email' => 'alexey.volkov@example.ru', 'birthday' => '1987-09-21', 'gender_id' => $maleId],
            ['fio' => 'Мария Петрова', 'email' => 'maria.petrova@example.ru', 'birthday' => '2000-01-09', 'gender_id' => $femaleId],
            ['fio' => 'Нурсултан Беков', 'email' => 'nursultan.bekov@example.kz', 'birthday' => '1995-12-03', 'gender_id' => $maleId],
            ['fio' => 'Асель Омарова', 'email' => 'assel.omarova@example.kz', 'birthday' => '1997-06-27', 'gender_id' => $femaleId],
            ['fio' => 'Иван Кузнецов', 'email' => 'ivan.kuznetsov@example.ru', 'birthday' => '1986-03-15', 'gender_id' => $maleId],
            ['fio' => 'Анна Смирнова', 'email' => 'anna.smirnova@example.ru', 'birthday' => '1999-10-11', 'gender_id' => $femaleId],
            ['fio' => 'Ерлан Токтаров', 'email' => 'erlan.toktarov@example.kz', 'birthday' => '1990-08-04', 'gender_id' => $maleId],
            ['fio' => 'Камила Ахметова', 'email' => 'kamila.akhmetova@example.kz', 'birthday' => '2001-04-29', 'gender_id' => $femaleId],
            ['fio' => 'Сергей Павлов', 'email' => 'sergey.pavlov@example.ru', 'birthday' => '1985-12-19', 'gender_id' => $maleId],
            ['fio' => 'Ольга Новикова', 'email' => 'olga.novikova@example.ru', 'birthday' => '1992-07-08', 'gender_id' => $femaleId],
            ['fio' => 'Данияр Сулейменов', 'email' => 'daniyar.suleimenov@example.kz', 'birthday' => '2002-09-16', 'gender_id' => $maleId],
            ['fio' => 'Виктория Лебедева', 'email' => 'viktoriya.lebedeva@example.ru', 'birthday' => '2004-02-22', 'gender_id' => $femaleId],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                [
                    'fio' => $user['fio'],
                    'birthday' => $user['birthday'],
                    'gender_id' => $user['gender_id'],
                    'password' => $passwordHash,
                ]
            );
        }
    }
}
