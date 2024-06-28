<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EvenementRequest;
use App\Http\Resources\EvenementResource;
use Illuminate\Http\Request;

/**
 * @group Evenements
 *
 * Gestion des événements
 *
 * APIs pour la gestion des événements.
 */
class EvenementController extends Controller
{
    /**
     * Liste des événements
     *
     * Renvoie une liste de tous les événements.
     *
     * @authenticated
     */
    public function index() {
        return EvenementResource::index();
    }

    /**
     * Affiche un événement
     *
     * Renvoie les détails d'un événement spécifique.
     *
     * @authenticated
     * @urlParam id required L'ID de l'événement. Example: 1
     */
    public function details(int $id) {
        return EvenementResource::detailsEvent($id);
    }

    /**
     * Crée un événement
     *
     * Crée un nouvel événement avec les informations fournies.
     *
     * @authenticated
     * @bodyParam titre string required Le titre de l'événement. Example: Concert de rock
     * @bodyParam type string required Le type de l'événement. Example: Concert
     * @bodyParam description string required La description de l'événement. Example: Un super concert de rock !
     * @bodyParam date_event string required La date de l'événement. Example: 2023-12-31 20:00:00
     * @bodyParam lieu_id int required L'ID du lieu de l'événement. Example: 1
     */
    public function store(Request $request) {
        return EvenementResource::createEvent($request);
    }

    /**
     * Met à jour un événement
     *
     * Met à jour les informations d'un événement spécifique.
     *
     * @authenticated
     * @urlParam id required L'ID de l'événement. Example: 1
     * @bodyParam titre string Le titre de l'événement. Example: Concert de rock
     * @bodyParam type string Le type de l'événement. Example: Concert
     * @bodyParam description string La description de l'événement. Example: Un super concert de rock !
     * @bodyParam date_event string La date de l'événement. Example: 2023-12-31 20:00:00
     * @bodyParam lieu_id int L'ID du lieu de l'événement. Example: 1
     */
    public function update(Request $request, int $id) {
        return EvenementResource::updateEvent($request, $id);
    }

    /**
     * Met à jour les artistes d'un événement
     *
     * Met à jour les artistes associés à un événement spécifique.
     *
     * @authenticated
     * @urlParam id required L'ID de l'événement. Example: 1
     * @bodyParam artistes array required Les artistes à associer à l'événement. Example: [[1, "principal"], [2, "invité"]]
     */
    public function updateArtistes(EvenementRequest $request, int $id) {
        return EvenementResource::updateArtistesEvent($request, $id);
    }

    /**
     * Liste des prix d'un événement
     *
     * Renvoie une liste de tous les prix associés à un événement spécifique.
     *
     * @authenticated
     * @urlParam id required L'ID de l'événement. Example: 1
     */
    public function indexPrix(int $id) {
        return EvenementResource::indexPrix($id);
    }

    /**
     * Liste des lieux
     *
     * Renvoie une liste de tous les lieux.
     *
     * @authenticated
     */
    public function indexLieux() {
        return EvenementResource::indexLieux();
    }

    /**
     * Met à jour un prix
     *
     * Met à jour les informations d'un prix spécifique.
     *
     * @authenticated
     * @urlParam id required L'ID du prix. Example: 1
     * @bodyParam categorie string required La catégorie du prix. Example: Normal
     * @bodyParam nombre int required Le nombre de billets disponibles pour ce prix. Example: 100
     * @bodyParam valeur float required La valeur du prix. Example: 20.5
     */
    public function updatePrix(Request $request, int $id) {
        return EvenementResource::updatePrix($request, $id);
    }

    /**
     * Supprime un événement
     *
     * Supprime un événement spécifique.
     *
     * @authenticated
     * @urlParam id required L'ID de l'événement. Example: 1
     */
    public function destroy(int $id) {
        return EvenementResource::deleteEvent($id);
    }

    /**
     * Liste des types d'événements
     *
     * Renvoie une liste de tous les types d'événements.
     *
     * @authenticated
     */
    public function indexTypes() {
        return EvenementResource::indexTypes();
    }

    /**
     * Liste des artistes
     *
     * Renvoie une liste de tous les artistes.
     *
     * @authenticated
     */
    public function indexArtistes() {
        return EvenementResource::indexArtistes();
    }
}
