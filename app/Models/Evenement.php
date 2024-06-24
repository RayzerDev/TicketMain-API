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
        'description',
        'date_event',
        'lieu_id'
    ];

    public function lieu()
    {
        return $this->belongsTo(Lieu::class);
    }
}
