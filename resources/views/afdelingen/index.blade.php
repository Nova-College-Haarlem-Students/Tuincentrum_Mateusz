<x-layout title="Afdelingen">
    <h1>Afdelingen</h1>

    @if($afdelingen->isEmpty())
        <p>Geen afdelingen gevonden.</p>
    @else
        <div class="afdelingen-raster">
            @foreach($afdelingen as $afdeling)
                <article class="afdeling-kaart">
                    <h2>
                        <a href="{{ route('afdelingen.show', $afdeling) }}">{{ $afdeling->naam }}</a>
                    </h2>
                    <p>{{ $afdeling->beschrijving }}</p>
                    <p class="aantal">{{ $afdeling->planten_count }} planten</p>
                </article>
            @endforeach
        </div>
    @endif
</x-layout>