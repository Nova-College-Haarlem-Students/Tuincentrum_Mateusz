<?php

namespace App\Http\Controllers;

use App\Models\Afdeling;

class AfdelingController extends Controller
{
    public function index()
    {
        $afdelingen = Afdeling::withCount('planten')->get();
        return view('afdelingen.index', compact('afdelingen'));
    }

    public function show(Afdeling $afdeling)
    {
        $afdeling->load('planten.afdeling');
        return view('afdelingen.show', compact('afdeling'));
    }
}