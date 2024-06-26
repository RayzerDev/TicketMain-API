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
        return EvenementResource::detailsEvent($id);
    }

    public function store(EvenementCreateRequest $request) {
        return EvenementResource::createEvent($request);
    }

    public function update(EvenementCreateRequest $request, int $id) {
        return EvenementResource::updateEvent($request, $id);
    }

    public function indexPrix(int $id) {
        return EvenementResource::indexPrix($id);
    }

    public function indexLieux() {

    }
}
