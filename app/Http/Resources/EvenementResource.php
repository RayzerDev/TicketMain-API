<?php

namespace App\Http\Resources;

use App\Models\Artiste;
use App\Models\Billet;
use App\Models\Evenement;
use App\Models\Lieu;
use App\Models\Participant;
use App\Models\Prix;
use App\Models\Reservation;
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
            'prix' => PrixResource::collection($this->prix),
            'places_restantes' => $this->places_restantes
        ];
    }

    public static function index()
    {
        $type = $_GET['type'] ?? null;
        $lieu = $_GET['lieu'] ?? null;

        $role = Auth::user()->role ?? null;

        if (($role == null) || ($role === User::ROLE_ACTIF || $role === User::ROLE_NON_ACTIF)) {
            $evenements = Evenement::where('date_event', '>=', now())
                ->orderBy('date_event', 'desc');
        }

        if ($role === User::ROLE_ADMIN || $role === User::ROLE_GESTIONNAIRE) {
            $evenements = Evenement::orderBy('date_event', 'desc');
        }

        $evenements = Evenement::where('date_event', '>=', now());
        if ($type) {
            $evenements->where('type', $type);
        }

        if ($lieu) {
            $evenements->where('lieu_id', $lieu);
        }

        if ($type && $lieu) {
            $evenements->where('type', $type)
                    ->where('lieu_id', $lieu);
        }

        return EvenementResource::collection($evenements->get());
    }

    public static function detailsEvent(int $id)
    {
//        $role = Auth::user()->role ?? null;
//
//        if ($role === User::ROLE_ACTIF || $role === User::ROLE_GESTIONNAIRE || $role === User::ROLE_ADMIN) {
        $listePrix = array();

        $evenement = Evenement::where('id', $id)->first();
        $prixes = $evenement->prix;

        foreach ($prixes as $prix) {
            $total = Billet::where('prix_id', $prix->id)->sum('quantite');
            $places_restantes = $prix->nombre - $total;
            if ($places_restantes > 0) {
                $listePrix[$prix->id] = [
                    'categorie' => $prix->categorie,
                    'nombre' => $prix->nombre,
                    'valeur' => $prix->valeur,
                    'evenement_id' => $prix->evenement_id,
                    'places_restantes' => $places_restantes
                ];
            }
        }

        $evenement->places_restantes = $listePrix;
        return new EvenementResource($evenement);
//        }
//        $returnData = array(
//            'status' => 'error',
//            'message' => "Vous n'avez pas les droits"
//        );
//        return response()->json($returnData, 500);
    }

    public static function createEvent(Request $request)
    {

        $role = Auth::user()->role ?? null;

        if ($role === User::ROLE_ADMIN || $role === User::ROLE_GESTIONNAIRE) {

            $evenement = new Evenement();
            $evenement->titre = $request->titre;
            $evenement->type = $request->type;
            $evenement->description = $request->description;
            $evenement->date_event = $request->date_event;
            $evenement->lieu_id = $request->lieu_id;
            $evenement->save();

            if (is_array($request->artistes[0])) {
                foreach($request->artistes as $artiste_id) {
                    Participant::createParticipant($evenement->id, $artiste_id[0], $artiste_id[1]);
                }
            } else {
                Participant::createParticipant($evenement->id, $request->artistes[0], $request->artistes[1]);
            }

            if (isset($request->prix)) {
                if (is_array($request->prix[0])) {
                    foreach($request->prix as $dataPrix) {
                        Prix::createPrix($evenement->id, $dataPrix[0], $dataPrix[1], $dataPrix[2]);
                    }
                } else {
                    Prix::createPrix($evenement->id, $request->prix[0], $request->prix[1], $request->prix[2]);
                }
            }

            return $evenement;
        }
        else {
            $returnData = array(
                'status' => 'error',
                'message' => "Vous n'avez pas les droits"
            );
            return response()->json($returnData, 500);
        }
    }

    public static function updateEvent(Request $request, int $id)
    {
        $role = Auth::user()->role ?? null;

        if ($role === User::ROLE_ADMIN || $role === User::ROLE_GESTIONNAIRE) {
            $evenement = Evenement::findOrFail($id);
            $evenement->update($request->all());
            return new EvenementResource(Evenement::find($id));
        }
        else {
            $returnData = array(
                'status' => 'error',
                'message' => "Vous n'avez pas les droits"
            );
            return response()->json($returnData, 500);
        }
    }


    public static function updateArtistesEvent(Request $request, int $id)
    {
        $role = Auth::user()->role ?? null;

        if ($role === User::ROLE_ADMIN || $role === User::ROLE_GESTIONNAIRE) {
            Participant::deleteParticipant($id);
            if (!empty($request->artistes)) {
                if (is_array($request->artistes[0])) {
                    foreach($request->artistes as $artiste_id) {
                        Participant::createParticipant($id, $artiste_id[0], $artiste_id[1]);
                    }
                } else {
                    Participant::createParticipant($id, $request->artistes[0], $request->artistes[1]);
                }
            }
            return Evenement::findOrFail($id);
        }
        else {
            $returnData = array(
                'status' => 'error',
                'message' => "Vous n'avez pas les droits"
            );
            return response()->json($returnData, 500);
        }
    }

    public static function indexPrix(int $id)
    {
//        $role = Auth::user()->role ?? null;
//
//        if ($role === User::ROLE_ACTIF || $role === User::ROLE_GESTIONNAIRE || $role === User::ROLE_ADMIN) {
            $listePrix = array();

            $evenement = Evenement::where('id', $id)->first();
            $prixes = $evenement->prix;

            foreach ($prixes as $prix) {
                $total = Billet::where('prix_id', $prix->id)->sum('quantite');
                $places_restantes = $prix->nombre - $total;
                if ($places_restantes > 0) {
                    $listePrix[$prix->id] = [
                        'categorie' => $prix->categorie,
                        'nombre' => $prix->nombre,
                        'valeur' => $prix->valeur,
                        'evenement_id' => $prix->evenement_id,
                        'places_restantes' => $places_restantes
                    ];
                }
            }
            return $listePrix;
//        }
//        else {
//            $returnData = array(
//                'status' => 'error',
//                'message' => "Vous n'avez pas les droits"
//            );
//            return response()->json($returnData, 500);
//        }
    }

    public static function indexLieux()
    {
        $role = Auth::user()->role ?? null;

        if ($role === User::ROLE_ACTIF || $role === User::ROLE_GESTIONNAIRE || $role === User::ROLE_ADMIN) {
            return LieuResource::collection(Lieu::all()->sortBy('nom'));
        }
        else {
            $returnData = array(
                'status' => 'error',
                'message' => "Vous n'avez pas les droits"
            );
            return response()->json($returnData, 500);
        }
    }

    public static function updatePrix(Request $request, int $id)
    {
        $role = Auth::user()->role ?? null;

        if ($role === User::ROLE_GESTIONNAIRE || $role === User::ROLE_ADMIN) {
            $prix = Prix::findOrFail($id);
            $prix->categorie = $request->categorie;
            $prix->nombre = $request->nombre;
            $prix->valeur = $request->valeur;
            $prix->save();
        }
        else {
            $returnData = array(
                'status' => 'error',
                'message' => "Vous n'avez pas les droits"
            );
            return response()->json($returnData, 500);
        }
        return $prix;
    }

    public static function deleteEvent(int $id) {
        $role = Auth::user()->role ?? null;

        if ($role === User::ROLE_ADMIN) {
            $evenement = Evenement::findOrFail($id);

            if (Reservation::where('evenement_id', $id)->exists() || Billet::where('evenement_id', $id)->exists()) {
                $returnData = array(
                    'status' => 'error',
                    'message' => "Vous ne pouvez pas supprimer cet événement car il y a une ou plusieurs réservations associées."
                );
                return response()->json($returnData, 500);
            }
            $evenement->artistes()->detach();
            $evenement->delete();
            $returnData = array(
                'status' => 'success',
                'message' => "Evénement supprimé"
            );
            return response()->json($returnData, 200);
        }
        else {
            $returnData = array(
                'status' => 'error',
                'message' => "Vous n'avez pas les droits"
            );
            return response()->json($returnData, 500);
        }
    }

    public static function indexArtistes() {
        return ArtisteResource::collection(Artiste::all()->sortBy('nom'));
    }

}
