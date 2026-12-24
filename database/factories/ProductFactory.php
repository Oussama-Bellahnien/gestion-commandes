<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name'        => ucfirst(fake()->unique()->words(3, true)),
            'description' => fake()->paragraph(3),
            'image'       => null,
            'price'       => fake()->randomFloat(2, 20, 5000),
            'quantity'    => fake()->numberBetween(0, 80),
            'is_active'   => true,
        ];
    }

    /** Etat : produit en rupture de stock. */
    public function outOfStock(): static
    {
        return $this->state(fn () => ['quantity' => 0]);
    }

    /** Etat : produit desactive (invisible dans la boutique). */
    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
