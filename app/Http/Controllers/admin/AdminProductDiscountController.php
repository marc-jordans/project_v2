<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use App\Models\Group;
use App\Models\Product;
use App\Models\ProductDiscount;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminProductDiscountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $product_data = Product::all();
        $all_products = Product::all();
        $all_discounts = Discount::all();
        $all_groups = Group::all();

        return view('admin.template_pages_default.admin-add-product-discounts',
            compact('product_data', 'all_products', 'all_discounts', 'all_groups'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // assign one discount to all products
        if ($request->assign_or_delete == 1 && $request->product_id == 0) {
            $this->discountsToAll($request);

            return redirect()->route('admin.product-discounts.create')->with('message', 'Discount assigned to all products');
        }

        // remove one discount from all products
        if ($request->assign_or_delete == 0 && $request->product_id == 0) {
            $this->removeFromAll($request);

            return redirect()->route('admin.product-discounts.create')->with('message', 'Discount removed from all products');
        }

        // remove discount from one product
        if ($request->assign_or_delete == 0 && $request->product_id == 0) {
            $this->removeFromOne($request);

            return redirect()->route('admin.product-discounts.create')->with('message', 'Discount removed from one product');
        }

        // assign one discount to one product
        if ($request->assign_or_delete == 1 && $request->product_id > 0) {
            $product = Product::findOrFail($request->product_id);
            $product->discounts()->attach($request->discount_id, [
                'group_id' => $request->group_id,
                'discount_start_date' => Carbon::createFromDate($request->discount_start_date)->startOfDay(),
                'discount_expiry_date' => Carbon::createFromDate($request->discount_expiry_date)->endOfDay(),
            ]);

            return redirect()->route('admin.product-discounts.create')->with('message', 'Discount assigned to a product');
        }
    }

    public function discountsToAll(Request $request)
    {
        $product_discounts_array = [];
        $product_data = Product::all();

        foreach ($product_data as $data) {
            array_push($product_discounts_array,
                [
                    'product_id' => $data->id,
                    'discount_id' => $request->discount_id,
                    'group_id' => $request->group_id,
                    'discount_start_date' => Carbon::createFromDate($request->discount_start_date)->startOfDay(),
                    'discount_expiry_date' => Carbon::createFromDate($request->discount_expiry_date)->endOfDay(),
                ]
            );
        }

        ProductDiscount::insert($product_discounts_array);
    }

    // Remove all discounts from all products
    public function removeFromAll(Request $request)
    {
        ProductDiscount::where('discount_id', $request->discount_id)->delete();
    }

    // Remove a discount from a product
    public function removeFromOne(Request $request)
    {
        ProductDiscount::where('discount_id', $request->discount_id)
        ->where('product_id', $request->product_id)
        ->delete();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    }
}
