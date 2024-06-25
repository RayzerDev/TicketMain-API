<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{
    private $showReservations;

    public function __construct($resource, $showReservations = false)
    {
        parent::__construct($resource);
        $this->showReservations = $showReservations;
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'email' => $this->user->email,
            'name' => $this->user->name,
            'role' => $this->user->role,
            'adresse' => $this->adresse,
            'code_postal' => $this->code_postal,
            'ville' => $this->ville,
            'reservations' => $this->when($this->showReservations, ReservationResource::collection($this->whenLoaded('reservations'))),
        ];
    }
}
