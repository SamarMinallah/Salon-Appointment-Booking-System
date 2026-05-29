<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class adminController extends Controller
{
    function adminindex(){
    return view("Admin.dashboard");
   }
}
