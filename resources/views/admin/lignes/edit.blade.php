@extends('layouts.admin')
@section('title', 'Modifier une ligne')
@section('content')

<div class="card" style="max-width:500px">
    <div class="card-title"><i class="fas fa-edit"></i> Modifier la ligne</div>

    <form method="POST" action="/admin/lignes/{{ $lignes->id }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nom de la ligne</label>
            <input type="text" name="nom"
                   value="{{ old('nom', $lignes->nom) }}">
            @error('nom')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
       <div class="form-group">
    <label>Ville de départ</label>
    <select name="ville_depart" style="width:100%;padding:9px 12px;border:1px solid #ddd;border-radius:6px;font-size:13px">
        @include('partials.regions', ['selected' => old('ville_depart', $ligne->ville_depart)])
    </select>
</div>

<div class="form-group">
    <label>Ville d'arrivée</label>
    <select name="ville_arrivee" style="width:100%;padding:9px 12px;border:1px solid #ddd;border-radius:6px;font-size:13px">
        @include('partials.regions', ['selected' => old('ville_arrivee', $ligne->ville_arrivee)])
    </select>
</div>

        <div style="display:flex;gap:10px;margin-top:20px">
            <button type="submit" class="btn btn-vert">Enregistrer</button>
            <a href="/admin/lignes" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

@endsection