<?php

namespace App\Http\Controllers;

use App\Helpers\PointsHelper;
use App\Models\points\PointsDiscount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        // Get user and group id
        $user = Auth::user();
        $user_group_id = $user->groups->id;

        // Get items in the cart
        $cart_data = $user->products()->productInfo()->get();

        $shipping_address = $user->addresses->first();

        // Calculate subtotal
        $cart_data->calculateSubTotal();

        $points_helper = new PointsHelper();
        $points_helper->setValues($cart_data->getSubTotal(), $user->total_points, $user_group_id);
        $discount_data = PointsDiscount::all();

        return view('template0_pages.checkoutpage', compact('cart_data', 'shipping_address', 'points_helper', 'discount_data'));
    }

    public function points(Request $request)
    {
        $message = PointsHelper::exchangePoints($request->points_exchanged);

        return redirect()->route('checkout.index')->with('message', $message);
    }
}
