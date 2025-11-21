<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            return view('layouts.admin');
        } else {
            return view('layouts.user');
        }
    }
}
