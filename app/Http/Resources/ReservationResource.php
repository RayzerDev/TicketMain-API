<?php

namespace App\Http\Resources;

use App\Http\Requests\ReservationRequest;
use App\Jobs\ProcessBilletEdite;
use App\Jobs\ProcessPaiement;
use App\Models\Client;
use App\Models\Evenement;
use App\Models\Prix;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Str;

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

    public static function indexClientReservation(int $id)
    {
        if (Auth::user()->role == User::ROLE_ACTIF && Auth::user()->client->id == $id) {
            $client = Auth::user()->client->id;
        } elseif (Auth::user()->role == User::ROLE_GESTIONNAIRE || Auth::user()->role == User::ROLE_ADMIN) {
            $client = Client::find($id);
        } else {
            return response()->json([
                'message' => "Vous n'êtes pas autorisé à accéder à cette ressource",
            ]);
        }

        $reservations = $client->reservations()->where('est_utilise', '!=', 1)->get();

        $reservations->load('evenement');

        return ReservationResource::collection($reservations);
    }

    public static function indexEventReservation(Request $request, int $id)
    {
        $event = Evenement::find($id);
        $reservations = $event->reservations()->get();

        if (isset($request->startDate) && isset($request->endDate)) {
            $reservations = $reservations->whereBetween('date_res', [$request->startDate, $request->endDate]);
        }
        if (isset($request->clientId)) {
            $reservations = $reservations->where('client_id', $request->client);
        }
        if (count($reservations) > 0) {
            return $reservations;
        } else {
            return response()->json([
                'message' => 'No reservations found for this event',
            ]);
        }
    }


    public static function store(ReservationRequest $request): JsonResponse
    {
        $request->validate(['evenement_id' => 'required|exists:evenement,id']);

        $user = Auth::user();
        $clientId = null;

        if ($user->role == User::ROLE_ACTIF) {
            $clientId = $user->client->id;
        } else {
            $clientId = $request->client_id;
        }

        if (!$clientId) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid client ID',
            ]);
        }

        $reservation = Reservation::create([
            'client_id' => $clientId,
            'evenement_id' => $request->evenement_id,
            'date_res' => now(),
            'nb_billets' => $request->nb_billets,
            'montant' => $request->montant,
            'statut' => 'EN_ATTENTE',
        ]);

        foreach ($request->billets as $billet) {
            $prix = Prix::where('evenement_id', $request->evenement_id)->where('categorie', $billet["categorie"])->first();
            if (!$reservation->billets()->where('prix_id', $prix->id)->exists()) {
                $reservation->billets()->attach($prix->id, ['quantite' => $billet["quantite"]]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Billet déjà ajouté',
                ]);
            }
        }

        $reservation->update([
            'nb_billets' => $request->nb_billets,
            'montant' => $request->montant,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Réservation effectuée avec succès',
            'data' => new ReservationResource($reservation),
        ]);

    }


    public static function update(ReservationRequest $request, int $id)
    {
        $reservation = Reservation::find($id);
        if ($reservation->statut != Reservation::EN_ATTENTE) {
            return response()->json([
                'status' => false,
                'message' => 'Réservation non modifiable',
                'reservation' => new ReservationResource($reservation),
            ]);
        }

        $reservation->update([
            'date_res' => now(),
            'evenement_id' => $request->evenement_id,
            'client_id' => $request->client_id,
        ]);

        $nb_billets = 0;
        $montant = 0;

        foreach ($request->billets as $billet) {
            $prix = Prix::where('evenement_id', $request->evenement_id)->where('categorie', $billet["categorie"])->first();

            $nb_billets += $billet["quantite"];
            $montant += $billet["quantite"] * $prix->valeur;
        }

        $reservation->update([
            'nb_billets' => $nb_billets,
            'montant' => $montant,
        ]);


        return response()->json([
            'status' => true,
            'message' => 'Reservation modifiée avec succès',
            'reservation' => new ReservationResource($reservation),
        ]);
    }

    public static function changeStatus(int $id)
    {
        $reservation = Reservation::find($id);
        if ($reservation->statut == Reservation::EN_ATTENTE) {
            $reservation->update([
                'statut' => 'PAYE',
            ]);

            ProcessPaiement::dispatch($reservation);

            return response()->json([
                'status' => true,
                'message' => 'Payment confirmed and email sent',
                'reservation' => new ReservationResource($reservation),
            ]);
        } elseif ($reservation->statut == 'PAYE') {
            $reservation->update([
                'statut' => 'BILLET_EDITE',
            ]);

            ProcessBilletEdite::dispatch($reservation);

            return response()->json([
                'status' => true,
                'message' => 'Tickets sent and email sent',
                'reservation' => new ReservationResource($reservation),
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Invalid reservation status',
                'reservation' => new ReservationResource($reservation),
            ]);
        }
    }

    public static function stats(int $id)
    {
        $totalReservations = Reservation::where('evenement_id', $id)->count();
        $reservationByCategory = Reservation::select('categorie', DB::raw('count(*) as total'))
            ->where('evenement_id', $id)
            ->groupBy('categorie')
            ->get()->toArray();

        $totalBillets = Reservation::where('evenement_id', $id)->sum('nb_billets');
        $paidBillets = Reservation::where('evenement_id', $id)->where('statut', 'PAYE')->sum('nb_billets');
        $editedBillets = Reservation::where('evenement_id', $id)->where('statut', 'BILLET_EDITE')->sum('nb_billets');

        $paidBilletsPercent = $totalBillets > 0 ? ($paidBillets / $totalBillets) * 100 : 0;
        $editedBilletsPercent = $totalBillets > 0 ? ($editedBillets / $totalBillets) * 100 : 0;
        $clientsCount = Reservation::where('evenement_id', $id)->distinct('client_id')->count();


        return response()->json([
            'status' => true,
            'message' => 'Stats retrieved successfully',
            'stats' => [
                'total_reservations' => $totalReservations,
                'reservation_by_category' => $reservationByCategory,
                'total_billets' => $totalBillets,
                'paid_billets_percent' => $paidBilletsPercent,
                'edited_billets_percent' => $editedBilletsPercent,
                'clients_count' => $clientsCount
            ]
        ]);
    }

    public static function deleteOldReservations(): void
    {
        // Suppression des réservations dans l'état 'En-attente' depuis plus de 12 heures
        Reservation::where('statut', 'EN_ATTENTE')
            ->where('created_at', '<', Carbon::now()->subHours(12))
            ->delete();
    }

    public static function generateQrCode(int $id_reservation): JsonResponse
    {
        $reservation = Reservation::find($id_reservation);

        if (!in_array(Auth::user()->role, [User::ROLE_ADMIN, User::ROLE_GESTIONNAIRE])) {
            if ($reservation->client->id != Auth::user()->client->id) {
                return response()->json(['status' => false, 'message' => 'Vous n\'êtes pas autorisé à accéder à cette ressource'], 403);
            }
        }

        if (!$reservation) {
            return response()->json(['status' => false, 'message' => 'Reservation pas trouvée'], 404);
        }
        if ($reservation->statut != 'BILLET_EDITE') {
            return response()->json(['status' => false, 'message' => 'Billet de la réservation non édité.'], 404);
        }

        $token = Str::random(32);
        $timestamp = now()->addMinutes(10)->timestamp;

        $reservation->qr_token = $token;

        $reservation->save();

        $data = json_encode(['token' => $token, 'timestamp' => $timestamp]);
        $encryptedData = Crypt::encrypt($data);

        return response()->json([
            'status' => true,
            'message' => 'QR Code généré avec succès',
            'qr_code' => $encryptedData,
        ]);
    }

    public static function verifyQrCode(Request $request): JsonResponse
    {
        $qr_code = $request->input('qr_code');
        try {
            $decryptedData = Crypt::decrypt($qr_code);
            $data = json_decode($decryptedData, true);

            if (!$data || !isset($data['token']) || !isset($data['timestamp'])) {
                throw new \Exception('QR Code invalide');
            }

            $currentTimestamp = now()->timestamp;
            if ($currentTimestamp > $data['timestamp']) {
                return response()->json([
                    'status' => false,
                    'message' => 'QR Code expiré',
                ]);
            }

            $reservation = Reservation::where('qr_token', $data['token'])->first();
            if ($reservation) {
                if ($reservation->est_utilise) {
                    return response()->json([
                        'status' => false,
                        'message' => 'QR Code déjà utilisé',
                    ]);
                }
                $reservation->est_utilise = true;
                $reservation->save();

                $reservationResource = new ReservationResource($reservation);
                $reservationData = $reservationResource->toArray(request());

                return response()->json([
                    'status' => true,
                    'message' => 'QR Code vérifié avec succès. \n Informations de la réservation : ' . json_encode($reservationData),
                    'reservation' => $reservationResource,
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Pas de réservation trouvée pour ce QR Code',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'QR Code invalide ou erreur de déchiffrement',
            ]);
        }
    }
}
