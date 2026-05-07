<?php

namespace App\Http\Controllers;

use App\Models\Plants;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function shopfun(){

        $Plant=Plants::all();
        return view('shop',compact('Plant'));
     }

     public function shopsearch($input){


        $searchinput = $input."%";
        
   
            $Plants = Plants::where("PlantName" , "like" , $searchinput)->get();
            return json_encode($Plants);



            
                         
    }

}
