<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Get user info and group id
        $user_group_id = 1;
        if (Auth::check()) {
            $user_group_id = Auth::user()->groups->id;
        }

        $product_data = Product::productInfo($user_group_id)->get();
        $product_data = Product::all();
        $product_data = $this->filterProducts($request);
        // dd($product_data);

        $category_data = Product::select('product_category')->distinct()->get();

        return view('template_pages.storepage', compact('product_data', 'category_data'));
    }

    public function filterProducts(Request $request)
    {
        $params = $request->query();
        $product_data = Product::where('id', '>', 1);

        foreach ($params as $key => $value) {
            // code...

            if (empty($value)) {
                continue;
            }

            switch ($key) {
                case 'category':
                    $product_data->where('product_category', $value);
                    break;
                case 'search':
                    $product_data->where('product_title', 'LIKE', '%'.$value.'%');
                    break;
                case 'min_price':
                    $product_data->where('product_price', '>=', $value);
                    break;
                case 'max_price':
                    $product_data->where('product_price', '<=', $value);
                    break;
                case 'sort':
                    $keyValues = $this->orderBy($value);
                    $product_data->orderBy($keyValues[0], $keyValues[1]);
                    break;

                default:
                    // code...
                    break;
            }
        }

        return $product_data->get();
    }

    public function orderBy($value)
    {
        switch ($value) {
            case 'title':
                return ['product_title', 'ASC'];
                break;
            case 'title-desc':
                return ['product_title', 'DESC'];
                break;
            case 'price':
                return ['product_price', 'ASC'];
                break;
            case 'price-desc':
                return ['product_price', 'DESC'];
                break;
            case 'value':
                // OTHER SORT FEATURES GO HERE
                break;

            default:
                return ['product_title', 'ASC'];
                break;
        }
    }
}
