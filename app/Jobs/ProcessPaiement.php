<?php

namespace App\Jobs;

use App\Mail\RegisterMail;
use App\Mail\PaiementMail;
use App\Models\Client;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class ProcessPaiement implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private Reservation $reservation;
    private $email;

    /**
     * Create a new job instance.
     */
    public function __construct($reservation)
    {
        $this->reservation = $reservation;
        $this->email = User::findOrFail($reservation->client->user_id)->email;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->email)->send(new PaiementMail(
            ["title" => "Confirmation de votre paiement pour la réservation #" . $this->reservation->id,
                "sender" => "noreply@laravel.com",
                "body" => "Nous vous confirmons votre paiement pour la réservation #" . $this->reservation->id . "Voici les informations de l'événement :"
            ],
            $this->reservation));
    }
}
