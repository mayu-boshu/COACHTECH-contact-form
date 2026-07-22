<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Contact;
use App\Models\Category;
use Faker\Factory as FakerFactory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contact>
 */
class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = FakerFactory::create('ja_JP');

        return [
            'category_id' => Category::inRandomOrder()->first()->id ?? 1,
            'first_name' => $faker->lastName(),
            'last_name' => $faker->firstName(),
            'gender' => $faker->numberBetween(1, 3),
            'email' => $faker->unique()->safeEmail(),
            'tel' => '090' . $faker->numberBetween(1000, 9999) . $this->faker->numberBetween(1000, 9999),
            'address' => $faker->address(),
            'building' => $faker->secondaryAddress(),
            'detail' => $faker->realText(120),//
        ];
    }
}

