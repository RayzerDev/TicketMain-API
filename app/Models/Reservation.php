<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    const EN_ATTENTE = 'EN_ATTENTE';
    const PAYE = 'PAYE';
    const BILLET_EDITE = 'BILLET_EDITE';
    const ANNULE = 'ANNULE';

    protected $table = 'reservation';

    protected $fillable = [
        'date_res',
        'nb_billets',
        'montant',
        'statut',
        'evenement_id',
        'client_id',
    ];

    public function evenement()
    {
        return $this->belongsTo(Evenement::class);
    }
    public function billets()
    {
        return $this->hasMany(Billet::class);
    }
}
