<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Etablissement;
use App\Models\Horaire;
use App\Models\Type;
use App\Models\Ville;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EtablissementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $etablissements = Etablissement::with(['type', 'ville', 'category'])->get();
        return view('etablissement.index', compact('etablissements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $types = Type::all();
        $villes = Ville::all();
        $categories = Category::all();
        $hours = Horaire::all();
        return view('etablissement.create', compact('types', 'villes', 'categories', 'hours'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type_id' => 'required|exists:types,id',
            'ville_id' => 'required|exists:villes,id',
            'category_id' => 'required|exists:categories,id',
            'horaire_id' => 'nullable|exists:horaires,id',
            'picture1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'picture2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'picture3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'picture4' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'picture5' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Traitement des images avec boucle (plus propre)
        $images = ['picture1', 'picture2', 'picture3', 'picture4', 'picture5'];
        foreach ($images as $imageField) {
            if ($request->hasFile($imageField)) {
                $file = $request->file($imageField);
                $filename = date('YmdHis') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('image'), $filename);
                $validated[$imageField] = $filename;
            }
        }

        // Création de l'établissement
        Etablissement::create($validated);

        return redirect()->route('etablissement.index')
            ->with('success', 'Établissement créé avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $etablissement = Etablissement::with(['type', 'ville', 'category'])->findOrFail($id);
        return view('presentationrestaurant', compact('etablissement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $etablissement = Etablissement::findOrFail($id);
        $types = Type::all();
        $villes = Ville::all();
        $categories = Category::all();
        $hours = Horaire::all();
        
        return view('etablissement.edit', compact('etablissement', 'types', 'villes', 'categories', 'hours'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $etablissement = Etablissement::findOrFail($id);

        // Validation
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type_id' => 'required|exists:types,id',
            'ville_id' => 'required|exists:villes,id',
            'category_id' => 'required|exists:categories,id',
            'horaire_id' => 'nullable|exists:horaires,id',
            'picture1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'picture2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'picture3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'picture4' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'picture5' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Traitement des images
        $images = ['picture1', 'picture2', 'picture3', 'picture4', 'picture5'];
        foreach ($images as $imageField) {
            if ($request->hasFile($imageField)) {
                // Supprimer l'ancienne image si elle existe
                if ($etablissement->$imageField && file_exists(public_path('image/' . $etablissement->$imageField))) {
                    unlink(public_path('image/' . $etablissement->$imageField));
                }
                
                $file = $request->file($imageField);
                $filename = date('YmdHis') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('image'), $filename);
                $validated[$imageField] = $filename;
            }
        }

        $etablissement->update($validated);

        return redirect()->route('etablissement.index')
            ->with('success', 'Établissement mis à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $etablissement = Etablissement::findOrFail($id);
        
        // Supprimer toutes les images associées
        $images = ['picture1', 'picture2', 'picture3', 'picture4', 'picture5'];
        foreach ($images as $imageField) {
            if ($etablissement->$imageField && file_exists(public_path('image/' . $etablissement->$imageField))) {
                unlink(public_path('image/' . $etablissement->$imageField));
            }
        }
        
        $etablissement->delete();
        
        return back()->with('success', 'Établissement supprimé avec succès !');
    }
}