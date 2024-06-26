<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EvenementCreateRequest;
use App\Http\Resources\EvenementResource;
use App\Models\Evenement;

class EvenementController extends Controller
{
    public function index() {
        return EvenementResource::index();
    }

    public function details(int $id) {
        $evenement = Evenement::findOrFail($id);
        return new EvenementResource($evenement);
    }

    public function store(EvenementCreateRequest $request) {
        return EvenementResource::createEvent($request);
    }

    public function update(EvenementCreateRequest $request, int $id) {
        return EvenementResource::updateEvent($request, $id);
    }
}
