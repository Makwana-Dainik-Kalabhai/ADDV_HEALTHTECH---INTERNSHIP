<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    public $fillable = ["department", "name", "slug", "image", "description"];
    //
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
