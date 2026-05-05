<?php

namespace App\Http\Controllers;

class AuthController extends Controller
{
    //
    public function login()
    {
        return view('login');
    }

    public function daftar()
    {
        return view('daftar');
    }
}
