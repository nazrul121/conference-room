<div>
    @php
        $categories = \App\Models\Category::where('status','active')->get();
        $request_types = \App\Models\Request_type::where('status','active')->get();
        $space_stups = \App\Models\Space_setup::where('status','active')->get();
        $hospitalities = \App\Models\Hospitality::where('status','active')->get();
    @endphp

    <section id="features" class="features-section">
        <div class="container">
          <div class="row mt-md-2">
            <div class="col-md-8 offset-md-2">
                <div class="feature-card shadow" style="background-color: rgb(255 255 255 / 94%) !important">

                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a href="{{ route('showroom-booking') }}" class="text-decoration-none">
                            <button class="nav-link active" style="background:rgba(0,0,0,0.1);border-top-left-radius: 7px;border-top-right-radius: 7px;">
                            <span class="text-dark"> &nbsp; &nbsp; Showroom Bookings &nbsp; &nbsp; </span></button>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a href="{{ route('conference-room-booking') }}" class="text-decoration-none">
                            <button class="nav-link"><span class="text-dark"> &nbsp; &nbsp; Conference Room Bookings &nbsp; &nbsp;</span></button></a>
                    </li>
                </ul>

                <h3 class="pt-4">Studio / Showroom Booking form </h3>
                <p>ShowRoom bookings for <b>Palmal Group of Industries</b></p> <hr>

                <div class="container">
                  <div class="row">
                    <div class="col-md-12 mx-auto text-start">
                        @if (session()->has('alert'))
                            <div class="alert alert-custom-warning" role="alert"> {!! session('alert') !!} </div>
                        @endif
                        @if (session()->has('success'))
                            <div class="alert alert-custom" role="alert"> &#9989; {!! session('success') !!} </div>
                        @endif

                        <form id="showroomForm" class="p-2 round @if(session()->has('alert'))border border-danger border-top-0 @endif @if(session()->has('success'))border border-success border-top-0 @endif" wire:submit.prevent="check_booking">
                            @honeypot
                            <h4>1. Buyer / Director Information</h4> <hr>
                            <div class="mb-3 row">
                                <label for="location" class="col-md-3 form-label-control pt-2 text-md-end">Buyer / Brand</label>
                                <div class="col-md-9">
                                    <select class="form-control border-top-0"
                                            id="buyer_id" name="buyer_id" wire:model.defer="buyer_id" wire:key="buyer-select">
                                        <option value="">-- Select buyer --</option>
                                        @foreach($buyers as $buyer)
                                            <option value="{{ $buyer->id }}" wire:key="buyer-{{ $buyer->id }}">
                                                {{ $buyer->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('buyer_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label for="booking_date" class="col-md-4 form-label-control pt-2 text-md-end">Director / Contact Person</label>
                                <div class="col-md-8">
                                    <input type="text" id="contact_person" name="contact_person" class="form-control border-top-0 pt-0" wire:model.defer="contact_person" placeholder="------" style="border-left:0;">
                                    @error('contact_person') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            {{-- <div class="mb-3 row">
                                <label for="booking_date" class="col-md-2 form-label-control pt-2 text-md-end">Booked By</label>
                                <div class="col-md-8">
                                    <input type="text" id="bookedBy" name="booked_by" class="form-control border-top-0 pt-0" wire:model.defer="booked_by" placeholder="------" style="border-left:0;">
                                    @error('booked_by') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div> --}}

                            <div class="mb-3">
                                <b for="booking_date" class="form-label">Department / Category : &nbsp; </b>
                                @foreach($categories as $cat)
                                    <input type="checkbox"
                                        id="cat{{ $cat->id }}"
                                        name="category_ids[]"
                                        value="{{ $cat->id }}"
                                        wire:model="category_ids"
                                        wire:key="cat-{{ $cat->id }}">
                                    <label for="cat{{ $cat->id }}">{{ $cat->name }}</label>
                                @endforeach
                                @error('category_ids')<br/> <span class="text-danger">{{ $message }}</span> @enderror
                            </div>



                            <h4 class="">2. Visit Details</h4> <hr>

                            <div class="row mb-3">
                                <label for="visit_date" class="pt-2 text-md-end form-label col-md-2">Visit date</label>
                                <div class="col-md-5">
                                    <input type="date" id="visit_date" name="visit_date" class="form-control border-top-0" wire:model.defer="visit_date">
                                    @error('visit_date') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                {{-- <div class="col-md-7">
                                    <div class="row">
                                        <div class="col-6">
                                            <label for="start_time" class="form-label">Start time:</label>
                                            <input type="time" id="start_time" name="start_time" class="form-control border-top-0" wire:model.defer="start_time">
                                            @error('start_time') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-6">
                                            <label for="end_time" class="form-label">End time:</label>
                                            <input type="time" id="end_time" name="end_time" class="form-control border-top-0" wire:model.defer="end_time">
                                            @error('end_time') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div> --}}
                            </div>

                            <div class="mb-3">
                                <b for="booking_date" class="form-label">Request Type : &nbsp;</b>
                                @foreach($request_types as $cat)
                                    <input type="checkbox"
                                        id="req{{ $cat->id }}"
                                        name="request_types[]"
                                        value="{{ $cat->id }}"
                                        wire:model="request_types"
                                        wire:key="req-{{ $cat->id }}">
                                    <label for="req{{ $cat->id }}">{{ $cat->name }}</label>
                                @endforeach
                                @error('request_types')<br/> <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="purpose" class="form-label">Purpose / Agenda of Visit</label>
                                <textarea id="purpose" name="purpose" class="form-control border-top-0" wire:model.defer="purpose"></textarea>
                                @error('purpose') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>


                            <h4 class="">3. Studio / Showroom & Hospitality Requirement</h4> <hr>

                            <div class="mb-3">
                                <b class="form-label">Preferred Studio : &nbsp;</b>

                                <input type="radio" id="new" name="preferred_studio" value="new design studio"  wire:model="preferred_studio">
                                <label for="new"> New Design Studio</label>

                                <input type="radio" id="old" name="preferred_studio" value="old design studio" wire:model="preferred_studio">
                                <label for="old"> Old Design Studio</label>

                                <input type="radio" id="both" name="preferred_studio" value="both" wire:model="preferred_studio">
                                <label for="both">Both</label>


                                @error('preferred_studio')<br/> <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <b class="form-label">Space / Setup Needed : &nbsp;</b> <br>
                                @foreach($space_stups as $cat)
                                    <input type="checkbox"
                                        id="setup{{ $cat->id }}"
                                        value="{{ $cat->id }}"
                                        wire:model="space_setups"
                                        name="space_setups[]"
                                        wire:key="setup-{{ $cat->id }}">
                                    <label for="setup{{ $cat->id }}"> {{$cat->name}}</label><br>
                                @endforeach
                                @error('space_setups') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <b class="form-label">Hospitality : &nbsp;</b> <br>
                                @foreach($hospitalities as $cat)
                                    <input type="checkbox"
                                        id="hos{{ $cat->id }}"
                                        value="{{ $cat->id }}"
                                        wire:model="hospitalities"
                                        wire:key="hos-{{ $cat->id }}">
                                    <label for="hos{{ $cat->id }}"> {{$cat->name}}</label><br>
                                @endforeach
                                @error('hospitalities') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>


                            {{-- <h4 class="">4. Sample / Range Requirement</h4> <hr>

                            <div class="mb-2">
                                <label for="request_sample" class="form-label">Buyer Requested Samples / Ranges: </label>
                                <input type="text" id="request_sample" name="request_sample" class="form-control border-top-0" wire:model.defer="request_sample">
                                @error('request_sample') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-2">
                                <label for="designers" class="form-label">Responsible Designer(s): </label>
                                <input type="text" id="designers" name="designers" class="form-control border-top-0" wire:model.defer="designers">
                                @error('designers') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="other_requirement" class="form-label">Any Special Requirements: </label>
                                <input type="text" id="other_requirement" name="other_requirement" class="form-control border-top-0" wire:model.defer="other_requirement">
                                @error('other_requirement') <span class="text-danger">{{ $message }}</span> @enderror
                            </div> --}}

                            <div class="mb-4 row">
                                <label for="location" class="form-label-control col-3 text-end pt-2">Meeting Location: </label>
                               <div class="col-8">
                                    <input type="text" id="location" name="location" class="form-control border-top-0" wire:model.defer="location" style="border-left:0">
                                    @error('location') <span class="text-danger">{{ $message }}</span> @enderror
                               </div>
                            </div>


                            {{-- <h4 class="">5. Admin Notes</h4> <hr> --}}


                            <div class="col-md-6 offset-md-3">
                                <button type="submit" class="btn btn-primary w-100" wire:loading.attr="disabled">
                                    <span wire:loading.remove> Book Showroom</span>
                                    <span wire:loading>Checking...</span>
                                </button>
                            </div>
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
                    <form class="row" wire:submit.prevent="store" >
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
{{--
                        <div class="col-md-12">
                            <label for="requester" class="form-label">Employee Name</label>
                            <input type="text" id="requester" name="requester" class="form-control" wire:model.defer="requester">
                            @error('requester') <span class="text-danger">{{ $message }}</span> @enderror
                        </div> --}}

                        <div class="col-md-12">
                            <label for="employee_id" class="form-label">Contact Person Employee ID</label>
                            <input type="text" id="employee_id" name="employee_id" class="form-control" wire:model.defer="employee_id">
                            @error('employee_id') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-12 mt-md-3">
                            <label for="email" class="form-label">Contact Person Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" wire:model.defer="email">
                            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-12 mt-md-3">
                            <label for="phone" class="form-label">Contact Person Phone No</label>
                            <input type="text" id="email" name="phone" class="form-control" wire:model.defer="phone">
                            @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-md-12 mt-md-4 mb-md-2 text-end">
                            <button type="submit" class="btn btn-info text-white" wire:loading.attr="disabled">
                                <span wire:loading.remove>Confirm Booking</span>
                                <span wire:loading>Working... please wait...</span>
                            </button>
                            {{-- <button type="submit" class="btn btn-info text-white" id="confirmBtn"></button> --}}
                        </div>
                    </form>


                </div>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

    <script>
        $( document ).ready(function() {
            $('.content').css('background','url({{ asset("/app-assets/images/bg-2.webp") }}) center center no-repeat fixed')
            $('.content').css('background-size','cover')
        });

        document.addEventListener('DOMContentLoaded', function () {
            window.addEventListener('loading', event => {
                if(event.detail.status) {
                    $('#confirmBtn').html('Working...');  // Correctly updating text
                    $('#confirmBtn').attr('disabled', true);
                } else {
                    $('#confirmBtn').html('Confirm Booking');  // Resetting button text
                    $('#confirmBtn').attr('disabled', false);
                }
            });
        });

        document.addEventListener('scroll-to-formTop', () => {
            document.getElementById('features').scrollIntoView({ behavior: 'smooth' });
        });

    </script>
</div>


