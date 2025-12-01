<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(){
        //retornar vista
        return view('register');
    }

    public function login(){
        return view('login');
    }
}
