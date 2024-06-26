<?php

namespace App\Http\Resources;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

class ReservationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'date_res' => $this->date_res,
            'nb_billets' => $this->nb_billets,
            'montant' => $this->montant,
            'statut' => $this->statut,
            'evenement_id' => $this->evenement_id,
            'client_id' => $this->client_id,
        ];
    }
}
