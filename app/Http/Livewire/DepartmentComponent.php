<?php 


namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Department;
use Illuminate\Support\Facades\Storage; 

class DepartmentComponent extends Component
{
    use WithFileUploads;

    protected $listeners = ['delete'];

    public $departments, $name, $status, $deptId;
    public $isEdit = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'status' => 'required',
    ];

    public function render()
    {
        $this->departments = Department::all();
        return view('livewire.department-component');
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

        Department::create([
            'name' => $this->name,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Department has been created successfully.');
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $dept = Department::findOrFail($id);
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
        $dept = Department::findOrFail($this->deptId);

        // Update the floor record
        $dept->update([
            'name' => $this->name,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Department has been updated successfully.');
        $this->resetInputFields();
    }


    public function delete($id)
    {
        $floor = Department::findOrFail($id);
        $floor->delete();
        session()->flash('message', 'Department deleted successfully.');
    }
}
