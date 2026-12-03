<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use Illuminate\Http\Request;
use App\Models\Afdeling;
use App\Models\Kweker;

class PlantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Plant::with('afdeling');

        if ($request->filled('zoek')) {
            $query->where('nederlandse_naam', 'like', '%' . $request->zoek . '%');
        }

        $planten = $query->get();

        return view('planten.index', compact('planten'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $plant = new Plant();
        $afdelingen = Afdeling::all();
        $kwekers = Kweker::all();

        return view('planten.create', compact('plant', 'afdelingen', 'kwekers'));
    }

public function store(Request $request)
    {
        $validated = $this->valideer($request);

        Plant::create($validated);

        return redirect()->route('planten.index')
            ->with('success', 'Plant succesvol toegevoegd!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Plant $plant)
    {
        return view('planten.show', compact('plant'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Plant $plant)
    {
        $afdelingen = Afdeling::all();
        $kwekers = Kweker::all();

        return view('planten.edit', compact('plant', 'afdelingen', 'kwekers'));
    }

    public function update(Request $request, Plant $plant)
    {
        $validated = $this->valideer($request);

        $plant->update($validated);

        return redirect()->route('planten.show', $plant)
            ->with('success', 'Plant succesvol bijgewerkt!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Plant $plant)
    {
        $plant->delete();

        return redirect()->route('planten.index')
            ->with('success', 'Plant succesvol verwijderd.');
    }

    private function valideer(Request $request)
{
    $validated = $request->validate([
        'nederlandse_naam' => 'required|string|max:255',
        'latijnse_naam'    => 'nullable|string|max:255',
        'prijs'            => 'required|numeric|min:0',
        'voorraad'         => 'required|integer|min:0',
        'standplaats'      => 'required|in:zon,schaduw',
        'verzorgingstip'   => 'nullable|string|max:255',
        'afdeling_id'      => 'required|exists:afdelingen,id',
        'kweker_id'        => 'required|exists:kwekers,id',
    ], [
        'required' => 'Dit veld is verplicht.',
        'string'   => 'Vul tekst in.',
        'max'      => 'Dit veld is te lang.',
        'numeric'  => 'Vul een getal in.',
        'integer'  => 'Vul een heel getal in.',
        'min'      => 'Dit getal mag niet kleiner dan 0 zijn.',
        'in'       => 'Kies zon of schaduw.',
        'exists'   => 'Kies een bestaande optie uit de lijst.',
    ]);

    // Het formulier vraagt de prijs in euro's, de database slaat centen op
    $validated['prijs_in_centen'] = (int) round($validated['prijs'] * 100);
    unset($validated['prijs']);

    return $validated;
}
}
