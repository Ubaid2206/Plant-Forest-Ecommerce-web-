<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Plants;
use App\Models\Accessory;


class LayoutController extends Controller
{
    public function layoutfun(){
        return view("Layouts/layout");
    }


   

}
