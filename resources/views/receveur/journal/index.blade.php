@extends('layouts.receveur')
@section('title', 'Mon journal')
@section('content')

<!-- Stats du jour -->
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-label">Total vendu</div>
        <div class="stat-value" style="color:#00853F">
            {{ number_format($totalJour, 0, ',', ' ') }} FCFA
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Tickets émis</div>
        <div class="stat-value">{{ $totalTickets }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Caisses aujourd'hui</div>
        <div class="stat-value">{{ $caisses->count() }}</div>
    </div>
</div>

@forelse($caisses as $caisse)
<div class="card">
    <!-- Header caisse -->
    <div class="card-title" style="display:flex;justify-content:space-between;align-items:center">
        <div>
            <span style="font-weight:600">
                Caisse — {{ $caisse->opened_at->format('H:i') }}
                @if($caisse->statut === 'cloturee')
                    → {{ $caisse->closed_at->format('H:i') }}
                @endif
            </span>
            @if($caisse->section)
                <span style="background:#E8F5EE;color:#00853F;padding:2px 8px;border-radius:8px;font-size:11px;margin-left:8px">
                    {{ $caisse->section->nom }}
                </span>
            @endif
        </div>
        <span style="font-size:12px;padding:3px 10px;border-radius:8px;font-weight:500;
            {{ $caisse->statut === 'ouverte'
                ? 'background:#E8F5EE;color:#00853F'
                : 'background:#FDECEA;color:#E31B23' }}">
            {{ $caisse->statut === 'ouverte' ? '● Ouverte' : '● Clôturée' }}
        </span>
    </div>

    <!-- Résumé financier -->
    <div style="display:flex;gap:16px;margin-bottom:16px;padding:12px 16px;background:#f9f9f9;border-radius:8px;flex-wrap:wrap">
        <div>
            <div style="font-size:11px;color:#888">Fonds de départ</div>
            <div style="font-size:15px;font-weight:600">
                {{ number_format($caisse->montant_ouverture, 0, ',', ' ') }} FCFA
            </div>
        </div>

        <div style="border-left:1px solid #e5e5e5;padding-left:16px">
            <div style="font-size:11px;color:#888">Total vendu</div>
            <div style="font-size:15px;font-weight:600;color:#1D6FA8">
                {{ number_format($caisse->tickets->sum('prix'), 0, ',', ' ') }} FCFA
            </div>
        </div>

        @if($caisse->statut === 'cloturee')
        <div style="border-left:1px solid #e5e5e5;padding-left:16px">
            <div style="font-size:11px;color:#888">Net</div>
            <div style="font-size:15px;font-weight:600;color:{{ $caisse->net >= 0 ? '#00853F' : '#E31B23' }}">
                {{ $caisse->net >= 0 ? '+' : '' }}{{ number_format($caisse->net, 0, ',', ' ') }} FCFA
            </div>
        </div>
        @endif

        <div style="border-left:1px solid #e5e5e5;padding-left:16px">
            <div style="font-size:11px;color:#888">Tickets</div>
            <div style="font-size:15px;font-weight:600;color:#EF9F27">
                {{ $caisse->tickets->count() }}
            </div>
        </div>
    </div>

    <!-- Liste des tickets -->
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
            @forelse($caisse->tickets as $ticket)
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
                <td colspan="4" style="text-align:center;color:#aaa;padding:16px;font-size:13px">
                    Aucun ticket dans cette caisse
                </td>
            </tr>
            @endforelse
        </tbody>
        @if($caisse->tickets->count() > 0)
        <tfoot>
            <tr style="border-top:2px solid #f0f0f0">
                <td colspan="3" style="padding:10px 14px;font-weight:600;font-size:13px">Total</td>
                <td style="text-align:right;font-weight:700;color:#00853F;font-size:14px;padding:10px 14px">
                    {{ number_format($caisse->tickets->sum('prix'), 0, ',', ' ') }} FCFA
                </td>
            </tr>
        </tfoot>
        @endif
    </table>

    <!-- Bouton clôturer si caisse ouverte -->
    @if($caisse->statut === 'ouverte')
    <div style="margin-top:16px;padding-top:16px;border-top:1px solid #f0f0f0;text-align:right">
        <form method="POST" action="/receveur/caisse/cloture"
              onsubmit="return confirm('Clôturer la caisse ? Cette action est irréversible.')">
            @csrf
            <button type="submit" class="btn btn-rouge">
                 <i class="fas fa-lock"></i>Clôturer ma caisse
            </button>
        </form>
    </div>
    @endif
</div>
@empty
<div style="text-align:center;background:white;border-radius:10px;border:1px solid #e5e5e5;padding:40px;color:#aaa">
    <div style="font-size:32px;margin-bottom:12px"></div>
    <div style="font-size:14px">Aucune caisse aujourd'hui</div>
    <a href="/receveur/caisse/ouvrir" class="btn btn-vert" style="margin-top:16px;display:inline-block">
        <i class="fas fa-plus"></i> Ouvrir une caisse
    </a>
</div>
@endforelse

@endsection