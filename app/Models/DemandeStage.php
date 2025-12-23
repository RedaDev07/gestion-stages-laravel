<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandeStage extends Model
{
    use HasFactory;

protected $fillable = [
        'cin',
        'lettre_de_motivation',
        'CV',
        'statut',
        'date_soumission',
        'date_debut',
        'date_fin',
        'email',
        'telephone',
        'domaine',
        'first_name',
        'last_name',
        'city',
        'message',
        'user_id',
        'stage_id',
        'service_id'
];

public function user()
{
    return $this->belongsTo(User::class);
}

public function stage()
{
    return $this->belongsTo(Stage::class);
}
public function service()
{
    return $this->belongsTo(Service::class);
}
}