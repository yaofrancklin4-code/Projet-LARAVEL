@extends('layouts.app')

@section('title', 'Liste des Etudiants')

@section('content')
<div class="card">
    <h2>Liste des Etudiants</h2>

    <div style="margin-bottom:18px; display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('etudiants.create') }}" class="btn btn-success">+ Ajouter un etudiant</a>
        <span style="color:#6b7280; font-size:0.88rem;">
            {{ count($etudiants) }} etudiant(s) enregistre(s)
        </span>
    </div>

    @if (count($etudiants) == 0)
        <div class="alert alert-warning">
            Aucun etudiant enregistre pour le moment.
            <a href="{{ route('etudiants.create') }}" style="font-weight:600;">Ajouter le premier</a>
        </div>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Photo</th>
                        <th>Nom & Prenoms</th>
                        <th>Sexe</th>
                        <th>Email</th>
                        <th>Filiere</th>
                        <th>Inscrit le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($etudiants as $i => $etudiant)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            @if ($etudiant->photo)
                                <img src="{{ asset('storage/uploads/' . $etudiant->photo) }}" 
                                     alt="Photo de {{ $etudiant->prenoms }}" 
                                     style="width:50px; height:50px; border-radius:50%; object-fit:cover; border:2px solid #e5e7eb;">
                            @else
                                <div style="width:50px; height:50px; border-radius:50%; background:#e5e7eb; display:flex; align-items:center; justify-content:center; font-weight:bold; color:#6b7280;">
                                    {{ strtoupper(substr($etudiant->prenoms, 0, 1)) }}{{ strtoupper(substr($etudiant->nom, 0, 1)) }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ strtoupper($etudiant->nom) }}</strong>
                            {{ $etudiant->prenoms }}
                        </td>
                        <td>
                            @if ($etudiant->sexe)
                                <span class="badge badge-{{ strtolower($etudiant->sexe) }}">
                                    {{ $etudiant->sexe === 'M' ? 'Masculin' : 'Feminin' }}
                                </span>
                            @else
                                <span style="color:#9ca3af">-</span>
                            @endif
                        </td>
                        <td>{{ $etudiant->email }}</td>
                        <td>{{ $etudiant->filiere->nom_filiere ?? '-' }}</td>
                        <td class="timestamp">
                            {{ $etudiant->created_at->format('d/m/Y') }}<br>
                            <small>{{ $etudiant->created_at->format('H:i') }}</small>
                        </td>
                        <td>
                            <div class="btn-group" style="margin-top:0; gap:5px;">
                                <a href="{{ route('etudiants.show', $etudiant->id) }}" class="btn btn-info btn-sm">Voir</a>
                                <a href="{{ route('etudiants.edit', $etudiant->id) }}" class="btn btn-warning btn-sm">Editer</a>
                                <a href="{{ route('etudiants.confirm-delete', $etudiant->id) }}" class="btn btn-danger btn-sm">Suppr.</a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
