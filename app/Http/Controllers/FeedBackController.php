<?php

namespace App\Http\Controllers;

use App\Models\feedback;
use Illuminate\Http\Request;

class FeedBackController extends Controller
{
    public function feedbackfun()
    {
        return view("Feedback");
    }

    public function feedbackinsertfunc(Request $req){
        $Feedback=new feedback();
        $Feedback->feedback_text=$req->feedbacktext;
    
    $Feedback->save();
    return redirect()->back();
        }
        
        public function FeedbackFetch(){
    
            $Feedback=feedback::all();
            return view('Dashboard.Feedbackdetails',compact('Feedback'));
        
         }

         public function FeedbackDelete($record){
            $fdelete = feedback::where('id',$record)->delete();
            return redirect()->back();
    }

    }
