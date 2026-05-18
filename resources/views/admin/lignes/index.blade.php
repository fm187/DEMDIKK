@extends('layouts.admin')
@section('title', 'Lignes')
@section('content')

<div class="card">
    <div class="card-title" style="display:flex;justify-content:space-between;align-items:center">
        <span><i class="fas fa-road"></i>Liste des lignes</span>
        <a href="/admin/lignes/create" class="btn btn-vert"><i class="fas fa-plus"></i> Ajouter une ligne</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Départ</th>
                <th>Arrivée</th>
                <th>Sections</th>
                <th>Véhicules</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($lignes as $ligne)
            <tr>
                <td>{{ $ligne->id }}</td>
                <td style="font-weight:500">{{ $ligne->nom }}</td>
                <td>{{ $ligne->ville_depart }}</td>
                <td>{{ $ligne->ville_arrivee }}</td>
                <td>
                    <span style="background:#E8F5EE;color:#00853F;padding:2px 8px;border-radius:8px;font-size:12px">
                        {{ $ligne->sections->count() }} section(s)
                    </span>
                </td>
                <td>
                    <span style="background:#EFF6FF;color:#1D6FA8;padding:2px 8px;border-radius:8px;font-size:12px">
                        {{ $ligne->vehicules->count() }} bus
                    </span>
                </td>
                <td style="display:flex;gap:8px">
                    <a href="/admin/lignes/{{ $ligne->id }}/edit" class="btn btn-outline">
                         <i class="fas fa-edit"></i>Modifier
                    </a>
                    <form method="POST" action="/admin/lignes/{{ $ligne->id }}"
                          onsubmit="return confirm('Supprimer cette ligne ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-rouge"> <i class="fas fa-trash"></i>Supprimer</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;color:#aaa;padding:20px">
                    Aucune ligne enregistrée
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection