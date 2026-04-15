<?php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

function isAdmin(){
    $check = DB::table('role_user')->where(['user_id'=>Auth::user()->id, 'role_id'=>1]);
    if($check->count() >0) return true; else return false;
}

function isApprover(){
    $check = DB::table('role_user')->where(['user_id'=>Auth::user()->id, 'role_id'=>2]);
    if($check->count() >0) return true; else return false;
}

function isEmployee(){
    if (Auth::user()->roles->contains('title', 'Admin')) {
        return false;
    }   
    $check = DB::table('role_user')->where(['user_id'=>Auth::user()->id, 'role_id'=>3]);
    if($check->count() >0) return true; else return false;
}

function pendingBookings(){
    return DB::table('bookings')->where('status', 'pending')->count();
}

function pendingShowroomBookings(){
    return DB::table('showroom_bookings')->where('status', 'pending')->count();
}
