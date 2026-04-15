<div>
    <div class="content-header row">
        <div class="content-header-left col-md-6 col-12 mb-2">
          <h3 class="content-header-title mb-0">Users data-table</h3>
          <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/home">Home</a> </li>
                <li class="breadcrumb-item"><a href="#">users</a> </li>
              </ol>
            </div>
          </div>
        </div>
        <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
            <div class="btn-group float-md-right">
                @if(isEmployee()==false)
                    <button type="button" class="btn btn-outline-primary" wire:click="openModal()"><i class="feather icon-plus"></i> Add new</button>
                @endif
            </div>
        </div>
    </div>
    
    <section class="basic-elements">
        <div class="row">
            <div class="col-md-12">
                @if (session()->has('message'))
                    <div class="alert bg-success alert-icon-left alert-dismissible mb-2" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                        {{ session('message') }}
                    </div>
                @endif
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Records of <b>Users</b></h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Photo</th>
                                            <th>User Name</th>
                                            <th>Role</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Department</th>
                                            <th>Designation</th>
                                            @if(isEmployee()==false)
                                                <th class="text-right">Action</th>
                                            @endif
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                       @foreach ($users as $key=>$item)
                                           <tr>
                                            <td>{{$key+1}}</td>
                                            <td>
                                                @if($item->photo==null) <span class="text-danger">x</span> @else <img src="/storage/{{$item->photo}}" style="height:30px"> @endif</td>
                                            <td>{{$item->name}}</td>
                                            <td>{{ implode(', ', $item->roles->pluck('title')->toArray()) }}</td>
                                            <td>{{$item->email}}</td>
                                            <td>{{$item->phone}}</td>
                                            <td>{{$item->dept}}</td>
                                            <td>{{$item->designation}}</td>
                                            @if(isEmployee()==false)
                                                <td class="text-right">
                                                    <button class="btn btn-warning btn-sm" wire:click="edit({{ $item->id }})"><i class="fa fa-edit"></i> Edit</button>
                                                    <button class="btn btn-danger btn-sm" onclick="confirmDelete({{ $item->id }})"><i class="fa fa-trash"></i> Delete</button>
                                                </td>
                                            @endif
                                           </tr>
                                       @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <div class="modal fade text-left @if($isModalOpen) show @endif" id="large" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true" style="display: @if($isModalOpen) block @else none @endif;"> 
        <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title" id="myModalLabel17">{{$modalTitle}}</h4>
              <button type="button" class="close" wire:click="$set('isModalOpen', false)"> <span aria-hidden="true">&times;</span> </button>
            </div>
            <div class="modal-body">
                <div class="loading" style="display: none"></div>
                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">

                    <div class="mb-1">
                        <label class="form-label">Select Roles</label>
                        <div class="form-check bg-light-info">
                            @foreach($allRoles as $item)
                                <label class="form-check-label p-1">
                                    <input type="checkbox" class="form-check-input" wire:model="roles" value="{{ $item->id }}">
                                    {{ $item->title }}
                                </label><br>
                            @endforeach
                        </div>
                        @error('roles') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-1 row">
                        <div class="col-md-6">
                            <label for="name" class="form-label">User Name</label>
                            <input type="text" id="name" name="name" class="form-control" wire:model="name" required>
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="employee_id" class="form-label">Employee ID</label>
                            <input type="text" id="employee_id" name="employee_id" class="form-control" wire:model="employee_id" required>
                            @error('employee_id') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-1 row">
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" id="email" class="form-control" wire:model="email">
                            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone No</label>
                            <input type="text" id="email" class="form-control" wire:model="phone">
                            @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>


                    <div class="mb-1 row">
                        <div class="col-md-6">
                            <label for="dept" class="form-label">Department</label>
                            <select id="dept" name="dept" class="form-control" wire:model="dept" required>
                                <option value="">Choose Department</option>
                                @foreach ($departmetns as $item)
                                    <option @if($dept==$item->name)selected @endif>{{$item->name}}</option>
                                @endforeach
                            </select>
                            @error('dept') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="designation" class="form-label">Designation</label>
                            <select id="designation" name="designation" class="form-control" wire:model="designation" required>
                                <option value="">Choose Designation</option>
                                @foreach ($designations as $item)
                                    <option @if($designation==$item->name)selected @endif>{{$item->name}}</option>
                                @endforeach
                            </select>
                            @error('designation') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    
                    @if ($isEdit==false)
                        <div class="mb-2">
                            <label for="password" class="form-label">Password (for login purpose)</label>
                            <input type="password" id="password" class="form-control" wire:model="password">
                            @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    @endif

                    <div class="mb-1 row">
                        <div class="col-md-8">
                            <label for="photo" class="form-label">User Photo</label>
                            <input type="file" id="photo" class="form-control" wire:model="photo">
                            @error('photo') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="pt-2 col-md-3">
                            @if ($existingPhoto)
                                Photo Preview: <img src="/storage/{{ $existingPhoto}}" style="height:50px" />
                            @endif
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="$set('isModalOpen', false)">Close</button>
                        <button type="submit" class="btn btn-primary submitBtn">{{ $isEdit ? 'Update data' : 'Save Data' }}</button>
                    </div>
                </form>
            </div>

          </div>
        </div>
    </div>

</div>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        window.addEventListener('loading', event => {
            if(event.detail.state){
               $('.loading').css('display','block')
               $('.loading').html('Working...')
            }else{
                $('.loading').css('display','none')
            }
        });
    });

    function confirmDelete(id) {
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.emit('delete', id);
            }
        });
    }
</script>

