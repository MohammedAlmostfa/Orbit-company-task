<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Category
 *
 * Represents a product category entity within the system.
 *
 * @package App\Models
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Product[] $products
 */
class Category extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['name', 'description'];

    /**
     * Get the products associated with this category.
     *
     * @return HasMany
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * The "booted" method of the model.
     *
     * Cascade delete: removing a category removes its products,
     * and deleting each product (via ->delete(), not a mass query)
     * fires Product's own deleting event, which cleans up its media.
     *
     * @return void
     */
    protected static function booted(): void
    {
        static::deleting(function (Category $category) {
            // Retrieve and sequentially delete each product to ensure lifecycle hooks fire
            $category->products()->get()->each->delete();
        });
    }
}
