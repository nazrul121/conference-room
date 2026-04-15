<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Floor extends Model
{
    protected $guarded = [];

    function rooms(){
        return $this->hasMany(Room::class);
    }
}
