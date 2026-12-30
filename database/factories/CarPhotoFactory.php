<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\CarPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CarPhoto>
 */
class CarPhotoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'car_id' => Car::factory(),
            'path' => fn (array $attributes) => "cars/{$attributes['car_id']}/".Str::lower((string) Str::ulid()).'.jpg',
        ];
    }
}
