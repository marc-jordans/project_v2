<?php

namespace App\Helpers;

use App\Models\Group;

class ShippingHelper
{
    public function getShppingOptionStripe($user_group_id)
    {
        $group_data = Group::find($user_group_id);
        $shipping_data = $group_data->shipping_methods;

        return $shipping_data;
    }
}
