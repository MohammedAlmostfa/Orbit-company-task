<?php

namespace App\Models;

use App\Traits\HasCustomMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Class Product
 *
 * Represents a product entity with multi-media polymorphic capability.
 *
 * @package App\Models
 * @property int $id
 * @property string $name
 * @property string $price
 * @property string|null $description
 * @property string|null $offer
 * @property int $category_id
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 * @property-read string|null $image Virtual attribute derived from media paths.
 * @property-read \App\Models\Category $category
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Media[] $media
 */
class Product extends Model
{
    use HasFactory, HasCustomMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['name', 'price', 'description', 'offer', 'category_id'];

    /**
     * The accessors to append to the model's array form.
     *
     * 'image' is not a DB column; it is dynamically extracted from
     * the media relationship to fulfill the API specification.
     *
     * @var array<int, string>
     */
    protected $appends = ['image'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'offer' => 'decimal:2',
    ];

    /**
     * Get the category that owns this product.
     *
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all of the product's associated media records.
     *
     * @return MorphMany
     */
    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    /**
     * Accessor for the dynamic 'image' attribute.
     *
     * Pulls the storage file path from the first linked media item.
     * Utilizes relationLoaded checks to prevent costly N+1 query patterns.
     *
     * @return string|null
     */
    public function getImageAttribute(): ?string
    {
        $media = $this->relationLoaded('media') ? $this->media->first() : $this->media()->first();

        return $media?->path;
    }

    /**
     * The "booted" method of the model.
     *
     * Triggers clean-up handlers to guarantee underlying files are dropped
     * from disk storage upon individual product removal.
     *
     * @return void
     */
    protected static function booted(): void
    {
        static::deleting(function (Product $product) {
            // Drop related attachment storage files alongside DB records
            $product->deleteMedia($product->media);
        });
    }
}
