<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\DemandeStage;

class AcceptanceEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $demande;

    public function __construct(DemandeStage $demande)
    {
        $this->demande = $demande;
    }

    public function build()
    {
        return $this->subject('Acceptation de votre demande de stage')
                    ->view('emails.acceptance')
                    ->with([
                        'name' => $this->demande->first_name.' '.$this->demande->last_name,
                    ]);
    }
}