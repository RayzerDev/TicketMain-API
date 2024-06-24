<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Billet extends Model
{
    use HasFactory;

    protected $table = 'billet';

    protected $fillable = [
        'quantite',
        'prix_id',
        'reservation_id',
    ];

    public function prix()
    {
        return $this->belongsTo(Prix::class);
    }

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}
