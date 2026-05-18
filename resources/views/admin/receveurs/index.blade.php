@extends('layouts.admin')
@section('title', 'Receveurs')
@section('content')

<div class="card">
    <div class="card-title" style="display:flex;justify-content:space-between;align-items:center">
        <span><i class="fas fa-user"></i>Liste des receveurs</span>
        <a href="/admin/receveurs/create" class="btn btn-vert"><i class="fas fa-plus"></i> Ajouter un receveur</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Statut caisse</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($receveurs as $receveurs)
            <tr>
                <td>{{ $receveurs->id }}</td>
                <td style="font-weight:500">{{ $receveurs->name }}</td>
                <td style="color:#888">{{ $receveurs->email }}</td>
                <td>
                    @php
                        $caisses = $receveurs->caisses->last();
                    @endphp
                    @if($caisses && $caisses->statut === 'ouverte')
                        <span style="background:#E8F5EE;color:#00853F;padding:2px 8px;border-radius:8px;font-size:12px">
                            ● Caisse ouverte
                        </span>
                    @elseif($caisses && $caisses->statut === 'cloturee')
                        <span style="background:#FDECEA;color:#E31B23;padding:2px 8px;border-radius:8px;font-size:12px">
                            ● Caisse clôturée
                        </span>
                    @else
                        <span style="background:#f5f5f5;color:#aaa;padding:2px 8px;border-radius:8px;font-size:12px">
                            — Pas de caisse
                        </span>
                    @endif
                </td>
                <td style="display:flex;gap:8px">
                    <form method="POST" action="/admin/receveurs/{{ $receveurs->id }}"
                          onsubmit="return confirm('Supprimer ce receveur ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-rouge"> <i class="fas fa-trash"></i> Supprimer</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;color:#aaa;padding:20px">
                    Aucun receveur enregistré
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection