<?php

namespace App\Http\Resources;

use App\Http\Requests\ArtisteRequest;
use App\Models\Artiste;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArtisteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'genre' => $this->genre,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    public static function index()
    {

        return response()->json([
            'statut' => 'success',
            'message' => 'Liste des artistes',
            'data' => ArtisteResource::collection(Artiste::all())
        ]);
    }

    public static function show(int $id)
    {
        return response()->json([
            'statut' => 'success',
            'message' => 'Artiste trouvé',
            'data' => Artiste::findOrFail($id)
        ]);
    }

    public static function store(ArtisteRequest $request)
    {
        if (Artiste::where('nom', $request->nom)->first()) {
            return response()->json([
                'statut' => 'error',
                'message' => 'Artiste déjà existant',
            ], 500);
        }

        $artiste = Artiste::create($request->all());

        return response()->json([
            'statut' => 'success',
            'message' => 'Artiste créé',
            'data' => $artiste
        ]);
    }

    public static function update(Request $request, int $id)
    {
        $artiste = Artiste::find($id);

        if ($artiste) {
            $artiste->update($request->all());

            return response()->json([
                'statut' => 'success',
                'message' => 'Artiste modifié',
                'data' => $artiste
            ]);
        }else {
            return response()->json([
                'statut' => 'error',
                'message' => 'Artiste non trouvé',
            ],500);
        }
    }

    public static function destroy(int $id)
    {
        $artiste = Artiste::find($id);

        if ($artiste) {
            $artiste->delete();

            return response()->json([
                'statut' => 'success',
                'message' => 'Artiste supprimé',
                'data' => $artiste
            ]);
        }else {
            return response()->json([
                'statut' => 'error',
                'message' => 'Artiste non trouvé',
            ],500);
        }
    }
}
