<?php 


namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Room;
use App\Models\Floor;
use Illuminate\Support\Facades\Storage; // Add this import

class RoomComponent extends Component
{
    use WithFileUploads;
    protected $listeners = ['delete'];

    public $rooms,$floors, $room_no, $floor_id, $photo, $status, $existingPhotoPath, $roomId, $modalTitle='Add new Room';
    public $isEdit = false, $isModalOpen = false;

    protected $rules = [
        'room_no' => 'required|string|max:255',
        'floor_id' => 'required',
        'photo' => 'nullable|image|max:10240',
        'status'=>'required'
    ];

    public function render()
    {
        $this->rooms = Room::all();
        $this->floors = Floor::all();
        return view('livewire.room-component');
    }

    public function resetInputFields()
    {
        $this->status = '';
        $this->floor_id = '';
        $this->room_no = '';
        $this->photo = null;   // Reset photo to null
        $this->roomId = null;
        $this->isEdit = false;
    }

    public function store()
    {
        // Validate only if photo is provided
        if ($this->photo) {
            $this->validate([
                'room_no' => 'required|string|max:255',
                'floor_id' => 'required',
                'photo' => 'nullable|image|max:10240',
                'status'=>'required'
            ]);
        } else {
            $this->validate([
                'room_no' => 'required|string|max:255',
                'floor_id' => 'required',
                'status'=>'required'
            ]);
        }

        // Handle photo upload only if a photo is provided
        $photoPath = $this->photo ? $this->photo->store('photos', 'public') : null;

        Room::create([
            'room_no' => $this->room_no, 
            'floor_id' => $this->floor_id, 
            'status' => $this->status,          // Photo is optional, store it only if available
            'photo' => $photoPath,          // Photo is optional, store it only if available
        ]);

        session()->flash('message', 'Room has been created successfully.');
        $this->resetInputFields();
        $this->isModalOpen = false;
    }

    public function edit($id)
    {
        $this->dispatchBrowserEvent('loading', ['state' => true]);
        $room = Room::findOrFail($id);
        $this->roomId = $room->id;
        $this->room_no = $room->room_no;
        $this->floor_id = $room->floor_id;
        $this->status =$room->status;
        // Keep $this->photo null so that no validation is triggered on the existing photo
        $this->photo = null;
        $this->existingPhotoPath = $room->photo;
        $this->isEdit = true;
        $this->isModalOpen = true;
        $this->modalTitle = 'Edit room info';
        $this->dispatchBrowserEvent('loading', ['state' => false]);
    }


    public function update()
    {
        $validatedData = $this->validate([
            'room_no' => 'required|string|max:255',
            'floor_id' => 'required',
            'status' => 'required'
        ]);

        // Only validate the photo if it's uploaded
        if ($this->photo) {
            $this->validate([
                'photo' => 'nullable|image|max:10240', // Validate as image only if uploaded
            ]);
        }

        // Find the room to update
        $room = Room::findOrFail($this->roomId);

        // Store the photo if a new one is uploaded, otherwise keep the existing one
        $photoPath = $this->photo ? $this->photo->store('photos', 'public') : $room->photo;

        // Update the floor record
        $room->update([
            'room_no' => $this->room_no,
            'floor_id' => $this->floor_id,
            'photo' => $photoPath, 
            'status' => $this->status,  
        ]);

        session()->flash('message', 'The room info has been updated successfully.');
        $this->resetInputFields();
        $this->isModalOpen = false;
    }


    


    public function delete($id)
    {
        $room = Room::findOrFail($id);
        // Optionally, delete the photo file from storage
        if ($room->photo) {
            Storage::disk('public')->delete($room->photo); // Use Storage to delete the photo file
        }
        
        $room->delete();
        session()->flash('message', 'Floor deleted successfully.');
    }
}
