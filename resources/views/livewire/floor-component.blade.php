<div>
    <div class="content-header row">
        <div class="content-header-left col-md-6 col-12 mb-2">
          <h3 class="content-header-title mb-0">Floors data</h3>
          <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/home">Home</a> </li>
                <li class="breadcrumb-item"><a href="#">Floors</a> </li>
              </ol>
            </div>
          </div>
        </div>
        <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
            <div class="btn-group float-md-right">
                @if(isEmployee()==false)
                    <button type="button" class="btn btn-outline-primary" wire:click="$set('isModalOpen', true)"><i class="feather icon-plus"></i> Add new</button>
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
                @if (session()->has('alert'))
                    <div class="alert bg-warning alert-icon-left alert-dismissible mb-2" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                        {{ session('alert') }}
                    </div>
                @endif
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Records of <b>floors</b></h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Photo</th>
                                            <th>Level No</th>
                                            <th> Total Room</th>
                                            @if(isEmployee()==false)
                                                <th class="text-right">Action</th>
                                            @endif

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($floors as $key=>$floor)
                                            <tr>
                                                <td>{{ $key+1 }}</td>
                                                <td>
                                                    @if ($floor->photo==null)
                                                        <span class="text-danger">x</span>
                                                    @else
                                                        <img src="{{ url('/storage/'.$floor->photo) }}" style="height:30px">
                                                    @endif
                                                </td>
                                                <td>{{ $floor->floor_no }}</td>
                                                <td> <b>{{ $floor->rooms()->count() }}</b> rooms</td>
                                                @if(isEmployee()==false)
                                                    <td class="text-right">
                                                        <button class="btn btn-warning btn-sm" wire:click="edit({{ $floor->id }})"><i class="fa fa-edit"></i> Edit</button>
                                                        <button class="btn btn-danger btn-sm" onclick="confirmDelete({{ $floor->id }})"><i class="fa fa-trash"></i> Delete</button>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                        @if ($floors->count() <1)
                                        <tr class="text-center text-danger">
                                            <td colspan="4"> No data available</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade @if($isModalOpen) show @endif" tabindex="-1" style="display: @if($isModalOpen) block @else none @endif;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{$modalTitle}}</h5>
                    <button type="button" class="btn-close" wire:click="$set('isModalOpen', false)" aria-label="Close">x</button>
                </div>
                <div class="modal-body">
                    <!-- Form inside Modal -->
                    <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                        <div class="mb-2">
                            <label for="floor_no" class="form-label">Floor Number</label>
                            <input type="text" id="floor_no" name="floor_no" class="form-control" wire:model="floor_no" required>
                            @error('floor_no') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-2 row">
                            <label for="photo" class="form-label col-12">Floor Photo</label>

                            <div class="col-10">
                                <input type="file" id="photo" name="photo" class="form-control" wire:model="photo">
                                @error('photo') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-2">
                                @if ($existingPhotoPath)
                                    <img src="{{ url('/storage/'.$existingPhotoPath) }}" style="height:40px" />
                                @endif
                            </div>
                        </div>



                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="$set('isModalOpen', false)">Close</button>
                            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Update data' : 'Save Data' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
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
