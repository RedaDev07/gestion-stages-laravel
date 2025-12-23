<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    use HasFactory;

    protected $fillable = [
        'Poste',
        'Localisation',
        'Date_Annonce',
        'Compétences_Techniques',
        'Compétences_Comportementales',
        'Conditions',
        'Date_Début',
        'Date_Fin'
    ];

public function demandeStages()
{
    return $this->hasMany(DemandeStage::class);
}
}