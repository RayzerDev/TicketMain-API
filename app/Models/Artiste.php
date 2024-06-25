<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artiste extends Model
{
    use HasFactory;

    protected $table = 'artiste';

    protected $fillable = [
        'nom',
        'genre',
    ];

    public function evenements()
    {
        return $this->belongsToMany(Evenement::class, 'participant');
    }
}
