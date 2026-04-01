<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InventoryController extends Controller
{
    /**
     * GET /inventory
     * Dashboard with stock overview
     */
    public function index(Request $request): Response
    {
        $query = Inventory::with(['product.supplier'])
                          ->join('products', 'products.id', '=', 'inventories.product_id')
                          ->select('inventories.*');

        if ($stock = $request->get('stock')) {
            match ($stock) {
                'out' => $query->whereRaw('(inventories.quantity_on_hand - inventories.quantity_reserved) <= 0'),
                'low' => $query->whereRaw('(inventories.quantity_on_hand - inventories.quantity_reserved) > 0')
                               ->whereRaw('(inventories.quantity_on_hand - inventories.quantity_reserved) <= inventories.reorder_level'),
                'in'  => $query->whereRaw('(inventories.quantity_on_hand - inventories.quantity_reserved) > inventories.reorder_level'),
                default => null,
            };
        }

        if ($search = $request->get('search')) {
            $query->where('products.name', 'LIKE', "%{$search}%");
        }

        $inventories = $query->orderBy('inventories.updated_at', 'desc')
                             ->paginate(15)
                             ->withQueryString();

        // Summary stats
        $stats = [
            'total'      => Inventory::count(),
            'low_stock'  => Inventory::lowStock()->count(),
            'out_of_stock' => Inventory::outOfStock()->count(),
        ];

        return Inertia::render('Inventory/Index', [
            'inventories' => $inventories,
            'stats'       => $stats,
            'filters'     => $request->only(['search', 'stock']),
        ]);
    }

    /**
     * PATCH /inventory/{inventory}/restock
     * Quickly adjust quantity
     */
    public function restock(Request $request, Inventory $inventory): RedirectResponse
    {
        $validated = $request->validate([
            'quantity'  => 'required|integer|min:1',
            'operation' => 'required|in:add,set,subtract',
        ]);

        match ($validated['operation']) {
            'add'      => $inventory->increment('quantity_on_hand', $validated['quantity']),
            'subtract' => $inventory->decrement('quantity_on_hand', $validated['quantity']),
            'set'      => $inventory->update(['quantity_on_hand' => $validated['quantity']]),
        };

        $inventory->update(['last_restocked_at' => now()]);

        return back()->with('success', 'Inventory updated successfully.');
    }
}
