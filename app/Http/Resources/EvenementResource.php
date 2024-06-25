<?php

namespace App\Http\Resources;

use App\Models\Evenement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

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

    public static function index($request)
    {
        $type = $request->type;
        $lieu = $request->lieu;

        $role = Auth::user()->role;

        if ((Auth::user() !== null) || ($role === User::ROLE_ACTIF || $role === User::ROLE_NON_ACTIF)) {
            $evenements = Evenement::where('date_event', '>=', now())
                ->orderBy('date_event', 'desc');
        }

        if ($role === User::ROLE_ADMIN || $role === User::ROLE_GESTIONNAIRE) {
            $evenements = Evenement::orderBy('date_event', 'desc');
        }

        if ($type) {
            $evenements::where('type', $type);
        }

        if ($lieu) {
            $evenements::where('lieu_id', $lieu);
        }

        if ($type && $lieu) {
            $evenements::where('type', $type)
                    ->where('lieu_id', $lieu);
        }

        return EvenementResource::collection($evenements->get());
    }
}
