<?php

namespace Database\Factories;

use App\Enums\ItemCategory;
use App\Enums\Priority;
use App\Models\Car;
use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'car_id' => Car::factory(),
            'name' => fake()->words(3, true),
            'category' => ItemCategory::Other,
            'priority' => Priority::Medium,
            'quantity' => 1,
            'estimated_price_cents' => 10000,
        ];
    }
}
