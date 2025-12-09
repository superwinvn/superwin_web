<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function security()
    {
        return view('user.security');
    }

    public function terms_of_use()
    {
        return view('user.terms_of_use');
    }

    public function transport()
    {
        return view('user.transport');
    }
}