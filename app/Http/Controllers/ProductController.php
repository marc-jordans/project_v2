<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        // $product_data = Product::productInfo()->get();
        $product_data = Product::all();

        return view('template0_pages_test.storepage', compact('product_data'));
    }
}
