<?php

namespace App\Helpers;

use App\Models\Order;
use App\Models\ShippingMethod;
use App\Models\User;

class StripeCheckoutSuccess
{
    // Gets ID from URL
    public function updateCheckoutOrder($id)
    {
        $session_id = $id;

        // Calls the custom code
        $stripe_helper = new StripeCheckout();

        // Checks the database for an Order
        $order = Order::where('order_payment_id', $session_id)->first();

        // If no order, return false
        if (!$order) {
            return false;
        }

        // Retrieve session from Stripe
        $session = $stripe_helper->getCheckoutOrder($session_id);

        // dd($session);

        // Finds the user
        $user_id = $order->user_id;
        $user = User::findOrFail($user_id);
        $user_group_id = $user->groups->id;

        // Extracts some information from Stripe
        $order_completed_data = $stripe_helper->getOrderCompletedData($session);

        // dd($order_completed_data);

        // Checks to see if the Order is unpaid
        if ($order && $order->order_status == 'unpaid') {
            $shipping_id = ShippingMethod::where('shipping_stripe_id', $order_completed_data['shipping_stripe_id'])
            ->first()
            ->id;

            $points_helper = new PointsHelper();
            $points_helper->setValues($order_completed_data['order_total'], $user->total_points, $user_group_id);
            // $order->points_gained = $points_helper->getPointsGained();
            User::updateUserPointsGained($user->id, $points_helper->getPointsGained())->get();

            $order->order_subtotal = $order_completed_data['order_subtotal'];
            $order->order_total = $order_completed_data['order_total'];
            $order->shipping_id = $shipping_id;
            $order->order_status = 'paid';
            $order->save();

            // Removes the items from the Cart
            $user->products()->detach();

            return true;
        }

        return true;
    }
}
