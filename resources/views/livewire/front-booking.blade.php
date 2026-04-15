<div>
    <section id="features" class="features-section">
        <div class="container">
          <div class="row mt-md-2">
            <div class="col-md-8 offset-md-2">
              <div class="feature-card shadow" style="background-color: rgb(255 255 255 / 94%) !important">

                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a href="{{ route('showroom-booking') }}" class="text-decoration-none"><button class="nav-link">
                            <span class="text-dark"> &nbsp; &nbsp; Showroom Bookings &nbsp; &nbsp; </span></button></a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a href="{{ route('conference-room-booking') }}" class="text-decoration-none">
                            <button class="nav-link active" style="background:rgba(0,0,0,0.1);border-top-left-radius: 7px;border-top-right-radius: 7px;">
                            <span class="text-dark"> &nbsp; &nbsp; Conference Room Bookings &nbsp; &nbsp; </span></button>
                        </a>
                    </li>
                </ul>

                <h3 class="pt-4">Conference Room Bookings</h3>
                <p>Conference Room bookings for <b>Palmal Group of Industries</b></p> <hr>

                <div class="container">
                  <div class="row">
                    <div class="col-md-8 offset-md-2 mx-auto text-start">
                        @if (session()->has('alert'))
                            <div class="alert alert-custom-warning" role="alert"> {!! session('alert') !!} </div>
                        @endif
                        @if (session()->has('success'))
                            <div class="alert alert-custom" role="alert"> &#9989; {!! session('success') !!} </div>
                        @endif

                      <form class="p-5 bg-light round @if(session()->has('alert'))border border-danger border-top-0 @endif @if(session()->has('success'))border border-success border-top-0 @endif" wire:submit.prevent="check_booking">
                        @honeypot
                        <div class="mb-3">
                            @php
                                $rooms = \App\Models\Room::where('status','active')->get();
                            @endphp
                            <label for="location" class="form-label">Level and Conference Room No</label>
                            <select class="form-control" id="room_id" name="room_id" class="form-control" wire:model.defer="room_id">
                                <option value="">-- Select Conference Room --</option>
                                {{-- @foreach($floors as $floor)
                                    <optgroup label="{{ $floor->floor_no }}"> --}}
                                        @foreach($rooms as $room)
                                            <option value="{{ $room->id }}">{{ $room->floor->floor_no }} - {{ $room->room_no }}  </option>
                                        @endforeach
                                    {{-- </optgroup>
                                @endforeach --}}
                            </select>
                            @error('room_id') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="booking_date" class="form-label">Booking for</label>
                            <input type="date" id="booking_date" name="booking_date" class="form-control" wire:model.defer="booking_date">
                            @error('booking_date') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100" wire:loading.attr="disabled">
                            <span wire:loading.remove>Check Availability</span>
                            <span wire:loading>Checking...</span>
                        </button>
                        {{-- <button type="submit" class="btn btn-primary w-100" wire-click="$set('isLoading', true)">  </button> --}}
                      </form>

                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
    </section>

    <!-- The Modal -->
    <div class="modal fade @if($isModalOpen) show @endif" tabindex="-1" style="display: @if($isModalOpen) block @else none @endif ;background:#0000005c;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Please tell about yourself</h5>
                    <button type="button" class="btn-close" wire:click="$set('isModalOpen', false)"></button>
                </div>
                <div class="modal-body">
                    <form class="row bg-light-info" wire:submit.prevent="store" >
                        <div class="col-12">
                            @if (session()->has('alert'))
                                <div class="alert alert-custom-warning mb-2" role="alert">
                                    {!! session('alert') !!}
                                </div>
                            @endif
                            @if (session()->has('success'))
                                <div class="alert alert-custom mb-2" role="alert">
                                    &#9989; {!! session('success') !!}
                                </div>
                            @endif

                            <p class="text-white bg-info p-2 border border-primry">Please confirm your identity to continue</p>
                        </div>

                        <div class="col-md-12">
                            <label for="requester" class="form-label">Employee Name</label>
                            <input type="text" id="requester" name="requester" class="form-control" wire:model.defer="requester">
                            @error('requester') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-md-12">
                            <label for="employee_id" class="form-label">Employee ID</label>
                            <input type="text" id="employee_id" name="employee_id" class="form-control" wire:model.defer="employee_id">
                            @error('employee_id') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-12 mt-md-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" wire:model.defer="email">
                            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-12 mt-md-3">
                            <label for="phone" class="form-label">Phone No</label>
                            <input type="text" id="email" name="phone" class="form-control" wire:model.defer="phone">
                            @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-md-12 mt-md-4 mb-md-2 text-end">
                            <button type="submit" class="btn btn-info text-white" wire:loading.attr="disabled">
                                <span wire:loading.remove>Confirm Booking</span>
                                <span wire:loading>Working... please wait..</span>
                            </button>
                            {{-- <button type="submit" class="btn btn-info text-white" id="confirmBtn"></button> --}}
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
            console.log(event.detail.status);
            if(event.detail.status) {
                $('#confirmBtn').html('Working...');  // Correctly updating text
                $('#confirmBtn').attr('disabled', true);
            } else {
                $('#confirmBtn').html('Confirm Booking');  // Resetting button text
                $('#confirmBtn').attr('disabled', false);
            }
        });
    });

</script>

