<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $table = 'participant';

    protected $fillable = [
        'evenement_id',
        'artiste_id',
        'ordre',
    ];
}
