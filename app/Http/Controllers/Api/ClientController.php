<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ClientUserRequest;
use App\Models\Client;
use App\Http\Controllers\Controller;
use App\Http\Resources\ClientResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @group Clients
 *
 * Gestion des clients
 *
 * APIs pour la gestion des clients.
 */
class ClientController extends Controller
{
    /**
     * Liste des clients
     *
     * Renvoie une liste de tous les clients.
     *
     * @authenticated
     * @response {
     *   "id": 1,
     *   "nom": "Doe",
     *   "prenom": "John",
     *   "adresse": "123 Rue Principale",
     *   "code_postal": "12345",
     *   "ville": "Paris",
     *   "reservations": []
     * }
     */
    public function index()
    {
        return ClientResource::collection(Client::all());
    }

    /**
     * Affiche un client
     *
     * Renvoie les informations d'un client spécifique.
     *
     * @authenticated
     * @urlParam id required L'ID du client. Example: 1
     * @response {
     *   "id": 1,
     *   "nom": "Doe",
     *   "prenom": "John",
     *   "adresse": "123 Rue Principale",
     *   "code_postal": "12345",
     *   "ville": "Paris",
     *   "reservations": []
     * }
     */
    public function show(int $id)
    {
        $client = Client::with(['reservations'])->findOrFail($id);
        return new ClientResource($client);
    }

    /**
     * Met à jour un client
     *
     * Met à jour les informations d'un client spécifique.
     *
     * @authenticated
     * @urlParam id required L'ID du client. Example: 1
     * @bodyParam nom string required Le nom du client. Example: Copin
     * @bodyParam prenom string required Le prénom du client. Example: Ethan
     * @bodyParam adresse string required L'adresse du client. Example: 123 Rue Principale
     * @bodyParam code_postal string required Le code postal du client. Example: 12345
     * @bodyParam ville string required La ville du client. Example: Paris
     * @bodyParam email string required L'email de l'utilisateur associé au client. Example: utilisateur@example.com
     * @bodyParam role string required Le rôle de l'utilisateur associé au client. Example: ACTIF
     * @bodyParam name string required Le nom de l'utilisateur associé au client. Example: ethan.copin
     * @bodyParam password string Le mot de passe de l'utilisateur associé au client. Example: motdepasse123
     * @response {
     *   "id": 1,
     *   "nom": "Copin",
     *   "prenom": "Ethan",
     *   "adresse": "123 Rue Principale",
     *   "code_postal": "12345",
     *   "ville": "Paris",
     *   "reservations": []
     * }
     */
    public function update(ClientUserRequest $request, int $id)
    {
        $client = Client::findOrFail($id);
        $validatedData = $request->validated();

        $client->nom = $validatedData['nom'];
        $client->prenom = $validatedData['prenom'];
        $client->adresse = $validatedData['adresse'];
        $client->code_postal = $validatedData['code_postal'];
        $client->ville = $validatedData['ville'];
        $client->user->email = $validatedData['email'];
        $client->user->role = $validatedData['role'];
        $client->user->name = $validatedData['name'];
        if (isset($validatedData['password'])) {
            $client->user->password = $validatedData['password'];
        }

        $client->save();
        $client->user->save();

        return new ClientResource($client->load('reservations'));
    }
}
