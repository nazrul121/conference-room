<?php


namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class CategoryComponent extends Component
{
    use WithFileUploads;

    protected $listeners = ['delete'];

    public $categories, $name, $status, $catId;
    public $isEdit = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'status' => 'required',
    ];

    public function render()
    {
        $this->categories = Category::all();
        return view('livewire.category-component');
    }

    public function resetInputFields()
    {
        $this->name = '';
        $this->status = '';
        $this->catId = '';
        $this->isEdit = false;
    }

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'status' => 'required',
        ]);

        Category::create([
            'name' => $this->name,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Category has been created successfully.');
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $dept = Category::findOrFail($id);
        $this->name = $dept->name;
        $this->catId = $dept->id;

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
        $dept = Category::findOrFail($this->catId);

        // Update the floor record
        $dept->update([
            'name' => $this->name,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Category has been updated successfully.');
        $this->resetInputFields();
    }


    public function delete($id)
    {
        $floor = Category::findOrFail($id);
        $floor->delete();
        session()->flash('message', 'Category deleted successfully.');
    }
}
