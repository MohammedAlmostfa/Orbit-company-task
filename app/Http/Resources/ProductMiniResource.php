<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class ProductMiniResource
 *
 * Transforms the Product model into a lightweight, specific JSON array
 * for nested inclusion inside category payloads to match the API specification.
 *
 * Slim product shape used inside GET /api/categories/{id},
 * matching the spec's minimal product fields.
 *
 * @package App\Http\Resources
 * @mixin \App\Models\Product
 */
class ProductMiniResource extends JsonResource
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
            'id'    => $this->id,
            'name'  => $this->name,
            'price' => $this->price,
            'offer' => $this->offer,
        ];
    }
}
