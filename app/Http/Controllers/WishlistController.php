<?php

namespace App\Http\Controllers;

use App\Models\Plants;
use App\Models\Accessory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class WishlistController extends Controller
{
    public function wishlistfun(){
        return view('wishlist');
    }
    public function addtowish($id){
    
  
        $Plant = Plants::find($id);

        $wish = session()->get("wish",[]);
        if(isset($wish[$id])){
            $wish[$id];
        }
        else{
            $wish[$id] = [
                "PlantName"=> $Plant->PlantName,
                "PlantPrice"=> $Plant->PlantPrice,
                "PlantDescription" => $Plant->PlantDescription,
                "PlantImage" =>$Plant->PlantImage,
                "userid" => Auth::user()->id,
            ];
        }
        session()->put("wish",$wish);
        
        return json_encode(count($wish));
    
        }
        public function wishlistdeletefromsession($id)
        {
            
            if($id) {
                $wish = session()->get('wish');
                if(isset($wish[$id])) {
                    unset($wish[$id]);
                    session()->put('wish', $wish);
                }
               return json_encode($id);
            }
        }
}
