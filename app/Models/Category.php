<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Cascade delete: removing a category removes its products,
     * and deleting each product (via ->delete(), not a mass query)
     * fires Product's own deleting event, which cleans up its media.
     */
    protected static function booted(): void
    {
        static::deleting(function (Category $category) {
            $category->products()->get()->each->delete();
        });
    }
}
