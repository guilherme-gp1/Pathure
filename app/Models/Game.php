<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'user_id',
        'score',
        'questions',
        'time_seconds',
        'level',
        'distance',
    ];
}
