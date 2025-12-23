<?php

namespace App\Http\Controllers;

use App\Models\DemandeStage;
use App\Models\Service;
use App\Models\Stage;
use Illuminate\Http\Request;

class StagiaireController extends Controller
{
    public function index()
    {
        $stagiaires = DemandeStage::where('statut', 'acceptée')
                        ->with(['user', 'stage', 'service'])
                        ->orderBy('created_at', 'desc')
                        ->get();
        
        $services = Service::orderBy('nom_service')->get();
        
        return view('stagiaires.index', compact('stagiaires', 'services'));
    }

    public function affecter(Request $request, $id)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id'
        ]);

        $demande = DemandeStage::findOrFail($id);
        $demande->service_id = $request->service_id;
        $demande->save();

        return redirect()->back()
               ->with('success', 'Stagiaire affecté au service avec succès.');
    }

    public function desaffecter($id)
    {
        $demande = DemandeStage::findOrFail($id);
        $demande->service_id = null;
        $demande->save();

        return redirect()->back()
               ->with('success', 'Stagiaire désaffecté du service avec succès.');
    }
public function create()
{
    $services = Service::all(); // Récupère tous les services
    $stages = Stage::all(); // Si vous avez besoin des stages
    
    return view('stagiaires.create', compact('services', 'stages'));
}
   public function store(Request $request)
{
    // Récupérer les données, en mettant null si absentes
    $first_name = $request->input('first_name') ?? null;
    $last_name = $request->input('last_name') ?? null;
    $email = $request->input('email') ?? null;
    $city = $request->input('city') ?? null;
    $telephone = $request->input('phone') ?? null; // ou 'telephone' si c’est le champ utilisé
    $date_debut = $request->input('date_debut') ?? null;
    $date_fin = $request->input('date_fin') ?? null;
    $domaine = $request->input('domaine') ?? null;
    $stage_id = $request->input('stage_id') ?? null;
    $service_id = $request->input('service_id') ?? null;
    $message = $request->input('message') ?? null;

    // Gestion des fichiers, vérifier s'ils sont présents
    $cvPath = null;
    if ($request->hasFile('cv')) {
        $cvPath = $request->file('cv')->store('public/cvs');
    }

    $lettrePath = null;
    if ($request->hasFile('lettre_de_motivation')) {
        $lettrePath = $request->file('lettre_de_motivation')->store('public/lettres');
    }

    // Création de la demande
    $demande = DemandeStage::create([
        'first_name' => $first_name,
        'last_name' => $last_name,
        'email' => $email,
        'city' => $city,
        'telephone' => $telephone,
        'date_debut' => $date_debut,
        'date_fin' => $date_fin,
        'domaine' => $domaine,
        'stage_id' => $stage_id,
        'service_id' => $service_id,
        'CV' => $cvPath,
        'lettre_de_motivation' => $lettrePath,
        'message' => $message,
        'statut' => 'acceptée', // pour admin
        'user_id' => auth()->id() ?? null,
    ]);

    return redirect()->route('stagiaires.index')
           ->with('success', 'Stagiaire ajouté avec succès');
}

}