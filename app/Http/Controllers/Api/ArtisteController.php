<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArtisteRequest;
use App\Http\Resources\ArtisteResource;
use App\Models\Artiste;
use Illuminate\Http\Request;

/**
 * @group Artistes
 *
 * Gestion des artistes
 *
 * APIs pour la gestion des artistes.
 */
class ArtisteController extends Controller
{
    /**
     * Liste des artistes
     *
     * Renvoie une liste de tous les artistes.
     *
     * @authenticated
     * @response {
     *   "statut": "success",
     *   "message": "Liste des artistes",
     *   "data": [
     *     {
     *       "id": 1,
     *       "nom": "Red Hot Chili Peppers",
     *       "genre": "Rock",
     *       "created_at": "2024-01-01 00:00:00",
     *       "updated_at": "2024-01-01 00:00:00"
     *     }
     *   ]
     * }
     */
    public function index()
    {
        return ArtisteResource::index();
    }

    /**
     * Affiche un artiste
     *
     * Renvoie les informations d'un artiste spécifique.
     *
     * @authenticated
     * @urlParam id required L'ID de l'artiste. Example: 1
     * @response {
     *   "statut": "success",
     *   "message": "Artiste trouvé",
     *   "data": {
     *     "id": 1,
     *     "nom": "Red Hot Chili Peppers",
     *     "genre": "Rock",
     *     "created_at": "2024-01-01 00:00:00",
     *     "updated_at": "2024-01-01 00:00:00"
     *   }
     * }
     */
    public function show(int $id)
    {
        return ArtisteResource::show($id);
    }

    /**
     * Crée un artiste
     *
     * Crée un nouvel artiste avec les informations fournies.
     *
     * @authenticated
     * @bodyParam nom string required Le nom de l'artiste. Example: Red Hot Chili Peppers
     * @bodyParam genre string required Le genre de l'artiste. Example: Rock
     * @response {
     *   "statut": "success",
     *   "message": "Artiste créé",
     *   "data": {
     *     "id": 1,
     *     "nom": "Red Hot Chili Peppers",
     *     "genre": "Rock",
     *     "created_at": "2024-01-01 00:00:00",
     *     "updated_at": "2024-01-01 00:00:00"
     *   }
     * }
     */
    public function store(ArtisteRequest $request)
    {
        return ArtisteResource::store($request);
    }

    /**
     * Met à jour un artiste
     *
     * Met à jour les informations d'un artiste spécifique.
     *
     * @authenticated
     * @urlParam id required L'ID de l'artiste. Example: 1
     * @bodyParam nom string required Le nom de l'artiste. Example: Red Hot Chili Peppers
     * @bodyParam genre string required Le genre de l'artiste. Example: Rock
     * @response {
     *   "statut": "success",
     *   "message": "Artiste modifié",
     *   "data": {
     *     "id": 1,
     *     "nom": "Red Hot Chili Peppers",
     *     "genre": "Rock",
     *     "created_at": "2024-01-01 00:00:00",
     *     "updated_at": "2024-01-01 00:00:00"
     *   }
     * }
     */
    public function update(ArtisteRequest $request, int $id)
    {
        return ArtisteResource::update($request, $id);
    }

    /**
     * Supprime un artiste
     *
     * Supprime un artiste spécifique.
     *
     * @authenticated
     * @urlParam id required L'ID de l'artiste. Example: 1
     * @response {
     *   "statut": "success",
     *   "message": "Artiste supprimé",
     *   "data": {
     *     "id": 1,
     *     "nom": "Red Hot Chili Peppers
     *     "genre": "Rock",
     *     "created_at": "2024-01-01 00:00:00",
     *     "updated_at": "2024-01-01 00:00:00"
     *   }
     * }
     */
    public function destroy(int $id)
    {
        return ArtisteResource::destroy($id);
    }
}
