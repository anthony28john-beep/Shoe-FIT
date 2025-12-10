<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function create($orderItemId)
    {
        $orderItem = OrderItem::findOrFail($orderItemId);
        $order = $orderItem->order;

        return view('user.feedback_create', compact('orderItem', 'order'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id'      => 'required|integer',
            'order_item_id' => 'required|integer',
            'product_id'    => 'required|integer',
            'rating'        => 'required|integer|min:1|max:5',
            'comment'       => 'required|string',
        ]);

        // 🔥 FIX: You are NOT using Laravel Auth — you use session login
        $userId = session('user_id');

        if (!$userId) {
            return redirect()->back()->with('error', 'You must be logged in to leave feedback.');
        }

        Feedback::create([
            'order_id'      => $request->order_id,
            'order_item_id' => $request->order_item_id,
            'product_id'    => $request->product_id,
            'rating'        => $request->rating,
            'comment'       => $request->comment,
            'user_id'       => $userId,
        ]);

        return redirect('/orders')->with('success', 'Feedback submitted!');
    }
    public function index()
{
    $feedbacks = Feedback::with('user', 'product')->latest()->get();
    return view('admin.feedback_index', compact('feedbacks'));
}
public function destroy($id)
{
    $feedback = Feedback::findOrFail($id);
    $feedback->delete();

    return redirect()->back()->with('success', 'Feedback deleted.');
}

}
