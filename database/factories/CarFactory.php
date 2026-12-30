<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Car>
 */
class CarFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'brand_code' => '26',
            'model_code' => '8452',
            'year_code' => '2019-5',
            'brand' => 'Hyundai',
            'model' => 'HB20 1 Million 1.6 Flex 16V Aut.',
            'model_year' => 2019,
            'fuel' => 'Flex',
        ];
    }
}
