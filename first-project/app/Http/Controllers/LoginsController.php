<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginsController extends Controller
{
    // login page
    public function loginForm()
    {
        return view('login');
    }

    // login check
    public function login(Request $request)
    {
        $user = DB::table('city')
                ->where('email',$request->email)
                ->first();

        if($user && Hash::check($request->password,$user->password))
        {
            session([
                'user_id' => $user->id,
                'user_name' => $user->name
            ]);

            return redirect('/user'); // table page
        }

        return back()->with('error','Invalid login');
    }

    // logout
    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }

    // forgot page
public function forgotForm()
{
    return view('forgot');
}

// reset password
public function forgotPassword(Request $request)
{
    DB::table('city')
        ->where('email',$request->email)
        ->update([
            'password' => Hash::make($request->password)
        ]);

    return redirect('/login')->with('success','Password Reset Successfully ✅');
}

// register page
public function registerForm()
{
    return view('register');
}

// store user
public function register(Request $request)
{
    DB::table('city')->insert([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'city_name' => $request->city_name,
        'age' => $request->age
    ]);

    return redirect('/login')->with('success','Account created successfully ✅');
}

}


