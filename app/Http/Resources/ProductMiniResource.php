<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Slim product shape used inside GET /api/categories/{id},
 * matching the spec's minimal product fields.
 */
class ProductMiniResource extends JsonResource
{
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
