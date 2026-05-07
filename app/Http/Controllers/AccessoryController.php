<?php

namespace App\Http\Controllers;

use App\Models\Accessory;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class AccessoryController extends Controller
{
    public function AddAcc(){
        return view("Dashboard/accesoriesadd");
    }
    public function accessshopfun(){
        $AccItem=Accessory::all();
        return view('Accessoriesshop',compact('AccItem'));
    }
    
    public function AddItemData(request $req){
        $AccItem = new Accessory();
             
        $AccItem->acessories_name = $req->ItemName;
        $AccItem->acessories_price = $req->ItemPrice;
        $AccItem->acessories_description = $req->ItemDecs;
        $AccItem->acessories_featured = $req->ItemFeatuered;
        if($req->hasFile('ItemImage')){
            $image=$req->file('ItemImage');
            $imagefile= time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('upload'), $imagefile);
            $AccItem->acessories_img=$imagefile;
        
        $AccItem->save();
        Alert::success('Accessory Added');

        return redirect()->back();
        }}
        
        public function AccessFetch(){
    
            $AccItem=Accessory::all();
            return view('Dashboard.AccessoriesDetails',compact('AccItem'));
        
         }

         public function AccessEditGet($id)
         {
             $AccessUpdate = Accessory::find($id);
             return view("Dashboard/accessoriesupdateform",compact("AccessUpdate"));
         }
         
         public function AccessEditPost($id,Request $req)
         {
     
             $AccessUpdate = Accessory::find($id);
             
            
                 
             if($req->ItemNameup != "" && $req->ItemPriceup != "" && $req->ItemDecsup != "" && $req->ItemFeatueredup != "")
             {
     
                 $AccessUpdate->acessories_name = $req->ItemNameup;
                 $AccessUpdate->acessories_price = $req->ItemPriceup;
                 $AccessUpdate->acessories_description = $req->ItemDecsup;
                 $AccessUpdate->acessories_featured = $req->ItemFeatueredup;
                 
                 $AccessUpdate->update();
                 
                 Alert::success('Accessory Updated');


                 return redirect('/Dashboard-Accessory-Details');
             }
             else
             {
                 return redirect('/Dashboard-Accessory-Details');
     
             }
         
         }


         public function AccessDelete($record){
            $adelete = Accessory::where('id',$record)->delete();
            return redirect()->back();
    }
}
