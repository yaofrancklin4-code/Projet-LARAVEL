@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<div class="card">
    <h2>🎓 Bienvenue sur ESATIC TWIN</h2>
    
    <p style="text-align: center; color: #6b7280; margin: 20px 0;">
        Application de gestion des étudiants de l'ESATIC
    </p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px;">
        <a href="{{ route('etudiants.index') }}" class="btn btn-primary" style="padding: 20px; text-align: center; text-decoration: none;">
            📋 Voir les Étudiants
        </a>
        
        <a href="{{ route('etudiants.create') }}" class="btn btn-success" style="padding: 20px; text-align: center; text-decoration: none;">
            ➕ Ajouter un Étudiant
        </a>
        
        <a href="{{ route('filieres.create') }}" class="btn btn-info" style="padding: 20px; text-align: center; text-decoration: none;">
            🎓 Gérer les Filières
        </a>
    </div>

    <div class="alert alert-info" style="margin-top: 30px;">
        <strong>ℹ️ Information</strong><br>
        Cette application utilise Laravel 11 avec MySQL et Eloquent ORM.
    </div>
</div>
@endsection
