<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[Fillable(['name', 'description', 'price', 'quantity'])]
class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $casts = [
        'price' => 'float',
        'quantity' => 'integer',
    ];

    protected static function booted(): void
    {
        // Invalidando o cache criado em ProductController::index
        static::saved(fn() => Cache::tags(['products'])->flush());
        static::deleted(fn() => Cache::tags(['products'])->flush());
    }
}
