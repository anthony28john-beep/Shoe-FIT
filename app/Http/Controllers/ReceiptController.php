<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use App\Models\Order;

class ReceiptController extends Controller
{
    public function latestReceipt()
    {
        $user_id = Session::get('user_id');

        // Get the latest order by this user
        $order = Order::where('user_id', $user_id)
            ->orderBy('id', 'DESC')
            ->first();

        if (!$order) {
            return "No receipt found.";
        }

        return view('user.receipt', compact('order'));
    }
}
