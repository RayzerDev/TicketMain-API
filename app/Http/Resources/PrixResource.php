<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PrixResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'categorie' => $this->categorie,
            'nombre' => $this->nombre,
            'valeur' => $this->valeur,
            'evenement_id' => $this->evenement_id,
        ];
    }
}
