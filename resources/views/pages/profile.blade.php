@extends('layouts.dashboard')

@section('content')
<div class="content-wrapper">
    <section class="row flexbox-container">
        <div class="col-12 d-flex align-items-center justify-content-center">
            <div class="col-lg-4 col-md-8 col-10 box-shadow-2 p-0">
                <div class="card border-grey border-lighten-3 px-1 py-1 m-0">
                    <div class="card-content">
                        <p class="card-subtitle line-on-side text-muted text-center font-small-3 mx-2 my-1"><span class="text-success">Prfile Details</span></p>

                        <div class="card-body">
                            <form class="form-horizontal" action="#" novalidate="">
                                <fieldset class="form-group position-relative has-icon-left">
                                    <input type="text" class="form-control" id="name" value="{{Auth::user()->name}}">
                                    <div class="form-control-position"> <i class="feather icon-user"></i></div>
                                </fieldset>

                                <fieldset class="form-group position-relative has-icon-left">
                                    <input type="text" class="form-control" id="email" value="{{Auth::user()->email}}">
                                    <div class="form-control-position"> <i class="feather icon-mail"></i></div>
                                </fieldset>

                                <fieldset class="form-group position-relative has-icon-left">
                                    <input type="text" class="form-control" id="phone" value="{{Auth::user()->phone}}">
                                    <div class="form-control-position"> <i class="feather icon-phone"></i></div>
                                </fieldset>

                                <fieldset class="form-group position-relative has-icon-left">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Employee ID</span>
                                        </div>
                                        <input type="text" class="form-control" id="employee_id" value="{{Auth::user()->employee_id}}">
                                    </div>
                                </fieldset>

                                <fieldset class="form-group position-relative has-icon-left">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Departments</span>
                                        </div>
                                        <select id="dept" name="dept" class="form-control">
                                            <option value="">Choose Department</option>
                                            @foreach ($departments as $item)
                                                <option @if(Auth::user()->dept==$item->name)selected @endif>{{$item->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </fieldset>

                                <fieldset class="form-group position-relative has-icon-left">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Designations</span>
                                        </div>
                                        <select id="dept" name="dept" class="form-control">
                                            <option value="">Choose Designation</option>
                                            @foreach ($designations as $item)
                                                <option @if(Auth::user()->designation==$item->name)selected @endif>{{$item->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </fieldset>
                             
                                <button type="submit" class="btn btn-outline-primary btn-block"><i class="feather icon-unlock"></i> Update Profile</button>
                            </form>
                        </div>
                      
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
