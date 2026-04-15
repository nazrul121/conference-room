<?php


namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Buyer;
use App\Models\Floor;
use App\Models\Showroom_booking;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Auth;
use Carbon\Carbon;

use App\Mail\SendingMail;
use App\Mail\SendingMail2Showroom;
use Illuminate\Support\Facades\Mail;
use Spatie\Honeypot\Honeypot;
use Illuminate\Support\Facades\Http;


class FrontShowroomBooking extends Component
{
    use WithFileUploads;

    public $buyers, $buyer_id, $contact_person,$booked_by, $visit_date, $start_time, $end_time, $purpose, $preferred_studio, $request_sample, $designers, $other_requirement, $location;

    public $isModalOpen = false, $isLoading = false;

    public $employee_id, $email, $phone, $requester;

    public $category_ids = [];
    public $space_setups = [];
    public $hospitalities = [];
    public $request_types = [];


    public function mount(){
        $this->location = 'Design studio';
    }


    public function render(){
        $this->buyers = Buyer::all();
        return view('livewire.front-showroom-booking');
    }

    public function resetInputFields(){
        $this->buyer_id = '';
        $this->contact_person = '';
        $this->category_ids = [];
        $this->visit_date = '';
        // $this->start_time = '';
        // $this->end_time = '';
        $this->booked_by = '';
        $this->request_types = [];
        $this->purpose = '';
        $this->preferred_studio = '';
        $this->space_setups = [];
        $this->hospitalities = [];
        // $this->request_sample = '';
        // $this->designers = '';
        // $this->other_requirement = '';
        $this->location = '';
        $this->isEdit = false;
    }

    public function check_booking(){

        $this->dispatchBrowserEvent('scroll-to-formTop');

        $this->validate([
            'buyer_id'       => 'required',
            'contact_person' => 'required',
            'category_ids'   => 'required|array|min:1',
            'visit_date'    => 'required',
            // 'booked_by'    => 'required',
            // 'start_time'    => 'required',
            // 'end_time'    => 'required',
            'request_types'  => 'required|array|min:1',
            'purpose'       => 'required',
            'preferred_studio'=> 'required',
            'space_setups'    => 'required|array|min:1',
            'hospitalities'   => 'required|array|min:1',
            // 'request_sample'  => 'required',
            // 'designers'       => 'required',
            // 'other_requirement' => 'required',
            'location' => 'required',
        ], [
            'category_ids.required' => 'Please select at least one category.',
            'category_ids.min'      => 'Please select at least one category.',

            'space_setups.required' => 'Please select at least one Space setup.',
            'space_setups.min'      => 'Please select at least one Space setup.',
        ]);

        // dd($this->booking_date);
        if (Carbon::parse($this->visit_date)->lt(Carbon::today())) {
            session()->flash('alert', 'The date is not valid for booking: '.date('F d, Y',strtotime($this->visit_date)));
            $this->isLoading = false;
            return false;
        }

        $visitDate  = date('Y-m-d', strtotime($this->visit_date));
        // $startTime  = $this->start_time;
        // $endTime    = $this->end_time;

        $booking = Showroom_booking::where('visit_date', $visitDate);
            // ->where(function ($query) use ($startTime, $endTime) {
            //     $query->where(function ($q) use ($startTime, $endTime) {
            //         $q->where('start_time', '<', $endTime)
            //         ->where('end_time', '>', $startTime);
            //     });
            // });
        if($booking->count() >0){
            session()->flash('alert', 'Another booking request already exists for ' .
                date('F d, Y', strtotime($visitDate)). '. Please contact the higher authority or try later.'
            );

            $this->isLoading = false;
            return false;
        }
        if($booking->where('status','approved')->count() >0){
            session()->flash('alert', 'The Showroom is booked for '.date('F d, Y',strtotime($this->visit_date)));
            $this->isLoading = false;
            return false;
        }
        session()->flash('success', 'The Showroom is available for '.date('F d, Y',strtotime($this->visit_date)));
        $this->isModalOpen = true;
        $this->isLoading = false;
    }


    public function store(){

        $this->validate([
            // 'requester'=>'required',
            'employee_id' => 'required',
            'email' => 'required',
            'phone'=>'required'
        ]);
        $this->isLoading = true;

        $user = User::where(['employee_id'=>$this->employee_id])->first();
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
        //     $this->dispatchBrowserEvent('scroll-to-formTop');

        //     // $this->isLoading = false;
        //     return false;
        // }

        $booking = Showroom_booking::where([ 'buyer_id'=>$this->buyer_id, 'visit_date'=>date('Y-m-d',strtotime($this->visit_date)) ]);
        if($booking->count() >0){
            $pending = $booking->where(['status'=>'pending', 'empId'=> $this->employee_id, 'email' =>$this->email,'phone'=> $this->phone]);
            if($pending->count() >0){
                session()->flash('alert', 'You have already requested for the showRoom at : '.date('F d, Y',strtotime($this->visit_date)).' which is: Pending');
                $this->dispatchBrowserEvent('loading', ['status' => false]);
                $this->isLoading = false;
                return false;
            }

            $approved = Showroom_booking::where([ 'buyer_id'=>$this->buyer_id, 'visit_date'=>date('Y-m-d',strtotime($this->visit_date)), 'status'=>'approved']);
            // session()->flash('alert', $booking->count());

            if($approved->count() >0){
                session()->flash('alert', 'The Showroom is book for : '.date('F d, Y',strtotime($this->visit_date)));
                $this->dispatchBrowserEvent('loading', ['status' => false]);
                $this->isLoading = false;
                return false;
            }
        }

        $showroom_booking = Showroom_booking::create([
            'buyer_id' => $this->buyer_id,
            'contact_person' => $this->contact_person,
            'visit_date' => date('Y-m-d',strtotime($this->visit_date)),
            // 'start_time' => $this->start_time,
            // 'end_time' => $this->end_time,
            'booked_by'=> $this->booked_by,
            'purpose' => $this->purpose,
            'preferred_studio' => $this->preferred_studio,
            'sample_range' => $this->request_sample,
            'resp_designers' => $this->designers,
            'other_requirements' => $this->other_requirement,

            'resp_designers' => $this->designers,
            'empId' => $this->employee_id,
            'email' => $this->email,
            'phone' => $this->phone,
            'request_by'=> $request_by,
            'requester'=>$this->requester,
            'status'=>'pending',
            'location'=>$this->location,
        ]);

        $showroom_booking->categories()->attach($this->category_ids);
        $showroom_booking->request_types()->attach($this->request_types);
        $showroom_booking->space_setups()->attach($this->space_setups);
        $showroom_booking->hospitalities()->attach($this->hospitalities);

        Mail::to($this->email)->send(new SendingMail2Showroom($showroom_booking));

        $this->resetInputFields();
        $this->isModalOpen = false;
        session()->flash('success', 'Showroom booking request has been sent successfully.');
        $this->isLoading = false;
        $this->dispatchBrowserEvent('loading', ['status' => false]);
        $this->dispatchBrowserEvent('scroll-to-formTop');
    }

}
