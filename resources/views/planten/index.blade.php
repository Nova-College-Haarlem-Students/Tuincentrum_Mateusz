<x-layout title="Plantenoverzicht">
    <h1>Plantenoverzicht</h1>

    <form method="GET" action="{{ route('planten.index') }}" class="zoekformulier">
        <input type="text"
               name="zoek"
               placeholder="Zoek op naam..."
               value="{{ request('zoek') }}">
        <button type="submit">Zoeken</button>
    </form>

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