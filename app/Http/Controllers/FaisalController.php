<?php

namespace App\Http\Controllers;

use App\Models\Faisal;

class FaisalController extends Controller
{
    // public function index()
    // {
    //     return view('welcome');
    // }

    public function index()
    {
        $faisals = Faisal::all();

        return view('faisal', compact('faisals'));
    }
}
