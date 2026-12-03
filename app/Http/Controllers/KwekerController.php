<?php

namespace App\Http\Controllers;

use App\Models\Kweker;

class KwekerController extends Controller
{
    public function show(Kweker $kweker)
    {
        $kweker->load('planten.afdeling');
        return view('kwekers.show', compact('kweker'));
    }
}