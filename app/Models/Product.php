<?php

namespace App\Models;

use App\Helpers\ProductCollectionHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // =============== RELATIONSHIPS ==================

    // =============== CUSTOM COLLECTION ==============
    public function newCollection(array $models = [])
    {
        return new ProductCollectionHelper($models);
    }

    // =============== SCOPE / FREQUENTLY USED QUERIES =============
    public function scopeProductInfo(Builder $query): void
    {
        $query->where('product_is_active', 1);
    }

    public function scopeSingleProduct(Builder $query, int $id): void
    {
        $query->where('products.id', $id);
    }

    // =============== FUNCTIONS =====================

    public function getStockPrice()
    {
        return $this->product_price;
    }

    /**
     * Get discounted price if there is a discount else get a price.
     *
     * @return void
     */
    public function getPrice()
    {
        return $this->product_price;
    }

    public function getImage()
    {
        return asset('storage/'.$this->product_image_path.$this->product_image);
    }

    public function getDetailsLink($id)
    {
        return route('store.show', ['id' => $id]);
    }

    public function getCartQuantityPrice()
    {
        return $this->getPrice() * $this->pivot->cart_quantity;
    }
}
