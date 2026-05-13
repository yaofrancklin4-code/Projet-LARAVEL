@extends('layouts.app')

@section('title', 'Ajouter un Etudiant')

@section('content')
<div class="card">
    <h2>Ajouter un Etudiant</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Erreurs :</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('etudiants.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- Photo --}}
        <div class="form-group">
            <label>Photo</label>
            <input type="file" name="photo" accept="image/*" onchange="previewPhoto(this)">
            <small style="color:#6b7280;">Formats acceptés : JPG, PNG, GIF, WEBP (max 2 Mo)</small>
            <div id="preview-wrap" style="display:none; margin-top:10px;">
                <img id="preview-img" src="" alt="Apercu" style="width:100px; height:100px; border-radius:8px; object-fit:cover;">
            </div>
        </div>

        {{-- Nom & Prenoms --}}
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-group">
                <label>Nom <span class="required">*</span></label>
                <input type="text" name="nom" value="{{ old('nom') }}"
                       placeholder="Ex : KONE" maxlength="45" required>
            </div>
            <div class="form-group">
                <label>Prenoms <span class="required">*</span></label>
                <input type="text" name="prenoms" value="{{ old('prenoms') }}"
                       placeholder="Ex : Amadou Jean-Paul" maxlength="45" required>
            </div>
        </div>

        {{-- Email & Sexe --}}
        <div style="display:grid; grid-template-columns:2fr 1fr; gap:16px;">
            <div class="form-group">
                <label>Email <span class="required">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}"
                       placeholder="exemple@gmail.com" maxlength="191" required>
            </div>
            <div class="form-group">
                <label>Sexe</label>
                <select name="sexe">
                    <option value="">-- Choisir --</option>
                    <option value="M" {{ old('sexe') === 'M' ? 'selected' : '' }}>Masculin</option>
                    <option value="F" {{ old('sexe') === 'F' ? 'selected' : '' }}>Feminin</option>
                </select>
            </div>
        </div>

        {{-- Contact & Quartier --}}
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-group">
                <label>Contact (telephone)</label>
                <input type="tel" name="contact" value="{{ old('contact') }}"
                       placeholder="Ex : 0701020304" maxlength="20">
            </div>
            <div class="form-group">
                <label>Quartier</label>
                <input type="text" name="quartier" value="{{ old('quartier') }}"
                       placeholder="Ex : Cocody, Abobo" maxlength="45">
            </div>
        </div>

        {{-- Filiere --}}
        <div class="form-group">
            <label>Filiere</label>
            <select name="filiere_id">
                <option value="">-- Aucune filiere --</option>
                @foreach ($filieres as $filiere)
                    <option value="{{ $filiere->id }}"
                        {{ old('filiere_id') == $filiere->id ? 'selected' : '' }}>
                        {{ $filiere->nom_filiere }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Presentation --}}
        <div class="form-group">
            <label>Presentation</label>
            <textarea name="presentation"
                placeholder="Quelques mots sur l'etudiant">{{ old('presentation') }}</textarea>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-success">
                Enregistrer l'etudiant
            </button>
            <button type="reset" class="btn btn-secondary">
                Reinitialiser
            </button>
            <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">Retour</a>
        </div>

    </form>
</div>
@endsection

@section('scripts')
<script>
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('preview-wrap').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection

