<?php

namespace App\Http\Controllers;

use App\Mail\OrderMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Support\Facades\Mail;
use Razorpay\Api\Api;

class PaymentController extends Controller
{
    //
    public function createOrder(Request $request)
    {
        $request->validate([
            'address_id' => 'required|exists:user_addresses,id'
        ]);

        // Get logged-in user's cart
        $cart = Cart::with("product")->where("user_id", Auth::id())->get();

        if ($cart->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'Your cart is empty!'
            ], 400);
        }

        // Calculate total using database product prices
        $items = [];
        $totalPaise = 0;

        foreach ($cart as $item) {

            $pricePaise = (int) round(
                $item->product->discount_price * 100
            );

            $subtotalPaise = $pricePaise * $item->quantity;

            $totalPaise += $subtotalPaise;

            $items[] = [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $pricePaise / 100,
                'subtotal' => $subtotalPaise / 100
            ];
        }

        // Create Razorpay order
        $api = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );

        $razorpayOrder = $api->order->create([
            'receipt' => 'cart_' . Auth::id() . '_' . Str::random(8),
            'amount' => $totalPaise,
            'currency' => 'INR'
        ]);

        // Temporarily save checkout information in session
        // No local orders, order_items or payments inserted yet.

        session([
            'razorpay_checkout' => [
                'user_id' => Auth::id(),
                'address_id' => $request->address_id,
                'razorpay_order_id' => $razorpayOrder['id'],
                'amount' => $totalPaise,
                'items' => $items
            ]
        ]);

        return response()->json([
            'status' => true,
            'key' => config('services.razorpay.key'),
            'razorpay_order_id' => $razorpayOrder['id'],
            'amount' => $totalPaise,
            'currency' => 'INR',
            'name' => Auth::user()->name,
            'email' => Auth::user()->email,
            'phone' => Auth::user()->phone
        ]);
    }










    public function verifyPayment(Request $request)
    {
        $request->validate([
            'razorpay_payment_id' => 'required|string',
            'razorpay_order_id' => 'required|string',
            'razorpay_signature' => 'required|string'
        ]);

        // Get temporary checkout details from session
        $checkout = session('razorpay_checkout');

        if (
            !$checkout ||
            $checkout['user_id'] != Auth::id() ||
            $checkout['razorpay_order_id'] != $request->razorpay_order_id
        ) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid or expired payment session!'
            ], 400);
        }

        // Verify payment signature
        $generatedSignature = hash_hmac(
            'sha256',
            $checkout['razorpay_order_id'] . '|' .
                $request->razorpay_payment_id,
            config('services.razorpay.secret')
        );

        if (!hash_equals(
            $generatedSignature,
            $request->razorpay_signature
        )) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid payment signature!'
            ], 400);
        }

        try {

            $api = new Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );

            // Fetch payment details from Razorpay
            $payment = $api->payment->fetch(
                $request->razorpay_payment_id
            );

            // Verify payment details
            if (
                $payment->order_id !== $checkout['razorpay_order_id'] ||
                (int) $payment->amount !== (int) $checkout['amount'] ||
                $payment->currency !== 'INR' ||
                $payment->status !== 'captured'
            ) {
                return response()->json([
                    'status' => false,
                    'message' => 'Payment is not successfully captured!'
                ], 400);
            }

            // Now create all three records
            $order = DB::transaction(function () use (
                $checkout,
                $request
            ) {

                // 1. INSERT INTO orders

                $order = new Order();

                $order->user_id = $checkout['user_id'];

                $order->address_id = $checkout['address_id'];

                $order->order_number = 'ORD-' . strtoupper(Str::random(10));

                $order->total_amount = $checkout['amount'] / 100;

                $order->payment_status = 'paid';

                $order->order_status = 'placed';

                $order->save();


                // 2. INSERT INTO order_items

                foreach ($checkout['items'] as $item) {

                    $orderItem = new OrderItem();

                    $orderItem->order_id = $order->id;

                    $orderItem->product_id = $item['product_id'];

                    $orderItem->quantity = $item['quantity'];

                    $orderItem->price = $item['price'];

                    $orderItem->subtotal = $item['subtotal'];

                    $orderItem->save();
                }


                // 3. INSERT INTO payments

                $paymentRecord = new Payment();

                $paymentRecord->order_id = $order->id;

                $paymentRecord->payment_method = 'razorpay';

                $paymentRecord->transaction_id =
                    $request->razorpay_payment_id;

                $paymentRecord->amount = $checkout['amount'] / 100;

                $paymentRecord->payment_status = 'success';

                $paymentRecord->payment_date = now();

                $paymentRecord->razorpay_order_id =
                    $checkout['razorpay_order_id'];

                $paymentRecord->razorpay_payment_id =
                    $request->razorpay_payment_id;

                $paymentRecord->save();


                $orderSuccessMail = Mail::to(Auth::user()->email);

                if ($orderSuccessMail->send(new OrderMail($order)))
                    return $order;
            });


            // Remove purchased products from customer's cart
            Cart::where('user_id', Auth::id())
                ->whereIn(
                    'product_id',
                    collect($checkout['items'])->pluck('product_id')
                )
                ->delete();

            // Remove temporary checkout information
            session()->forget('razorpay_checkout');

            return response()->json([
                'status' => true,
                'message' => 'Payment successful and order placed!',
                'redirect' => route('order.success', $order->id)
            ]);
        } catch (\Throwable $e) {

            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Payment received, but order processing failed. Please contact support with your payment ID.'
            ], 500);
        }
    }
}
