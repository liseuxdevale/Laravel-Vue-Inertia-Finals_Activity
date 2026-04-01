<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity_on_hand',
        'quantity_reserved',
        'reorder_level',
        'reorder_quantity',
        'max_stock_level',
        'warehouse_location',
        'bin_location',
        'last_restocked_at',
        'last_counted_at',
        'notes',
    ];

    protected $casts = [
        'last_restocked_at' => 'datetime',
        'last_counted_at'   => 'datetime',
    ];

    // ─── Relationships ─────────────────────────────────────

    /**
     * One Inventory → One Product (inverse)
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // ─── Scopes ────────────────────────────────────────────

    public function scopeLowStock($query)
    {
        return $query->whereRaw('(quantity_on_hand - quantity_reserved) <= reorder_level');
    }

    public function scopeOutOfStock($query)
    {
        return $query->whereRaw('(quantity_on_hand - quantity_reserved) <= 0');
    }

    // ─── Accessors ─────────────────────────────────────────

    public function getStockStatusAttribute(): string
    {
        $available = $this->quantity_on_hand - $this->quantity_reserved;
        if ($available <= 0) return 'out_of_stock';
        if ($available <= $this->reorder_level) return 'low_stock';
        return 'in_stock';
    }
}
