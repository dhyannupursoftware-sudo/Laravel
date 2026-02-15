<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Login; 

class LoginController extends Controller
{
    public function hello()
    {
        Login::create([
            "user_name" => "Dhyan Patel",
            "email" => "dhyan041@gmail.com",
            "password" => bcrypt("1234567890"),
        ]);

        return "Data Inserted Successfully!"; 
    }
}
