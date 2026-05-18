@extends('layouts.receveur')
@section('title', 'Vendre un ticket')
@section('content')

<!-- Stats en temps réel -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px">
    <div class="stat-card" style="border-left:4px solid #00853F">
        <div class="stat-label">Fonds de départ</div>
        <div class="stat-value" style="font-size:16px">
            {{ number_format($caisse->montant_ouverture, 0, ',', ' ') }} FCFA
        </div>
    </div>
    <div class="stat-card" style="border-left:4px solid #1D6FA8">
        <div class="stat-label">Total vendu</div>
        <div class="stat-value" style="font-size:16px;color:#1D6FA8">
            {{ number_format($totalVendu, 0, ',', ' ') }} FCFA
        </div>
    </div>
    <div class="stat-card" style="border-left:4px solid {{ $net >= 0 ? '#00853F' : '#E31B23' }}">
        <div class="stat-label">Net (vendu − départ)</div>
        <div class="stat-value" style="font-size:16px;color:{{ $net >= 0 ? '#00853F' : '#E31B23' }}">
            {{ $net >= 0 ? '+' : '' }}{{ number_format($net, 0, ',', ' ') }} FCFA
        </div>
    </div>
    <div class="stat-card" style="border-left:4px solid #EF9F27">
        <div class="stat-label">Tickets émis</div>
        <div class="stat-value" style="font-size:16px;color:#EF9F27">
            {{ $nbTickets }}
        </div>
    </div>
</div>

<!-- Section active -->
<div class="card">
    <div class="card-title"><i class="fas fa-money-bill-1"></i>Ma section</div>

    @if($section)
    <!-- Info section -->
    <div style="background:#f9f9f9;border-radius:8px;padding:16px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center">
        <div>
            <div style="font-size:18px;font-weight:700">{{ $section->nom }}</div>
            <div style="font-size:13px;color:#888;margin-top:4px">
                {{ $section->lignes->nom ?? '' }}
                @if($section->description)
                    — {{ $section->description }}
                @endif
            </div>
        </div>
        <div style="text-align:right">
            <div style="font-size:28px;font-weight:700;color:#00853F">
                {{ number_format($section->prix, 0, ',', ' ') }} FCFA
            </div>
            <div style="font-size:12px;color:#888">prix fixe</div>
        </div>
    </div>

    <!-- Bouton émettre ticket -->
    <form method="POST" action="/receveur/ticket">
        @csrf
        <input type="hidden" name="section_id" value="{{ $section->id }}">
        <button type="submit"
                style="width:100%;padding:18px;background:#00853F;color:white;border:none;border-radius:10px;font-size:18px;font-weight:600;cursor:pointer;transition:all .15s"
                onmouseover="this.style.background='#006630'"
                onmouseout="this.style.background='#00853F'">
             Émettre un ticket — {{ number_format($section->prix, 0, ',', ' ') }} FCFA
        </button>
    </form>

    @else
    <div style="text-align:center;color:#aaa;padding:30px;font-size:13px">
         Aucune section assignée à cette caisse — contactez l'administrateur
    </div>
    @endif
</div>

<!-- Tickets émis -->
<div class="card">
    <div class="card-title" style="display:flex;justify-content:space-between;align-items:center">
        <span>Tickets émis aujourd'hui</span>
        <span style="font-size:13px;color:#00853F;font-weight:600">
            Total : {{ number_format($totalVendu, 0, ',', ' ') }} FCFA
        </span>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Section</th>
                <th>Heure</th>
                <th style="text-align:right">Montant</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ticketsJour as $ticket)
            <tr>
                <td style="color:#888;font-size:12px">
                    #TK-{{ str_pad($ticket->id, 3, '0', STR_PAD_LEFT) }}
                </td>
                <td>{{ $ticket->sections->nom ?? '—' }}</td>
                <td style="color:#888;font-size:12px">
                    {{ $ticket->created_at->format('H:i') }}
                </td>
                <td style="text-align:right;font-weight:500;color:#00853F">
                    {{ number_format($ticket->prix, 0, ',', ' ') }} FCFA
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center;color:#aaa;padding:20px">
                    Aucun ticket émis pour le moment
                </td>
            </tr>
            @endforelse
        </tbody>
        @if($ticketsJour->count() > 0)
        <tfoot>
            <tr style="border-top:2px solid #f0f0f0">
                <td colspan="3" style="padding:10px 14px;font-weight:600">Total</td>
                <td style="text-align:right;font-weight:700;color:#00853F;padding:10px 14px">
                    {{ number_format($totalVendu, 0, ',', ' ') }} FCFA
                </td>
            </tr>
        </tfoot>
        @endif
    </table>

    <!-- Clôturer -->
    <div style="margin-top:16px;padding-top:16px;border-top:1px solid #f0f0f0;display:flex;justify-content:space-between;align-items:center">
        <div style="font-size:13px;color:#666">
            Caisse ouverte depuis
            <strong>{{ $caisse->opened_at->format('H:i') }}</strong>
        </div>
        <form method="POST" action="/receveur/caisse/cloture"
              onsubmit="return confirm('Clôturer la caisse ? Cette action est irréversible.')">
            @csrf
            <button type="submit" class="btn btn-rouge">
                 <i class="fas fa-lock"></i>Clôturer ma caisse
            </button>
        </form>
    </div>
</div>

@endsection