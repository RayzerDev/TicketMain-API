<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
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
