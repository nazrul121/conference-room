<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category_showroom_booking extends Model
{
    protected $guarded = [];
    protected $table = 'category_showroom_booking';

    function category(){
        return $this->belongsTo(Category::class);
    }

    function showroom_booking(){
        return $this->belongsTo(Showroom_booking::class);
    }


}
