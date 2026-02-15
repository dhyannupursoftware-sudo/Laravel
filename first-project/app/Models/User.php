<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = "city";
    protected $fillable = ['name','email','password','city_name','age'];

    public $timestamps = false;
}
