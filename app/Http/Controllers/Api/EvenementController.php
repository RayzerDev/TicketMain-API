<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EvenementRequest;
use App\Http\Resources\EvenementResource;
use Illuminate\Http\Request;

class EvenementController extends Controller
{
    public function index() {
        return EvenementResource::index();
    }

    public function details(int $id) {
        return EvenementResource::detailsEvent($id);
    }

    public function store(Request $request) {
        return EvenementResource::createEvent($request);
    }

    public function update(Request $request, int $id) {
        return EvenementResource::updateEvent($request, $id);
    }

    public function updateArtistes(EvenementRequest $request, int $id) {
        return EvenementResource::updateArtistesEvent($request, $id);
    }

    public function indexPrix(int $id) {
        return EvenementResource::indexPrix($id);
    }

    public function indexLieux() {
        return EvenementResource::indexLieux();
    }

    public function updatePrix(Request $request, int $id) {
        return EvenementResource::updatePrix($request, $id);
    }

    public function destroy(int $id) {
        return EvenementResource::deleteEvent($id);
    }

    public function indexTypes() {
        return EvenementResource::indexTypes();
    }

    public function indexArtistes() {
        return EvenementResource::indexArtistes();
    }
}
