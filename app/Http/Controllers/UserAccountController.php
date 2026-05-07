<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserAccountController extends Controller
{
    public function UserProfileEditGet($record)
    {   $ProfUpdate = User::where('id', $record)->first();
        $orderdetails = order::all();
        return view("useraccount",compact('ProfUpdate','orderdetails'));
    }
    

    public function UserProfileEditPost($record,Request $req)
    {

        $ProfUpdate = User::where('id', $record)->first();   
            
        if($req->UpdateName != "" && $req->UpdateEmail != "" && $req->UpdatePassword != "")
        {

            $ProfUpdate->name = $req->UpdateName;
            $ProfUpdate->email = $req->UpdateEmail;
            $ProfUpdate->password = $req->UpdatePassword;
            
            $ProfUpdate->save();
            return redirect()->back();
        }else{
            dd('error');
        }
     
    
    }
    public function ProfileDelete($record){
        $udelete = User::where('id',$record)->delete();
        return redirect('/login');
    }
    
}
