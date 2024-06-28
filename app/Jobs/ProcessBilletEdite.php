<?php

namespace App\Jobs;

use App\Mail\BilletMail;
use App\Mail\RegisterMail;
use App\Mail\PaiementMail;
use App\Models\Client;
use App\Models\Reservation;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class ProcessBilletEdite implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private Reservation $reservation;
    private $email;
    public $filename;

    /**
     * Create a new job instance.
     */
    public function __construct($reservation)
    {
        $this->reservation = $reservation;
        $this->email = User::findOrFail($reservation->client->user_id)->email;
        $pdf = PDF::loadView('billets.liste', ['reservation' => $reservation]);
        $this->filename = "reservations/reservation-" . $reservation->id . ".pdf";
        $pdf->save($this->filename, 'public');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->email)->send(new BilletMail(
            ["title" => "Edition de vos billets pour la réservation #" . $this->reservation->id,
                "sender" => "noreply@laravel.com",
                "body" => "Nous vous transmettons vos billets pour la réservation #" . $this->reservation->id . " en pièce jointe. Voici les informations de l'événement :"
            ],
            $this->reservation, $this->filename));
    }
}
