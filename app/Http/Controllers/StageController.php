<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stage; // Assurez-vous d'avoir ce modèle

class StageController extends Controller
{
    /**
     * Affiche la liste des offres de stage disponibles
     */
    public function index()
    {
        // Récupérer les stages disponibles (où la date de fin est après aujourd'hui)
        $stages = Stage::paginate(10);;
        return view('stages', compact('stages'));
    }
    public function edit($id)
{
    // Récupère l'offre de stage à modifier
    $stage = Stage::findOrFail($id);
    
    // Détermine si une localisation personnalisée est utilisée
    $predefinedLocations = ['Oujda, Maroc', 'Casablanca, Maroc', 'Paris, France'];
    $isCustomLocation = !in_array($stage->Localisation, $predefinedLocations);
    
    return view('stages.edit', compact('stage', 'isCustomLocation'));
}
public function update(Request $request, $id)
{
    // Récupère l'offre à modifier
    $stage = Stage::findOrFail($id);
    
    // Récupère les données du formulaire
    $data = $request->all();
    
    // Gestion de la localisation personnalisée
    if ($request->Localisation === 'Autre' && $request->filled('CustomLocalisation')) {
        $data['Localisation'] = $request->CustomLocalisation;
    }
    
    // Met à jour l'offre
    try {
        $stage->update($data);
        
        return redirect()
            ->route('admin.stages.show-all')
            ->with('success', 'Offre de stage mise à jour avec succès!');
            
    } catch (\Exception $e) {
        return back()
            ->withInput()
            ->with('error', 'Une erreur est survenue lors de la mise à jour: '.$e->getMessage());
    }
}
    public function showAll()
{
    $stages = Stage::latest()->paginate(10);
    return view('stages.show-all', compact('stages'));
}
public function create()
{
    return view('stages.create');
}

    /**
     * Affiche les détails d'une offre de stage spécifique
     */
    public function show($id)
    {
        $stage = Stage::findOrFail($id);
        return view('detailsStage', compact('stage'));
    }
    public function showPublic($id)
{
    $stage = Stage::findOrFail($id);
    return view('detailsStagePublic', compact('stage')); // Créez une vue différente pour le public si besoin
}
     public function store(Request $request)
    {
        $validated = $request->validate([
            'Poste' => 'required|string|max:255',
            'Localisation' => 'required|string|max:255',
            'Date_Annonce' => 'nullable|date',
            'Compétences_Techniques' => 'nullable|string',
            'Compétences_Comportementales' => 'nullable|string',
            'Conditions' => 'nullable|string',
            'Date_Début' => 'nullable|date',
            'Date_Fin' => 'nullable|date|after_or_equal:Date_Début',
        ]);

        Stage::create($validated);

        return redirect()->route('admin.stages.show-all')->with('success', 'Offre de stage ajoutée avec succès!');
    }
    /**
 * Supprime une offre de stage de la base de données
 *
 * @param  int  $id
 * @return \Illuminate\Http\Response
 */
public function destroy($id)
{
    try {
        $stage = Stage::findOrFail($id);
        $stage->delete();
        
        return redirect()
            ->route('admin.stages.show-all')  // Changé de stages.show-all à admin.stages.index
            ->with('success', 'Offre de stage supprimée avec succès!');
            
    } catch (\Exception $e) {
        return redirect()
            ->route('admin.stages.show-all')  // Changé ici aussi
            ->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
    }
}
    
}