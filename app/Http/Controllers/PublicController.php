<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\http\Controllers\PublicController;

class PublicController extends Controller{
    public function homepage(){
        return view('welcome');
    }

    public function aboutUs(){
        return view('chi-siamo');
    }

}