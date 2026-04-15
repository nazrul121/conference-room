<?php


namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Buyer;
use Illuminate\Support\Facades\Storage;

class BuyerComponent extends Component
{
    use WithFileUploads;

    protected $listeners = ['delete'];

    public $name, $status, $buyerId;
    public $isEdit = false;

    public $search;
    public $loading = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'status' => 'required',
    ];

    public function render()
    {
        // Execute the search here so it filters every time $search changes
        $buyers = Buyer::when($this->search, function($query) {
            $query->where('name', 'LIKE', '%' . $this->search . '%');
        })->get();

        return view('livewire.buyer-component', [
            'buyers' => $buyers
        ]);
    }

    public function resetInputFields()
    {
        $this->name = '';
        $this->status = '';
        $this->buyerId = null;
        $this->isEdit = false;
    }

    public function search()
    {
        $this->loading = true;
        $this->buyers = Buyer::where('name', 'LIKE', '%' . $this->search . '%')->get();

        $this->loading = false;
    }

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'status' => 'required',
        ]);

        Buyer::create([
            'name' => $this->name,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Department has been created successfully.');
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $dept = Buyer::findOrFail($id);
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
        $dept = Buyer::findOrFail($this->buyerId);

        // Update the floor record
        $dept->update([
            'name' => $this->name,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Buyer has been updated successfully.');
        $this->resetInputFields();
    }


    public function delete($id)
    {
        $floor = Buyer::findOrFail($id);
        $floor->delete();
        session()->flash('message', 'Buyer deleted successfully.');
    }
}
