<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;
       protected $fillable = [
         'nom_service',
        'responsable' // Si vous utilisez un string comme responsable
        // 'responsable_id', // Si vous utilisez une relation avec User
    ];
       public function demandeStages()
    {
        return $this->hasMany(DemandeStage::class);
    }

}
