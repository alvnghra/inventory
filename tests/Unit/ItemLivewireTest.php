<?php

namespace Tests\Unit;

use App\Livewire\Items\ItemList;
use App\Models\Item;
use App\Models\Location;
use App\Models\StockLevel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ItemLivewireTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        
        // Create a user
        $user = User::factory()->create([
            'username' => 'testuser',
            'email' => 'test@example.com',
        ]);
        
        $this->actingAs($user);
    }
    
    /** @test */
    public function item_list_component_can_render()
    {
        Livewire::test(ItemList::class)
            ->assertStatus(200);
    }
    
    /** @test */
    public function item_list_shows_items()
    {
        // Create items
        $item1 = Item::factory()->create([
            'name' => 'Test Item 1',
            'description' => 'Test Description 1',
            'min_stock' => 10,
        ]);
        
        $item2 = Item::factory()->create([
            'name' => 'Test Item 2',
            'description' => 'Test Description 2',
            'min_stock' => 5,
        ]);
        
        // Create a location
        $location = Location::factory()->create([
            'name' => 'Test Location',
            'is_active' => true,
        ]);
        
        // Create stock levels
        StockLevel::factory()->create([
            'item_id' => $item1->id,
            'location_id' => $location->id,
            'quantity' => 20,
        ]);
        
        StockLevel::factory()->create([
            'item_id' => $item2->id,
            'location_id' => $location->id,
            'quantity' => 3,
        ]);
        
        Livewire::test(ItemList::class)
            ->assertSee('Test Item 1')
            ->assertSee('Test Item 2');
    }
    
    /** @test */
    public function can_search_items()
    {
        // Create items
        $item1 = Item::factory()->create([
            'name' => 'Handphone',
            'description' => 'Smartphone Android',
            'min_stock' => 10,
        ]);
        
        $item2 = Item::factory()->create([
            'name' => 'Laptop',
            'description' => 'Laptop Gaming',
            'min_stock' => 5,
        ]);
        
        // Create a location
        $location = Location::factory()->create([
            'name' => 'Test Location',
            'is_active' => true,
        ]);
        
        // Create stock levels
        StockLevel::factory()->create([
            'item_id' => $item1->id,
            'location_id' => $location->id,
            'quantity' => 20,
        ]);
        
        StockLevel::factory()->create([
            'item_id' => $item2->id,
            'location_id' => $location->id,
            'quantity' => 3,
        ]);
        
        Livewire::test(ItemList::class)
            ->set('search', 'hand')
            ->assertSee('Handphone')
            ->assertDontSee('Laptop');
    }
    
    /** @test */
    public function can_filter_by_low_stock()
    {
        // Create items
        $item1 = Item::factory()->create([
            'name' => 'Normal Stock Item',
            'description' => 'Item with normal stock level',
            'min_stock' => 10,
        ]);
        
        $item2 = Item::factory()->create([
            'name' => 'Low Stock Item',
            'description' => 'Item with low stock level',
            'min_stock' => 10,
        ]);
        
        // Create a location
        $location = Location::factory()->create([
            'name' => 'Test Location',
            'is_active' => true,
        ]);
        
        // Create stock levels
        StockLevel::factory()->create([
            'item_id' => $item1->id,
            'location_id' => $location->id,
            'quantity' => 20, // Above min_stock
        ]);
        
        StockLevel::factory()->create([
            'item_id' => $item2->id,
            'location_id' => $location->id,
            'quantity' => 5, // Below min_stock
        ]);
        
        Livewire::test(ItemList::class)
            ->set('filter', 'low_stock')
            ->assertSee('Low Stock Item')
            ->assertDontSee('Normal Stock Item');
    }
}
