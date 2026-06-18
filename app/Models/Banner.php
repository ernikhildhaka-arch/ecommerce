<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title',
        'subtitle',  // ✅ ADD KARO
        'image',
        'link',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}