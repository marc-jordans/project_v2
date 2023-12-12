<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class DetailsController extends Controller
{
    public function index(int $id)
    {
        // Get user info and group id
        $user_group_id = 1;
        if (Auth::check()) {
            $user_group_id = Auth::user()->groups->id;
        }

        $data = Product::singleProduct($id)->productinfo($user_group_id)->get()->first();
        // dd($data);

        return view('template0_pages.detailspage', compact('data'));
    }
}
