<x-layout :title="$plant->nederlandse_naam">
    <h1>{{ $plant->nederlandse_naam }}</h1>

    <div class="detail-kaart">
        <p><strong>Latijnse naam:</strong> {{ $plant->latijnse_naam ?? 'Onbekend' }}</p>
        <p><strong>Prijs:</strong> {{ $plant->prijsInEuro() }}</p>

        <p>
            <strong>Voorraad:</strong>
            @if($plant->voorraad > 0)
                Op voorraad ({{ $plant->voorraad }} stuks)
            @else
                Niet op voorraad
            @endif
        </p>

        <p><strong>Standplaats:</strong> {{ ucfirst($plant->standplaats) }}</p>
        <p><strong>Verzorgingstip:</strong> {{ $plant->verzorgingstip ?? 'Geen tip bekend' }}</p>

        <p>
            <strong>Afdeling:</strong>
            <a href="{{ route('afdelingen.show', $plant->afdeling) }}">{{ $plant->afdeling->naam }}</a>
        </p>
        <p>
            <strong>Kweker:</strong>
            <a href="{{ route('kwekers.show', $plant->kweker) }}">{{ $plant->kweker->naam }}</a>
        </p>
    </div>

    <a href="{{ route('planten.index') }}" class="terug">← Terug naar alle planten</a>
</x-layout>