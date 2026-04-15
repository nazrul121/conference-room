<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $guarded = [];

    public function checkBy()
    {
        return $this->belongsTo(User::class, 'check_by'); // Ensure 'check_by' column exists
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
    
    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id'); // Ensure 'room_id' is correctly referenced
    }

}
