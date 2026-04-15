<div>
    <div class="content-header row">
        <div class="content-header-left col-md-6 col-12 mb-2">
          <h3 class="content-header-title mb-0">Buyers  data</h3>
          <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/home">Home</a> </li>
                <li class="breadcrumb-item"><a href="#">Buyers</a> </li>
              </ol>
            </div>
          </div>
        </div>
        <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
            <div class="btn-group float-md-right">

            </div>
        </div>
    </div>

    <section class="basic-elements">
        <div class="row">
            <div class="col-md-8">
                @if (session()->has('message'))
                    <div class="alert bg-success alert-icon-left alert-dismissible mb-2" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                        {{ session('message') }}
                    </div>
                @endif
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Records of <b>Buyers</b></h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                             <!-- Search Form -->
                            <div class="row mb-3">
                                <div class="col-md-4">
                                   <input type="text" wire:model.defer="search" class="form-control" placeholder="Search Buyer">
                                </div>
                                <div class="col-md-4">
                                    {{-- <button wire:click="search" class="btn btn-primary">Search</button> --}}
                                    <button type="button" wire:click="search" class="btn btn-info text-white" wire:loading.attr="disabled">
                                        <span wire:loading.remove>Search</span>
                                        <span wire:loading>Searching... </span>
                                    </button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Buyer Name</th>
                                            <th>Status</th>
                                            @if(isEmployee()==false)
                                                <th class="text-right">Action</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($buyers as $key=>$dept)
                                            <tr>
                                                <td>{{ $key+1 }}</td>
                                                <td>{{ $dept->name }}</td>
                                                <td class="@if($dept->status=='active')text-success @else text-danger @endif">{{ $dept->status }}</td>
                                                @if(isEmployee()==false)
                                                    <td class="text-right">
                                                        <button class="btn btn-warning btn-sm" wire:click="edit({{ $dept->id }})"><i class="fa fa-edit"></i> Edit</button>
                                                        <button class="btn btn-danger btn-sm" onclick="confirmDelete({{ $dept->id }})">
                                                            <i class="fa fa-trash"></i> Delete
                                                        </button>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                        @if ($buyers->count() <1)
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

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"> Add new <b>buyer</b></h4> <hr>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Buyer name</label>
                                    <input type="text" id="name" name="name" class="form-control" wire:model="name" required>
                                    @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="mb-3">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" class="form-control" wire:model="status" id="inlineRadio1" value="active" @if($status=='active')checked @endif>
                                        <label class="form-check-label" for="inlineRadio1">Publish</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" class="form-control" wire:model="status" id="inlineRadio2" value="inactive" @if($status=='inactive')checked @endif>
                                        <label class="form-check-label" for="inlineRadio2">Unpublish</label>
                                    </div>
                                    @error('status') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="modal-footer">
                                    @if(isEmployee()==false)
                                        <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Update data' : 'Save Data' }}</button>
                                    @endif

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
