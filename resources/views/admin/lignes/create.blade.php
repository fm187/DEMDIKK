@extends('layouts.admin')
@section('title', 'Ajouter une ligne')
@section('content')

<div class="card" style="max-width:500px">
    <div class="card-title"> <i class="fas fa-plus"></i> Ajouter une ligne</div>

    <form method="POST" action="/admin/lignes">
        @csrf

        <div class="form-group">
            <label>Nom de la ligne</label>
            <input type="text" name="nom"
                   value="{{ old('nom') }}"
                   placeholder="Ex: Dakar — Thiès">
            @error('nom')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
    <label>Ville de départ</label>
    <select name="ville_depart" style="width:100%;padding:9px 12px;border:1px solid #ddd;border-radius:6px;font-size:13px">
        @include('partials.regions', ['selected' => old('ville_depart')])
    </select>
    @error('ville_depart')
        <div class="error-msg">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Ville d'arrivée</label>
    <select name="ville_arrivee" style="width:100%;padding:9px 12px;border:1px solid #ddd;border-radius:6px;font-size:13px">
        @include('partials.regions', ['selected' => old('ville_arrivee')])
    </select>
    @error('ville_arrivee')
        <div class="error-msg">{{ $message }}</div>
    @enderror
</div>

        <div style="display:flex;gap:10px;margin-top:20px">
            <button type="submit" class="btn btn-vert">Enregistrer</button>
            <a href="/admin/lignes" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

@endsection