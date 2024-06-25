<?php

namespace App\Jobs;

use App\Mail\RegisterMail;
use App\Models\Client;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class ProcessRegister implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private Client $client;

    private User $user;

    private $email;

    /**
     * Create a new job instance.
     */
    public function __construct($client)
    {
        $this->client = $client;
        $this->email = User::findOrFail($this->client->user_id)->email;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->email)->send(new RegisterMail(
            [ "title" => "Bienvenue " . $this->client->prenom . " " . $this->client->nom,
                "sender" => "noreply@laravel.com",
                "body" => "Nous vous confirmons votre inscription. Voici les informations enregistrées :"
            ],
            $this->client,
            $this->email
        ));
    }
}
