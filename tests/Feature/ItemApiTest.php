<?php

namespace Tests\Feature;

// ITCS333 A8 autograder — feature tests. DO NOT MODIFY.
use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemApiTest extends TestCase
{
    use RefreshDatabase;

    // 1. migration creates items table with the required columns
    public function test_1_migration_creates_items_table(): void
    {
        $this->assertTrue(\Schema::hasTable('items'), 'items table should exist');
        foreach (['id', 'name', 'price', 'stock'] as $col) {
            $this->assertTrue(\Schema::hasColumn('items', $col), "items.{$col} column should exist");
        }
    }

    // 2. GET /api/items returns JSON (list)
    public function test_2_index_returns_json_list(): void
    {
        Item::create(['name' => 'A', 'price' => 1.0, 'stock' => 1]);
        Item::create(['name' => 'B', 'price' => 2.0, 'stock' => 2]);
        $response = $this->getJson('/api/items');
        $response->assertStatus(200)->assertJsonStructure(['data']);
        $this->assertGreaterThanOrEqual(2, count($response->json('data')));
    }

    // 3. POST valid -> 201; invalid -> 422
    public function test_3_store_validates(): void
    {
        $ok = $this->postJson('/api/items', ['name' => 'Widget', 'price' => 9.5, 'stock' => 4]);
        $ok->assertStatus(201);
        $this->assertDatabaseHas('items', ['name' => 'Widget']);

        $bad = $this->postJson('/api/items', ['name' => '', 'price' => -1]);
        $bad->assertStatus(422);
    }

    // 4. GET/PUT/DELETE /api/items/{id} with correct status codes
    public function test_4_show_update_destroy(): void
    {
        $item = Item::create(['name' => 'Thing', 'price' => 3.0, 'stock' => 7]);

        $this->getJson("/api/items/{$item->id}")->assertStatus(200)->assertJsonFragment(['name' => 'Thing']);
        $this->getJson('/api/items/9999')->assertStatus(404);

        $this->putJson("/api/items/{$item->id}", ['name' => 'Thing v2', 'price' => 4.0, 'stock' => 5])
            ->assertStatus(200);
        $this->assertDatabaseHas('items', ['id' => $item->id, 'name' => 'Thing v2']);
        $this->putJson('/api/items/9999', ['name' => 'X', 'price' => 1, 'stock' => 1])->assertStatus(404);

        $this->deleteJson("/api/items/{$item->id}")->assertStatus(200);
        $this->deleteJson("/api/items/{$item->id}")->assertStatus(404);
    }

    // 5. seeder populates >= 5 items
    public function test_5_seeder_populates_items(): void
    {
        $this->seed(\Database\Seeders\ItemSeeder::class);
        $this->assertGreaterThanOrEqual(5, Item::count(), 'ItemSeeder should create at least 5 items');
    }
}
