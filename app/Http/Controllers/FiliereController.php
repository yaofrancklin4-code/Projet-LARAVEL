<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use Illuminate\Http\Request;

class FiliereController extends Controller
{
    public function create()
    {
        return view('filieres.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_filiere' => 'required|string|max:100|unique:filieres,nom_filiere',
            'description_filiere' => 'required|string|max:255',
        ], [
            'nom_filiere.required' => 'Le nom de la filière est obligatoire.',
            'nom_filiere.max' => 'Le nom ne doit pas dépasser 100 caractères.',
            'nom_filiere.unique' => 'Cette filière existe déjà dans la base de données.',
            'description_filiere.required' => 'La description est obligatoire.',
            'description_filiere.max' => 'La description ne doit pas dépasser 255 caractères.',
        ]);

        Filiere::create($validated);

        return redirect()->route('filieres.create')
            ->with('success', "La filière <strong>{$validated['nom_filiere']}</strong> a été ajoutée avec succès !");
    }
}
