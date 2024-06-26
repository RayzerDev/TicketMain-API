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

    public static function createParticipant($evenement_id, $artiste_id, $ordre)
    {
        $participant = new Participant();
        $participant->evenement_id = $evenement_id;
        $participant->artiste_id = $artiste_id;
        $participant->ordre = $ordre;
        $participant->save();
    }

    public static function deleteParticipant($evenement_id) {
        return self::where('evenement_id', $evenement_id)->delete();
    }
}
