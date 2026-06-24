<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return redirect()->route('adminHome');
    }

    public function SendNotification()
    {
        return 'OK';
    }
}