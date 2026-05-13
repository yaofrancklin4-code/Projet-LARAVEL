<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Filiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EtudiantController extends Controller
{
    const UPLOAD_DISK = 'public';
    const UPLOAD_FOLDER = 'uploads';
    const MAX_FILE_SIZE = 2048;
    const ALLOWED_MIMES = 'jpeg,jpg,png,gif,webp';

    public function index()
    {
        $etudiants = Etudiant::with('filiere')->orderBy('nom')->orderBy('prenoms')->get();
        return view('etudiants.index', compact('etudiants'));
    }

    public function create()
    {
        $filieres = Filiere::orderBy('nom_filiere')->get();
        return view('etudiants.create', compact('filieres'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:45',
            'prenoms' => 'required|string|max:45',
            'sexe' => 'nullable|in:M,F',
            'email' => 'required|email|max:45|unique:etudiants,email',
            'contact' => 'nullable|string|max:20',
            'quartier' => 'nullable|string|max:45',
            'presentation' => 'nullable|string',
            'filiere_id' => 'nullable|exists:filieres,id',
            'photo' => 'nullable|image|mimes:' . self::ALLOWED_MIMES . '|max:' . self::MAX_FILE_SIZE,
        ], $this->messages());

        $nomPhoto = null;
        if ($request->hasFile('photo')) {
            $nomPhoto = basename($request->file('photo')->store(self::UPLOAD_FOLDER, self::UPLOAD_DISK));
        }

        Etudiant::create(array_merge($validated, ['photo' => $nomPhoto]));

        return redirect()->route('etudiants.index')
            ->with('success', "L'étudiant <strong>{$validated['prenoms']} {$validated['nom']}</strong> a été ajouté avec succès !");
    }

    public function show(Etudiant $etudiant)
    {
        $etudiant->load('filiere');
        return view('etudiants.show', compact('etudiant'));
    }

    public function edit(Etudiant $etudiant)
    {
        $filieres = Filiere::orderBy('nom_filiere')->get();
        return view('etudiants.edit', compact('etudiant', 'filieres'));
    }

    public function update(Request $request, Etudiant $etudiant)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:45',
            'prenoms' => 'required|string|max:45',
            'sexe' => 'nullable|in:M,F',
            'email' => 'required|email|max:45|unique:etudiants,email,' . $etudiant->id,
            'contact' => 'nullable|string|max:20',
            'quartier' => 'nullable|string|max:45',
            'presentation' => 'nullable|string',
            'filiere_id' => 'nullable|exists:filieres,id',
            'photo' => 'nullable|image|mimes:' . self::ALLOWED_MIMES . '|max:' . self::MAX_FILE_SIZE,
        ], $this->messages());

        $nomPhoto = $etudiant->photo;

        if ($request->boolean('supprimer_photo') && !$request->hasFile('photo')) {
            $this->supprimerPhoto($etudiant->photo);
            $nomPhoto = null;
        }

        if ($request->hasFile('photo')) {
            $this->supprimerPhoto($etudiant->photo);
            $nomPhoto = basename($request->file('photo')->store(self::UPLOAD_FOLDER, self::UPLOAD_DISK));
        }

        $etudiant->update(array_merge($validated, ['photo' => $nomPhoto]));

        return redirect()->route('etudiants.show', $etudiant)
            ->with('success', "Le profil de <strong>{$validated['prenoms']} {$validated['nom']}</strong> a été mis à jour.");
    }

    public function confirmDelete(Etudiant $etudiant)
    {
        return view('etudiants.confirm-delete', compact('etudiant'));
    }

    public function destroy(Etudiant $etudiant)
    {
        $nom = $etudiant->prenoms . ' ' . $etudiant->nom;
        $this->supprimerPhoto($etudiant->photo);
        $etudiant->delete();

        return redirect()->route('etudiants.index')
            ->with('success', "L'étudiant <strong>{$nom}</strong> a été supprimé.");
    }

    private function supprimerPhoto(?string $photo): void
    {
        if ($photo) {
            Storage::disk(self::UPLOAD_DISK)->delete(self::UPLOAD_FOLDER . '/' . $photo);
        }
    }

    private function messages(): array
    {
        return [
            'nom.required' => 'Le nom est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 45 caractères.',
            'prenoms.required' => 'Les prénoms sont obligatoires.',
            'prenoms.max' => 'Les prénoms ne doivent pas dépasser 45 caractères.',
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.email' => 'L\'adresse email n\'est pas valide.',
            'email.unique' => 'Un étudiant avec cet email est déjà enregistré.',
            'email.max' => 'L\'email ne doit pas dépasser 45 caractères.',
            'sexe.in' => 'Le sexe doit être M ou F.',
            'contact.max' => 'Le contact ne doit pas dépasser 20 caractères.',
            'quartier.max' => 'Le quartier ne doit pas dépasser 45 caractères.',
            'filiere_id.exists' => 'La filière sélectionnée n\'existe pas.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'Format accepté : JPG, PNG, GIF, WEBP.',
            'photo.max' => 'La photo ne doit pas dépasser 2 Mo.',
        ];
    }
}
