<?php

namespace App\Http\Controllers;

use App\Models\contact;
use Illuminate\Http\Request;

class ContactusController extends Controller
{
    public function contactusfun(){
        return view("contactus");
    }
    
    public function contactusinsertfunc(Request $req){
        $contact=new contact();
        $contact->contactname=$req->conname;
        $contact->contactemail=$req->conemail;
        $contact->contactphone=$req->conphone;
        $contact->contactsubject=$req->consubject;
        $contact->contactmessage=$req->conmessage;
    
    
    $contact->save();
    return redirect()->back();
        }

        public function ContactFetch(){
    
            $contact=contact::all();
            return view('Dashboard.contactdetails',compact('contact'));
        
         }

         public function ContactDelete($record){
            $cdelete = contact::where('id',$record)->delete();
            return redirect()->back();
    }
    // public function searchContact($inputcon){

    //     $coninput = "%".$inputcon."%";

    //     $cont = contact::where('contactname' , 'like' , $coninput)->get();


    //     $conrow = '';

    //     foreach ($conrow as $c) {
    //        $conrow = ' 
    //         echo '<tr>';
    //         echo '<td>' . $c->contactname . '</td>';
    //         echo '<td>' . $c->contactemail . '</td>';
    //         echo '<td>' . $c->contactphone . '</td>';
    //         echo '<td>' . $c->contactsubject . '</td>';
    //         echo '<td>' . $c->contactmessage . '</td>';
    //         echo '<td><center><a href="/cdelete/' . $c->id . '" class="a btn btn-danger "><i class="fa-solid  fa-trash-can"></i>&nbsp;Delete</center></td>';
    //         echo '</tr>';
    //         ';
    //     }
        
    //     if($conrow == "")
    //     {
    //         return json_encode("<p class='text-danger'>Data does not found</p>");
    //     }
        
        
    //     return json_encode($conrow);
        
    // }

    public function searchContact($input){

        $searchinput = $input . "%";

        $contact = contact::where('contactname', 'like', $searchinput)->get();


        $tableRows = ''; // Initialize an empty string

        foreach ($contact as $key => $value) {
            $tableRows .= '
                <tr>
                    <td>' . $value->contactname . '</td>
                    <td>' . $value->contactemail . '</td>
                    <td>' . $value->contactphone . '</td>
                    <td>' . $value->contactsubject . '</td>
                    <td>' . $value->contactmessage . '</td>';
                    
            
            
            $tableRows .= '
                    <td><center><a href="/cdelete/' . $value->id . '" class="a btn btn-danger "><i class="fa-solid  fa-trash-can"></i>&nbsp;Delete</center></td>
                </tr>';
        };
        if($tableRows == "")
        {
            return json_encode("<p class='text-danger'>Data does not found</p>");
        }
        
        return json_encode($tableRows);
        
    }



    public function searchContactall(){
    
    
        $contact = contact::all();
    
    
        $tableRows = ''; // Initialize an empty string
    
        foreach ($contact as $key => $value) {
            $tableRows .= '
                <tr>
                    <td>' . $value->contactname . '</td>
                    <td>' . $value->contactemail . '</td>
                    <td>' . $value->contactphone . '</td>
                    <td>' . $value->contactsubject . '</td>
                    <td>' . $value->contactmessage . '</td>';
                    
            
            
            $tableRows .= '<td><center><a href="/cdelete/' . $value->id . '" class="a btn btn-danger "><i class="fa-solid  fa-trash-can"></i>&nbsp;Delete</center></td>
                </tr>';
        };
        if($tableRows == "")
        {
            return json_encode("<p class='text-danger'>Data does not found</p>");
        }
        
        return json_encode($tableRows);
        
    }


}
