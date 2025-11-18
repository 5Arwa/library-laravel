<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function all($x=null,$y=null){

        $z=$x." ".$y;
        return view("all")->with("z",$z);
    }
}
