<?php

namespace App\Http\Controllers;

use App\Models\DemandeStage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\DemandeSansStageMail;




class DemandesSansStageController extends Controller
{
    /**
     * Display a listing of the internship applications without assigned internship.
     *
     * @return \Illuminate\Http\Response
     */
public function index()
{
    $demandeStages = DemandeStage::whereNull('stage_id')
  
    ->with(['user', 'stage'])
    ->orderBy('date_soumission', 'desc')
    ->paginate(10);


    return view('demande_stages.sans_stage', compact('demandeStages'));
}


    /**
     * Accept an internship application.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function accept($id)
    {
        $demande = DemandeStage::findOrFail($id);
        
        $demande->update(['statut' => 'acceptée']);

        return redirect()->route('demandes-sans-stage.index')
            ->with('success', 'La demande de stage a été acceptée avec succès.');
    }

    /**
     * Reject an internship application.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function reject($id)
    {
        $demande = DemandeStage::findOrFail($id);
        
        $demande->update(['statut' => 'rejeté']);

        return redirect()->route('demandes-sans-stage.index')
            ->with('success', 'La demande de stage a été rejetée avec succès.');
    }

    /**
     * Send acceptance email to the applicant.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
public function envoyerEmail($id)
{
    $demande = DemandeStage::findOrFail($id);

    Mail::to($demande->email)->send(new DemandeSansStageMail($demande));

    return back()->with('success', 'Email envoyé à ' . $demande->email);
}

    /**
     * Send custom email to the applicant.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

}