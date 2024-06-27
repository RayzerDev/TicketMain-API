<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReservationRequest;
use App\Http\Resources\ReservationResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function indexClient(int $id)
    {
        return ReservationResource::indexClientReservation($id);
    }

    public function indexEvent(Request $request, int $id)
    {
        return ReservationResource::indexEventReservation($request,$id);
    }

    public function store(ReservationRequest $request): JsonResponse
    {
        return ReservationResource::store($request);
    }

    public function update(ReservationRequest $request, int $id)
    {
        ReservationResource::update($request, $id);
    }

    public function changeStatus(ReservationRequest $request, int $id)
    {
        ReservationResource::changeStatus($request, $id);
    }

    public function stats(Request $request, int $id_event)
    {
        return ReservationResource::stats($id_event);
    }
}
