<x-layout :title="$afdeling->naam">
    <h1>{{ $afdeling->naam }}</h1>
    <p class="beschrijving">{{ $afdeling->beschrijving }}</p>

    @if($afdeling->planten->isEmpty())
        <p>Op deze afdeling staan nog geen planten.</p>
    @else
        <div class="planten-raster">
            @foreach($afdeling->planten as $plant)
                <x-plant-kaart :plant="$plant" />
            @endforeach
        </div>
    @endif

    <a href="{{ route('afdelingen.index') }}" class="terug">← Terug naar alle afdelingen</a>
</x-layout>