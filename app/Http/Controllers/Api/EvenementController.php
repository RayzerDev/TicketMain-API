<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EvenementResource;
use App\Models\Evenement;

class EvenementController extends Controller
{
    public function index() {
        return EvenementResource::index();
    }

    public function details($id) {
        $evenement = Evenement::findOrFail($id);
        return new EvenementResource($evenement);
    }
}
