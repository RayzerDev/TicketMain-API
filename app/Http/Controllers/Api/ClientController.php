<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ClientUserRequest;
use App\Models\Client;
use App\Http\Controllers\Controller;
use App\Http\Resources\ClientResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ClientController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ClientResource::collection(Client::all());
    }

    public function show(int $id): ClientResource
    {
        $client = Client::with(['user', 'reservations'])->findOrFail($id);
        return new ClientResource($client, true);
    }

    public function update(ClientUserRequest $request, int $id): ClientResource
    {
        $client = Client::findOrFail($id);
        $client->update($request->validated());

        return new ClientResource($client);
    }
}
