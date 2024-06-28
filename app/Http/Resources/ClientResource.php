<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{

    /**
     * @group Ressources
     *
     * Ressource Client
     *
     * Représente un client dans l'API.
     *
     * @transformerField id integer L'ID du client.
     * @transformerField nom string Le nom du client.
     * @transformerField prenom string Le prénom du client.
     * @transformerField adresse string L'adresse du client.
     * @transformerField code_postal string Le code postal du client.
     * @transformerField ville string La ville du client.
     * @transformerField reservations array Les réservations du client.
     * @transformerField user_id integer L'ID de l'utilisateur associé au client.
     * @transformerField email string L'email de l'utilisateur associé au client.
     * @transformerField name string Le nom de l'utilisateur associé au client.
     * @transformerField role string Le rôle de l'utilisateur associé au client.
     */
    public function toArray(Request $request): array
    {
        return [
            "client" => [
                'id' => $this->id,
                'nom' => $this->nom,
                'prenom' => $this->prenom,
                'adresse' => $this->adresse,
                'code_postal' => $this->code_postal,
                'ville' => $this->ville,
                'reservations' => ReservationResource::collection($this->whenLoaded('reservations')),
            ],
            "user" => [
                'user_id' => $this->user_id,
                'email' => $this->user->email,
                'name' => $this->user->name,
                'role' => $this->user->role,
            ]];
    }
}
