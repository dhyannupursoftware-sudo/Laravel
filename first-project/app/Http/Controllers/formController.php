<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class formController extends Controller
{
    public function hello(Request $request){
        $name = $request->fname;
        $email = $request->email;
        $filename = "";
        $uri = $request->fullUrl();
        $host =$request->host();
        $ipAddress = $request->ip();
        //multiple chechbox
        $products1 = $request->input("products.0.name","not selected");
       // $all = $request->input("products.*.name");
       $products2 = $request->input("products.1.name","not selected");

       $products3 = $request->input("products.2.name","not selected");
      //  $name = $request->query('name');
     // $city = $request->query('city', 'Delhi');
      $dob = $request->date('birthday');
   
// gpt code
        if ($request->hasFile('photo')){
            $file = $request->photo;
            $filename = time(). "." . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'),$filename);
        }
        return "
    <h3>Name:<small style='color:red;'> $name</small></h3>
    <h3 >Email: <small style='color:red;'> $email</small></h3>
    <img src='/uploads/$filename' width='200'>
    <h3>this is current url : <small style='color:red;'>$uri</small></h3>
    <h3>your date of birth is : <small style='color:red;'>$dob</small></h3>
    <h3 >this is host : <small style='color:red;'>$host</small></h3>
    <h3 >your ip address : <small style='color:red;'>$ipAddress</small></h3>
    <h3 >your first product name is  : <small style='color:red;'>$products1</small></h3>
    <h3 >your second product name is : <small style='color:red;'>$products2</small></h3>
    <h3 >your third product name is : <small style='color:red;'>$products3</small></h3>

    "

           ;
    }
//     public function upload(Request $request) {
//     if ($request->hasFile('photo')) {
//         $path = $request->photo->store('images');
//         echo "File saved at: " . $path;
//     }
// }
}
