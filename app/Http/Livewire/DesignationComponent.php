<?php 


namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Designation;
use Illuminate\Support\Facades\Storage;

class DesignationComponent extends Component
{
    use WithFileUploads;

    protected $listeners = ['delete'];

    public $designations, $name, $status, $deptId;
    public $isEdit = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'status' => 'required',
    ];

    public function render()
    {
        $this->designations = Designation::all();
        return view('livewire.designation-component');
    }

    public function resetInputFields()
    {
        $this->name = ''; 
        $this->status = '';  
        $this->deptId = null;
        $this->isEdit = false;
    }

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'status' => 'required', 
        ]);

        Designation::create([
            'name' => $this->name,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Designation has been created successfully.');
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $dept = Designation::findOrFail($id);
        $this->deptId = $dept->id;
        $this->name = $dept->name;
        $this->status = $dept->status;
        $this->isEdit = true;
    }


    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'status' => 'required', 
        ]);

        // Find the floor to update
        $dept = Designation::findOrFail($this->deptId);

        // Update the floor record
        $dept->update([
            'name' => $this->name,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Designation has been updated successfully.');
        $this->resetInputFields();
    }


    public function delete($id)
    {
        $floor = Designation::findOrFail($id);
        $floor->delete();
        session()->flash('message', 'Designation deleted successfully.');
    }
}
