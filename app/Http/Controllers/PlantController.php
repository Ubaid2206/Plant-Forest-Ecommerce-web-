<?php

namespace App\Http\Controllers;

use App\Models\Plants;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class PlantController extends Controller
{
    public function addplantfun(){
        return view("Dashboard/plantadd");
    }

    public function insertfun(Request $req){

        $Plant = new Plants();
             
            $Plant->PlantName = $req->plantnameinp;
            $Plant->PlantPrice = $req->plantpriceinp;
            $Plant->PlantDescription = $req->plantdescinp;
            $Plant->PlantFeatured = $req->plantfeatinp;
            $Plant->Fk_category = $req->plantcategoryinp;
            if($req->hasFile('plantimageinp')){
                $image=$req->file('plantimageinp');
                $imagefile= time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('upload'), $imagefile);
                $Plant->PlantImage=$imagefile;
            
            $Plant->save();
            Alert::success('Plant Added Successfully');
            return redirect()->back()->with("success_Message","Plant has been added");
            }
         }
    
         public function PlantsFetch(){
    
            $Plant=Plants::select('plants.id','plants.PlantName', 'plants.PlantPrice', 'plants.PlantDescription', 'plants.PlantFeatured', 'plants.PlantImage', 'categories.category')
            ->join('categories', 'plants.Fk_category', '=', 'categories.id')
            ->get();
            return view('Dashboard.plantsdetails',compact('Plant'));
        
         }
    
         public function PlantEditGet($id)
         {
             $PlantUpdate = Plants::find($id);
             return view("Dashboard/plantupdateform",compact("PlantUpdate"));
         }
         
         public function PlantEditPost($id,Request $req)
         {
     
             $PlantUpdate = Plants::find($id);
             
            
                 
             if($req->plantnameinpup != "" && $req->plantpriceinpup != "" && $req->plantdescinpup != "" && $req->plantdescinpup != "")
             {
     
                 $PlantUpdate->PlantName = $req->plantnameinpup;
                 $PlantUpdate->PlantPrice = $req->plantpriceinpup;
                 $PlantUpdate->PlantDescription = $req->plantdescinpup;
                 $PlantUpdate->PlantFeatured = $req->plantfeatinpup;    
                 
                 $PlantUpdate->update();
                 Alert::success('Updated');


                 return redirect('/Dashboard-Products-Details');
             }
             else
             {
                 return redirect('/Dashboard-Products-Details');
     
             }
         
         }
    
        public function PlantsDelete($record){
                $pdelete = Plants::where('id',$record)->delete();
                return redirect()->back();
        }

        public function search($input){


            $searchinput = $input . "%";


            // $plants = Plants::where('PlantName' , 'like' , $searchinput)->get();
$Plant=Plants::select('plants.id','plants.PlantName', 'plants.PlantPrice', 'plants.PlantDescription', 'plants.PlantFeatured', 'plants.PlantImage', 'categories.category')
            ->join('categories', 'plants.Fk_category', '=', 'categories.id')->where('plants.PlantName' , 'like' , $searchinput)
            ->get();


            $tableRows = ''; // Initialize an empty string

            foreach ($Plant as $key => $value) {
                $tableRows .= '
                    <tr>
                        <td>' . $value->PlantName . '</td>
                        <td>' . $value->PlantPrice . '</td>
                        <td>' . $value->PlantDescription . '</td>
                        <td>' . $value->PlantFeatured . '</td>
                        <td>';
                        
                if ($value->PlantImage) {
                    $tableRows .= '<img src="' . asset('upload/' . $value->PlantImage) . '" alt="Plant Image" width="100">';
                } else {
                    $tableRows .= 'No Image';
                }
                $tableRows .= '<td>'.$value->category.'</td>';
                
                $tableRows .= '</td>
                        <td><center><a href="/pdelete/' . $value->id . '" class="a btn btn-danger "><i class="fa-solid  fa-trash-can"></i>&nbsp;Delete</center></td>
                        <td><center><a href="/Plantedit/' . $value->id . '" class="update a1 btn btn-primary"><i class="fa-regular fa-pen-to-square"></i >&nbsp;Update</a></center></td>
                    </tr>';
            };
            if($tableRows == "")
            {
                return json_encode("<p class='text-danger'>Data does not found</p>");
            }
            
            return json_encode($tableRows);
            
        }

      
    //   It will get all data when there is no input on search field
        public function GetAllPlants(){



 $Plant=Plants::select('plants.id','plants.PlantName', 'plants.PlantPrice', 'plants.PlantDescription', 'plants.PlantFeatured', 'plants.PlantImage', 'categories.category')
            ->join('categories', 'plants.Fk_category', '=', 'categories.id')
            ->get();


            $tableRows = ''; // Initialize an empty string

            foreach ($Plant as $key => $value) {
                $tableRows .= '
                    <tr>
                        <td>' . $value->PlantName . '</td>
                        <td>' . $value->PlantPrice . '</td>
                        <td>' . $value->PlantDescription . '</td>
                        <td>' . $value->PlantFeatured . '</td>
                        <td>';
                        
                if ($value->PlantImage) {
                    $tableRows .= '<img src="' . asset('upload/' . $value->PlantImage) . '" alt="Plant Image" width="100">';
                } else {
                    $tableRows .= 'No Image';
                }
                $tableRows .= '<td>'.$value->category.'</td>';
                
                $tableRows .= '</td>
                        <td><center><a href="/pdelete/' . $value->id . '" class="a btn btn-danger "><i class="fa-solid  fa-trash-can"></i>&nbsp;Delete</center></td>
                        <td><center><a href="/Plantedit/' . $value->id . '" class="update a1 btn btn-primary"><i class="fa-regular fa-pen-to-square"></i >&nbsp;Update</a></center></td>
                    </tr>';
            };
            if($tableRows == "")
            {
                return json_encode("<p class='text-danger'>Data does not found</p>");
            }
            
            return json_encode($tableRows);
            
        }


// This is for home page when search field will be empty then this function will be execute

        public function getalldata()
        {
            $Plant=Plants::all();
            return json_encode($Plant);
        }
}
