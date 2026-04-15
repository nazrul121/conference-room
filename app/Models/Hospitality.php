<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospitality extends Model
{
    protected $guarded = [];

    function showroom_bookings(){
        return $this->belongsToMany(Showrom_booking::class);
    }
}
