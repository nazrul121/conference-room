@extends('layouts.dashboard')

@section('content')
@php
    $counts = \DB::table('bookings')
    ->selectRaw('COUNT(*) as total_bookings')
    ->selectRaw('SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as booked_room')
    ->selectRaw('SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending_room')
    ->first();

    $bookedRoom = $counts->booked_room;
    $pendingRoom = $counts->pending_room;
    $totalBookings = $counts->total_bookings;

    $totalRooms = \DB::table('rooms')->count();
@endphp
<div class="content-wrapper">
    <div class="content-header row">
    </div>
    <div class="content-body"><!-- Stats -->
        <div class="row">
            <div class="col-xl-3 col-lg-6 col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="media align-items-stretch">
                            <div class="p-2 text-center bg-primary bg-darken-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24"><path fill="none" stroke="white" d="M6 14.5H1.5v-13h21v13H18m-.5 9.5a10.6 10.6 0 0 1 1.572-5.555l.428-.695v-.25h-15v.25l.428.695A10.6 10.6 0 0 1 6.5 24m9.5-9v-3.5s-1.5-1-4-1s-4 1-4 1V15m3.85-6.5s-1.6-1-1.6-2.25a1.747 1.747 0 1 1 3.496 0c0 1.25-1.596 2.25-1.596 2.25z"/></svg>
                            </div>
                            <div class="p-2 bg-gradient-x-primary white media-body">
                                <h5>Booked Romms</h5>
                                <h5 class="text-bold-400 mb-0"><i class="feather icon-check-circle"></i> {{sprintf("%03d",$bookedRoom)}}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-lg-6 col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="media align-items-stretch">
                            <div class="p-2 text-center bg-warning bg-darken-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24"><path fill="none" stroke="white" d="M6 14.5H1.5v-13h21v13H18m-.5 9.5a10.6 10.6 0 0 1 1.572-5.555l.428-.695v-.25h-15v.25l.428.695A10.6 10.6 0 0 1 6.5 24m9.5-9v-3.5s-1.5-1-4-1s-4 1-4 1V15m3.85-6.5s-1.6-1-1.6-2.25a1.747 1.747 0 1 1 3.496 0c0 1.25-1.596 2.25-1.596 2.25z"/></svg>
                            </div>
                            <div class="p-2 bg-gradient-x-warning white media-body">
                                <h5>Pending booking</h5>
                                <h5 class="text-bold-400 mb-0"><i class="feather icon-check-circle"></i> {{ sprintf("%03d", $pendingRoom)}}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-6 col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="media align-items-stretch">
                            <div class="p-2 text-center bg-success bg-darken-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24"><path fill="none" stroke="white" d="M6 14.5H1.5v-13h21v13H18m-.5 9.5a10.6 10.6 0 0 1 1.572-5.555l.428-.695v-.25h-15v.25l.428.695A10.6 10.6 0 0 1 6.5 24m9.5-9v-3.5s-1.5-1-4-1s-4 1-4 1V15m3.85-6.5s-1.6-1-1.6-2.25a1.747 1.747 0 1 1 3.496 0c0 1.25-1.596 2.25-1.596 2.25z"/></svg>
                            </div>
                            <div class="p-2 bg-gradient-x-success white media-body">
                                <h5>Total Bookings</h5>
                                <h5 class="text-bold-400 mb-0"><i class="feather icon-check-circle"></i> {{ sprintf("%03d",$totalBookings)}}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-6 col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="media align-items-stretch">
                            <div class="p-2 text-center bg-danger bg-darken-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24"><path fill="none" stroke="white" d="M6 14.5H1.5v-13h21v13H18m-.5 9.5a10.6 10.6 0 0 1 1.572-5.555l.428-.695v-.25h-15v.25l.428.695A10.6 10.6 0 0 1 6.5 24m9.5-9v-3.5s-1.5-1-4-1s-4 1-4 1V15m3.85-6.5s-1.6-1-1.6-2.25a1.747 1.747 0 1 1 3.496 0c0 1.25-1.596 2.25-1.596 2.25z"/></svg>
                            </div>
                            <div class="p-2 bg-gradient-x-danger white media-body">
                                <h5>Total Conference rooms</h5>
                                <h5 class="text-bold-400 mb-0"><i class="feather icon-check-circle"></i> {{sprintf("%03d",$totalRooms)}}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="row match-height">
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-content">
                        <div class="card-body">
                            <livewire:inner-booking />
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
  </div>
@endsection
