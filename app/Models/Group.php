<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Group extends Model
{
    use HasFactory;

    /**
     * The shipping_methods that belong to the Group.
     */
    public function shipping_methods(): BelongsToMany
    {
        return $this->belongsToMany(ShippingMethod::class, 'shipping_rules', 'group_id', 'shipping_id');
    }
}
