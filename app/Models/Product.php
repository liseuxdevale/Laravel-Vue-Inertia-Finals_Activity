<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'supplier_id',
        'name',
        'sku',
        'slug',
        'description',
        'category',
        'brand',
        'unit',
        'price',
        'cost_price',
        'image',
        'status',
    ];

    protected $casts = [
        'price'      => 'decimal:2',
        'cost_price' => 'decimal:2',
    ];

    // ─── Lifecycle Hooks ───────────────────────────────────

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name) . '-' . Str::random(6);
            }
            if (empty($product->sku)) {
                $product->sku = strtoupper(Str::random(3)) . '-' . now()->format('ymd') . '-' . rand(1000, 9999);
            }
        });
    }

    // ─── Relationships ─────────────────────────────────────

    /**
     * Many Products → One Supplier
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * One Product → One Inventory
     */
    public function inventory(): HasOne
    {
        return $this->hasOne(Inventory::class);
    }

    // ─── Scopes ────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    // ─── Accessors ─────────────────────────────────────────

    public function getMarginAttribute(): float
    {
        if ($this->price <= 0) return 0;
        return round((($this->price - $this->cost_price) / $this->price) * 100, 2);
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->inventory
            ? $this->inventory->quantity_available <= $this->inventory->reorder_level
            : false;
    }
}
