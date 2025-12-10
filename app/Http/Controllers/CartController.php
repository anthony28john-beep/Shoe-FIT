<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    // SHOW CART
    public function index()
    {
        $user_id = Session::get('user_id');

        if (!$user_id) {
            return redirect('/login')->with('error', 'Please login first');
        }

        $cartItems = Cart::where('user_id', $user_id)
            ->with('product')
            ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('user.cart', compact('cartItems', 'total'));
    }

    // ADD ITEM TO CART
    public function add(Product $product)
    {
        $user_id = Session::get('user_id');

        if (!$user_id) {
            return redirect('/login')->with('error', 'Please login first');
        }

        $cartItem = Cart::where('user_id', $user_id)
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += 1;
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' => $user_id,
                'product_id' => $product->id,
                'quantity' => 1
            ]);
        }

        return redirect('/products')->with('success', 'Added to cart');
    }

    // UPDATE QUANTITY
    public function update(Request $request, $id)
    {
        $cartItem = Cart::find($id);

        if ($cartItem) {
            $cartItem->quantity = $request->quantity;
            $cartItem->save();
        }

        return back();
    }

    // REMOVE ITEM
    public function remove($id)
    {
        Cart::where('id', $id)->delete();
        return back()->with('success', 'Item removed');
    }

    // CHECKOUT PAGE
    public function checkout()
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



    // PLACE ORDER HANDLER
public function placeOrder(Request $request)
{
    $request->validate([
        'full_name' => 'required',
        'address' => 'required',
        'city' => 'required',
        'barangay' => 'required',
        'zip_code' => 'required',
        'phone' => 'required',
        'payment_method' => 'required',
    ]);

    // You can store order logic here later...
    return redirect('/dashboard')->with('success', 'Order placed successfully!');
}

}
