<?php

namespace App\Http\Controllers;

use App\Models\review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function reviewview($id)
    {
        return view('review',compact('id'));
    }
    public function reviewinsert($id,Request $req){

        $review = new review();
            
            $review->review_text = $req->ReviewMsg;
            $review->fk_user = auth()->user()->id;
            $review->fk_plant = $id;
            
            $review->save();
            return redirect('/checkout');
            }
            public function dashboardreviews()
            {
                $reviews = DB::table('reviews as r')
    ->select('u.name as user_name', 'p.PlantName as plant_name', 'r.review_text as review_message')
    ->join('users as u', 'r.Fk_user', '=', 'u.id')
    ->join('plants as p', 'r.Fk_plant', '=', 'p.id')
    ->get();
                return view('Dashboard/reviewdetails',compact('reviews'));

            }
        }

        
