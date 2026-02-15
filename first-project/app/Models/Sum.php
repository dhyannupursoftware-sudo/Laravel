<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sum extends Model
{
        protected $table = "city";
    protected $fillable = ['name','email','city_name','age'];

    public $timestamps = false;
}
