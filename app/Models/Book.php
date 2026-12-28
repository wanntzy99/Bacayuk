<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
        'category_id',
        'publisher_id',
        'title',
        'slug',
        'author',
        'isbn',
        'price',
        'discount_price',
        'stock',
        'pages',
        'published_year',
        'weight_grams',
        'cover_image',
        'description',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'discount_price' => 'integer',
            'stock' => 'integer',
            'pages' => 'integer',
            'published_year' => 'integer',
            'weight_grams' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the effective selling price (discount_price if valid and lower than price).
     */
    public function getEffectivePriceAttribute(): int
    {
        if ($this->discount_price !== null && $this->discount_price > 0 && $this->discount_price < $this->price) {
            return $this->discount_price;
        }

        return $this->price;
    }

    /**
     * Get discount percentage if the book has an active discount price.
     */
    public function getDiscountPercentAttribute(): int
    {
        if ($this->effective_price < $this->price && $this->price > 0) {
            return (int) round((($this->price - $this->effective_price) / $this->price) * 100);
        }

        return 0;
    }

    /**
     * Get public URL for the locally stored cover image.
     */
    public function getCoverUrlAttribute(): ?string
    {
        if (! $this->cover_image) {
            return null;
        }

        return asset('storage/' . ltrim($this->cover_image, '/'));
    }
}
