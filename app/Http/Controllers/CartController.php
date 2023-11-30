<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // Load cart page
    public function index()
    {
        // Get user info and group id
        $user_group_id = 1;
        if (Auth::check()) {
            $user_group_id = Auth::user()->groups->id;
        }

        $user = Auth::user();
        $cart_data = $user->products()->productInfo($user_group_id)->get();
        $cart_data->calculateSubTotal();

        return view('template0_pages_test.cartpage', compact('cart_data'));
    }

    public function store(Request $request)
    {
        // dd($request);
        Cart::updateOrCreate(
            ['user_id' => Auth::id(), 'product_id' => $request->product_id],
            ['cart_quantity' => DB::raw('cart_quantity + '.$request->cart_quantity), 'updated_at' => now()]
        );

        return redirect()->route('cart.index')->with('message', 'Product succesfully added to cart');
    }

    public function destroy(Request $request)
    {
        Cart::where('id', $request->cart_id)
        ->where('user_id', Auth::id())
        ->delete();

        return redirect()->route('cart.index')->with('message', 'Product succesfully removed to cart');
    }
}
