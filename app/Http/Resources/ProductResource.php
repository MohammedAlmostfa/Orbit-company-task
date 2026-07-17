<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class ProductResource
 *
 * Transforms the Product model along with its optional category relation
 * into a structured JSON response array to match the API specification.
 *
 * @package App\Http\Resources
 * @mixin \App\Models\Product
 */
class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'price'       => $this->price,
            'description' => $this->description,
            'offer'       => $this->offer,
            'image'       => $this->image,
            'category_id' => $this->category_id,
            // Conditional loading prevents unexpected queries if the relation isn't pre-loaded
            'category'    => new CategoryMiniResource($this->whenLoaded('category')),
        ];
    }
}
