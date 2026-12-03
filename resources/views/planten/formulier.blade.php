<div class="veld">
    <label for="nederlandse_naam">Nederlandse naam</label>
    <input type="text"
           id="nederlandse_naam"
           name="nederlandse_naam"
           class="@error('nederlandse_naam') ongeldig @enderror"
           value="{{ old('nederlandse_naam', $plant->nederlandse_naam) }}">
    @error('nederlandse_naam')
        <div class="foutmelding">{{ $message }}</div>
    @enderror
</div>

<div class="veld">
    <label for="latijnse_naam">Latijnse naam (niet verplicht)</label>
    <input type="text"
           id="latijnse_naam"
           name="latijnse_naam"
           class="@error('latijnse_naam') ongeldig @enderror"
           value="{{ old('latijnse_naam', $plant->latijnse_naam) }}">
    @error('latijnse_naam')
        <div class="foutmelding">{{ $message }}</div>
    @enderror
</div>

<div class="veld">
    <label for="prijs">Prijs (in euro's)</label>
    <input type="number"
           id="prijs"
           name="prijs"
           step="0.01"
           min="0"
           class="@error('prijs') ongeldig @enderror"
           value="{{ old('prijs', $plant->prijs_in_centen !== null ? $plant->prijs_in_centen / 100 : '') }}">
    @error('prijs')
        <div class="foutmelding">{{ $message }}</div>
    @enderror
</div>

<div class="veld">
    <label for="voorraad">Voorraad</label>
    <input type="number"
           id="voorraad"
           name="voorraad"
           min="0"
           class="@error('voorraad') ongeldig @enderror"
           value="{{ old('voorraad', $plant->voorraad ?? 0) }}">
    @error('voorraad')
        <div class="foutmelding">{{ $message }}</div>
    @enderror
</div>

<div class="veld">
    <label for="standplaats">Standplaats</label>
    <select id="standplaats"
            name="standplaats"
            class="@error('standplaats') ongeldig @enderror">
        <option value="">-- Kies een standplaats --</option>
        <option value="zon" {{ old('standplaats', $plant->standplaats) == 'zon' ? 'selected' : '' }}>Zon</option>
        <option value="schaduw" {{ old('standplaats', $plant->standplaats) == 'schaduw' ? 'selected' : '' }}>Schaduw</option>
    </select>
    @error('standplaats')
        <div class="foutmelding">{{ $message }}</div>
    @enderror
</div>

<div class="veld">
    <label for="verzorgingstip">Verzorgingstip (niet verplicht)</label>
    <textarea id="verzorgingstip"
              name="verzorgingstip"
              rows="3"
              class="@error('verzorgingstip') ongeldig @enderror">{{ old('verzorgingstip', $plant->verzorgingstip) }}</textarea>
    @error('verzorgingstip')
        <div class="foutmelding">{{ $message }}</div>
    @enderror
</div>

<div class="veld">
    <label for="afdeling_id">Afdeling</label>
    <select id="afdeling_id"
            name="afdeling_id"
            class="@error('afdeling_id') ongeldig @enderror">
        <option value="">-- Kies een afdeling --</option>
        @foreach($afdelingen as $afdeling)
            <option value="{{ $afdeling->id }}"
                    {{ old('afdeling_id', $plant->afdeling_id) == $afdeling->id ? 'selected' : '' }}>
                {{ $afdeling->naam }}
            </option>
        @endforeach
    </select>
    @error('afdeling_id')
        <div class="foutmelding">{{ $message }}</div>
    @enderror
</div>

<div class="veld">
    <label for="kweker_id">Kweker</label>
    <select id="kweker_id"
            name="kweker_id"
            class="@error('kweker_id') ongeldig @enderror">
        <option value="">-- Kies een kweker --</option>
        @foreach($kwekers as $kweker)
            <option value="{{ $kweker->id }}"
                    {{ old('kweker_id', $plant->kweker_id) == $kweker->id ? 'selected' : '' }}>
                {{ $kweker->naam }} ({{ $kweker->plaats }})
            </option>
        @endforeach
    </select>
    @error('kweker_id')
        <div class="foutmelding">{{ $message }}</div>
    @enderror
</div>