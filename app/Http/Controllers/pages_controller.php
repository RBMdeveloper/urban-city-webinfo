<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class pages_controller extends Controller
{
    public function home(){
        return view('welcome');
    }
    public function about(){
        return view('pages.about');
    }
    public function contact(){
        return view('pages.contact');
    }
    public function terms(){
        return view('pages.terms');
    }
}
