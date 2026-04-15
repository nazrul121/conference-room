<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Buyer;
use App\Models\Showroom_booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\SendingMail2Showroom;

class ShowroomComponent extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['delete', 'update_status','show_remark'];


    // Public properties for form inputs
    public $showroom_booking_id, $buyer_id, $contact_person,$booked_by, $visit_date, $start_time, $end_time, $purpose,
        $preferred_studio, $request_sample, $designers, $other_requirement, $remark;

    public $category_ids = [], $space_setups = [], $hospitalities = [], $request_types = [];

    // Modal state
    public $isStatusModalOpen = false;
    public $isViewModalOpen = false;
    public $isReject = false;


    // Sorting
    public $sortField = 'id';
    public $sortDirection = 'desc';


    // Other form metadata
    public $status, $modalTitle;

    /**
     * Sorting handler
     */
    public function sortBy($field){
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }


    public function render()
    {
        // Base query
        $query = Showroom_booking::query();

        // Filters
        if ($this->buyer_id) {
            // dd($this->buyer_id);
            $query->where('buyer_id', $this->buyer_id);
        }

        if ($this->visit_date) {
            $query->whereDate('visit_date', $this->visit_date);
        }

        // Sorting
        $query->orderBy($this->sortField, $this->sortDirection);
        $showroomBookings = $query->paginate(10);

        $buyers = Buyer::all();

        return view('livewire.showroom-component', compact('showroomBookings', 'buyers'));
    }

    /**
     * Reset input fields
     */
    public function resetInputFields(){
        $this->buyer_id = '';
        $this->contact_person = '';
        $this->category_ids = [];
        $this->visit_date = '';
        $this->start_time = '';
        $this->end_time = '';
        $this->request_types = [];
        $this->purpose = '';
        $this->preferred_studio = '';
        $this->space_setups = [];
        $this->hospitalities = [];
        $this->request_sample = '';
        $this->designers = '';
        $this->other_requirement = '';
        $this->room_id = null;
        $this->status = null;
        $this->bookingId = null;
    }

    public function search(){
        $this->resetPage(); // reset pagination
    }

    public function show_remark($event){
        $this->isReject = $event;
    }


    public function store(){
        $this->validate([
            'buyer_id'       => 'required',
            'contact_person' => 'required',
            'category_ids'   => 'required|array|min:1',
            'visit_date'     => 'required|date|after_or_equal:today',
            'start_time'     => 'required',
            'end_time'     => 'required',
            'request_types'  => 'required|array|min:1',
            'purpose'        => 'required',
            'preferred_studio'=> 'required',
            'space_setups'   => 'required|array|min:1',
            'hospitalities'  => 'required|array|min:1',
            'request_sample' => 'required',
            'designers'      => 'required',
            'other_requirement'=> 'required',
        ], [
            'category_ids.required' => 'Please select at least one category.',
            'space_setups.required' => 'Please select at least one Space setup.',
        ]);

        // Check for duplicate booking
        $existing = Showroom_booking::where('buyer_id', $this->buyer_id)
            ->whereDate('visit_date', $this->visit_date)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existing) {
            session()->flash('alert', 'A booking already exists for this buyer on ' . date('F d, Y', strtotime($this->visit_date)));
            return;
        }

        // Create new booking
        Showroom_booking::create([
            'buyer_id' => $this->buyer_id,
            'contact_person' => $this->contact_person,
            'visit_date' => $this->visit_date,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'purpose' => $this->purpose,
            'preferred_studio' => $this->preferred_studio,
            'request_sample' => $this->request_sample,
            'designers' => $this->designers,
            'other_requirement' => $this->other_requirement,
            'category_ids' => json_encode($this->category_ids),
            'space_setups' => json_encode($this->space_setups),
            'hospitalities' => json_encode($this->hospitalities),
            'request_types' => json_encode($this->request_types),
            'request_by' => Auth::id(),
            'status' => 'pending',
        ]);

        session()->flash('success', 'Showroom Booking has been created successfully.');
        $this->resetInputFields();
        $this->isModalOpen = false;
    }


    public function edit($id){
        $booking = Showroom_booking::findOrFail($id);

        $this->bookingId = $booking->id;
        $this->buyer_id = $booking->buyer_id;
        $this->contact_person = $booking->contact_person;
        $this->booked_by = $booking->booked_by;
        $this->visit_date = $booking->visit_date;
        $this->start_time = $booking->start_time;
        $this->end_time = $booking->end_time;
        $this->purpose = $booking->purpose;
        $this->preferred_studio = $booking->preferred_studio;
        $this->request_sample = $booking->request_sample;
        $this->designers = $booking->designers;
        $this->other_requirement = $booking->other_requirement;
        $this->category_ids = json_decode($booking->category_ids, true) ?? [];
        $this->space_setups = json_decode($booking->space_setups, true) ?? [];
        $this->hospitalities = json_decode($booking->hospitalities, true) ?? [];
        $this->request_types = json_decode($booking->request_types, true) ?? [];

        $this->isModalOpen = true;
        $this->modalTitle = 'Edit Booking';
    }


    public function update(){
        $this->validate([
            'buyer_id' => 'required',
            'visit_date' => 'required|date|after_or_equal:today',
        ]);

        $booking = Showroom_booking::findOrFail($this->bookingId);

        // Check for duplicate approved booking
        $duplicate = Showroom_booking::where('buyer_id', $this->buyer_id)
            ->whereDate('visit_date', $this->visit_date)
            ->where('id', '!=', $this->bookingId)
            ->where('status', 'approved')
            ->first();

        if ($duplicate) {
            session()->flash('alert', 'An approved booking already exists for this buyer on ' . date('F d, Y', strtotime($this->visit_date)));
            return;
        }

        $booking->update([
            'buyer_id' => $this->buyer_id,
            'contact_person' => $this->contact_person,
            'visit_date' => $this->visit_date,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'purpose' => $this->purpose,
            'preferred_studio' => $this->preferred_studio,
            'request_sample' => $this->request_sample,
            'designers' => $this->designers,
            'other_requirement' => $this->other_requirement,
            'category_ids' => json_encode($this->category_ids),
            'space_setups' => json_encode($this->space_setups),
            'hospitalities' => json_encode($this->hospitalities),
            'request_types' => json_encode($this->request_types),
        ]);

        session()->flash('success', 'Showroom Booking has been updated successfully.');
        $this->resetInputFields();
        $this->isModalOpen = false;
    }


    public function delete($id){
        try{
            $booking = Showroom_booking::findOrFail($id);
            // dd($booking->category_showroom_bookings()->get());
            $booking->category_showroom_bookings()->delete();
            $booking->hospitality_showroom_bookings()->delete();
            $booking->request_type_showroom_bookings()->delete();
            $booking->showroom_booking_space_setups()->delete();

            $booking->delete();

            session()->flash('success', 'The Showroom Booking record has been deleted successfully.');
        }
        catch (ExceptionType $e) {
            session()->flash('error', $e->getMessage());
        }
    }


    public function open_statusModal($id){
        $this->showroom_booking_id = $id;
        $this->isStatusModalOpen = true;
    }

    public function open_viewModal($id){
        $this->showroom_booking_id = $id;
        $this->isViewModalOpen = true;
    }



    public function update_status($newStatus){
        $booking = Showroom_booking::findOrFail($this->showroom_booking_id);

        $data = ['status' => $newStatus];

        if ($newStatus === 'approved') {
            $data['approved_by'] = Auth::id();
            $data['approved_date'] = date('Y-m-d');
        } elseif ($newStatus === 'rejected') {
            $data['reject_by'] = Auth::id();
            $data['remark'] = $this->remark;
            $data['reject_date'] = date('Y-m-d');
        }

        $booking->update($data);

        session()->flash('success', 'Booking status updated.');
        $this->resetInputFields();
        $this->isStatusModalOpen = false;

        // Send email
        // if ($booking->email) {
        //     Mail::to($booking->email)->send(new SendingMail2Showroom($booking));
        // }
    }

}
