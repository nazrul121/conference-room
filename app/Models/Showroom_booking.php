<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Showroom_booking extends Model
{
    protected $guarded = [];

    public function buyer(){
        return $this->belongsTo(Buyer::class);
    }


    public function requestBy()
    {
        return $this->belongsTo(User::class, 'request_by'); // Fix naming for consistency
    }
    public function recommandBy()
    {
        return $this->belongsTo(User::class, 'recommand_by'); // Fix naming for consistency
    }
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by'); // Fix naming for consistency
    }
    public function rejectBy()
    {
        return $this->belongsTo(User::class, 'reject_by'); // Fix naming for consistency
    }






    function category_showroom_bookings(){
        return $this->hasMany(Category_showroom_booking::class);
    }

    function hospitality_showroom_bookings(){
        return $this->hasMany(Hospitality_showroom_booking::class);
    }

    function request_type_showroom_bookings(){
        return $this->hasMany(Request_type_showroom_booking::class);
    }
    function showroom_booking_space_setups(){
        return $this->hasMany(Showroom_booking_space_setup::class);
    }



    function categories(){
        return $this->belongsToMany(Category::class);
    }
    function request_types(){
        return $this->belongsToMany(Request_type::class);
    }
    function hospitalities(){
        return $this->belongsToMany(Hospitality::class);
    }
    function space_setups(){
        return $this->belongsToMany(Space_setup::class);
    }
}
