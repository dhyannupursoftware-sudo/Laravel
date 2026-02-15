<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Sum;

class SumController extends Controller
{
    // READ
    public function index()
    {
        $users = DB::table('city')->get();   //  city table
        return view('Table2', compact('users'));
    }

    // CREATE
    public function store(Request $request)
    {
        DB::table('city')->insert($request->only([
            'name','email','city_name','age'
        ]));

        return redirect()->route('city.index')->with('success','User added successfully');

    }

    // EDIT PAGE
    public function edit($id)
    {
        $user = DB::table('city')->where('id',$id)->first();
        return view('edit', compact('user'));
    }

    // UPDATE
    public function update(Request $request,$id)
    {
        DB::table('city')
            ->where('id',$id)
            ->update($request->only([
                'name','email','city_name','age'
            ]));

        return redirect()->route('city.index');

    }

    // DELETE
    public function delete($id)
    {
        DB::table('city')->where('id',$id)->delete();
        return redirect()->route('city.index')->with('success','User deleted successfully');

    }
}
