@extends('layouts.admin')
@section('title', 'Modifier un véhicule')
@section('content')

<div class="card" style="max-width:500px">
    <div class="card-title"><i class="fas fa-edit"></i> Modifier le véhicule</div>

    <form method="POST" action="/admin/vehicules/{{ $vehicules->id }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Immatriculation</label>
            <input type="text" name="immatriculation"
                   value="{{ old('immatriculation', $vehicules->immatriculation) }}">
            @error('immatriculation')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Capacité (nombre de places)</label>
            <input type="number" name="capacite"
                   value="{{ old('capacite', $vehicules->capacite) }}">
            @error('capacite')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>État</label>
            <select name="etat">
                <option value="en_service"   {{ $vehicules->etat === 'en_service'   ? 'selected' : '' }}>En service</option>
                <option value="maintenance"  {{ $vehicules->etat === 'maintenance'  ? 'selected' : '' }}>Maintenance</option>
                <option value="hors_service" {{ $vehicules->etat === 'hors_service' ? 'selected' : '' }}>Hors service</option>
            </select>
        </div>

        <div class="form-group">
            <label>Ligne assignée</label>
            <select name="ligne_id">
                <option value="">-- Aucune ligne --</option>
                @foreach($lignes as $lignes)
                <option value="{{ $lignes->id }}"
                    {{ $vehicules->ligne_id == $lignes->id ? 'selected' : '' }}>
                    {{ $lignes->nom }}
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