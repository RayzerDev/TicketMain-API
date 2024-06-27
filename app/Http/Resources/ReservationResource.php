<?php

namespace App\Http\Resources;

use App\Http\Requests\ReservationRequest;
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
use Illuminate\Support\Facades\DB;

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
        $client = Client::find($id);
        $reservations = $client->reservations;

        return $reservations->map(function ($reservation) {
            $billets = $reservation->billets->map(function ($billet) {
                return [
                    'categorie' => $billet->categorie,
                    'quantite' => $billet->billets->quantite,
                    'prix_unitaire' => $billet->valeur,
                ];
            });

            return response()->json([
                'id' => $reservation->id,
                'date_res' => $reservation->date_res,
                'statut' => $reservation->statut,
                'montant' => $reservation->montant,
                'billets' => $billets,
            ]);
        });
    }

    public static function indexEventReservation(Request $request,int $id) {
        $event = Evenement::find($id);
        $reservations = $event->reservations()->get();

        if (isset($request->startDate) && isset($request->endDate)) {
            $reservations = $reservations->whereBetween('date_res', [$request->startDate, $request->endDate]);
        }
        if (isset($request->clientId)) {
            $reservations = $reservations->where('client_id', $request->client);
        }
        if (count($reservations) > 0) {
            return $reservations->map(function ($reservation) {
                $billets = $reservation->billets->map(function ($billet) {
                    return [
                        'categorie' => $billet->categorie,
                        'quantite' => $billet->billets->quantite,
                        'prix_unitaire' => $billet->valeur,
                    ];
                });

                return response()->json([
                    'id' => $reservation->id,
                    'date_res' => $reservation->date_res,
                    'statut' => $reservation->statut,
                    'montant' => $reservation->montant,
                    'billets' => $billets,
                ]);
            });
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

    public static function changeStatus(ReservationRequest $request, int $id)
    {
        $user = Auth::user();
        if ($user->role != User::ROLE_ACTIF) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized',
            ]);
        }

        $reservation = Reservation::find($id);
        if ($reservation->statut == Reservation::EN_ATTENTE) {
            $reservation->update([
                'statut' => 'Paye',
            ]);

            // TODO : sendPaymentConfirmationEmail($reservation);

            return response()->json([
                'status' => true,
                'message' => 'Payment confirmed and email sent',
                'reservation' => new ReservationResource($reservation),
            ]);
        } elseif ($reservation->statut == 'Paye') {
            $reservation->update([
                'statut' => 'Billet_Edité',
            ]);

            // TODO :: sendTicketsEmail($reservation);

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
        $paidBillets = Reservation::where('evenement_id', $id)->where('statut', 'Paye')->sum('nb_billets');
        $editedBillets = Reservation::where('evenement_id', $id)->where('statut', 'Billet_Edité')->sum('nb_billets');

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
}
