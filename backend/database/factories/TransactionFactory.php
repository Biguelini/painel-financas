<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition(): array
    {
        $type = $this->faker->randomElement(['entrada','saida']);
        $value = $this->faker->randomFloat(2, 20, 1500);

        return [
            'user_id'     => User::factory(),
            'type'        => $type,
            'description' => $this->faker->sentence(3),
            'value'       => $value,
            'date'        => $this->faker->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
        ];
    }
}
