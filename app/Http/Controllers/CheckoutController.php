<?php

namespace App\Http\Controllers;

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

        // Calculate subtotal
        $cart_data->calculateSubTotal();

        return view('template0_pages_test.checkoutpage', compact('cart_data'));
    }
}
