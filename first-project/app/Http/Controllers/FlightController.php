<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Flight;  

class FlightController extends Controller
{
     public function store()
    {
        Flight::create([
            'name' => 'Dhyan Patel',
            'email' => 'Dhyanp1302@gmail.com',
            'password' => bcrypt('123456'),
            'city' => 'Bharuch',
        ]);

        return "Data Inserted Successfully!";
    }
}
