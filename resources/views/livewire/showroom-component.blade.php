<div>
    <section class="basic-elements">
        <div class="row">
            <div class="col-md-12">
                {{-- Alerts --}}
                @if (session()->has('alert'))
                    <div class="alert bg-warning alert-dismissible mb-2" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                        {{ session('alert') }}
                    </div>
                @endif

                @if (session()->has('success'))
                    <div class="alert bg-success alert-dismissible mb-2" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="content-header-left col-md-6 col-12">
                                <h4 class="card-title pt-md-2">Records of <b>Showroom</b> booking</h4>
                            </div>
                            @if(!isEmployee())
                                <div class="content-header-right col-md-6 col-12 mb-md-0">
                                    {{-- <button type="button" class="btn btn-outline-primary float-right"
                                        wire:click="$set('isModalOpen', true)">
                                        <i class="feather icon-plus"></i> Add new Booking
                                    </button> --}}
                                    <a href="{{ route('showroom-booking') }}" class="btn btn-outline-primary float-right">
                                        <i class="feather icon-plus"></i> Add new Booking
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="card-content">
                        <div class="card-body">
                            {{-- Search Form --}}
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <select wire:model.defer="buyer_id" class="form-control">
                                        <option value="">Search Buyer</option>
                                        @foreach ($buyers as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <input type="date" wire:model.defer="visit_date" class="form-control"
                                        placeholder="Enter Visiting Date">
                                </div>
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-info text-white" wire:click="search"
                                        wire:loading.attr="disabled">
                                        <span wire:loading.remove>Search</span>
                                        <span wire:loading>Searching...</span>
                                    </button>
                                </div>
                            </div>

                            {{-- Bookings Table --}}
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th wire:click="sortBy('id')" style="cursor:pointer">
                                                # @if ($sortField === 'id') {{ $sortDirection === 'asc' ? '▲' : '▼' }} @endif
                                            </th>
                                            <th>Buyer</th>
                                            <th>Visit Date</th>
                                            <th>Purpose</th>
                                            <th>Booked By</th>
                                            <th>Processed By</th>
                                            <th>Status</th>
                                            @if(!isEmployee())
                                                <th class="text-right">Action</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($showroomBookings as $key => $item)
                                            <tr>
                                                <td>{{ $showroomBookings->firstItem() + $key }}</td>
                                                <td>{{ $item->buyer->name ?? 'N/A' }}</td>
                                                <td>{{ date('F d, Y', strtotime($item->visit_date)) }}</td>
                                                <td>{!! nl2br(e($item->purpose)) !!}</td>
                                                <td>{{ $item->booked_by ?? '...' }}</td>
                                                <td>
                                                    @if($item->approved_by)
                                                        {{ $item->approvedBy->name ?? '...' }}
                                                    @elseif($item->reject_by)
                                                        {{ $item->rejectBy->name ?? '...' }}
                                                    @else
                                                        <span class="text-warning">Pending</span>
                                                    @endif
                                                </td>
                                                <td class="@if($item->status == 'approved') text-success @else text-danger @endif">
                                                    {{ ucfirst($item->status) }}

                                                    @if($item->status == 'rejected')
                                                        <br/><span class="text-warning">{{$item->remark}}</span>
                                                    @endif
                                                </td>
                                                @if(!isEmployee())
                                                    <td class="text-right">
                                                        @if(isAdmin() && $item->status == 'pending')
                                                            <button class="btn btn-danger btn-sm"
                                                                onclick="confirmDelete({{ $item->id }})">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        @endif
                                                        @if(isApprover() && $item->status == 'pending')
                                                            <button class="btn btn-info btn-sm"
                                                                wire:click="open_statusModal({{ $item->id }}, '{{ $item->visit_date }}')">
                                                                <i class="fa fa-exchange"></i>
                                                            </button>
                                                        @endif

                                                        <button class="btn btn-success btn-sm"
                                                            wire:click="open_viewModal({{ $item->id }})">
                                                            <i class="fa fa-eye"></i>
                                                        </button>

                                                    </td>
                                                @endif

                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center text-danger">No records found</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>

                                {{-- Pagination --}}
                                <div class="mt-2">
                                    {{ $showroomBookings->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- view details modal --}}
    <div class="modal fade @if($isViewModalOpen)show @endif" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel1" style="display: @if($isViewModalOpen) block @else none @endif;" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <section class="contact-form">
                    <form id="form-add-contact" class="contact-input">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel1">Showroom booking detila</h5>
                            <button type="button" class="close" wire:click="$set('isViewModalOpen', false)">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            @if ($showroom_booking_id)
                                @php
                                    $showroom_booking = \App\Models\Showroom_booking::find($showroom_booking_id);
                                @endphp
                                <table class="table table-bordered">
                                    <tr>
                                        <td><b>Buyer:</b></td>
                                        <td>{{ $showroom_booking->buyer->name }}</td>
                                    </tr>
                                    <tr>
                                        <td> <b>Contact Person:</b></td>
                                        <td> {{ $showroom_booking->contact_person }}</td>
                                    </tr>
                                    <tr>
                                        <td> <b>Categories:</b></td>
                                        <td> {{$showroom_booking->categories->pluck('name')->implode(', ') }}</td>
                                    </tr>
                                    <tr>
                                        <td> <b>Request Types:</b></td>
                                        <td> {{ $showroom_booking->request_types->pluck('name')->implode(', ') }}</td>
                                    </tr>
                                    <tr>
                                        <td> <b>Setup Needed:</b></td>
                                        <td> {{ $showroom_booking->space_setups->pluck('name')->implode(', ') }}</td>
                                    </tr>
                                    <tr>
                                        <td> <b> Hospitalities</b></td>
                                        <td> {{ $showroom_booking->hospitalities->pluck('name')->implode(', ') }}</td>
                                    </tr>
                                    {{-- <tr>
                                        <td> <b>Studio:</b></td>
                                        <td> {{ $showroom_booking->preferred_studio  }}</td>
                                    </tr>
                                    <tr>
                                        <td> <b>Request Sample:</b></td>
                                        <td> {{ $showroom_booking->sample_range  }}</td>
                                    </tr>
                                    <tr>
                                        <td> <b>Designers:</b></td>
                                        <td> {{ $showroom_booking->resp_designers  }}</td>
                                    </tr>
                                    <tr>
                                        <td> <b>Other Requirements:</b></td>
                                        <td> {{ $showroom_booking->other_requirements  }}</td>
                                    </tr> --}}
                                    <tr>
                                        <td> <b>Location:</b></td>
                                        <td> {{ $showroom_booking->location  }}</td>
                                    </tr>
                                    <tr>
                                        <td> <b>Time Range:</b></td>
                                        <td>  {{ date('g:i A', strtotime($showroom_booking->start_time)) }} to {{ date('g:i A', strtotime($showroom_booking->end_time)) }} </td>
                                    </tr>
                                    <tr>
                                        <td> <b>Status </b></td>
                                        <td class="@if($item->status == 'approved') text-success @else text-danger @endif">
                                            {{ ucfirst($item->status) }}
                                            @if($showroom_booking->approved_by)
                                               by {{ $showroom_booking->approvedBy->name ?? '...' }}
                                            @elseif($showroom_booking->reject_by)
                                                by {{ $showroom_booking->rejectBy->name ?? '...' }}
                                            @else @endif
                                        </td>
                                    </tr>

                                </table>

                           @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="$set('isViewModalOpen', false)">Close</button>
                        </div>
                    </form>
                </section>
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
                    <div class="mb-2">
                        <label for="status" class="form-label">Choose Status</label>
                        <select class="form-control" id="status" name="status" class="form-control" required>
                            <option value="">-- Select Status --</option>
                            <option value="rejected">Rejected</option>
                            <option value="approved">Approved</option>
                        </select>
                        @error('status') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3" style="display: {{ $isReject ? 'block' : 'none' }};">
                        <label for="remark" class="form-label">Remarks</label>
                        <input type="text" id="remark" name="remark" class="form-control" wire:model="remark" required>
                        @error('remark') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>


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

</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<script>
    $('#statusForm').on('submit', function(e){
        e.preventDefault();
        Livewire.emit('update_status', $('#status').val());
    });

    $('#status').on('change', function(){
        let status = $(this).val();
        Livewire.emit('show_remark', status === 'rejected');
    })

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
