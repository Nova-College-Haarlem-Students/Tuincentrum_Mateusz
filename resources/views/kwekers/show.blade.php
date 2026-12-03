<x-layout :title="$kweker->naam">
    <h1>{{ $kweker->naam }}</h1>
    <p class="beschrijving">Plaats: {{ $kweker->plaats }}</p>

    @if($kweker->planten->isEmpty())
        <p>Van deze kweker hebben wij nog geen planten.</p>
    @else
        <div class="planten-raster">
            @foreach($kweker->planten as $plant)
                <x-plant-kaart :plant="$plant" />
            @endforeach
        </div>
    @endif

    <a href="{{ route('planten.index') }}" class="terug">← Terug naar alle planten</a>
</x-layout>