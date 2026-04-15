<?php


namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Hospitality;
use Illuminate\Support\Facades\Storage;

class HospitalityComponent extends Component
{
    use WithFileUploads;

    protected $listeners = ['delete'];

    public $hospitalities, $name, $status, $buyerId;
    public $isEdit = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'status' => 'required',
    ];

    public function render()
    {
        $this->hospitalities = Hospitality::all();
        return view('livewire.hospitality-component');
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

        Hospitality::create([
            'name' => $this->name,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Hospitality has been created successfully.');
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $dept = Hospitality::findOrFail($id);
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
        $dept = Hospitality::findOrFail($this->buyerId);

        // Update the floor record
        $dept->update([
            'name' => $this->name,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Hospitality has been updated successfully.');
        $this->resetInputFields();
    }


    public function delete($id)
    {
        $floor = Hospitality::findOrFail($id);
        $floor->delete();
        session()->flash('message', 'Hospitality deleted successfully.');
    }
}
