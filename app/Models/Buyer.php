<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buyer extends Model
{
    protected $guarded = [];

    function showroom_booking(){
        return $this->belongsTo(Showrom_booking::class);
    }
}
