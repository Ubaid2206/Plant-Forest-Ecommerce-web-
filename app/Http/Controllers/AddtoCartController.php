<?php

namespace App\Http\Controllers;

use App\Models\order;
use App\Models\Plants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class AddtoCartController extends Controller
{
    public function addtocart($id)
    {
        $Plant = Plants::find($id);

        $cart = session()->get("cart",[]);
        if(isset($cart[$id])){
            $cart[$id]['quantity']++;
        }
        else{
            $cart[$id] = [
                "PlantName"=> $Plant->PlantName,
                "PlantPrice"=> $Plant->PlantPrice,
                "PlantDescription" => $Plant->PlantDescription,
                "PlantImage" =>$Plant->PlantImage,
                "quantity" => 1,
                
            ];
            
        }
        session()->put("cart",$cart);
        return json_encode(count($cart));
        //return redirect("/ShowCartItems");//->back()->with("success","Your item has been added successfully");
        
    }


    // // for delete cart items from session Function

    public function deletefromsession($id)
    {
        
        if($id) {
            $cart = session()->get('cart');
            if(isset($cart[$id])) {
                unset($cart[$id]);
                session()->put('cart', $cart);
            }
            session()->flash('success', 'Product removed successfully');
        }
    }

    public function updatesession($id,$qty)
    {
        //$id = $req->id;
        //$qty = $req->qty;
        
        $cart = session()->get("cart");
        if(isset($cart[$id]))   
        {
            $cart[$id]['quantity'] = $qty;
        }
        
        session()->put("cart",$cart);

        $total = 0;

        foreach ((array) Session("cart") as $key => $value) {
            $total += $value['quantity'] * $value['PlantPrice'];
         }


        return json_encode($total);
    }

    // Function to add all items into order table
    public function checkout()
    {
        // existing items in our session
        $cart = session()->get("cart");

        // if we have login authentication integrated in our project so we can use this code\
        $userid = Auth::user()->id;
        // $userid = 1;

        foreach ((array) Session("cart") as $key => $value) {
            # code...
            $Order = new order();
            $Order->user_id = $userid;
            $Order->pdtid = $key;
            $Order->qty = $value['quantity'];
            $Order->status = 2; // 2 STANDS FOR PENDING ORDERS
            $Order->save();

        }
        return redirect("/orderdonepage");

    }

    public function orderplaced()
    {
        return view("Orderdonepage");
    }


    public function ShowCartItems()
    {

        return view("cart");
    }
}
