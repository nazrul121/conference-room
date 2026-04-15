<?php

use Illuminate\Support\Facades\Route;
use App\Http\Livewire\CounterComponent;
use App\Http\Livewire\FloorComponent;
use App\Http\Livewire\RoomComponent;

use App\Http\Livewire\DepartmentComponent;
use App\Http\Livewire\DesignationComponent;
use App\Http\Livewire\UserComponent;
use App\Http\Livewire\InnerBooking;
use App\Http\Livewire\FrontBooking;

use App\Http\Controllers\MicrosoftController;
use Illuminate\Support\Facades\Hash;



Route::get('/', [App\Http\Controllers\HomeController::class, 'booking_show_room'])->name('showroom-booking');
Route::get('/conference-room-booking', [App\Http\Controllers\HomeController::class, 'front_booking_conference_room'])->name('conference-room-booking');

Route::get('/password', function () {
    return Hash::make('123456789');
});

Route::get('/sending-mails',  [App\Http\Controllers\HomeController::class, 'sending_mail'])->name('sending-mails');

Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/profile', [App\Http\Controllers\HomeController::class, 'profile'])->name('profile');

Route::get('/counter', CounterComponent::class);
Route::get('/floor', [App\Http\Controllers\HomeController::class, 'floors'])->name('floor');

Route::get('/room', [App\Http\Controllers\HomeController::class, 'rooms'])->name('room');

Route::get('/department', [App\Http\Controllers\HomeController::class, 'department'])->name('department');
// Route::get('/department-coponents', DepartmentComponent::class);

Route::get('/designation', [App\Http\Controllers\HomeController::class, 'designation'])->name('designation');
Route::get('/designation-coponents', DesignationComponent::class);


Route::get('/buyer', [App\Http\Controllers\HomeController::class, 'buyer'])->name('buyer');
Route::get('/category', [App\Http\Controllers\HomeController::class, 'category'])->name('category');
Route::get('/request-type', [App\Http\Controllers\HomeController::class, 'request_type'])->name('request-type');
Route::get('/space-setup', [App\Http\Controllers\HomeController::class, 'space_setup'])->name('space-setup');
Route::get('/hospitality', [App\Http\Controllers\HomeController::class, 'hospitality'])->name('hospitality');

Route::get('/inner-showroom', [App\Http\Controllers\HomeController::class, 'inner_showroom'])->name('inner-showroom');

Route::get('/users', [App\Http\Controllers\HomeController::class, 'users'])->name('users');
// Route::get('/user-coponents', UserComponent::class);

Route::get('/book-room-inner', [App\Http\Controllers\HomeController::class, 'booking_inner'])->name('booking-inner');
// Route::get('/inner-booking-coponents', InnerBooking::class);




Route::get('/microsoft/redirect', [MicrosoftController::class, 'redirectToMicrosoft']);
Route::get('/microsoft/callback', [MicrosoftController::class, 'handleMicrosoftCallback']);
Route::post('/microsoft/event', [MicrosoftController::class, 'createEvent']);
