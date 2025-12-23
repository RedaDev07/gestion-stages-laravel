<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Mail\AcceptanceEmail;
use App\Models\Stage;
use App\Models\DemandeStage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class DemandeStageController extends Controller
{
    private $validationRules = [
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'city' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'duree_stage' => 'required|integer|min:1',
        'domaine' => 'required|string|max:255',
        'cv' => 'required|file|mimes:pdf,doc,docx|max:2048',
        'lettre' => 'required|file|mimes:pdf,doc,docx|max:2048',
        'message' => 'nullable|string',
    ];

    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role:admin'])->only(['index', 'accept', 'reject', 'pending', 'demandesSansStage']);
    }

    public function index()
    {
       $demandeStages = DemandeStage::whereNotNull('stage_id')
  
    ->with(['user', 'stage'])
    ->orderBy('date_soumission', 'desc')
    ->paginate(10);

        return view('demande_stages.index', compact('demandeStages'));
    }

    public function create(Stage $stage)
    {
        if (Auth::user()->hasAppliedTo($stage->id)) {
            return redirect()->route('stages.show', $stage)
                ->with('error', 'Vous avez déjà postulé à ce stage.');
        }

        return view('postuler', compact('stage'));
    }
public function store(Request $request, Stage $stage)
{
    // Vérifier si l'utilisateur a déjà postulé à ce stage
    if (Auth::user()->hasAppliedTo($stage->id)) {
        return back()->with('error', 'Vous avez déjà postulé à ce stage.');
    }

    // Stockage des fichiers (s'ils sont présents)
    $cvPath = $request->hasFile('cv') 
        ? str_replace('public/', 'storage/', $request->file('cv')->store('public/documents')) 
        : null;

    $lettrePath = $request->hasFile('lettre') 
        ? str_replace('public/', 'storage/', $request->file('lettre')->store('public/documents')) 
        : null;

    // Création de la demande
    DemandeStage::create([
  'prenom' => $request->input('first_name', ''),
            'nom' => $request->input('last_name', ''),
            'email' => $request->input('email', ''),
            'ville' => $request->input('city', ''),
            'telephone' => $request->input('phone', ''),
         'cin' => $request->input('cin', ''), // Ajout du champ CIN
         'date_debut' => $request->input('date_debut', ''), // Ajout date début
'date_fin' => $request->input('date_fin', ''), // Ajout date fin
            'domaine' => $request->input('domaine'),
            'CV' => $cvPath ? str_replace('public/', 'storage/', $cvPath) : null,
            'lettre_de_motivation' => $lettrePath ? str_replace('public/', 'storage/', $lettrePath) : null,
            'message_complementaire' => $request->input('message', ''),
            'user_id' => Auth::id(),
            'stage_id' => $stage->id, // Pas de lien avec un stage spécifique
               'service_id' => null, // Pas de lien avec un stage spécifique
            'statut' => 'en attente',
                    'first_name' => $request->first_name,
        'last_name' => $request->last_name,
        'city' => $request->city,
        'message' => $request->message ?? null,
    ]);

    return back()->with('success', 'Votre candidature a été envoyée avec succès !');
}

public function suivi(Request $request)
{
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $demandes = DemandeStage::where('user_id', auth()->id())
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    return view('demandes.suivi', compact('demandes'));
}

    public function accept($id)
    {
        $demande = DemandeStage::findOrFail($id);
        $demande->statut = 'acceptée';
        $demande->save();

        return redirect()->back()->with('success', 'Demande acceptée avec succès');
    }

    public function show($id)
    {
        $demande = DemandeStage::with('stage')->findOrFail($id);
        return view('demande-stages.show', compact('demande'));
    }

    public function reject($id)
    {
        $demande = DemandeStage::findOrFail($id);
        $demande->statut = 'rejeté';
        $demande->save();

        return redirect()->back()->with('success', 'Demande rejetée avec succès');
    }

    private function storeFile($file)
    {
        if (!$file) return null;
        
        $path = $file->store('public/documents');
        return str_replace('public/', 'storage/', $path);
    }

    public function pending()
    {
        $demandeStages = DemandeStage::where('statut', 'en attente')
            ->with(['user', 'stage'])
            ->orderBy('date_soumission', 'desc')
            ->paginate(10);
            
        return view('demande_stages.pending', compact('demandeStages'));
    }

public function demandesSansStage()
{
    $demandeStages = DemandeStage::whereNull('stage_id')
        ->with(['user']) // Charge la relation user si nécessaire
        ->orderBy('date_soumission', 'desc')
        ->paginate(10);

    return view('demande_stages.sans_stage', compact('demandeStages'));
}

public function sendAcceptanceEmail($id)
{
    $demande = DemandeStage::findOrFail($id);

    // Envoi de l'email sans condition
    Mail::to($demande->email)->send(new AcceptanceEmail($demande));

    return back()->with('success', 'Email d\'acceptation envoyé avec succès!');
}


    
}