<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{

    public function add($food_id)
    {
        Cart::create([
            'user_id'=>1,
            'food_id'=>$food_id,
            'quantity'=>1
        ]);

        return redirect()->back();
    }

    public function viewCart()
    {
        $cart = Cart::with('food')->get();

        return view('cart',compact('cart'));
    }

}