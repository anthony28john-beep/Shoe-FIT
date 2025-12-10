<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class OrderController extends Controller
{
    // Show all orders of logged-in user
    public function index()
    {

        $userId = Session::get('user_id');
        if (! $userId) {
            return redirect('/login')->with('error', 'Please login first.');
        }

        $orders = Order::where('user_id', $userId)
            ->with(['items.product', 'items.feedback'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.orders', compact('orders'));
    }

    // Track / View a single order
    public function track($id)
    {
        $userId = Session::get('user_id');

        if (!$userId) {
            return redirect('/login')->with('error', 'Please login first.');
        }

        $order = Order::where('id', $id)
                      ->where('user_id', $userId)
                      ->with('items.product')
                      ->firstOrFail();

        return view('user.order_track', compact('order'));
    }

    // Cancel order
    public function cancel($id)
    {
        $order = Order::where('id', $id)
            ->where('user_id', Session::get('user_id'))
            ->firstOrFail();

        // Prevent cancellation for shipped/delivered/completed
        if (in_array($order->status, ['To Ship', 'Shipped', 'Delivered', 'Completed'])) {
            return redirect()->back()->with('error', 'You can no longer cancel this order.');
        }

        // Restore product stock (optional but recommended)
        foreach ($order->items as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $product->stock += $item->qty;
                $product->save();
            }
        }

        $order->status = 'Cancelled';
        $order->save();

        return redirect()->back()->with('success', 'Order has been cancelled.');
    }

    // Show feedback form
    public function createFeedback($orderId)
    {
        $order = Order::where('id', $orderId)
                      ->where('user_id', Session::get('user_id'))
                      ->firstOrFail();

        return view('user.feedback_create', compact('order'));
    }

    // Save feedback
    public function saveFeedback(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'rating'   => 'required|integer|min:1|max:5',
            'feedback' => 'required|string|max:1000',
        ]);

        $order = Order::where('id', $request->order_id)
                      ->where('user_id', Session::get('user_id'))
                      ->firstOrFail();

        $order->rating   = $request->rating;
        $order->feedback = $request->feedback;
        $order->save();

        return redirect('/orders')->with('success', 'Feedback submitted!');
    }
}
