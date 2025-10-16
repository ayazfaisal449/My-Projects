@extends('admin.layouts.app')
@section('page_heading', 'Settings')
@section('content')
    <style>
        .small-icon {
            font-size: 20px;
            /* Adjust the size as needed */
        }
    </style>
    <main class="main-content  mt-0 px-2">
        <div class="container-fluid  py-1">
            <div class="row mb-5">
                <div class="col-lg-3">
                    @include('settings.tabs')
                </div>
                <div class="col-lg-9 mt-lg-0 mt-4">
                    <div class="card card-body px-0" id="basic-info">
                        <div class="card-header px-3 py-2">
                            <div class="row">
                                <div class="col-6">
                                    <h5 class=""> <a href="javascript:history.back()"><i
                                                class="fa fa-arrow-left"></i></a> Sick Leave Accrual Policies</h5>
                                </div>

                            </div>
                        </div>
                        <div class="card-body pt-0 px-0">
                            <div class="row px-3">
                                <label class="custom-control-label text-bolder col-12" for="customCheck1">Policy
                                    Name</label>
                                <div class="col-12">
                                    <div class="input-group input-group-outline my-1">
                                        <input type="text" class="form-control" placeholder="Sick Leave">
                                    </div>

                                </div>
                                <label class="custom-control-label text-bolder col-12"
                                    for="customCheck1">Description</label>
                                <div class="col-12">
                                    <div class="input-group input-group-outline my-1">
                                        <textarea class="form-control" placeholder="Description"></textarea>
                                    </div>

                                </div>
                                <label class="custom-control-label text-bolder col-12" for="customCheck1">Purpose</label>
                                <div class="col-12">
                                    <div class="input-group input-group-outline my-1">
                                        <textarea class="form-control" placeholder="purpouse"></textarea>
                                    </div>

                                </div>
                                <label class="custom-control-label text-bolder col-2 py-2" for="customCheck1">Status</label>
                                <div class="col-4">
                                    <div class="input-group input-group-outline my-1">
                                        <select class="form-control" placeholder="purpouse">
                                            <option value="">Select status</option>
                                            <option value="">Paid</option>
                                            <option value="">Unpaid</option>
                                        </select>
                                    </div>

                                </div>
                                <hr class="horizontal dark my-3">
                                <label class="custom-control-label text-bolder col-12" for="customCheck1">Accrual
                                    Rate</label>
                                <div class="col-4">
                                    <div class="input-group input-group-outline my-1">
                                        <select class="form-control" placeholder="purpouse">
                                            <option value="">Eligibilty</option>
                                            <option value="">Full Time</option>
                                            <option value="">Part Time</option>
                                            <option value="">Temporary</option>
                                            <option value="">Contract</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="input-group input-group-outline my-1">
                                        <select class="form-control" placeholder="purpouse">
                                            <option value="">Years of Experience</option>
                                            <option value="">0 - 2</option>
                                            <option value="">3 - 5</option>
                                            <option value="">5+</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="input-group input-group-outline my-1">
                                        <select class="form-control" placeholder="purpouse">
                                            <option value="">Days per Year</option>
                                            <option value="">10</option>
                                            <option value="">12</option>
                                            <option value="">15</option>
                                        </select>
                                    </div>
                                </div>
                                <label class="custom-control-label text-bolder col-12" for="customCheck1">Exceptions</label>
                                <div class="col-12">
                                    <div class="input-group input-group-outline my-1">
                                        <textarea class="form-control" placeholder="Exceptions"></textarea>
                                    </div>

                                </div>
                                <hr class="horizontal dark my-3">
                                <div class="col-12">
                                    <input class="form-check-input" name="is_contrator" type="checkbox" value=""
                                        id="is_contractor">
                                    <label class="custom-control-label" for="is_contractor">Add Probationary Period</label>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-outline my-1">
                                        <input type="text" class="form-control"
                                            placeholder="Length of Probationary Period">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-outline my-1">
                                        <select class="form-control" placeholder="purpouse">
                                            <option value="">Accrual during Probationary Period</option>
                                            <option value="">Yes</option>
                                            <option value="">No</option>
                                        </select>
                                    </div>
                                </div>
                                <label class="custom-control-label text-bolder col-12" for="customCheck1">Exceptions</label>
                                <div class="col-12">
                                    <div class="input-group input-group-outline my-1">
                                        <textarea class="form-control" placeholder="Exceptions"></textarea>
                                    </div>
                                    <hr class="horizontal dark my-3">
                                    <label class="custom-control-label text-bolder col-12"
                                        for="customCheck1">Exceptions</label>
                                    <div class="col-12">
                                        <div class="input-group input-group-outline my-1">
                                            <textarea class="form-control" placeholder="Exceptions"></textarea>
                                        </div>


                                    </div>
                                    <div class="col-12 text-end py-2">
                                        <a href="">
                                            <button class="btn btn-success green-gradient border-radius-md px-4" type="submit">Save</button>
                                        </a>
                                    </div>


                                    <div>

                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>

    </main>



@endsection
@section('scripts')

@endsection
