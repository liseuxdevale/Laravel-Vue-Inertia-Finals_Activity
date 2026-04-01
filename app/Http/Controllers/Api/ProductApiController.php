<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * ProductApiController
 *
 * Public API endpoints — no authentication required.
 * All endpoints return JSON via the ApiMiddleware pipeline.
 *
 * Base URL: /api/v1/products
 */
class ProductApiController extends Controller
{
    /**
     * GET /api/v1/products
     *
     * List all active products with optional filtering.
     *
     * Query params:
     *   ?search=keyword        - search in name, description, brand
     *   ?category=Peripherals  - filter by category
     *   ?supplier_id=1         - filter by supplier
     *   ?status=active         - filter by status (default: active)
     *   ?min_price=500         - filter by minimum price
     *   ?max_price=5000        - filter by maximum price
     *   ?stock=low             - "low" | "out" | "in"
     *   ?sort=price_asc        - price_asc | price_desc | name_asc | name_desc | newest
     *   ?per_page=15           - items per page (max 100)
     *   ?with=supplier,inventory - eager load relations
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Product::query()->with(['supplier', 'inventory']);

        // ── Filters ──────────────────────────────────────
        $status = $request->get('status', 'active');
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('brand', 'LIKE', "%{$search}%")
                  ->orWhere('sku', 'LIKE', "%{$search}%");
            });
        }

        if ($category = $request->get('category')) {
            $query->where('category', $category);
        }

        if ($supplierId = $request->get('supplier_id')) {
            $query->where('supplier_id', $supplierId);
        }

        if ($minPrice = $request->get('min_price')) {
            $query->where('price', '>=', (float) $minPrice);
        }

        if ($maxPrice = $request->get('max_price')) {
            $query->where('price', '<=', (float) $maxPrice);
        }

        // Filter by stock status via inventory join
        if ($stock = $request->get('stock')) {
            $query->whereHas('inventory', function ($q) use ($stock) {
                match ($stock) {
                    'out'  => $q->whereRaw('(quantity_on_hand - quantity_reserved) <= 0'),
                    'low'  => $q->whereRaw('(quantity_on_hand - quantity_reserved) > 0')
                                ->whereRaw('(quantity_on_hand - quantity_reserved) <= reorder_level'),
                    'in'   => $q->whereRaw('(quantity_on_hand - quantity_reserved) > reorder_level'),
                    default => null,
                };
            });
        }

        // ── Sorting ───────────────────────────────────────
        match ($request->get('sort', 'newest')) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name_asc'   => $query->orderBy('name', 'asc'),
            'name_desc'  => $query->orderBy('name', 'desc'),
            default      => $query->orderBy('created_at', 'desc'),
        };

        // ── Pagination ────────────────────────────────────
        $perPage = min((int) $request->get('per_page', 15), 100);
        $products = $query->paginate($perPage)->withQueryString();

        return ProductResource::collection($products);
    }

    /**
     * GET /api/v1/products/{id}
     *
     * Get a single product by ID with full details.
     */
    public function show(int $id): ProductResource|JsonResponse
    {
        $product = Product::with(['supplier', 'inventory'])->find($id);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found.',
            ], 404);
        }

        return new ProductResource($product);
    }

    /**
     * GET /api/v1/products/slug/{slug}
     *
     * Get a single product by its URL slug.
     */
    public function showBySlug(string $slug): ProductResource|JsonResponse
    {
        $product = Product::with(['supplier', 'inventory'])
                          ->where('slug', $slug)
                          ->first();

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found.',
            ], 404);
        }

        return new ProductResource($product);
    }

    /**
     * GET /api/v1/products/categories
     *
     * Return all distinct product categories.
     */
    public function categories(): JsonResponse
    {
        $categories = Product::active()
            ->select('category')
            ->distinct()
            ->whereNotNull('category')
            ->orderBy('category')
            ->pluck('category');

        return response()->json([
            'success' => true,
            'data'    => $categories,
            'count'   => $categories->count(),
        ]);
    }

    /**
     * GET /api/v1/products/low-stock
     *
     * Return products that are at or below reorder level.
     */
    public function lowStock(Request $request): AnonymousResourceCollection
    {
        $products = Product::with(['supplier', 'inventory'])
            ->active()
            ->whereHas('inventory', function ($q) {
                $q->whereRaw('(quantity_on_hand - quantity_reserved) <= reorder_level');
            })
            ->paginate(min((int) $request->get('per_page', 15), 100))
            ->withQueryString();

        return ProductResource::collection($products);
    }

    /**
     * GET /api/v1/products/stats
     *
     * Return aggregate inventory statistics.
     */
    public function stats(): JsonResponse
    {
        $totalProducts    = Product::active()->count();
        $totalCategories  = Product::active()->distinct('category')->count('category');
        $totalSuppliers   = Product::active()->distinct('supplier_id')->count('supplier_id');
        $outOfStock       = Product::active()
                                ->whereHas('inventory', fn($q) => $q->whereRaw('(quantity_on_hand - quantity_reserved) <= 0'))
                                ->count();
        $lowStock         = Product::active()
                                ->whereHas('inventory', fn($q) => $q->whereRaw('(quantity_on_hand - quantity_reserved) > 0')
                                    ->whereRaw('(quantity_on_hand - quantity_reserved) <= reorder_level'))
                                ->count();
        $avgPrice         = Product::active()->avg('price');
        $totalValue       = \App\Models\Inventory::join('products', 'products.id', '=', 'inventories.product_id')
                                ->where('products.status', 'active')
                                ->selectRaw('SUM(inventories.quantity_on_hand * products.cost_price) as total')
                                ->value('total');

        return response()->json([
            'success' => true,
            'data'    => [
                'total_products'   => $totalProducts,
                'total_categories' => $totalCategories,
                'total_suppliers'  => $totalSuppliers,
                'out_of_stock'     => $outOfStock,
                'low_stock'        => $lowStock,
                'average_price'    => round((float) $avgPrice, 2),
                'total_inventory_value' => round((float) $totalValue, 2),
            ],
        ]);
    }
}
