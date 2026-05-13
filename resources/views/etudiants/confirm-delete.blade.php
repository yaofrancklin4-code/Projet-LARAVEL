@extends('layouts.app')

@section('title', 'Supprimer ' . $etudiant->prenoms . ' ' . $etudiant->nom)

@section('content')
<div class="card">
    <h2>Supprimer un Etudiant</h2>

    <div class="confirm-box">

        @if ($etudiant->photo && Storage::disk('public')->exists('uploads/' . $etudiant->photo))
            <img src="{{ asset('storage/uploads/' . $etudiant->photo) }}"
                 alt="Photo"
                 style="width:100px; height:100px; border-radius:50%; object-fit:cover;
                        border:3px solid #dc2626; margin-bottom:14px;">
        @else
            <span class="confirm-icon">⚠️</span>
        @endif

        <h3>Etes-vous sur de vouloir supprimer cet etudiant ?</h3>
        <p>
            <strong>{{ strtoupper($etudiant->nom) }} {{ $etudiant->prenoms }}</strong><br>
            <small>{{ $etudiant->email }}</small>
        </p>
        <p style="color:#dc2626; font-size:0.88rem;">
            Cette action est irreversible. La photo sera egalement supprimee.
        </p>

        <form method="POST" action="{{ route('etudiants.destroy', $etudiant) }}">
            @csrf
            @method('DELETE')
            <div class="btn-group" style="justify-content:center;">
                <button type="submit" class="btn btn-danger">
                    Oui, supprimer definitivement
                </button>
                <a href="{{ route('etudiants.show', $etudiant) }}" class="btn btn-secondary">
                    Non, annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
