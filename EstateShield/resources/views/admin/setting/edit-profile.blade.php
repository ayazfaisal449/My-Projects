@extends('admin.layouts.master')
@section('style')

@endsection
@section('content')

<div class="container-fluid py-2">
    <h6 class="mb-0">Edit Personal Information</h6>
    <div class="d-flex  mb-1" ><a href="Settings.html"><p class="font-weight-bolder text-xs">Settings</p></a>
        <ul class="d-flex"><li class="mb-1 text-xs">Profile</li><li class="text-xs mx-3">Personal Information</li><li class="text-xs mx-3">Edit</li></ul></div>
      <div class="col-lg-12  ">
        <div class="card">
            <form role="form" action="{{route('admin.profile.update')}}" method="POST" enctype="multipart/form-data">
                @csrf
              <div class="row  justify-content-center align-items-center p-4">
                  <div class="row">
                      <div class="col-lg-12 col-sm-12 d-flex flex-wrap justify-content-between">
                          <div class="col-lg-6 px-3 col-sm-6">
                            <h6>Name<span class="text-danger">*</span></h6>
                            <div class="input-group input-group-outline mb-3" style="border-color: #384B6B !important;">
                                <input type="text" class="form-control" value="{{Auth::user()->full_name??''}}" name="full_name" required>
                              </div>
                          </div>
                          <div class="col-lg-6 col-sm-6 ">
                            <h6>Email<span class="text-danger">*</span></h6>
                            <div class="input-group input-group-outline mb-3">
                                <input type="email" name="email" value="{{Auth::user()->email??''}} " required class="form-control">
                              </div>
                          </div>
                        </div>
                  </div>
                  <div class="row mt-2">
                      <div class="col-lg-12 col-sm-12 d-flex flex-wrap justify-content-between">
                          <div class="col-lg-6 col-sm-6 px-3">
                            <h6>Contact<span class="text-danger">*</span></h6>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" class="form-control" value="{{Auth::user()->contact??''}} " name="contact" required>
                              </div>
                          </div>
                          <div class="col-lg-6 col-sm-6 px-1">
                            <h6>Address<span class="text-danger">*</span></h6>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" value="{{Auth::user()->address??''}}" name="address" required class="form-control">
                              </div>
                          </div>
                        </div>
                  </div>
                <div class="text-end">
                {{-- <button type="button" class="btn btn-sm btn-lg mt-4 mb-0 text-dark bg-light " style="text-transform:none">Cancel</button> --}}
            <button type="submit" class="btn btn-sm btn-lg mt-4 mb-0 text-white" style="background-color: #26B86E;text-transform: none;">Save Changes</button>
            </div>

                  </div>

          </form>
        </div>

      </div>

    </div>

  @endsection
@section('script')

@endsection
