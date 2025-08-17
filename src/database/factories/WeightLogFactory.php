<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\WeightLog;

class WeightLogFactory extends Factory
{
    protected $model = WeightLog::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'date' => $this->faker->dateTimeBetween('-1 year', 'now')->format('Y/m/d'),
            'weight' => $this->faker->randomFloat(1, 40, 60),
            'calories' => $this->faker->numberBetween(1000,3000),
            'exercise_time' => $this->faker-> time('H:i'),
            'exercise_content' => $this->faker->realText(120),
        ];
    }
}
