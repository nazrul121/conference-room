<?php 


namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Department;
use App\Models\Designation;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Storage; // Add this import
use Illuminate\Support\Facades\Hash;

class UserComponent extends Component
{
    use WithFileUploads;
    protected $listeners = ['delete'];

    public $allRoles,$departmetns, $designations, $users,$type, $name, $email, $phone, $employee_id, $dept, $designation, $password,
    $photo, $existingPhoto, $userId, $modalTitle='Add new user';
    public $isEdit = false, $isModalOpen = false;
    public $roles = [];

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required',
        'phone' => 'required',
        'employee_id' => 'required',
        'dept' => 'required',
        'designation' => 'required',
        'password' => 'required',
        'photo' => 'nullable|image|max:10240',
        'status'=>'required'
    ];

    public function render()
    {
        $this->allRoles = Role::all();
        $this->users = User::all();
        $this->departmetns = Department::all();
        $this->designations = Designation::all();
        return view('livewire.user-component');
    }

    public function resetInputFields()
    {
        $this->type = null;
        $this->name = null;
        $this->email = null;
        $this->phone = null;   
        $this->employee_id = null;  
        $this->dept = null;  
        $this->designation = null;  
        $this->photo = null; 
        $this->userId = null;
        $this->password = null;
        $this->isEdit = false;
        $this->roles = [];
    }

    public function store()
    {
        // Validate only if photo is provided
       
        $validatedData = $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|unique:users,phone',
            'employee_id' => 'required|unique:users,employee_id',
            'dept' => 'required|string|max:100',
            'designation' => 'required|string|max:100',
            'password' => 'required|min:6',
            'photo' => 'nullable|image|max:10240', 
            'roles' => 'required|array|min:1', 

        ]);
    
        // Handle photo upload only if a photo is provided
        $photoPath = $this->photo ? $this->photo->store('photos/users', 'public') : null;

        $user = User::create([
            'name' => $this->name, 
            'email' => $this->email, 
            'phone' => $this->phone,
            'employee_id' => $this->employee_id,    
            'dept' => $this->dept,    
            'designation' => $this->designation,    
            'password' => Hash::make($this->password),    
            'photo' => $photoPath,    
        ]);

        $user->roles()->attach($this->roles);

        session()->flash('message', 'User has been created successfully.');
        $this->resetInputFields();
        $this->isModalOpen = false;
    }

    function openModal(){
        $this->resetInputFields();
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $this->dispatchBrowserEvent('loading', ['state' => true]);
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->type = $user->type;
        $this->phone =$user->phone;
        $this->email =$user->email;
        $this->employee_id =$user->employee_id;
        $this->dept =$user->dept;
        $this->designation =$user->designation;
        $this->roles = $user->roles()->pluck('roles.id')->toArray();
        // Keep $this->photo null so that no validation is triggered on the existing photo
        $this->photo = null;
        $this->existingPhoto = $user->photo;
        $this->isEdit = true;
        $this->isModalOpen = true;
        $this->modalTitle = 'Edit user info';
        $this->dispatchBrowserEvent('loading', ['state' => false]);
    }


    public function update()
    {
        $validatedData = $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$this->userId,
            'phone' => 'required|unique:users,phone,'.$this->userId,
            'employee_id' => 'required|unique:users,employee_id,'.$this->userId,
            'dept' => 'required|string|max:100',
            'designation' => 'required|string|max:100',
            'photo' => 'nullable|image|max:10240', // 10MB max
        ]);
    
        // Handle photo upload only if a photo is provided
        $photoPath = $this->photo ? $this->photo->store('photos/users', 'public') : null;

        // Find the room to update
        $user = User::findOrFail($this->userId);

        // Update the floor record
        $user->update([
            'name' => $this->name, 
            'email' => $this->email, 
            'phone' => $this->phone,
            'employee_id' => $this->employee_id,    
            'dept' => $this->dept,    
            'designation' => $this->designation,     
            'photo' => $photoPath,    
        ]);
        $user->roles()->sync($this->roles);
        session()->flash('message', 'The user info has been updated successfully.');
        $this->resetInputFields();
        $this->isModalOpen = false;
    }



    public function delete($id)
    {
        $user = User::findOrFail($id);
        // Optionally, delete the photo file from storage
        if ($room->photo) {
            Storage::disk('public')->delete($room->photo); // Use Storage to delete the photo file
        }
        
        $user->delete();
        session()->flash('message', 'The user deleted successfully.');
    }
}
