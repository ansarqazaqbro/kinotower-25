<?php

namespace Database\Factories;

use App\Models\Gender;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $email = fake()->unique()->safeEmail();
        if (strlen($email) > 50) {
            $email = substr(md5($email), 0, 12) . '@example.com';
        }

        return [
            'fio' => mb_substr(fake()->name(), 0, 150),
            'birthday' => fake()->date('Y-m-d', '-18 years'),
            'gender_id' => Gender::query()->inRandomOrder()->value('id') ?? Gender::factory(),
            'email' => $email,
            'password' => static::$password ??= Hash::make('password'),
        ];
    }
}
