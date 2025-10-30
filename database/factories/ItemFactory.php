<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            
            'name'=>$this->faker->words(nb: 2, asText: true),
            'sku'=>Str::upper(value: Str::random(10)),
            'price'=>$this->faker->randomFloat(nbMaxDecimals: 2, min: 5, max: 50),
            'status'=>'active',

        ];
    }
}
