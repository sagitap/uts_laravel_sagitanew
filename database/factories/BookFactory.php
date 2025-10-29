<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition()
    {
        return [
            'title' => \$this->faker->sentence(3),
            'isbn' => \$this->faker->unique()->isbn13(),
            'category_id' => null, // assign in seeder
            'publisher_id' => null, // assign in seeder
            'year' => (int)\$this->faker->year(),
            'stock' => \$this->faker->numberBetween(0,50),
        ];
    }
}
