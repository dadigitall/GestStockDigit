<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Store>
 */
class StoreFactory extends Factory
{
    protected $model = Store::class;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'name' => fake()->company().' Store',
            'code' => strtoupper(fake()->unique()->bothify('ST-####')),
            'type' => 'shop',
            'is_active' => true,
        ];
    }
}
