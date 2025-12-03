<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'images',
        'price',
        'waiting_time',
        'quantity'
    ];

    protected $casts = [
        'images' => 'array',
    ];

    /**
     * Get the category that owns the product.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Check if product is in stock
     */
    public function isInStock(): bool
    {
        return $this->quantity > 0;
    }

    /**
     * Check if specific quantity is available
     */
    public function hasStock(int $quantity): bool
    {
        return $this->quantity >= $quantity;
    }

    /**
     * Get stock status text
     */
    public function getStockStatusAttribute(): string
    {
        if ($this->quantity <= 0) {
            return 'Out of Stock';
        } elseif ($this->quantity <= 5) {
            return 'Low Stock';
        } else {
            return 'In Stock';
        }
    }

    /**
     * Get stock status color for display
     */
    public function getStockStatusColorAttribute(): string
    {
        if ($this->quantity <= 0) {
            return 'danger';
        } elseif ($this->quantity <= 5) {
            return 'warning';
        } else {
            return 'success';
        }
    }
}