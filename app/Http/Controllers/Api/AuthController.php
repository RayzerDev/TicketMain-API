<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClientUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\ClientResource;
use App\Http\Resources\UserResource;
use App\Jobs\ProcessRegister;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * @group Authentification
 *
 * Gestion de l'authentification
 *
 * APIs pour l'authentification des utilisateurs.
 */
class AuthController extends Controller
{
    public static function middleware(): array
    {
        return [
            'auth:api',
            new Middleware('subscribed', except: ['login', 'register']),
        ];
    }

    /**
     * Connexion
     *
     * Permet de s'authentifier à l'application et renvoie un token.
     *
     * @bodyParam email string required L'email de l'utilisateur. Example: admin@gmail.com
     * @bodyParam password string required Le mot de passe de l'utilisateur. Example: password
     *
     * @response {
     *   "status": "success",
     *   "data": {
     *     "id": 1,
     *     "name": "Louis.krmk",
     *     "email": "louis.krmk@example.com",
     *     "role": "ACTIF",
     *     "created_at": "2021-01-01 00:00:00",
     *     "updated_at": "2021-01-01 00:00:00"
     *   },
     *   "authorisation": {
     *     "token": "token",
     *     "type": "bearer"
     *   }
     * }
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string|min:6',
        ], [
            'required' => 'Le champ :attribute est obligatoire',
            'email' => 'L\'adresse mail n\'est pas correcte',
            'min' => 'Le champ :attribute doit contenir au minimum :min caractères.',
        ]);
        $credentials = $request->only('email', 'password');

        $token = Auth::attempt($credentials);
        if (!$token) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized',
            ], 401);
        }
        $user = Auth::user();

        return response()->json([
            'status' => 'success',
            'data' => new UserResource($user),
            'authorisation' => [
                'token' => $token,
                'type' => 'bearer',
            ]
        ]);
    }

    /**
     * Inscription
     *
     * Inscrit un nouvel utilisateur et renvoie un token.
     *
     * @bodyParam nom string required Le nom de l'utilisateur. Exemple: Bernard
     * @bodyParam prenom string required Le prénom de l'utilisateur. Exemple: Mattéo
     * @bodyParam email string required L'email de l'utilisateur. Exemple: matteo.bernard@lenrek.com
     * @bodyParam password string required Le mot de passe de l'utilisateur. Exemple: grosSecret
     * @bodyParam adresse string required L'adresse de l'utilisateur. Exemple: 123 Rue Principale
     * @bodyParam code_postal string required Le code postal de l'utilisateur. Exemple: 12345
     * @bodyParam ville string required La ville de l'utilisateur. Exemple: Paris
     *
     * @response {
     *   "status": "success",
     *   "data": {
     *     "id": 1,
     *     "name": "bernard.matteo",
     *     "email": "matteo.bernard@lenrek",
     *     "created_at": "2024-01-01 00:00:00",
     *     "updated_at": "2024-01-01 00:00:00"
     *   },
     *   "authorisation": {
     *     "token": "token",
     *     "type": "bearer"
     *   }
     * }
     */
    public function register(ClientUserRequest $request)
    {
        $user = User::create([
            'name' => $request->nom . '.' . $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => User::ROLE_ACTIF
        ]);

        $client = Client::create([
            'prenom' => $request->prenom,
            'nom' => $request->nom,
            'adresse' => $request->adresse,
            'code_postal' => $request->code_postal,
            'ville' => $request->ville,
            'user_id' => $user->id,
        ]);

        $token = Auth::login($user);

        ProcessRegister::dispatch($client);

        return response()->json([
            'status' => 'success',
            'data' => new UserResource($user),
            'authorisation' => [
                'token' => $token,
                'type' => 'bearer',
            ]
        ]);
    }

    /**
     * Déconnexion
     *
     * Déconnecte l'utilisateur actuellement authentifié.
     *
     * @response {
     *   "status": "success",
     *   "message": "Déconnecté avec succès"
     * }
     */
    public function logout(Request $request)
    {
        Auth::logout();

        return response()->json([
            'status' => 'success',
            'message' => 'Déconnecté avec succès',
        ]);
    }

    /**
     * Profil
     *
     * Renvoie les informations de l'utilisateur actuellement authentifié.
     *
     * @response {
     *
     *   "id": 1,
     *   "nom": "bernard.matteo",
     *   "prenom": "matteo.bernard@lenrek",
     *   "created_at": "2024-01-01 00:00:00",
     *   "updated_at": "2024-01-01 00:00:00"
     * }
     *
     * @response {
     *      "id": 1,
     *      "name": "Louis.krmk",
     *      "email": "louis.krmk@example.com",
     *      "role": "ACTIF",
     *      "created_at": "2021-01-01 00:00:00",
     *      "updated_at": "2021-01-01 00:00:00"
     *  }
     */
    public function me(Request $request)
    {
        $user = Auth::user();

        if ($user->client == null) {
            return new UserResource($user);
        }
        return new ClientResource($user->client->load('reservations'));
    }

    /**
     * Mise à jour
     *
     * Met à jour les informations de l'utilisateur actuellement authentifié.
     *
     * @bodyParam prenom string required Le prénom de l'utilisateur. Exemple: Mattéo
     * @bodyParam nom string required Le nom de l'utilisateur. Exemple: Bernard
     * @bodyParam adresse string required L'adresse de l'utilisateur. Exemple: 123 Rue Principale
     * @bodyParam code_postal string required Le code postal de l'utilisateur. Exemple: 12345
     * @bodyParam ville string required La ville de l'utilisateur. Exemple: Paris
     *
     * @response {
     *   "id": 1,
     *   "name": "bernard.matteo",
     *   "email": "matteo.bernard@lenrek",
     *   "created_at": "2024-01-01 00:00:00",
     *   "updated_at": "2024-01-01 00:00:00"
     * }
     *
     * @response 404 {
     *   "status": "Refused",
     *   "message": "Vous n'êtes pas un client"
     * }
     */
    public function update(UpdateUserRequest $request)
    {
        $user = Auth::user();
        $client = $user->client;

        if ($client == null) {
            return response()->json([
                'status' => 'Refused',
                'message' => "Vous n'êtes pas un client",
            ]);
        }

        $client->prenom = $request->prenom;
        $client->nom = $request->nom;
        $client->adresse = $request->adresse;
        $client->code_postal = $request->code_postal;
        $client->ville = $request->ville;
        $client->save();

        return new ClientResource($user->client->load('reservations'));
    }
}
