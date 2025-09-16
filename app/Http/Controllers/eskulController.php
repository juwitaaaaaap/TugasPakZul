<?php

namespace App\Http\Controllers;

use App\Models\eskul;
use Illuminate\Http\Request;

class eskulController extends Controller
{
    public function index(){
        $data = eskul::all ();
        return view('eskul', compact('data'));
    }
}
