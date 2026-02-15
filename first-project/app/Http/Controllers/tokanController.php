<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class tokanController extends Controller
{
   public function dk(Request $request){

    $tokan = $request->header("tokan","dhyan patel");
    $token = $request->bearerToken();
    $ipAddress = $request->ip();

    return "<h1>this is tokan : $tokan</h1>
            <h1>this is token : $token</h1>
             <h1>this is your ip address : $ipAddress</h1>";
}


}
