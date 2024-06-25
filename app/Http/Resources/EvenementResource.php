<?php

namespace App\Http\Resources;

use App\Models\Evenement;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EvenementResource extends JsonResource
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
            'titre' => $this->titre,
            'type' => $this->type,
            'description' => $this->description,
            'date_event' => $this->date_event,
            'lieu' => new LieuResource($this->lieu),
            'artistes' => ArtisteResource::collection($this->artistes),
        ];
    }
}
