<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KebijakanController extends Controller
{
    public function privasi()
    {
        return view('kebijakan.privasi');
    }

    public function syarat()
    {
        return view('kebijakan.syarat');
    }

    public function komunitas()
    {
        return view('kebijakan.komunitas');
    }

    public function lapor()
    {
        return view('kebijakan.lapor');
    }
}
