<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attestation extends Model
{
    use HasFactory;

    protected $fillable = [
        'demande_stage_id',
        'date_emission',
        'reference',
        'contenu',
        'signataire',
        'poste_signataire',
        'statut',
        'date_signature',
        'date_envoi',
        'chemin_fichier',
        'format'
    ];

    protected $casts = [
        'date_emission' => 'date',
        'date_signature' => 'date',
        'date_envoi' => 'date',
    ];

    public function demandeStage()
    {
        return $this->belongsTo(DemandeStage::class);
    }

    public function stagiaire()
    {
        return $this->hasOneThrough(
            User::class,
            DemandeStage::class,
            'id',
            'id',
            'demande_stage_id',
            'user_id'
        );
    }
}