<?php


namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Room;
use App\Models\Floor;
use App\Models\Booking;
use Illuminate\Support\Facades\Storage;
use Auth;
use Carbon\Carbon;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendingMail;

class InnerBooking extends Component
{
    use WithFileUploads, WithPagination;

    protected $listeners = ['delete', 'update_status'];
    protected $paginationTheme = 'bootstrap';

    public $floors, $room_id, $room_no, $booking_date, $request_by, $check_by, $check_date, $recommand_by, $recommand_date,
    $approved_by, $approved_date, $bookingId, $modalTitle='Add new booking', $dateRange, $status;
    public $isEdit = false, $isModalOpen = false, $isStatusModalOpen = false;

    public $sortField = 'id'; // Default sorting field
    public $sortDirection = 'desc';
    public $loading = false;
    private $bookings = null;

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            // Toggle sorting direction
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }


    // You can keep other properties public if you need them to be accessed in the Blade view

    public function search(){
        $this->loading = true;
        $this->bookings = $this->getBookings();
    }

    private function getBookings(){
        $query = Booking::query();

        // Apply room_no filter if provided
        if ($this->room_no) {
            $query->whereHas('room', function($q) {
                $q->where('room_no','LIKE', '%'.$this->room_no.'%');
            });
        }

        // Apply booking_date filter if provided
        if ($this->booking_date) {
            $query->whereDate('bookings.booking_date', $this->booking_date);
        }

        // Apply sorting
        $query->orderBy($this->sortField, $this->sortDirection);

        // Return paginated results
        $this->loading = false;
        return $query->paginate(10);
    }

    public function render()
    {
        // Get bookings data for the view
        $bookings = $this->getBookings();
        $this->floors = Floor::all();
        // Return the view with bookings data
        return view('livewire.booking-component', compact('bookings'));
    }

    public function resetInputFields()
    {
        $this->booking_date = '';
        $this->room_id = '';
        $this->dispatchBrowserEvent('resetStatus');
        $this->isEdit = false;
    }

    public function store(){

        $this->validate([
            'room_id' => 'required',
            'booking_date' => 'required',
        ]);

        if (Carbon::parse($this->booking_date)->lt(Carbon::today())) {
            session()->flash('alert', 'The date is not valid for booking: '.date('F d, Y',strtotime($this->booking_date)));
            return false;
        }

        $booking = Booking::where([ 'room_id'=>$this->room_id, 'booking_date'=>date('Y-m-d',strtotime($this->booking_date)) ]);
        if($booking->count() >0){
            $bending = $booking->where(['status'=>'pending', 'request_by'=>Auth::user()->id]);
            if($bending->count() >0){
                session()->flash('alert', 'You have already requested for the Room at : '.date('F d, Y',strtotime($this->booking_date)).' which is: Pending');
                return false;
            }

            $approved = $booking = Booking::where([ 'room_id'=>$this->room_id, 'booking_date'=>date('Y-m-d',strtotime($this->booking_date)), 'status'=>'approved']);
            // session()->flash('alert', $booking->count());

            if($approved->count() >0){
                session()->flash('alert', 'The Room is book for : '.date('F d, Y',strtotime($this->booking_date)));
                return false;
            }

        }

        Booking::create([
            'room_id' => $this->room_id,
            'booking_date' => date('Y-m-d',strtotime($this->booking_date)),
            'request_by'=>Auth::user()->id,
            'status'=>'pending'
        ]);

        session()->flash('success', 'Room has been booked successfully.');
        $this->resetInputFields();
        $this->isModalOpen = false;

    }

    public function edit($id){
        $this->dispatchBrowserEvent('loading', ['state' => true]);
        $booking = Booking::findOrFail($id);
        $this->bookingId = $booking->id;
        $this->room_id = $booking->room_id;
        $this->booking_date = $booking->booking_date;
        $this->status =$booking->status;
        // Keep $this->photo null so that no validation is triggered on the existing photo

        $this->isModalOpen = true;
        $this->modalTitle = 'Edit Booking info';
        $this->dispatchBrowserEvent('loading', ['state' => false]);
    }


    public function update(){
        $validatedData = $this->validate([
            'room_id' => 'required',
            'booking_date' => 'required',
        ]);

        $this->loading = true;

        if($this->booking_date < date('Y-m-d')){
            session()->flash('alert', 'The date is not valid for booking: '.date('F d, Y',strtotime($this->booking_date)));
            return false;
        }

        $booking = Booking::where([ 'room_id'=>$this->room_id, 'booking_date'=>date('Y-m-d',strtotime($this->booking_date)) ]);
        if($booking->count() >0){
            $booking = $booking->where(['status'=>'pending', 'request_by'=>Auth::user()->id]);
            if($booking->count() >0){
                session()->flash('alert', 'You have already requested for the Room at : '.date('F d, Y',strtotime($this->booking_date)).' which is: Pending');
                $this->loading = false;
                return false;
            }
            session()->flash('alert', 'The Room is booked already for the date: '.date('F d, Y',strtotime($this->booking_date)));
            $this->loading = false;
            return false;
        }

        Booking::create([
            'room_id' => $this->room_id,
            'booking_date' => date('Y-m-d',strtotime($this->booking_date)),
            'request_by'=>Auth::user()->id,
            'status'=>'pending'
        ]);

        $booking->update([
            'room_id' => $this->room_id,
            'booking_date' => date('Y-m-d',strtotime($this->booking_date)),
        ]);

        session()->flash('message', 'The booking info has been updated successfully.');
        $this->resetInputFields();
        $this->isModalOpen = false;
        $this->loading = false;
    }


    function open_statusModal($id, $bookingDate){
        // dd($bookingDate);
        $this->bookingId = $id;
        $this->booking_date = $bookingDate;
        $this->isStatusModalOpen = true;

    }

    function update_status($newStatus){
        // dd($newStatus);
        $this->loading = false;
        $booking = Booking::find($this->bookingId);

        $data = ['status'=>$newStatus];

        if($newStatus=='rejected'){
            $data['reject_by']=Auth::user()->id;
            $data['reject_date']=date('Y-m-d');
        }
        if($newStatus=='approved'){
            $checkDuplicate = $booking->where(['status'=>'approved', 'room_id'=>$booking->room_id,'booking_date'=>$this->booking_date]);
            // dd($checkDuplicate->count() , $checkDuplicate->toSql(), $newStatus, $this->booking_date);
            if($checkDuplicate->count() > 0){
                session()->flash('alert', 'The room is already booked for the day.');
                $this->loading = false;
                return false;
            }
            $data['approved_by']=Auth::user()->id;
            $data['approved_date']=date('Y-m-d');
        }


        $booking->update($data);
        session()->flash('success', 'The booking status has been updated successfully.');
        $this->resetInputFields();
        $this->isStatusModalOpen = false;
        $this->loading = false;
        Mail::to($booking->email)->send(new SendingMail($booking));
    }



    public function delete($id)
    {
        $room = Booking::findOrFail($id);
        $room->delete();
        session()->flash('message', 'The booking has been deleted successfully.');
    }
}
