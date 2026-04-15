<?php


namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Space_setup;
use Illuminate\Support\Facades\Storage;

class SpaceSetupComponent extends Component
{
    use WithFileUploads;

    protected $listeners = ['delete'];

    public $space_setups, $name, $status, $buyerId;
    public $isEdit = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'status' => 'required',
    ];

    public function render()
    {
        $this->space_setups = Space_setup::all();
        return view('livewire.space-setup-component');
    }

    public function resetInputFields()
    {
        $this->name = '';
        $this->status = '';
        $this->buyerId = null;
        $this->isEdit = false;
    }

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'status' => 'required',
        ]);

        Space_setup::create([
            'name' => $this->name,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Department has been created successfully.');
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $dept = Space_setup::findOrFail($id);
        $this->name = $dept->name;
        $this->status = $dept->status;
        $this->buyerId = $dept->id;
        $this->isEdit = true;
    }


    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'status' => 'required',
        ]);

        // Find the floor to update
        $dept = Space_setup::findOrFail($this->buyerId);

        // Update the floor record
        $dept->update([
            'name' => $this->name,
            'status' => $this->status,
        ]);

        session()->flash('message', 'pace setup has been updated successfully.');
        $this->resetInputFields();
    }


    public function delete($id)
    {
        $floor = Space_setup::findOrFail($id);
        $floor->delete();
        session()->flash('message', 'Space setup deleted successfully.');
    }
}
