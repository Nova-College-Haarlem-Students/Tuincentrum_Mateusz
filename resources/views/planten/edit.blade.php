<x-layout :title="'Bewerken: ' . $plant->nederlandse_naam">
    <h1>Plant aanpassen: {{ $plant->nederlandse_naam }}</h1>

    <form action="{{ route('planten.update', $plant) }}" method="POST" class="formulier">
        @csrf
        @method('PUT')

        @include('planten.formulier')

        <button type="submit" class="knop">Opslaan</button>
        <a href="{{ route('planten.show', $plant) }}" class="terug">Annuleren</a>
    </form>
</x-layout>