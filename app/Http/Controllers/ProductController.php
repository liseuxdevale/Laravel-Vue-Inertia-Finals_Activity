<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    /**
     * GET /products
     * Render Products index via Inertia → Vue
     */
    public function index(Request $request): Response
    {
        $query = Product::with(['supplier', 'inventory'])
                        ->withTrashed($request->boolean('trashed'));

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('sku', 'LIKE', "%{$search}%")
                  ->orWhere('category', 'LIKE', "%{$search}%");
            });
        }

        if ($category = $request->get('category')) {
            $query->where('category', $category);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $products = $query->orderBy('created_at', 'desc')
                         ->paginate(12)
                         ->withQueryString();

        $categories = Product::select('category')
                             ->distinct()
                             ->whereNotNull('category')
                             ->pluck('category');

        return Inertia::render('Products/Index', [
            'products'   => $products,
            'categories' => $categories,
            'filters'    => $request->only(['search', 'category', 'status']),
        ]);
    }

    /**
     * GET /products/create
     */
    public function create(): Response
    {
        return Inertia::render('Products/Create', [
            'suppliers' => Supplier::active()->select('id', 'name')->get(),
        ]);
    }

    /**
     * POST /products
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id'         => 'required|exists:suppliers,id',
            'name'                => 'required|string|max:255',
            'description'         => 'nullable|string',
            'category'            => 'nullable|string|max:100',
            'brand'               => 'nullable|string|max:100',
            'unit'                => 'required|string|max:50',
            'price'               => 'required|numeric|min:0',
            'cost_price'          => 'required|numeric|min:0',
            'status'              => ['required', Rule::in(['active', 'inactive', 'discontinued'])],
            // Inventory
            'quantity_on_hand'    => 'required|integer|min:0',
            'quantity_reserved'   => 'nullable|integer|min:0',
            'reorder_level'       => 'required|integer|min:0',
            'reorder_quantity'    => 'required|integer|min:1',
            'max_stock_level'     => 'nullable|integer|min:1',
            'warehouse_location'  => 'nullable|string|max:100',
            'bin_location'        => 'nullable|string|max:50',
        ]);

        $product = Product::create([
            'supplier_id' => $validated['supplier_id'],
            'name'        => $validated['name'],
            'slug'        => Str::slug($validated['name']) . '-' . Str::random(6),
            'sku'         => strtoupper(Str::random(3)) . '-' . now()->format('ymd') . '-' . rand(1000, 9999),
            'description' => $validated['description'] ?? null,
            'category'    => $validated['category'] ?? null,
            'brand'       => $validated['brand'] ?? null,
            'unit'        => $validated['unit'],
            'price'       => $validated['price'],
            'cost_price'  => $validated['cost_price'],
            'status'      => $validated['status'],
        ]);

        Inventory::create([
            'product_id'         => $product->id,
            'quantity_on_hand'   => $validated['quantity_on_hand'],
            'quantity_reserved'  => $validated['quantity_reserved'] ?? 0,
            'reorder_level'      => $validated['reorder_level'],
            'reorder_quantity'   => $validated['reorder_quantity'],
            'max_stock_level'    => $validated['max_stock_level'] ?? 500,
            'warehouse_location' => $validated['warehouse_location'] ?? null,
            'bin_location'       => $validated['bin_location'] ?? null,
            'last_restocked_at'  => now(),
        ]);

        return redirect()->route('products.index')
                         ->with('success', "Product '{$product->name}' created successfully.");
    }

    /**
     * GET /products/{product}
     */
    public function show(Product $product): Response
    {
        $product->load(['supplier', 'inventory']);

        return Inertia::render('Products/Show', [
            'product' => $product,
        ]);
    }

    /**
     * GET /products/{product}/edit
     */
    public function edit(Product $product): Response
    {
        $product->load(['supplier', 'inventory']);

        return Inertia::render('Products/Edit', [
            'product'   => $product,
            'suppliers' => Supplier::active()->select('id', 'name')->get(),
        ]);
    }

    /**
     * PUT /products/{product}
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id'        => 'required|exists:suppliers,id',
            'name'               => 'required|string|max:255',
            'description'        => 'nullable|string',
            'category'           => 'nullable|string|max:100',
            'brand'              => 'nullable|string|max:100',
            'unit'               => 'required|string|max:50',
            'price'              => 'required|numeric|min:0',
            'cost_price'         => 'required|numeric|min:0',
            'status'             => ['required', Rule::in(['active', 'inactive', 'discontinued'])],
            'quantity_on_hand'   => 'required|integer|min:0',
            'quantity_reserved'  => 'nullable|integer|min:0',
            'reorder_level'      => 'required|integer|min:0',
            'reorder_quantity'   => 'required|integer|min:1',
            'max_stock_level'    => 'nullable|integer|min:1',
            'warehouse_location' => 'nullable|string|max:100',
            'bin_location'       => 'nullable|string|max:50',
        ]);

        $product->update([
            'supplier_id' => $validated['supplier_id'],
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'category'    => $validated['category'] ?? null,
            'brand'       => $validated['brand'] ?? null,
            'unit'        => $validated['unit'],
            'price'       => $validated['price'],
            'cost_price'  => $validated['cost_price'],
            'status'      => $validated['status'],
        ]);

        $product->inventory()->updateOrCreate(
            ['product_id' => $product->id],
            [
                'quantity_on_hand'   => $validated['quantity_on_hand'],
                'quantity_reserved'  => $validated['quantity_reserved'] ?? 0,
                'reorder_level'      => $validated['reorder_level'],
                'reorder_quantity'   => $validated['reorder_quantity'],
                'max_stock_level'    => $validated['max_stock_level'] ?? 500,
                'warehouse_location' => $validated['warehouse_location'] ?? null,
                'bin_location'       => $validated['bin_location'] ?? null,
            ]
        );

        return redirect()->route('products.index')
                         ->with('success', "Product '{$product->name}' updated successfully.");
    }

    /**
     * DELETE /products/{product}
     */
    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete(); // soft delete

        return redirect()->route('products.index')
                         ->with('success', "Product '{$name}' deleted.");
    }
}
