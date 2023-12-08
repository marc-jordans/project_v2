<?php

namespace App\Http\Controllers;

use App\Helpers\ShippingHelper;
use App\Helpers\StripeCheckout;
use App\Models\Order;
use App\Models\OrderProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutPaymentController extends Controller
{
    public function index(Request $request, $payment)
    {
        // All variables needed
        $user = Auth::user();
        $shipping_helper = new ShippingHelper();
        $stripe_checkout = new StripeCheckout();
        $order = new Order();
        $insert_data = [];
        $completed = false;

        // Get user group
        $user_group_id = $user->groups->id;

        // Get products in cart
        $cart_data = $user->products()->productInfo($user_group_id)->get();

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
            case 'stripe':
                // code...

                $stripe_checkout->startCheckoutSession();
                $stripe_checkout->addEmail($user->email); // optional
                $stripe_checkout->addProducts($cart_data);
                $stripe_checkout->enablePromoCodes(); // optional
                $shipping_data = $shipping_helper->getShppingOptionStripe(1); // To Test
                $stripe_checkout->addShippingOptions($shipping_data);
                $stripe_checkout->createSession();
                $insert_data = $stripe_checkout->getOrderCreateData();

                $completed = true;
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

        // dd('Testing: An order was created');

        // Insert cart items into order_products table

        $records = [];
        foreach ($cart_data as $data) {
            array_push($records,
                new OrderProduct([
                    'product_id' => $data->id,
                    'order_product_price' => $data->product_price,
                    'order_product_quantity' => $data->pivot->cart_quantity,
                ])
            );
        }

        $order->order_products()->saveMany($records);

        if ($payment == 'stripe') {
            return redirect($stripe_checkout->getUrl());
        }

        // Redirect user
    }
}
