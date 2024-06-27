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

class AuthController extends Controller
{
    public static function middleware(): array
    {
        return [
            'auth:api',
            new Middleware('subscribed', except: ['login', 'register']),
        ];
    }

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

    public function logout(Request $request)
    {
        Auth::logout();

        return response()->json([
            'status' => 'success',
            'message' => 'Déconnecté avec succès',
        ]);
    }

    public function me(Request $request)
    {
        $user = Auth::user();

        if ($user->client == null) {
            return new UserResource($user);
        }
        return new ClientResource($user->client->load('reservations'));
    }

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
