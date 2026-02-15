<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloController;
use App\Http\Controllers\dkController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\myController;
use App\Http\Controllers\formController;
use App\Http\Controllers\tokanController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SumController;
use App\Http\Controllers\JoinController;
use App\Http\Controllers\LoginsController;




// this is index.php call first  
Route::get('/', function () {
    return view('welcome');
});

//Route::get('read', function(){
 //   return view('read');
//});

//Route:: view('read','/read');


  // perameter example
// Route:: get('/read/{id}',function(string $id = null){
//     if ($id){
//     return "<h1> post id  :" .$id. "</h1>";
//     }else{
//         return "<h1>post id are not found !!</h1>";
//     }
// })->whereNumber("id");


  // simple route
  Route:: get("/hay", function (){
    return "hello my name is dhyan";
  });

   // this is controller example
Route::get('/hello', [HelloController::class, 'show']);

 // this is controller example 2

 Route::get("/dk", [dkController::class, "hello"]);

 Route::redirect("/dk","/hello");

 Route:: fallback(function(){
   return "<h1>this page are not found !!</h1>";
 });

 // this example is middleware 
 Route::get('/profile',function(){
  return "<h1>WELCOME BACK !!</h1>";
 })->middleware("checkage");

 // group class
 Route::controller(PageController::class)->group(function(){

  Route::get("/","user")->name("patel");
 Route::get("/page/{id}","gan")->name("dhyan");

 
 });

 Route::get("/blog",function(){
  return view("blog");
 })->name("vlog");

 Route::get("/my",myController::class);

 Route::get("/form",function(){
   return view("form");
 });

 Route::post("/",[formController::class,"hello"])->name("form");
 
 Route::get("/tokan",[tokanController::class,"dk"]);

 Route::resource('photos', PhotoController::class);

 Route::get("/flight",[FlightController::class,"store"]);

 Route::get("/lo",[loginController::class,"hello"]);

 //ORM example

 Route::resource("/user",UserController::class)->middleware("checkLogin");

 Route::get('/edit/{user}', [UserController::class,'edit'])->name('users.edit');

Route::put('/update/{user}', [UserController::class,'update'])->name('users.update');

Route::get('/delete/{user}', [UserController::class,'destroy'])->name('users.delete');


Route::prefix('city')->group(function(){

    Route::get('/', [SumController::class,'index'])->name('city.index') ->middleware('checkLogin');


    Route::post('/store', [SumController::class,'store'])->name('city.store') ->middleware('checkLogin');


    Route::get('/edit/{id}', [SumController::class,'edit'])->name('city.edit') ->middleware('checkLogin');


    Route::put('/update/{id}', [SumController::class,'update'])->name('city.update') ->middleware('checkLogin');


    Route::get('/delete/{id}', [SumController::class,'delete'])->name('city.delete') ->middleware('checkLogin');

});

// join
Route::get('/join',[JoinController::class,'index'])->name("join.index") ->middleware('checkLogin');


//session
Route::get('/login',[LoginsController::class,'loginForm'])->name('login');
Route::post('/login',[LoginsController::class,'login']);
Route::get('/logout',[LoginsController::class,'logout']);

//forget password
Route::get('/forgot-password',[LoginsController::class,'forgotForm'])->name('forgot.form');
Route::post('/forgot-password',[LoginsController::class,'forgotPassword'])->name('forgot.reset');

//register
Route::get('/register',[LoginsController::class,'registerForm'])->name('register.form');
Route::post('/register',[LoginsController::class,'register'])->name('register.store');




