@extends('layouts.admin')
@section('title', 'Sections')
@section('content')

<div class="card">
    <div class="card-title" style="display:flex;justify-content:space-between;align-items:center">
        <span><i class="fas fa-money-bill-1"></i>Liste des sections</span>
        <a href="/admin/sections/create" class="btn btn-vert"><i class="fas fa-plus"></i> Ajouter une section</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Ligne</th>
                <th>Prix</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sections as $section)
            <tr>
                <td>{{ $section->id }}</td>
                <td style="font-weight:500">{{ $section->nom }}</td>
                <td style="color:#888">{{ $section->description ?? '—' }}</td>
                <td>
                    <span style="background:#E8F5EE;color:#00853F;padding:2px 8px;border-radius:8px;font-size:12px">
                        {{ $section->ligne->nom ?? '—' }}
                    </span>
                </td>
                <td style="font-weight:600;color:#00853F">
                    {{ number_format($section->prix, 0, ',', ' ') }} FCFA
                </td>
                <td style="display:flex;gap:8px">
                    <a href="/admin/sections/{{ $section->id }}/edit" class="btn btn-outline">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <form method="POST" action="/admin/sections/{{ $section->id }}"
                          onsubmit="return confirm('Supprimer cette section ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-rouge"><i class="fas fa-trash"></i>Supprimer</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;color:#aaa;padding:20px">
                    Aucune section enregistrée
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection