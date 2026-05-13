@extends('layouts.app')

@section('title', $etudiant->prenoms . ' ' . $etudiant->nom)

@section('content')
<div class="card">
    <h2>Profil de l'Etudiant</h2>

    <div class="details-card">
        @if ($etudiant->photo)
            <div style="text-align: center; margin-bottom: 20px;">
                <img src="{{ asset('storage/uploads/' . $etudiant->photo) }}" 
                     alt="Photo de {{ $etudiant->prenoms }} {{ $etudiant->nom }}" 
                     style="width:150px; height:150px; border-radius:50%; object-fit:cover; border:4px solid #3b82f6; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            </div>
        @endif

        <div class="details-info">
            <h3 style="text-align: center;">
                {{ strtoupper($etudiant->nom) }} {{ $etudiant->prenoms }}
            </h3>

            <div class="info-grid" style="margin-top: 20px;">
                <div class="info-item" style="margin-bottom: 12px;">
                    <label style="font-weight: 600; color: #555;">Email</label>
                    <span style="display: block; margin-top: 4px;">{{ $etudiant->email }}</span>
                </div>
                <div class="info-item" style="margin-bottom: 12px;">
                    <label style="font-weight: 600; color: #555;">Contact</label>
                    <span style="display: block; margin-top: 4px;">{{ $etudiant->contact ?? '-' }}</span>
                </div>
                <div class="info-item" style="margin-bottom: 12px;">
                    <label style="font-weight: 600; color: #555;">Quartier</label>
                    <span style="display: block; margin-top: 4px;">{{ $etudiant->quartier ?? '-' }}</span>
                </div>
                <div class="info-item" style="margin-bottom: 12px;">
                    <label style="font-weight: 600; color: #555;">Sexe</label>
                    <span style="display: block; margin-top: 4px;">
                        @if ($etudiant->sexe === 'M')
                            <span class="badge badge-m">Masculin</span>
                        @elseif ($etudiant->sexe === 'F')
                            <span class="badge badge-f">Feminin</span>
                        @else
                            -
                        @endif
                    </span>
                </div>
                <div class="info-item" style="margin-bottom: 12px;">
                    <label style="font-weight: 600; color: #555;">Filiere</label>
                    <span style="display: block; margin-top: 4px;">{{ $etudiant->filiere->nom_filiere ?? '-' }}</span>
                </div>
                <div class="info-item" style="margin-bottom: 12px;">
                    <label style="font-weight: 600; color: #555;">Inscrit le</label>
                    <span style="display: block; margin-top: 4px;">{{ $etudiant->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>

            @if ($etudiant->presentation)
                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #e5e9f0;">
                    <label style="font-weight: 600; color: #555;">Presentation</label>
                    <p style="margin-top: 8px; line-height: 1.6;">{{ $etudiant->presentation }}</p>
                </div>
            @endif
        </div>
    </div>

    <div class="btn-group">
        <a href="{{ route('etudiants.edit', $etudiant) }}" class="btn btn-warning">Editer</a>
        <a href="{{ route('etudiants.confirm-delete', $etudiant) }}" class="btn btn-danger">Supprimer</a>
        <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>
@endsection

