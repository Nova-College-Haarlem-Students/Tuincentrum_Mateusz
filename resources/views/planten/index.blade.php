<x-layout title="Plantenoverzicht">
    <h1>Plantenoverzicht</h1>

    @if($planten->isEmpty())
        <p>Geen planten gevonden.</p>
    @else
        <div class="planten-raster">
            @foreach($planten as $plant)
                <x-plant-kaart :plant="$plant" />
            @endforeach
        </div>
    @endif
</x-layout>