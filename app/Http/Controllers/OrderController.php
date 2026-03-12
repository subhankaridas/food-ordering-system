<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{

    // Show Orders Page
    public function index()
    {
        $orders = Order::all();
        return view('orders', compact('orders'));
    }

    // Checkout Function
    public function checkout()
    {
        $cart = session()->get('cart');

        if(!$cart){
            return redirect('/cart')->with('error','Cart is empty');
        }

        $total = 0;

        foreach($cart as $item){
            $total += $item['price'] * $item['quantity'];
        }

        Order::create([
            'user_id' => 1,
            'total_price' => $total,
            'status' => 'Pending'
        ]);

        session()->forget('cart');

        return redirect('/orders')->with('success','Order placed successfully');
    }

}