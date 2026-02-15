<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class JoinController extends Controller
{
  

public function index()
{
    $data = DB::table('user')
        ->join('orders','user.id','=','orders.user_id')
        ->select('user.name','orders.product','orders.price')
        ->get();

    return view('orders', compact('data'));
}

}
