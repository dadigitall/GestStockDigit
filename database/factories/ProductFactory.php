<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'name' => fake()->words(2, true),
            'reference' => strtoupper(fake()->bothify('PRD-####')),
            'purchase_price' => 500,
            'sale_price' => 1000,
            'tax_rate' => 0,
            'stock_quantity' => 100,
            'reserved_stock' => 0,
            'is_active' => true,
            'is_sellable' => true,
            'is_stockable' => true,
        ];
    }
}
