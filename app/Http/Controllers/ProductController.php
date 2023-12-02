<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        // Get user info and group id
        $user_group_id = 1;
        if (Auth::check()) {
            $user_group_id = Auth::user()->groups->id;
        }

        $product_data = Product::productInfo($user_group_id)->get();
        $product_data = Product::all();

        // dd($product_data);

        return view('template0_pages.storepage', compact('product_data'));
    }
}
