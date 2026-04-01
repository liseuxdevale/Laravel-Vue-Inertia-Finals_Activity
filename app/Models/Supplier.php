<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'contact_person',
        'status',
        'notes',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    // ─── Relationships ─────────────────────────────────────

    /**
     * One Supplier → Many Products
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // ─── Scopes ────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // ─── Accessors ─────────────────────────────────────────

    public function getProductCountAttribute(): int
    {
        return $this->products()->count();
    }
}
