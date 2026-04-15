<?php 


namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Room;
use App\Models\Floor;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Auth;
use Carbon\Carbon;

use App\Mail\SendingMail;
use Illuminate\Support\Facades\Mail;
use Spatie\Honeypot\Honeypot;
use Illuminate\Support\Facades\Http;


class FrontBooking extends Component
{
    use WithFileUploads;

    public $floors, $room_id, $booking_date, $request_by, $check_by, $approved_by, $approved_date, $bookingId, $dateRange, $captchaResponse;
    public $isModalOpen = false, $isLoading = false;

    public $employee_id, $email, $phone, $requester;


    public function render(){
        $this->floors = Floor::all();
        return view('livewire.front-booking');
    }

    public function resetInputFields()
    {
        $this->booking_date = '';
        $this->room_id = '';
        $this->employee_id = '';
        $this->email = '';
        $this->phone = '';
        $this->requester = '';
        $this->isEdit = false;
    }

    public function check_booking(){
       
        $this->validate([
            'room_id' => 'required',
            'booking_date' => 'required'
        ]);


        // dd($this->booking_date);
        if (Carbon::parse($this->booking_date)->lt(Carbon::today())) {
            session()->flash('alert', 'The date is not valid for booking: '.date('F d, Y',strtotime($this->booking_date)));
            $this->isLoading = false;
            return false;
        }

        $booking = Booking::where([ 'room_id'=>$this->room_id, 'booking_date'=>date('Y-m-d',strtotime($this->booking_date))]);
        if($booking->count() >0){
            session()->flash('alert', 'Another booking request is <b>pending</b> for '.date('F d, Y',strtotime($this->booking_date)).'. Please contact the higher authority or try later');  
            $this->isLoading = false;
            return false;
        }
        if($booking->where('status','approved')->count() >0){
            session()->flash('alert', 'The room is booked for '.date('F d, Y',strtotime($this->booking_date)));  
            $this->isLoading = false;
            return false;
        }
        session()->flash('success', 'The room is available for '.date('F d, Y',strtotime($this->booking_date))); 
        $this->isModalOpen = true;
        $this->isLoading = false;
    }


    public function store(){
        // $this->dispatchBrowserEvent('loading', ['status' => true]);

        $this->validate([
            'requester'=>'required', 
            'employee_id' => 'required',
            'email' => 'required', 
            'phone'=>'required'
        ]);
        $this->isLoading = true;
        
        $user = User::where(['employee_id'=>$this->employee_id, 'email'=>$this->email])->first();
        if($user==null){
            $request_by = null;
        }else{
            $request_by = $user->id;
        }
        $empId = $this->employee_id;
        $email = $this->email;
        $phone = $this->phone;

        // if($user==null){
        //     session()->flash('alert', 'We did not <b>find</b> your details. Please check your given information and try again with correct data!');
        //     $this->dispatchBrowserEvent('loading', ['status' => false]);
        //     // $this->isLoading = false;
        //     return false;
        // }

        $booking = Booking::where([ 'room_id'=>$this->room_id, 'booking_date'=>date('Y-m-d',strtotime($this->booking_date)) ]);
        if($booking->count() >0){
            $pending = $booking->where(['status'=>'pending', 'empId'=> $this->employee_id, 'email' =>$this->email,'phone'=> $this->phone]);
            if($pending->count() >0){
                session()->flash('alert', 'You have already requested for the Room at : '.date('F d, Y',strtotime($this->booking_date)).' which is: Pending'); 
                // $this->dispatchBrowserEvent('loading', ['status' => false]);
                $this->isLoading = false;
                return false;
            }

            $approved = $booking = Booking::where([ 'room_id'=>$this->room_id, 'booking_date'=>date('Y-m-d',strtotime($this->booking_date)), 'status'=>'approved']); 
            // session()->flash('alert', $booking->count()); 


            if($approved->count() >0){
                session()->flash('alert', 'The Room is book for : '.date('F d, Y',strtotime($this->booking_date))); 
                // $this->dispatchBrowserEvent('loading', ['status' => false]);
                $this->isLoading = false;
                return false;
            }         
        }
       
        
        
        $booking = Booking::create([
            'room_id' => $this->room_id, 
            'requester' => $this->requester,
            'empId' => $this->employee_id,
            'email' => $this->email,
            'phone' => $this->phone,
            'booking_date' => date('Y-m-d',strtotime($this->booking_date)), 
            'request_by'=> $request_by, 'status'=>'pending'
        ]);

        Mail::to($this->email)->send(new SendingMail($booking));

        $this->resetInputFields();
        $this->isModalOpen = false;
        session()->flash('success', 'Room booking request has been sent successfully.');
        $this->isLoading = false;
        // $this->dispatchBrowserEvent('loading', ['status' => false]);
    }

}
