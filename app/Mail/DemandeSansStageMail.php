<?php

namespace App\Mail;

use App\Models\DemandeStage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DemandeSansStageMail extends Mailable
{
    use Queueable, SerializesModels;

    public $demande;

    public function __construct(DemandeStage $demande)
    {
        $this->demande = $demande;
    }

    public function build()
    {
        return $this->subject('Notification - Demande sans stage attribué')
                    ->markdown('emails.sans_stage');
    }
}
