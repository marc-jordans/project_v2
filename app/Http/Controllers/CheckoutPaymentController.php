<?php

namespace App\Http\Controllers;

use App\Helpers\ShippingHelper;
use App\Helpers\StripeCheckout;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutPaymentController extends Controller
{
    public function index(Request $request, $payment)
    {
        // All variables needed
        $user = Auth::user();
        $shipping_helper = new ShippingHelper();
        // $stripe_checkout = new StripeCheckout();
        $order = new Order();
        $insert_data = [];
        $completed = false;

        // Get user group
        $user->groups->id;

        // Get products in cart
        $cart_data = $user->products()->productInfo()->get();

        // Check if cart is empty
        if ($cart_data->isEmpty()) {
            dd('cart is empty');
        }

        // calculate subtotal
        $cart_data->calculateSubtotal();

        // determine payment used
        switch ($payment) {
            case 'debug':
                // code...
                $insert_data = [
                    'order_payment_provider' => 'none',
                    'order_payment_id' => 'none',
                ];
                $completed = true;

                break;
            case 'value':
                // code...
                break;

            default:
                // code...
                break;
        }

        // Validate data to insert
        if (!$completed || empty($insert_data)) {
            dd('Payment incompleted or checkout data is missing');
        }

        // merge all data

        // Create an unpaid order
        $order->user_id = $user->id;
        $order->order_no = '123';
        $order->order_subtotal = $cart_data->getSubtotal();
        $order->order_total = $cart_data->getTotal();
        $order->order_payment_provider = $insert_data['order_payment_provider'];
        $order->order_payment_id = $insert_data['order_payment_id'];
        $order->shipping_id = 1;
        $order->shipping_address_id = 1;
        $order->billing_address_id = 1;
        $order->order_status = 'unpaid';
        $order->save();

        dd('Testing: An order was created');

        // Insert cart items into order_products table

        // Redirect user
    }
}
