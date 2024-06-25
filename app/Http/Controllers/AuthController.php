<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientUserRequest;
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

        if ($user->client == null){
            return response()->json([
                'status' => 'success',
                'user' => new UserResource($user),
                'authorisation' => [
                    'token' => $token,
                    'type' => 'bearer',
                ]
            ]);
        }

        return response()->json([
            'status' => 'success',
            'user' => new ClientResource($user->client),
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
            'client' => new ClientResource($client),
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

        if ($user->client == null){
            return response()->json([
                'status' => 'success',
                'user' => new UserResource($user),
            ]);
        }

        return response()->json([
            'status' => 'success',
            'user' => new ClientResource($user->client),
        ]);
    }
}
