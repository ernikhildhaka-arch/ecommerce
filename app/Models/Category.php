<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\SubCategory;
use App\Models\Product;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    // One Category → Many SubCategories
    public function subCategories(): HasMany
    {
        return $this->hasMany(SubCategory::class);
    }

    // One Category → Many Products
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}