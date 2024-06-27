<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArtisteRequest;
use App\Http\Resources\ArtisteResource;
use App\Models\Artiste;
use Illuminate\Http\Request;

class ArtisteController extends Controller
{
    public function index()
    {
        return ArtisteResource::index();
    }

    public function show(int $id)
    {
        return ArtisteResource::show($id);
    }

    public function store(ArtisteRequest $request)
    {
        return ArtisteResource::store($request);
    }

    public function update(ArtisteRequest $request, int $id)
    {
        return ArtisteResource::update($request, $id);
    }

    public function destroy(int $id)
    {
        return ArtisteResource::destroy($id);
    }

}
