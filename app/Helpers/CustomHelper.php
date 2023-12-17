<?php

namespace App\Helpers;

use Carbon\Carbon;

class CustomHelper
{
    public static function formatPrice($price)
    {
        return number_format($price, 2, '.', ',');
    }

    public static function formatDateToReadable($date)
    {
        return Carbon::createFromFormat('Y-m-d H:i:s', $date)->format('F jS, Y');
    }

    public static function getDiscountPrice(float $total, $discount)
    {
        $value = $total - (($discount / 100) * $total);

        return number_format($value, 2, '.', '');
    }

    public static function calculateDiscountedPrice($total, $discount)
    {
        $value = $total - (($discount / 100) * $total);

        // $value = $total - bcmul(bcdiv($discount, 100, 10), $total);

        return number_format($value, 2, '.', '');
    }
}
