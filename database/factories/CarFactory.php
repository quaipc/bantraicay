<?php

namespace Database\Factories;

use App\Models\Car;
use Illuminate\Database\Eloquent\Factories\Factory;

class CarFactory extends Factory
{
    protected $model = Car::class;

    public function definition()
    {
        return [
            'description' => \App\Models\Mf::inRandomOrder()->first()->mf_name ?? $this->faker->company(),
            'model' => $this->faker->bothify('Model-##??'),
            'produced_on' => $this->faker->date('Y-m-d', '2024-12-31'),
            'image' => 'https://via.placeholder.com/150',
            'mf_id' => \App\Models\Mf::inRandomOrder()->value('id') ?? function () {
                return \App\Models\Mf::create(['mf_name' => 'HONDA'])->id;
            },
        ];
    }
}
