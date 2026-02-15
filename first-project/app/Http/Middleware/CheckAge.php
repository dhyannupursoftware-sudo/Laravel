<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAge
{
   public function handle(Request $request, Closure $next){
     
    echo "<h1> middleware are done.</h1>";
    return $next($request);
   }
}
