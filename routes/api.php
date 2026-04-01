<?php
// routes/api.php
//
// Public API – no authentication required.
// All routes are prefixed /api/v1 and pass through ApiMiddleware.

use App\Http\Controllers\Api\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware(['api', \App\Http\Middleware\ApiMiddleware::class])->group(function () {

    // ── Products ──────────────────────────────────────────
    //
    // GET /api/v1/products                  → paginated product list (with filters)
    // GET /api/v1/products/stats            → aggregate stats
    // GET /api/v1/products/categories       → distinct categories
    // GET /api/v1/products/low-stock        → products below reorder level
    // GET /api/v1/products/slug/{slug}      → find product by slug
    // GET /api/v1/products/{id}             → single product by ID

    Route::prefix('products')->group(function () {
        Route::get('/',            [ProductApiController::class, 'index'])->name('api.products.index');
        Route::get('/stats',       [ProductApiController::class, 'stats'])->name('api.products.stats');
        Route::get('/categories',  [ProductApiController::class, 'categories'])->name('api.products.categories');
        Route::get('/low-stock',   [ProductApiController::class, 'lowStock'])->name('api.products.low-stock');
        Route::get('/slug/{slug}', [ProductApiController::class, 'showBySlug'])->name('api.products.show-slug');
        Route::get('/{id}',        [ProductApiController::class, 'show'])->name('api.products.show');
    });

});
