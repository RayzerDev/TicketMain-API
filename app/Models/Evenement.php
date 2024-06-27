<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
{
    use HasFactory;

    protected $table = 'evenement';

    protected $fillable = [
        'titre',
        'type',
        'description',
        'date_event',
        'lieu_id'
    ];

    public function lieu()
    {
        return $this->belongsTo(Lieu::class);
    }

    public function artistes()
    {
        return $this->belongsToMany(Artiste::class, 'participant')
            ->as('participant')
            ->withPivot('ordre')
            ->orderBy('ordre');
    }

    public function prix()
    {
        return $this->hasMany(Prix::class);
    }

    public function reservations() {
        return $this->hasMany(Reservation::class);
    }

}
