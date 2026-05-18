@extends('layouts.admin')
@section('title', 'Modifier une section')
@section('content')

<div class="card" style="max-width:500px">
    <div class="card-title"> <i class="fas fa-edit">Modifier la section</div>

    <form method="POST" action="/admin/sections/{{ $section->id }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Ligne</label>
            <select name="ligne_id">
                <option value="">-- Choisir une ligne --</option>
                @foreach($lignes as $ligne)
                <option value="{{ $ligne->id }}"
                    {{ $section->ligne_id == $ligne->id ? 'selected' : '' }}>
                    {{ $ligne->nom }}
                </option>
                @endforeach
            </select>
            @error('ligne_id')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Nom de la section</label>
            <input type="text" name="nom"
                   value="{{ old('nom', $section->nom) }}">
            @error('nom')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Description (optionnel)</label>
            <input type="text" name="description"
                   value="{{ old('description', $section->description) }}">
        </div>

        <div class="form-group">
            <label>Prix (FCFA)</label>
            <input type="number" name="prix"
                   value="{{ old('prix', $section->prix) }}"
                   min="0" step="50">
            @error('prix')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div style="display:flex;gap:10px;margin-top:20px">
            <button type="submit" class="btn btn-vert">Enregistrer</button>
            <a href="/admin/sections" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

@endsection