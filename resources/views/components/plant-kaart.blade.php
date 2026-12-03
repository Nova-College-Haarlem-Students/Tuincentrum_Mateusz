@props(['plant'])

<article class="plant-kaart">
    <h2>
        <a href="{{ route('planten.show', $plant) }}">{{ $plant->nederlandse_naam }}</a>
    </h2>
    <p class="afdeling">{{ $plant->afdeling->naam ?? 'Onbekend' }}</p>
    <p class="prijs">{{ $plant->prijsInEuro() }}</p>

    @if($plant->voorraad > 0)
        <span class="voorraad op-voorraad">Op voorraad</span>
    @else
        <span class="voorraad uitverkocht">Niet op voorraad</span>
    @endif
</article>