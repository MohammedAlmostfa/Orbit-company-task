<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class CategoryWithProductsResource
 *
 * Transforms the Category model along with its loaded products relation
 * into a structured JSON response array to match the API specification.
 *
 * @package App\Http\Resources
 * @mixin \App\Models\Category
 */
class CategoryWithProductsResource extends JsonResource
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
            'description' => $this->description,
            // Conditional loading prevents unexpected queries if the relation isn't pre-loaded
            'products'    => ProductMiniResource::collection($this->whenLoaded('products')),
        ];
    }
}
