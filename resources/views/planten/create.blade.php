<x-layout title="Nieuwe plant">
    <h1>Nieuwe plant toevoegen</h1>

    <form action="{{ route('planten.store') }}" method="POST" class="formulier">
        @csrf

        @include('planten.formulier')

        <button type="submit" class="knop">Opslaan</button>
        <a href="{{ route('planten.index') }}" class="terug">Annuleren</a>
    </form>
</x-layout>