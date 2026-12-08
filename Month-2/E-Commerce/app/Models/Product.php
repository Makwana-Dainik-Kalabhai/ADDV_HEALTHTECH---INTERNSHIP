<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    public $fillable = ["name", "slug", "category_id", "description", "image", "product_images", "discount", "price", "discount_price", "stock", "brand"];
    //
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function wishlistUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'wishlists');
    }

    public function cartUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, "carts");
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
