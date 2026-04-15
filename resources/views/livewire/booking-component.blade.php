<div>
    <section class="basic-elements">
        <div class="row">
            <div class="col-md-12">
                @if (session()->has('alert'))
                    <div class="alert bg-warning alert-icon-left alert-dismissible mb-2" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                        {{ session('alert') }}
                    </div>
                @endif
                @if (session()->has('success'))
                    <div class="alert bg-success alert-icon-left alert-dismissible mb-2" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                        {{ session('success') }}
                    </div>
                @endif
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="content-header-left col-md-6 col-12">
                                <h4 class="card-title pt-md-2">Records of booking <b>Rooms</b></h4>
                            </div>
                            @if(isEmployee()==false)
                                <div class="content-header-right col-md-6 col-12 mb-md-0">
                                    <button type="button" class="btn btn-outline-primary float-right" wire:click="$set('isModalOpen', true)"><i class="feather icon-plus"></i> Add new Booking</button>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <!-- Search Form -->
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <input type="text" wire:model.defer="room_no" class="form-control" placeholder="Enter Room Number">
                                </div>
                                <div class="col-md-4">
                                    <input type="date" wire:model.defer="booking_date" class="form-control" placeholder="Enter Booking Date">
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
                                            <th wire:click="sortBy('id')">
                                                # @if ($sortField === 'id')  {{ $sortDirection === 'asc' ? '▲' : '▼' }} @endif
                                            </th>
                                            <th>Room No</th>
                                            <th>Booking date</th>
                                            <th>Request by</th>
                                            {{--
                                            <th>Checked by</th>
                                            <th>Recommanded by</th> --}}
                                            <th>Processed by</th>
                                            <th>Status</th>
                                            @if(isEmployee()==false)
                                                <th class="text-right">Action</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($bookings as $key=>$item)
                                            <tr>
                                                <td>{{ $key+1 }}</td>
                                                <td>{{ $item->room->room_no}} <b>at</b> {{$item->room->floor->floor_no}}</td>
                                                <td>{{ date('F d, Y',strtotime($item->booking_date)) }}</td>
                                                <td>{!! '<b>Name:</b> '.$item->requester. ', <b>ID</b>: '.$item->empId.', <b>Phone</b>: '.$item->phone !!}  <span class="text-info">at</span> {{ date('F d, Y',strtotime($item->created_at)) }}
                                                </td>
                                                {{-- <td>{{ $item->checkBy ? $item->checkBy->name : '...' }}</td>
                                                <td>{{ $item->recommandBy ? $item->recommandBy->name : '...' }}</td>  --}}
                                                <td>
                                                    @if($item->approvedBy !=null)
                                                        {{ $item->approvedBy->name }} <span class="text-info">at</span> {{ date('F d, Y',strtotime($item->approved_date)) }}
                                                    @endif
                                                    @if($item->rejectBy !=null)
                                                        {{ $item->rejectBy->name }} <span class="text-danger">at</span> {{ date('F d, Y',strtotime($item->reject_date)) }}
                                                    @endif

                                                    @if($item->approvedBy ==null && $item->rejectBy ==null) <span class="text-warning">....</span> @endif
                                                </td>
                                                <td class="@if($item->status=='approved')text-success @else text-danger @endif"> {{$item->status}}</td>
                                                @if(isEmployee()==false)
                                                    <td class="text-right">
                                                        {{-- <button class="btn btn-warning btn-sm" wire:click="edit({{ $item->id }})"><i class="fa fa-edit"></i> Edit</button> --}}

                                                        @if(isAdmin() && $item->status =='pending')
                                                            <button class="btn btn-danger btn-sm" onclick="confirmDelete({{ $item->id }})" title="Delete Record"><i class="fa fa-trash"></i></button>
                                                        @endif

                                                        @if(isApprover() && $item->status =='pending')
                                                            <button class="btn btn-info btn-sm" wire:click="open_statusModal({{ $item->id }}, '{{ $item->booking_date}}')" title="Change Status"><i class="fa fa-exchange"></i></button>
                                                        @endif
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                        @if($bookings->count()<1)
                                            <tr>
                                                <td colspan="7" class="text-danger">No match found</td>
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
                    <div class="loading" style="display: none"></div>
                    @if (session()->has('alert'))
                        <div class="alert bg-warning alert-icon-left alert-dismissible mb-2" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                            {{ session('alert') }}
                        </div>
                    @endif
                    <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                        {{-- <div class="mb-2">
                            <input type="text" id="dateRangePicker" class="form-control" wire:model="dateRange" placeholder="Select Date Range">
                        </div> --}}
                        <div class="mb-2">
                            <label for="room_id" class="form-label">Choose Conference Room </label>
                            <select class="form-control" id="room_id" name="room_id" class="form-control" wire:model.defer="room_id" required>
                                <option value="">-- Select Conference Room  --</option>
                                @foreach($floors as $floor)
                                    <optgroup label="{{ $floor->floor_no }}">
                                        @foreach($floor->rooms as $room)
                                            <option value="{{ $room->id }}">{{ $room->room_no }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('room_id') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-2">
                            <label for="booking_date" class="form-label">Booking for</label>
                            <input type="date" id="booking_date" name="booking_date" class="form-control" wire:model.defer="booking_date" required>
                            @error('booking_date') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="$set('isModalOpen', false)">Close</button>
                            <button type="submit" class="btn btn-primary submitBtn" wire:loading.attr="disabled">
                                <span wire:loading.remove>{{ $isEdit ? 'Update data' : 'Check Booking' }}</span>
                                <span wire:loading>Working... </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    {{-- change booknig status  --}}
    <div class="modal fade text-left @if($isStatusModalOpen) show @endif" tabindex="-1" style="display: @if($isStatusModalOpen) block @else none @endif;">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title" id="myModalLabel18"><i class="fa fa-exchange"></i> Change status</h4>
              <button type="button" class="close" wire:click="$set('isStatusModalOpen', false)" >
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                @if (session()->has('alert'))
                    <div class="alert bg-warning alert-icon-left alert-dismissible mb-2" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                        {{ session('alert') }}
                    </div>
                @endif

                <form id="statusForm">
                    {{-- <div class="mb-2">
                        <input type="text" id="dateRangePicker" class="form-control" wire:model="dateRange" placeholder="Select Date Range">
                    </div> --}}
                    <div class="mb-2">
                        <label for="status" class="form-label">Choose room</label>
                        <select class="form-control" id="status" name="status" class="form-control" required>
                            <option value="">-- Select Status --</option>
                            <option value="rejected">Rejected</option>
                            <option value="approved">Approved</option>
                        </select>
                        @error('status') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    {{-- <div class="mb-3">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" class="form-control" wire:model="status" id="inlineRadio1" value="rejected" @if($status=='rejected')checked @endif>
                            <label class="form-check-label" for="inlineRadio1">Reject request</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" class="form-control" wire:model="status" id="inlineRadio2" value="approved" @if($status=='approved')checked @endif>
                            <label class="form-check-label" for="inlineRadio2">Approve request</label>
                        </div>
                        @error('status') <span class="text-danger">{{ $message }}</span> @enderror
                    </div> --}}


                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="$set('isStatusModalOpen', false)">Close</button>
                        {{-- <button type="submit" class="btn btn-primary submitBtn"> Update status</button> --}}
                        <button type="submit" class="btn btn-primary submitBtn" wire:loading.attr="disabled">
                            <span wire:loading.remove>Update status</span>
                            <span wire:loading>Updating..</span>
                        </button>
                    </div>
                </form>
            </div>

          </div>
        </div>
      </div>

    </div>


<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<script>
    $('#statusForm').on('submit', function(e){
        e.preventDefault();
        Livewire.emit('update_status', $('#status').val());
    });


    document.addEventListener("DOMContentLoaded", function () {
        flatpickr("#dateRangePicker", {
            mode: "range",
            dateFormat: "Y-m-d",
            onClose: function(selectedDates, dateStr, instance) {
                @this.set('dateRange', dateStr);
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        window.addEventListener('loading', event => {
            if(event.detail.state){
               $('.loading').css('display','block')
               $('.loading').html('Working...')
            }else{
                $('.loading').css('display','none')
            }
        });

        window.addEventListener('resetStatus', event => {
            $('#status').val('').trigger();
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

