<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * Used for public API responses — shapes the JSON cleanly.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'sku'         => $this->sku,
            'slug'        => $this->slug,
            'description' => $this->description,
            'category'    => $this->category,
            'brand'       => $this->brand,
            'unit'        => $this->unit,
            'price'       => (float) $this->price,
            'cost_price'  => (float) $this->cost_price,
            'margin'      => $this->margin . '%',
            'image'       => $this->image
                                ? asset('storage/' . $this->image)
                                : null,
            'status'      => $this->status,
            'supplier'    => $this->whenLoaded('supplier', fn () => [
                'id'             => $this->supplier->id,
                'name'           => $this->supplier->name,
                'email'          => $this->supplier->email,
                'contact_person' => $this->supplier->contact_person,
                'city'           => $this->supplier->city,
                'country'        => $this->supplier->country,
            ]),
            'inventory'   => $this->whenLoaded('inventory', fn () => $this->inventory ? [
                'quantity_on_hand'    => $this->inventory->quantity_on_hand,
                'quantity_reserved'   => $this->inventory->quantity_reserved,
                'quantity_available'  => $this->inventory->quantity_on_hand - $this->inventory->quantity_reserved,
                'reorder_level'       => $this->inventory->reorder_level,
                'stock_status'        => $this->inventory->stock_status,
                'warehouse_location'  => $this->inventory->warehouse_location,
                'last_restocked_at'   => $this->inventory->last_restocked_at?->toISOString(),
            ] : null),
            'created_at'  => $this->created_at->toISOString(),
            'updated_at'  => $this->updated_at->toISOString(),
        ];
    }
}
