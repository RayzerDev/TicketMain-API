<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ClientUserRequest;
use App\Models\Client;
use App\Http\Controllers\Controller;
use App\Http\Resources\ClientResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ClientController extends Controller
{
    public function index()
    {
        return ClientResource::collection(Client::all());
    }

    public function show(int $id)
    {
        $client = Client::with(['reservations'])->findOrFail($id);
        return new ClientResource($client);
    }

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
