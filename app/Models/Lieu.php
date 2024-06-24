<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lieu extends Model
{
    use HasFactory;

    protected $table = 'lieu';

    protected $fillable = [
        'nom',
        'adresse',
        'ville',
        'lat',
        'long'
    ];

    public function evenements()
    {
        return $this->hasMany(Evenement::class);
    }
}
