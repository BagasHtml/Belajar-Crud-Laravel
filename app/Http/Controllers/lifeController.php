<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class lifeController extends Controller
{
    public function index() {
        $nama = "Bagas";
        return view('life', compact('nama'));
    }

    public function test()
    {
        $kirim = "ini dia";
        return view('test.test', compact('kirim'));
    }
}
