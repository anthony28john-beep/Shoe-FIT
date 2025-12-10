<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
class PayPalController extends Controller
{
    private $client_id = "Abkm-MS1Jz4P4gaXjEY4MWlzQ3GKfXwRkmxTvuBzf3mKBw7_LPa-wEVZFaVK4vJO204zL1oVVWu73Mlq";
    private $secret = "EC20zLw19OvJuMXt5jBE_u_ERWZkWc5D4HM_dAaZ2uaseUdZR1SyeWUTbsfarBZ7jphrIvU-iAXQKopG";

    private function getAccessToken()
    {
        $response = Http::withBasicAuth($this->client_id, $this->secret)
            ->asForm()
            ->post('https://api-m.sandbox.paypal.com/v1/oauth2/token', [
                'grant_type' => 'client_credentials'
            ]);

        return $response['access_token'];
    }

    public function checkoutPage()
    {
        $user_id = Session::get('user_id');
        $cartItems = Cart::where('user_id', $user_id)->with('product')->get();

        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('user.checkout', [
            'cartItems' => $cartItems,
            'subtotal'  => $subtotal
        ]);
    }

    public function createOrder(Request $request)
    {
        $token = $this->getAccessToken();

        return Http::withToken($token)
            ->post('https://api-m.sandbox.paypal.com/v2/checkout/orders', [
                "intent" => "CAPTURE",
                "purchase_units" => [[
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => $request->total
                    ]
                ]]
            ])->json();
    }

     public function captureOrder(Request $request)
    {
        $token = $this->getAccessToken();
        $order_id = $request->orderID;

        // ============================
        // Capture PayPal Payment
        // ============================
        $response = Http::withToken($token)
            ->post("https://api-m.sandbox.paypal.com/v2/checkout/orders/{$order_id}/capture")
            ->json();

        // ============================
        // Save Order to Database
        // ============================
        $user_id = Session::get('user_id');
        $cartItems = Cart::where('user_id', $user_id)->with('product')->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['error' => 'Cart is empty.'], 400);
        }

        // Calculate total
        $total = $cartItems->sum(fn($item) => $item->quantity * $item->product->price);

        // Save order
        $order = Order::create([
            'user_id'         => $user_id,
            'order_number'    => 'ORD-' . time(),
            'paypal_order_id' => $order_id,
            'name'            => $request->name,
            'address'         => $request->address,
            'city'            => $request->city,
            'barangay'        => $request->barangay,
            'zip'             => $request->zip,
            'total'           => $total,
            'status'          => 'Paid'
        ]);

        // ============================
        // Save Order Items + Deduct Stock
        // ============================
        foreach ($cartItems as $item) {

            // Save order item
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'name'       => $item->product->name,
                'qty'        => $item->quantity,
                'price'      => $item->product->price,
                'total'      => $item->quantity * $item->product->price,
            ]);

            // Deduct stock
            $product = Product::find($item->product_id);

            if ($product) {
                $product->stock -= $item->quantity;

                // Prevent negative stock
                if ($product->stock < 0) {
                    $product->stock = 0;
                }

                $product->save();
            }
        }

        // ============================
        // Clear Cart
        // ============================
        Cart::where('user_id', $user_id)->delete();

        return response()->json([
            'success'       => true,
            'order_number'  => $order->order_number,
            'redirect'      => route('checkout.success')
        ]);
    }

    public function success()
    {
        return view('user.checkout_success');
    }
}
