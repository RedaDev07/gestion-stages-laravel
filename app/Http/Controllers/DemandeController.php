<?php

namespace App\Http\Controllers;

use App\Models\DemandeStage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DemandeController extends Controller
{
      public function show()
    {
        return view('formulaire');
    }
    public function store(Request $request)
    {
        // Traitement basique des fichiers
        $cvPath = $request->hasFile('cv') 
            ? $request->file('cv')->store('public/documents')
            : null;
            
        $lettrePath = $request->hasFile('lettre') 
            ? $request->file('lettre')->store('public/documents')
            : null;

        // Insertion dans la base de données
        DemandeStage::create([
            'prenom' => $request->input('first_name', ''),
            'nom' => $request->input('last_name', ''),
            'email' => $request->input('email', ''),
            'cin' => $request->input('cin', ''), // Ajout du champ CIN
            'date_debut' => $request->input('date_debut', ''), // Ajout date début
            'date_fin' => $request->input('date_fin', ''), // Ajout date fin
            'ville' => $request->input('city', ''),
            'telephone' => $request->input('phone', ''),
  
            'domaine' => $request->input('poste'),
            'CV' => $cvPath ? str_replace('public/', 'storage/', $cvPath) : null,
            'lettre_de_motivation' => $lettrePath ? str_replace('public/', 'storage/', $lettrePath) : null,
            'message_complementaire' => $request->input('message', ''),
            'user_id' => Auth::id(),
            'stage_id' => null, // Pas de lien avec un stage spécifique
               'service_id' => null, // Pas de lien avec un stage spécifique
            'statut' => 'en attente',
                    'first_name' => $request->first_name,
        'last_name' => $request->last_name,
        'city' => $request->city,
        'message' => $request->message ?? null,
        ]);

  
    return redirect()->route('demande.stage') // Utilisez le nom de route correct
                   ->with('success', 'Votre demande a été envoyée avec succès !');
}
}