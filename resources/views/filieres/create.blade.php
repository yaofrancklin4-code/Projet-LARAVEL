@extends('layouts.app')

@section('title', 'Ajouter une Filiere')

@section('content')
<div class="card">
    <h2>Ajouter une Filiere</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('filieres.store') }}">
        @csrf

        <div class="form-group">
            <label for="nom_filiere">
                Nom de la filiere <span class="required">*</span>
            </label>
            <input type="text" id="nom_filiere" name="nom_filiere"
                   placeholder="Ex : TWIN, GLSI, RETEL"
                   value="{{ old('nom_filiere') }}"
                   maxlength="100" required>
        </div>

        <div class="form-group">
            <label for="description_filiere">
                Description <span class="required">*</span>
            </label>
            <textarea id="description_filiere" name="description_filiere"
                      placeholder="Decrivez brievement cette filiere"
                      maxlength="255"
                      required>{{ old('description_filiere') }}</textarea>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-primary">
                Enregistrer la filiere
            </button>
            <button type="reset" class="btn btn-secondary">Reinitialiser</button>
            <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </form>
</div>
@endsection
