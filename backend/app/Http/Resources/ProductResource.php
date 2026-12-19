<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category' => $this->category,
            'name' => $this->name,
            'brand' => $this->brand,
            'image' => str_starts_with($this->image, '/storage/')
    ? url($this->image)
    : $this->image,
            'description' => $this->description,

            'price30' => (float) $this->price_30,
            'oldPrice30' => $this->old_price_30 !== null
                ? (float) $this->old_price_30
                : null,
            'price50' => (float) $this->price_50,

            'stock30' => (int) $this->stock_30,
            'stock50' => (int) $this->stock_50,

            'badge' => $this->badge,
            'gender' => $this->gender,
            'top' => $this->top,
            'heart' => $this->heart,
            'base' => $this->base,
            'illustrativeImage' => $this->illustrative_image,
        ];
    }
}