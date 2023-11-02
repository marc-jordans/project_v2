<?php

namespace App\Http\Controllers;

use App\Models\Product;

class DetailsController extends Controller
{
    public function index(int $id)
    {
        $data = Product::singleProduct($id)->productinfo()->get()->first();
        // dd($data);

        return view('template0_pages_test.detailspage', compact('data'));
    }
}
