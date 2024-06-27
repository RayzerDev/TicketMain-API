<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prix extends Model
{
    use HasFactory;

    protected $table = 'prix';

    protected $fillable = [
        'categorie',
        'nombre',
        'valeur',
        'evenement_id',
    ];

    public static function createPrix($evenement_id, $categorie, $nombre, $valeur)
    {
        $prix = new Prix();
        $prix->categorie = $categorie;
        $prix->nombre = $nombre;
        $prix->valeur = $valeur;
        $prix->evenement_id = $evenement_id;
        $prix->save();
    }

    public static function destroy($idEvent)
    {
        Prix::where('evenement_id', $idEvent)->delete();
    }

    public function evenement()
    {
        return $this->belongsTo(Evenement::class);
    }
}
