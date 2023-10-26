<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // =============== RELATIONSHIPS ==================

    // =============== CUSTOM COLLECTION ==============

    // =============== SCOPE / FREQUENTLY USED QUERIES =============
    public function scopeProductInfo(Builder $query): void
    {
        $query->where('product_is_active', 1);
    }

    // =============== FUNCTIONS =====================
}
