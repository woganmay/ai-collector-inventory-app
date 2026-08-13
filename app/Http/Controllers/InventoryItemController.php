<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InventoryItemController extends Controller
{
    public function index(Request $request)
    {
        $items = $request->user()->inventoryItems()->latest()->get();

        return view('inventory.index', ['items' => $items]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'],
            'quantity' => ['nullable', 'integer', 'min:0'],
        ]);

        $request->user()->inventoryItems()->create([
            ...$validated,
            'quantity' => $validated['quantity'] ?? 0,
        ]);

        return redirect()->route('inventory.index');
    }

    public function increment(Request $request, InventoryItem $inventoryItem): RedirectResponse
    {
        $this->authorizeOwnership($request, $inventoryItem);

        $inventoryItem->increment('quantity');

        return redirect()->route('inventory.index');
    }

    public function decrement(Request $request, InventoryItem $inventoryItem): RedirectResponse
    {
        $this->authorizeOwnership($request, $inventoryItem);

        if ($inventoryItem->quantity > 0) {
            $inventoryItem->decrement('quantity');
        }

        return redirect()->route('inventory.index');
    }

    public function destroy(Request $request, InventoryItem $inventoryItem): RedirectResponse
    {
        $this->authorizeOwnership($request, $inventoryItem);

        $inventoryItem->delete();

        return redirect()->route('inventory.index');
    }

    private function authorizeOwnership(Request $request, InventoryItem $inventoryItem): void
    {
        abort_unless($inventoryItem->user_id === $request->user()->id, 403);
    }
}
