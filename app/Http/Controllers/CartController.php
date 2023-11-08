<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function store(Request $request)
    {
        // dd($request);
        Cart::updateOrCreate(
            ['user_id' => Auth::id(), 'product_id' => $request->product_id],
            ['cart_quantity' => DB::raw('cart_quantity + '.$request->cart_quantity), 'updated_at' => now()]
        );

        dd('END OF TEST');
    }
}
