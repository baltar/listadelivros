<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SomaController extends Controller
{
    public function soma(Request $request, int $num) {
        dd($num, $request);
    }

}
