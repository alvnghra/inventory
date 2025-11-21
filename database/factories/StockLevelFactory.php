<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\Location;
use App\Models\StockLevel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StockLevel>
 */
class StockLevelFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = StockLevel::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'item_id' => Item::factory(),
            'location_id' => Location::factory(),
            'quantity' => $this->faker->numberBetween(0, 100),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
    
    /**
     * Indicate that the stock level has zero quantity.
     *
     * @return static
     */
    public function empty()
    {
        return $this->state(fn (array $attributes) => [
            'quantity' => 0,
        ]);
    }
    
    /**
     * Indicate that the stock level has low quantity.
     *
     * @return static
     */
    public function lowStock()
    {
        return $this->state(fn (array $attributes) => [
            'quantity' => $this->faker->numberBetween(1, 5),
        ]);
    }
    
    /**
     * Indicate that the stock level has high quantity.
     *
     * @return static
     */
    public function highStock()
    {
        return $this->state(fn (array $attributes) => [
            'quantity' => $this->faker->numberBetween(50, 200),
        ]);
    }
}
