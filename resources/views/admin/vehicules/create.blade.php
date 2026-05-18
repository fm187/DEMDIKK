@extends('layouts.admin')
@section('title', 'Ajouter un véhicule')
@section('content')

<div class="card" style="max-width:500px">
    <div class="card-title"> <i class="fas fa-plus"></i> Ajouter un véhicule</div>

    <form method="POST" action="/admin/vehicules">
        @csrf

        <div class="form-group">
            <label>Immatriculation</label>
            <input type="text" name="immatriculation"
                   value="{{ old('immatriculation') }}"
                   placeholder="Ex: DK-1234-AB">
            @error('immatriculation')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Capacité (nombre de places)</label>
            <input type="number" name="capacite"
                   value="{{ old('capacite') }}"
                   placeholder="Ex: 50">
            @error('capacite')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>État</label>
            <select name="etat">
                <option value="">-- Choisir --</option>
                <option value="en_service"   {{ old('etat') === 'en_service'   ? 'selected' : '' }}>En service</option>
                <option value="maintenance"  {{ old('etat') === 'maintenance'  ? 'selected' : '' }}>Maintenance</option>
                <option value="hors_service" {{ old('etat') === 'hors_service' ? 'selected' : '' }}>Hors service</option>
            </select>
            @error('etat')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Ligne assignée (optionnel)</label>
            <select name="ligne_id">
                <option value="">-- Aucune ligne --</option>
                @foreach($lignes as $ligne)
                <option value="{{ $ligne->id }}"
                    {{ old('ligne_id') == $ligne->id ? 'selected' : '' }}>
                    {{ $ligne->nom }}
                </option>
                @endforeach
            </select>
        </div>

        <div style="display:flex;gap:10px;margin-top:20px">
            <button type="submit" class="btn btn-vert">Enregistrer</button>
            <a href="/admin/vehicules" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

@endsection