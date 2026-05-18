@extends('layouts.admin')
@section('title', 'Véhicules')
@section('content')

<div class="card">
    <div class="card-title" style="display:flex;justify-content:space-between;align-items:center">
        <span><i class="fas fa-bus"></i>Liste des véhicules</span>
        <a href="/admin/vehicules/create" class="btn btn-vert"><i class="fas fa-plus"></i> Ajouter</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Immatriculation</th>
                <th>Capacité</th>
                <th>État</th>
                <th>Ligne</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vehicules as $vehicule)
            <tr>
                <td>{{ $vehicule->id }}</td>
                <td>{{ $vehicule->immatriculation }}</td>
                <td>{{ $vehicule->capacite }} places</td>
                <td>
                    @if($vehicule->etat === 'en_service')
                        <span style="color:#00853F;font-weight:500"> En service</span>
                    @elseif($vehicule->etat === 'maintenance')
                        <span style="color:#EF9F27;font-weight:500"> Maintenance</span>
                    @else
                        <span style="color:#E31B23;font-weight:500"> Hors service</span>
                    @endif
                </td>
                <td>{{ $vehicule->ligne->nom ?? '—' }}</td>
                <td style="display:flex;gap:8px">
                    <a href="/admin/vehicules/{{ $vehicule->id }}/edit" class="btn btn-outline">
                        <i class="fas fa-edit"></i>Modifier
                    </a>
                    <form method="POST" action="/admin/vehicules/{{ $vehicule->id }}"
                          onsubmit="return confirm('Supprimer ce véhicule ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-rouge"> <i class="fas fa-trash"></i>Supprimer</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;color:#aaa;padding:20px">
                    Aucun véhicule enregistré
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection