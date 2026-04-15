<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Mail\SendingMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Booking;

class HomeController extends Controller
{

    public function __construct(){
        $this->middleware('auth')->except(['booking_show_room', 'front_booking_conference_room','welcome']);
    }


    public function booking_show_room(){
        return view('showroom-booking');
    }

    public function front_booking_conference_room(){
        return view('welcome');
    }


    public function index(){
        return view('home');
    }

    public function floors(){
        return view('pages.floors');
    }

    public function rooms(){
        return view('pages.rooms');
    }

    public function department(){
        return view('pages.department');
    }

    public function buyer(){
        return view('pages.buyer');
    }

    public function category(){
        return view('pages.category');
    }

    public function request_type(){
        return view('pages.request-type');
    }
    public function hospitality(){
        return view('pages.hospitality');
    }
    public function space_setup(){
        return view('pages.space-setup');
    }

    public function designation(){
        return view('pages.designation');
    }

    public function users(){
        return view('pages.users');
    }

    public function booking_inner(){
        return view('pages.bookings');
    }

    public function showroom_bookings(){
        return view('pages.showroom-booking');
    }
    public function inner_showroom(){
        return view('pages.showroom-booking');
    }



    public function profile(){
        $departments = \DB::table('departments')->get();
        $designations = \DB::table('designations')->get();
        return view('pages.profile', compact('departments','designations'));
    }

    function sending_mail(){
        // $data = [
        //     'name' => 'John Doe',
        //     'order_id' => '12345'
        // ];
        // // Mail::to('info.n121@gmail.com')->queue(new SendingMail($data));
        // Mail::to('info.n121@gmail.com')->send(new SendingMail($booking));

        // return "Email has been sent successfully!";
    }


}
