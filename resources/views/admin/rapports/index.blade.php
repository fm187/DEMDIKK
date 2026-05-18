@extends('layouts.admin')
@section('title', 'Rapport financier')
@section('content')

<!-- Filtres période -->
<div style="display:flex;gap:8px;margin-bottom:20px">
    <a href="/admin/rapports?periode=jour"
       class="btn {{ $periode === 'jour' ? 'btn-vert' : 'btn-outline' }}">
         <i class="fas fa-calendar"></i> Aujourd'hui
    </a>
    <a href="/admin/rapports?periode=semaine"
       class="btn {{ $periode === 'semaine' ? 'btn-vert' : 'btn-outline' }}">
         <i class="fas fa-calendar"></i> Cette semaine
    </a>
    <a href="/admin/rapports?periode=mois"
       class="btn {{ $periode === 'mois' ? 'btn-vert' : 'btn-outline' }}">
        <i class="fas fa-calendar"></i> Ce mois
    </a>
</div>

<!-- KPIs -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px">
    <div class="kpi-card" style="border-left:4px solid #00853F">
        <div class="kpi-label">Recettes totales</div>
        <div class="kpi-value" style="color:#00853F">
            {{ number_format($totalGeneral, 0, ',', ' ') }} FCFA
        </div>
    </div>
    <div class="kpi-card" style="border-left:4px solid #1D6FA8">
        <div class="kpi-label">Tickets émis</div>
        <div class="kpi-value" style="color:#1D6FA8">
            {{ $totalTickets }}
        </div>
    </div>
    <div class="kpi-card" style="border-left:4px solid #EF9F27">
        <div class="kpi-label">Lignes actives</div>
        <div class="kpi-value" style="color:#EF9F27">
            {{ $lignes->where('total_tickets', '>', 0)->count() }}
            <span style="font-size:14px;color:#aaa">/ {{ $lignes->count() }}</span>
        </div>
    </div>
</div>

<!-- Rapport par ligne -->
@forelse($lignes as $ligne)
<div class="card" style="margin-bottom:16px">
    <!-- Header ligne -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #f0f0f0">
        <div>
            <div style="font-size:15px;font-weight:600"><i class="fas fa-map-marker-alt"></i> {{ $ligne->nom }}</div>
            <div style="font-size:12px;color:#888;margin-top:2px">
                {{ $ligne->ville_depart }} → {{ $ligne->ville_arrivee }}
            </div>
        </div>
        <div style="text-align:right">
            <div style="font-size:18px;font-weight:600;color:#00853F">
                {{ number_format($ligne->total_recettes, 0, ',', ' ') }} FCFA
            </div>
            <div style="font-size:12px;color:#888">
                {{ $ligne->total_tickets }} tickets
            </div>
        </div>
    </div>

    @if($ligne->sections->count() > 0)
    <!-- Détail par section -->
    <table>
        <thead>
            <tr>
                <th>Section</th>
                <th>Prix unitaire</th>
                <th>Tickets vendus</th>
                <th>Recettes</th>
                <th>Part</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ligne->sections as $section)
            <tr>
                <td style="font-weight:500">{{ $section->nom }}</td>
                <td>{{ number_format($section->prix, 0, ',', ' ') }} FCFA</td>
                <td>
                    <span style="background:#E8F5EE;color:#00853F;padding:2px 8px;border-radius:8px;font-size:12px">
                        {{ $section->nb_tickets }} tickets
                    </span>
                </td>
                <td style="font-weight:500;color:#00853F">
                    {{ number_format($section->total_section, 0, ',', ' ') }} FCFA
                </td>
                <td>
                    @if($ligne->total_recettes > 0)
                        @php $part = ($section->total_section / $ligne->total_recettes) * 100; @endphp
                        <div style="display:flex;align-items:center;gap:8px">
                            <div style="flex:1;height:6px;background:#f0f0f0;border-radius:3px;overflow:hidden">
                                <div style="height:100%;background:#00853F;border-radius:3px;width:{{ $part }}%"></div>
                            </div>
                            <span style="font-size:12px;color:#888;white-space:nowrap">{{ round($part) }}%</span>
                        </div>
                    @else
                        <span style="color:#aaa;font-size:12px">—</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($ligne->total_tickets === 0)
    <div style="text-align:center;color:#aaa;padding:16px;font-size:13px">
        Aucune vente sur cette ligne pour la période
    </div>
    @endif

    @else
    <div style="text-align:center;color:#aaa;padding:16px;font-size:13px">
        Aucune section configurée pour cette ligne
    </div>
    @endif
</div>
@empty
<div style="text-align:center;color:#aaa;padding:40px;background:white;border-radius:10px;border:1px solid #e5e5e5">
    Aucune ligne enregistrée
</div>
@endforelse

@endsection