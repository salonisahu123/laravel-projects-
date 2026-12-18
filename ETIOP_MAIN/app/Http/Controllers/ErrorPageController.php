<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ErrorPageController extends Controller
{
    public function index404()
    {
        return view('backend.Error.auth-404-cover'); // This should show all users
    }
    public function index505()
    {
        return view('backend.Error.auth-500'); // This should show all users
    }
}
