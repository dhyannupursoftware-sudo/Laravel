<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function user(){
        return "<h1>hello this page is controller page !! </h1>";
    }

    public function gan(string $id){
        return view("page",["id"=>$id]);
    }

    public function web(){
        return view('welcome');
    }
}
