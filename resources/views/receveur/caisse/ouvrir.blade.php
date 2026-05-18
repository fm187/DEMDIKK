@extends('layouts.receveur')
@section('title', 'Ouvrir ma caisse')
@section('content')

<div class="card" style="max-width:500px;margin:40px auto">
    <div class="card-title"> Ouvrir ma caisse</div>
    <p style="font-size:13px;color:#666;margin-bottom:20px">
        <i class="fas fa-money-bill-1"></i>Précisez votre section et votre fonds de départ.
    </p>

    <form method="POST" action="/receveur/caisse/ouvrir">
        @csrf

        <div class="form-group">
            <label><i class="fas fa-money-bill-1"></i>Votre section</label>
            <select name="section_id" style="width:100%;padding:10px 12px;border:1px solid #ddd;border-radius:6px;font-size:13px">
                <option value="">-- Choisir une section --</option>
                @foreach($sections as $section)
                <option value="{{ $section->id }}"
                    {{ old('section_id') == $section->id ? 'selected' : '' }}>
                    {{ $section->nom }}
                    — {{ $section->lignes->nom ?? '' }}
                    ({{ number_format($section->prix, 0, ',', ' ') }} FCFA)
                </option>
                @endforeach
            </select>
            @error('section_id')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Montant d'ouverture (FCFA)</label>
            <input type="number" name="montant_ouverture"
                   placeholder="Ex: 50000" min="0" required
                   value="{{ old('montant_ouverture') }}">
            @error('montant_ouverture')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div style="background:#FFFDE7;border-left:3px solid #EF9F27;padding:10px 14px;border-radius:0 6px 6px 0;font-size:12px;color:#633806;margin-bottom:16px">
             Une fois la caisse ouverte vous ne pouvez plus changer de section.
        </div>

        <button type="submit" class="btn btn-vert" style="width:100%">
            Ouvrir la caisse
        </button>
    </form>
</div>

@endsection