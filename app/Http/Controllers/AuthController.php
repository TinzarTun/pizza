<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;

class AuthController extends Controller
{
    // get register
    public function getRegister()
    {
        return view('register');
    }

    // get login
    public function getLogin()
    {
        return view('login');
    }

}
