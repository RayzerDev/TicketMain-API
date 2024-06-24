<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ParticipantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'evenement_id' => $this->evenement_id,
            'artiste_id' => $this->artiste_id,
            'ordre' => $this->ordre,
        ];
    }
}
