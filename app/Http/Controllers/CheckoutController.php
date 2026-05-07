<?php

namespace App\Http\Controllers;

use App\Models\order;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function checkout(){
        return view("checkout");
    }

    public function addToOrder(Request $request)

{

    

    $cartItems = session('cart', []);
    $userid = auth()->user()->id;

    // Create a new order and save cart items in it

    foreach ($cartItems as $id => $item) {
        order::create([
            'Fk_palnt' => $id,
            'quantity' => $item['quantity'],
            'Fk_user' => $userid,
            'Country' => $request->country,
            'Street_Address' => $request->hnumber,
            'Apartment' => $request->apartment,
            'Suburb' => $request->suburb,
            'State' => $request->state,
            'Postcode' => $request->postc,
            'Phone' => $request->phone,
            'Email_address' => $request->email,
            'Notes' => $request->onotes,
            'status' => 2, // For Pending Orders

        ]);
    }

    // Clear the cart
    session()->forget('cart');
    return redirect('/');
}



public function statusupdate($status,$id)
{
    $order = order::find($id);
    $order->status = $status;
    $order->update();
    return redirect()->back();
}



}
