<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'to_name',
        'message_body',
        'spotify_track_id',
    ];
}
