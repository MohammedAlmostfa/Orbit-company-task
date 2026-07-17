<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class CategoryMiniResource
 *
 * Transforms the Category model into a lightweight, specific JSON array
 * for nested inclusion inside product payloads to match the API specification.
 *
 * @package App\Http\Resources
 * @mixin \App\Models\Category
 */
class CategoryMiniResource extends JsonResource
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
        ];
    }
}
