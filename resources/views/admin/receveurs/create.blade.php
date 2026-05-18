@extends('layouts.admin')
@section('title', 'Ajouter un receveur')
@section('content')

<div class="card" style="max-width:500px">
    <div class="card-title"><i class="fas fa-plus"></i> Créer un compte receveur</div>

    @if(session('success'))
        <div style="background:#E8F5EE;border-left:3px solid #00853F;padding:12px 16px;border-radius:0 6px 6px 0;margin-bottom:16px;font-size:13px;color:#00853F">
            ✓ {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="/admin/receveurs">
        @csrf

        <div class="form-group">
            <label>Nom complet</label>
            <input type="text" name="name"
                   value="{{ old('name') }}"
                   placeholder="Ex: Mamadou Ba">
            @error('name')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Adresse email</label>
            <input type="email" name="email"
                   value="{{ old('email') }}"
                   placeholder="Ex: mamadou@transport.sn">
            @error('email')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div style="background:#FFFDE7;border-left:3px solid #EF9F27;padding:10px 14px;border-radius:0 6px 6px 0;font-size:12px;color:#633806;margin-bottom:16px">
             Un mot de passe sera généré automatiquement et affiché une seule fois après la création.
        </div>

        <div style="display:flex;gap:10px;margin-top:20px">
            <button type="submit" class="btn btn-vert">Créer le compte</button>
            <a href="/admin/receveurs" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

@endsection