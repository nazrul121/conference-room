<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Space_setup extends Model
{
    protected $guarded = [];

    function showroom_bookings(){
        return $this->belongsToMany(Showrom_booking::class);
    }
}
