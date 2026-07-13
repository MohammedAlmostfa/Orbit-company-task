<?php

namespace App\Models;

use App\Traits\HasCustomMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Product extends Model
{
    use HasFactory, HasCustomMedia;

    protected $fillable = ['name', 'price', 'description', 'offer', 'category_id'];

    // 'image' is not a DB column: it's derived from the media relation
    // below, so the JSON payload still matches the API spec exactly.
    protected $appends = ['image'];

    protected $casts = [
        'price' => 'decimal:2',
        'offer' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    public function getImageAttribute(): ?string
    {
        // relationLoaded avoids an N+1 query when listing many products
        $media = $this->relationLoaded('media') ? $this->media->first() : $this->media()->first();

        return $media?->path;
    }

    protected static function booted(): void
    {
        static::deleting(function (Product $product) {
            $product->deleteMedia($product->media);
        });
    }
}
