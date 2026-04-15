<?php


namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Request_type;
use Illuminate\Support\Facades\Storage;

class RequestTypeComponent extends Component
{
    use WithFileUploads;

    protected $listeners = ['delete'];

    public $request_types , $name, $status, $reqTypeId;
    public $isEdit = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'status' => 'required',
    ];

    public function render()
    {
        $this->request_types = Request_type::all();
        return view('livewire.request-type-component');

    }

    public function resetInputFields()
    {
        $this->name = '';
        $this->status = '';
        $this->reqTypeId = '';
        $this->isEdit = false;
    }

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'status' => 'required',
        ]);

        Request_type::create([
            'name' => $this->name,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Request_type has been created successfully.');
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $dept = Request_type::findOrFail($id);
        $this->name = $dept->name;
        $this->status = $dept->status;
        $this->reqTypeId = $dept->id;
        $this->isEdit = true;
    }


    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'status' => 'required',
        ]);

        // Find the floor to update
        $dept = Request_type::findOrFail($this->reqTypeId);

        // Update the floor record
        $dept->update([
            'name' => $this->name,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Request_type has been updated successfully.');
        $this->resetInputFields();
    }


    public function delete($id)
    {
        $floor = Request_type::findOrFail($id);
        $floor->delete();
        session()->flash('message', 'Request_type deleted successfully.');
    }
}
