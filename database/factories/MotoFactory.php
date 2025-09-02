<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Moto>
 */
class MotoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    { 
        return [
          //solo los campos que son necesario y no los que no son obligatorios 
          'user_id' => 1,
          'marca' => fake()->realText(80),
          'modelo' => fake()->realText(80),
          'descripcion' => fake()->realText(100),
          'status' => 1
        ];
    }
}
