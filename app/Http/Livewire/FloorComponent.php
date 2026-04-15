<?php 


namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Floor;
use Illuminate\Support\Facades\Storage; // Add this import

class FloorComponent extends Component
{
    use WithFileUploads;
    protected $listeners = ['delete'];

    public $floors, $floor_no, $photo, $existingPhotoPath, $floorId, $modalTitle='Add new Floor';
    public $isEdit = false, $isModalOpen = false;

    protected $rules = [
        'floor_no' => 'required|string|max:255',
        'photo' => 'nullable|image|max:10240', // Make photo optional, but if provided, it must be an image (10MB max size)
    ];

    public function render()
    {
        $this->floors = Floor::all();
        return view('livewire.floor-component');
    }

    public function resetInputFields()
    {
        $this->floor_no = ''; // Reset floor_no, not title
        $this->photo = null;   // Reset photo to null
        $this->floorId = null;
        $this->isEdit = false;
    }

    public function store()
    {
        // Validate only if photo is provided
        if ($this->photo) {
            $this->validate([
                'floor_no' => 'required|string|max:255',
                'photo' => 'nullable|image|max:10240', // Image validation if photo is uploaded
            ]);
        } else {
            $this->validate([
                'floor_no' => 'required|string|max:255',
            ]);
        }

        // Handle photo upload only if a photo is provided
        $photoPath = $this->photo ? $this->photo->store('photos', 'public') : null;

        Floor::create([
            'floor_no' => $this->floor_no, // Store floor_no as provided
            'photo' => $photoPath,          // Photo is optional, store it only if available
        ]);

        session()->flash('message', 'Floor has been created successfully.');
        $this->resetInputFields();
        $this->isModalOpen = false;
    }

    public function edit($id)
    {
        $floor = Floor::findOrFail($id);
        $this->floorId = $floor->id;
        $this->floor_no = $floor->floor_no;

        // Keep $this->photo null so that no validation is triggered on the existing photo
        $this->photo = null;
        $this->existingPhotoPath = $floor->photo;
        $this->isEdit = true;
        $this->isModalOpen = true;
        $this->modalTitle = 'Edit floor info';
    }


    public function update()
    {
        // Always validate floor_no field
        $validatedData = $this->validate([
            'floor_no' => 'required|string|max:255',
        ]);

        // Only validate the photo if it's uploaded
        if ($this->photo) {
            $this->validate([
                'photo' => 'nullable|image|max:10240', // Validate as image only if uploaded
            ]);
        }

        // Find the floor to update
        $floor = Floor::findOrFail($this->floorId);

        // Store the photo if a new one is uploaded, otherwise keep the existing one
        $photoPath = $this->photo ? $this->photo->store('photos', 'public') : $floor->photo;

        // Update the floor record
        $floor->update([
            'floor_no' => $this->floor_no,
            'photo' => $photoPath, // Only update the photo if a new one is uploaded
        ]);

        session()->flash('message', 'Floor info has been updated successfully.');
        $this->resetInputFields();
        $this->isModalOpen = false;
    }


    





    public function delete($id)
    {
        $floor = Floor::findOrFail($id);
        if($floor->rooms()->count() > 0){
            session()->flash('alert', 'The floor has one/more room assigned');
        }else{
            if ($floor->photo) {
                Storage::disk('public')->delete($floor->photo); // Use Storage to delete the photo file
            }
    
            $floor->delete();
            session()->flash('message', 'Floor deleted successfully.');
        }
    }
}
