@extends('client.layouts.master')
@section('style')

@endsection
@section('content')

<div class="container-fluid py-2">
    <h6 class="mb-0">Edit Personal Information</h6>
    <div class="d-flex  mb-1" ><a href="Settings.html"><p class="font-weight-bolder text-xs">Settings</p></a>
        <ul class="d-flex"><li class="mb-1 text-xs">Profile</li><li class="text-xs mx-3">Personal Information</li><li class="text-xs mx-3">Edit</li></ul></div>
      <div class="col-lg-12  ">
        <div class="card">
            <form role="form" action="{{route('csetting.update', $data->id)}}" method="POST">
                @csrf
                @method('Put')
              <div class="row  justify-content-center align-items-center p-4">
                  <div class="row">
                      <div class="col-lg-12 col-sm-12 d-flex flex-wrap justify-content-between">
                          <div class="col-lg-6 px-3 col-sm-6">
                            <h6 class="my-0 text-sm">First Name<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline mb-3" style="border-color: #384B6B !important;">
                                <input type="text" class="form-control" name="first_name" value="{{$data->first_name}}" required>
                              </div>
                          </div>
                          <div class="col-lg-6 col-sm-6 ">
                            <h6 class="my-0 text-sm">Last Name<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" class="form-control" name="last_name" value="{{$data->last_name??''}}" required>
                              </div>
                          </div>
                        </div>
                  </div>
                  <div class="row mt-2">
                      <div class="col-lg-12 col-sm-12 d-flex flex-wrap justify-content-between">
                          <div class="col-lg-6 col-sm-6 px-3">
                            <h6 class="my-0 text-sm">Email<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline mb-3">
                                <input type="email" class="form-control" name="email" value="{{$data->email}}"  required>
                              </div>
                          </div>
                          <div class="col-lg-6 col-sm-6 px-1">
                            <h6 class="my-0 text-sm">Contact<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" class="form-control" name="contact" value="{{$data->contact??''}}" required>
                              </div>
                          </div>
                        </div>
                  </div>
                  <div class="row mt-2">
                      <div class="col-lg-12 col-sm-12 d-flex flex-wrap justify-content-between">
                          <div class="col-lg-6 col-sm-6 px-3">
                            <h6 class="my-0 text-sm">Address<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" class="form-control" name="address" value="{{$data->address??''}}"  required>
                              </div>
                          </div>
                      </div>
                  </div>
                <div class="text-end">
          <a href="{{route('csetting.index')}}" type="button" class="btn btn-sm btn-lg mt-4 mb-0 text-dark bg-light " style="text-transform:none">Cancel</a>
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
