@extends('layouts.admin')
@section('title', 'Ajouter une section')
@section('content')

<div class="card" style="max-width:500px">
    <div class="card-title"> <i class="fas fa-plus"></i> Ajouter une section</div>

    <form method="POST" action="/admin/sections">
        @csrf

        <div class="form-group">
            <label>Ligne</label>
            <select name="ligne_id">
                <option value="">-- Choisir une ligne --</option>
                @foreach($lignes as $ligne)
                <option value="{{ $ligne->id }}"
                    {{ old('ligne_id') == $ligne->id ? 'selected' : '' }}>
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
                   value="{{ old('nom') }}"
                   placeholder="Ex: Section 1">
            @error('nom')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Description (optionnel)</label>
            <input type="text" name="description"
                   value="{{ old('description') }}"
                   placeholder="Ex: Dakar → Thiès">
            @error('description')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Prix (FCFA)</label>
            <input type="number" name="prix"
                   value="{{ old('prix') }}"
                   placeholder="Ex: 1500" min="0" step="50">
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