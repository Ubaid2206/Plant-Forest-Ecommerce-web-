<?php

namespace App\Http\Controllers;

use App\Models\order;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function homefun(){
        $order = Order::join('plants', 'orders.Fk_palnt', '=', 'plants.id')
        ->select('orders.*', 'plants.PlantName', 'plants.PlantPrice')
        ->get();
        return view("Dashboard/home",compact('order'));
    }
 
}
