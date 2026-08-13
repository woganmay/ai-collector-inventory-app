<?php

use App\Models\InventoryItem;
use App\Models\User;

test('inventory page is displayed', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/inventory');

    $response->assertOk();
});

test('a user can create an inventory item', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/inventory', [
        'name' => 'Charizard Holo',
        'sku' => 'PKM-004',
        'brand' => 'Pokemon',
        'quantity' => 3,
    ]);

    $response->assertRedirect('/inventory');

    $this->assertDatabaseHas('inventory_items', [
        'user_id' => $user->id,
        'name' => 'Charizard Holo',
        'sku' => 'PKM-004',
        'brand' => 'Pokemon',
        'quantity' => 3,
    ]);
});

test('creating an item requires a name and sku', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/inventory', []);

    $response->assertSessionHasErrors(['name', 'sku']);
});

test('a user can increment and decrement an item quantity', function () {
    $user = User::factory()->create();
    $item = InventoryItem::factory()->for($user)->create(['quantity' => 1]);

    $this->actingAs($user)->post("/inventory/{$item->id}/increment")
        ->assertRedirect('/inventory');
    $this->assertSame(2, $item->fresh()->quantity);

    $this->actingAs($user)->post("/inventory/{$item->id}/decrement")
        ->assertRedirect('/inventory');
    $this->assertSame(1, $item->fresh()->quantity);
});

test('quantity cannot be decremented below zero', function () {
    $user = User::factory()->create();
    $item = InventoryItem::factory()->for($user)->create(['quantity' => 0]);

    $this->actingAs($user)->post("/inventory/{$item->id}/decrement");

    $this->assertSame(0, $item->fresh()->quantity);
});

test('a user can delete an inventory item', function () {
    $user = User::factory()->create();
    $item = InventoryItem::factory()->for($user)->create();

    $this->actingAs($user)->delete("/inventory/{$item->id}")
        ->assertRedirect('/inventory');

    $this->assertDatabaseMissing('inventory_items', ['id' => $item->id]);
});

test('a user cannot modify another users inventory item', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $item = InventoryItem::factory()->for($owner)->create(['quantity' => 1]);

    $this->actingAs($intruder)->post("/inventory/{$item->id}/increment")
        ->assertForbidden();

    $this->actingAs($intruder)->delete("/inventory/{$item->id}")
        ->assertForbidden();

    $this->assertSame(1, $item->fresh()->quantity);
    $this->assertNotNull($item->fresh());
});
