@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')

<!-- Filtres période -->
<div style="display:flex;gap:8px;margin-bottom:20px">
    <a href="/admin/dashboard?periode=jour"
       class="btn {{ $periode === 'jour' ? 'btn-vert' : 'btn-outline' }}">
         <i class="fas fa-calendar"></i> Aujourd'hui
    </a>
    <a href="/admin/dashboard?periode=semaine"
       class="btn {{ $periode === 'semaine' ? 'btn-vert' : 'btn-outline' }}">
        <i class="fas fa-calendar"></i> Cette semaine
    </a>
    <a href="/admin/dashboard?periode=mois"
       class="btn {{ $periode === 'mois' ? 'btn-vert' : 'btn-outline' }}">
        <i class="fas fa-calendar"></i> Ce mois
    </a>
</div>

<!-- KPIs -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px">
    <div class="kpi-card" style="border-left:4px solid #00853F">
        <div class="kpi-label">Total vendu</div>
        <div class="kpi-value" style="color:#00853F">
            {{ number_format($totalGeneral, 0, ',', ' ') }} FCFA
        </div>
        <div style="font-size:11px;color:#888;margin-top:4px">
            {{ $totalTickets }} tickets émis
        </div>
    </div>

    <div class="kpi-card" style="border-left:4px solid #FDEF42">
        <div class="kpi-label">Net total (−fonds départ)</div>
        <div class="kpi-value" style="color:{{ $netGeneral >= 0 ? '#00853F' : '#E31B23' }}">
            {{ $netGeneral >= 0 ? '+' : '' }}{{ number_format($netGeneral, 0, ',', ' ') }} FCFA
        </div>
        <div style="font-size:11px;color:#888;margin-top:4px">
            Recettes − montants d'ouverture
        </div>
    </div>

    <div class="kpi-card" style="border-left:4px solid #E31B23">
        <div class="kpi-label">Receveurs actifs</div>
        <div class="kpi-value" style="color:#E31B23">
            {{ $receveurs->where('nb_caisses', '>', 0)->count() }}
            <span style="font-size:14px;color:#aaa">/ {{ $receveurs->count() }}</span>
        </div>
        <div style="font-size:11px;color:#888;margin-top:4px">
            Receveurs avec activité
        </div>
    </div>
</div>

<!-- Tableau receveurs -->
<div class="card">
    <div class="card-title">
        Performance des receveurs —
        @if($periode === 'jour') Aujourd'hui
        @elseif($periode === 'semaine') Cette semaine
        @else Ce mois
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Receveur</th>
                <th>Caisses</th>
                <th>Tickets émis</th>
                <th>Total vendu</th>
                <th>Fonds départ</th>
                <th>Net</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($receveurs as $receveur)
            <tr>
                <td>
                    <div style="font-weight:500">{{ $receveur->name }}</div>
                    <div style="font-size:11px;color:#888">{{ $receveur->email }}</div>
                </td>
                <td>{{ $receveur->nb_caisses }}</td>
                <td>
                    <span style="background:#E8F5EE;color:#00853F;padding:2px 8px;border-radius:8px;font-size:12px">
                        {{ $receveur->nb_tickets }} tickets
                    </span>
                </td>
                <td style="font-weight:500">
                    {{ number_format($receveur->total_vendu, 0, ',', ' ') }} FCFA
                </td>
                <td style="color:#888">
                    {{ number_format($receveur->total_ouverture, 0, ',', ' ') }} FCFA
                </td>
                <td>
                    <span style="font-weight:600;color:{{ $receveur->net >= 0 ? '#00853F' : '#E31B23' }}">
                        {{ $receveur->net >= 0 ? '+' : '' }}
                        {{ number_format($receveur->net, 0, ',', ' ') }} FCFA
                    </span>
                </td>
                <td>
                    @php
                        $derniereCaisse = $receveur->caisses->last();
                    @endphp
                    @if($derniereCaisse && $derniereCaisse->statut === 'ouverte')
                        <span style="background:#E8F5EE;color:#00853F;padding:2px 8px;border-radius:8px;font-size:12px">
                            ● Ouverte
                        </span>
                    @elseif($derniereCaisse && $derniereCaisse->statut === 'cloturee')
                        <span style="background:#FDECEA;color:#E31B23;padding:2px 8px;border-radius:8px;font-size:12px">
                            ● Clôturée
                        </span>
                    @else
                        <span style="background:#f5f5f5;color:#aaa;padding:2px 8px;border-radius:8px;font-size:12px">
                            — Inactif
                        </span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;color:#aaa;padding:20px">
                    Aucun receveur enregistré
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>




@endsection