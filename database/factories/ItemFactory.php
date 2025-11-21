<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Item::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word . ' ' . $this->faker->word,
            'description' => $this->faker->sentence,
            'code' => strtoupper($this->faker->lexify('???-???')),
            'min_stock' => $this->faker->numberBetween(5, 20),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
    
    /**
     * Indicate that the item is inactive.
     *
     * @return static
     */
    public function inactive()
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
    
    /**
     * Indicate that the item has low minimum stock.
     *
     * @return static
     */
    public function lowMinStock()
    {
        return $this->state(fn (array $attributes) => [
            'min_stock' => $this->faker->numberBetween(1, 3),
        ]);
    }
    
    /**
     * Indicate that the item has high minimum stock.
     *
     * @return static
     */
    public function highMinStock()
    {
        return $this->state(fn (array $attributes) => [
            'min_stock' => $this->faker->numberBetween(50, 100),
        ]);
    }
}
