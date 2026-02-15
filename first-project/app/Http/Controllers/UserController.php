<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $city = User::all();
       // $city = User::find(2,['name','email']);
       // $city = User::min('age');
       //$city = User::max('age');
       //$city = User::count('');
      // $city = User::where('city_name','Surat')->get();

      // return $city;
       return view("table",compact("city"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    User::create([
        'name' => $request->name,
        'email' => $request->email,
         'password' => Hash::make($request->password),
        'city_name' => $request->city_name,
        'age' => $request->age
    ]);

    return redirect()->back();
}


    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('edit', compact('user'));
    }

    
   public function update(Request $request, User $user)
{
  $data = [
    'name' => $request->name,
    'email' => $request->email,
    'city_name' => $request->city_name,
    'age' => $request->age
];

if($request->password){
    $data['password'] = Hash::make($request->password);
}

$user->update($data);

}


    /**
     * Remove the specified resource from storage.
     */
  public function destroy(User $user)
{
    $user->delete();

    return redirect()->back();
}

}
