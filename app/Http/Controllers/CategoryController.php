<?php

namespace App\Http\Controllers;

use App\Models\Plants;
use App\Models\category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function addcategory(){
        return view('Dashboard/catagoryadd');
    }    
    public function insertcategory(Request $req){

        $category = new category();
             
            $category->category = $req->categoryname;
            
            $category->save();
            return redirect()->back();
            }

            public function GetCategory()
            {
                $category = category::all();
                return json_encode($category);
            }
            
            public function GetCategoryWiseData(Request $req)
            {
                
                $Plant = Plants::where("Fk_category","=",$req->id)->get();
                return view("shop",compact("Plant"));
            }




        }

