<?php

namespace App\Models;

use App\Helpers\CustomHelper;
use App\Helpers\ProductCollectionHelper;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    use HasFactory;

    // =============== RELATIONSHIPS ==================
    /**
     * The discounts that belong to the Product.
     */
    public function discounts(): BelongsToMany
    {
        return $this->belongsToMany(Discount::class, 'product_discounts')
        ->withPivot('id', 'product_id', 'discount_id', 'group_id', 'discount_start_date', 'discount_expiry_date');
    }

    // =============== CUSTOM COLLECTION ==============
    public function newCollection(array $models = [])
    {
        return new ProductCollectionHelper($models);
    }

    // =============== SCOPE / FREQUENTLY USED QUERIES =============
    public function scopeProductInfo(Builder $query, int $group_id = 1): void
    {
        $query->with(['discounts' => function ($query) use ($group_id) {
            $query->wherePivot('discount_start_date', '<=', Carbon::now())
            ->wherePivot('discount_expiry_date', '>', Carbon::now())
            ->wherePivot('group_id', $group_id);
        }]
        );
    }

    public function scopeSingleProduct(Builder $query, int $id): void
    {
        $query->where('products.id', $id);
    }

    // =============== FUNCTIONS =====================

    public function hasDiscounts()
    {
        return !$this->discounts->isEmpty();
    }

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
        if ($this->hasDiscounts()) {
            return CustomHelper::getDiscountPrice($this->product_price, $this->discounts[0]->discount_percent);
        }

        return $this->product_price;
    }

    public function getDiscountPercent()
    {
        return ($this->hasDiscounts()) ? $this->discounts[0]->discount_percent : 0;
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
