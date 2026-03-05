<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
     public function index()
    {
        return view('frontnd.about.about-us');
    }

    public function contact_us()
    {
         return view('frontnd.about.contact-us');
    }


    public function blog()
    {
         return view('frontnd.blog.blog');
    }
}
