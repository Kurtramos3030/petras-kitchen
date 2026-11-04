<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventBooking extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'event_date',
        'event_time',
        'guests',
        'event_type',
        'notes',
        'status',
    ];
}
