<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReservationRequest;
use App\Http\Resources\ReservationResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Réservations
 *
 * Gestion des réservations
 *
 * APIs pour la gestion des réservations.
 */
class ReservationController extends Controller
{
    /**
     * Liste des réservations d'un client
     *
     * Renvoie une liste de toutes les réservations d'un client spécifique.
     *
     * @authenticated
     * @urlParam id required L'ID du client. Example: 1
     */
    public function indexClient(int $id)
    {
        return ReservationResource::indexClientReservation($id);
    }

    /**
     * Liste des réservations pour un événement
     *
     * Renvoie une liste de toutes les réservations pour un événement spécifique.
     *
     * @authenticated
     * @urlParam id required L'ID de l'événement. Example: 1
     */
    public function indexEvent(Request $request, int $id)
    {
        return ReservationResource::indexEventReservation($request, $id);
    }

    /**
     * Crée une réservation
     *
     * Crée une nouvelle réservation avec les informations fournies.
     *
     * @authenticated
     * @bodyParam evenement_id int required L'ID de l'événement. Example: 1
     * @bodyParam client_id int required L'ID du client. Example: 1
     * @bodyParam nb_billets int required Le nombre de billets. Example: 2
     * @bodyParam montant float required Le montant total de la réservation. Example: 50.0
     */
    public function store(ReservationRequest $request): JsonResponse
    {
        return ReservationResource::store($request);
    }

    /**
     * Met à jour une réservation
     *
     * Met à jour les informations d'une réservation spécifique.
     *
     * @authenticated
     * @urlParam id required L'ID de la réservation. Example: 1
     * @bodyParam evenement_id int L'ID de l'événement. Example: 1
     * @bodyParam client_id int L'ID du client. Example: 1
     * @bodyParam nb_billets int Le nombre de billets. Example: 2
     * @bodyParam montant float Le montant total de la réservation. Example: 50.0
     */
    public function update(ReservationRequest $request, int $id)
    {
        ReservationResource::update($request, $id);
    }

    /**
     * Change le statut d'une réservation
     *
     * Change le statut d'une réservation spécifique.
     *
     * @authenticated
     * @urlParam id required L'ID de la réservation. Example: 1
     */
    public function changeStatus(int $id)
    {
        ReservationResource::changeStatus($id);
    }

    /**
     * Statistiques d'une réservation
     *
     * Renvoie les statistiques pour une réservation spécifique.
     *
     * @authenticated
     * @urlParam id_event required L'ID de l'événement. Example: 1
     */
    public function stats(Request $request, int $id_event)
    {
        return ReservationResource::stats($id_event);
    }

    /**
     * Génère un code QR pour une réservation
     *
     * Génère un code QR pour une réservation spécifique.
     *
     * @authenticated
     * @urlParam id_reservation required L'ID de la réservation. Example: 1
     */
    public function generateQrCode(int $id_reservation)
    {
        return ReservationResource::generateQrCode($id_reservation);
    }

    /**
     * Vérifie un code QR pour une réservation
     *
     * Vérifie un code QR pour une réservation spécifique.
     *
     * @authenticated
     * @urlParam qr_code required Le code QR de la réservation. Example: 1
     */
    public function verifyQrCode(Request $request)
    {
        return ReservationResource::verifyQrCode($request);
    }
}
