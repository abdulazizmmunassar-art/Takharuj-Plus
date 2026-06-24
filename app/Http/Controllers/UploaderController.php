<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UploaderController extends Controller
{
    public function upload(Request $request)
    {
        return response()->json(['status' => 'ok']);
    }

    public function store(Request $request)
    {
        return response()->json(['status' => 'stored']);
    }
}