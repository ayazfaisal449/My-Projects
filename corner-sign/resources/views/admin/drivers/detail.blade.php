@extends("admin.layout.master")
@section('title')
    Drivers
@endsection
@section('type')
    Super Admin
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm text-dark font-weight-bold" aria-current="page">Drivers</li>
        </ol>
    </nav>
@endsection
@section('style')@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row mx-3 ">
            <div class="d-lg-flex">
                <h5>Driver's Details</h5>
            </div>
        </div>
        <div class="row card py-4 mx-4">
            <div class="col-lg-12 col-md-10 col-12 m-auto ">
                <!-- Image container -->
                <div class="border-radius-lg pt-1 px-3 position-relative pb-3">
                    <img src="{{ asset('portal/assets/img/Group 54114.png') }}" class="w-100 img-fluid" alt="Header Image"/>
                </div>

                <!-- Card content -->
                <div class="card mt-n7 mx-auto mb-6" style="max-width: 90%;">
                    <div class="card-header p-0 position-relative mx-3"></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="d-flex gap-3 justify-content-between">
                                <div class="d-flex gap-3 text-align-center">
                                    <img src="{{ $driverDetail->getUserPic() }}" class="avatar avatar-xxl h-10 img-fluid rounded-circle" alt="Header Image"/>
                                    <div class="my-auto">
                                        <h5 class="mb-0">{{ $driverDetail->full_name ?? '' }}</h5>
                                        <h6 class="text-primary font-weight-bolder">ID-{{ $driverDetail->id ?? '' }}</h6>
                                    </div>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-primary mt-0 mb-0 me-2 suspend-info"
                                            data-action-url="{{ route('admin.drivers.update.status', Crypt::encrypt($driverDetail->id)) }}">
                                        <span>{{ $driverDetail->status == 'Active' ? 'Suspend Driver' : 'Active Driver' }}</span>
                                    </button>
                                    <a href="{{ route('admin.drivers.edit', Crypt::encrypt($driverDetail->id)) }}">
                                        <img src="{{ asset('portal/assets/img/edit.png') }}" width="45px" alt="icon"/>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <h5>Basic Detail</h5>
                            <div class="col-8 mt-4 d-flex gap-8">
                                <div>
                                    <p class="text-md">Email:</p>
                                    <p class="text-md">Phone Number:</p>
                                    <p class="text-md">Status:</p>
                                </div>
                                <div>
                                    <p class="font-weight-bold">{{ $driverDetail->email ?? '' }}</p>
                                    <p class="font-weight-bold">{{ $driverDetail->userDetailInfo?->phone_number ?? '' }}</p>
                                    <p class="font-weight-bold">{{ $driverDetail->status ?? '' }}</p>
                                </div>
                            </div>
                            <div class="col-4 mt-n5 text-end">
                                <img src="{{ asset('portal/assets/img/Main design.png') }}" alt="icon" width="70%"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="suspendInfoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="suspendInfoModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered " role="document" style="">
                <div class="modal-content">
                    <div class="modal-body p-5">
                        <div class="d-flex justify-content-center">
                            <img src="{{ asset('portal/assets/img/Path 79277.png') }}" alt="icon"/>
                        </div>
                        <div class="text-center">
                            <h3>Are you sure?</h3>
                            <p class="text-dark font-weight-bold">You won't be able to revert this!</p>
                        </div>
                        <div class="conformation">
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button" class="btn btn-primary float-end btn-md mt-3 mb-0 text-white suspend-data">
                                    <div id="suspendData-loader" class="d-none">
                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    </div>
                                    <span>YES {{ $driverDetail->status == 'Active' ? 'SUSPEND' : 'ACTIVE' }} IT</span>
                                </button>
                                <button type="button" class="btn btn-danger float-end btn-md mt-3 mb-0 text-white" data-bs-dismiss="modal" aria-label="Close">
                                    <span>CANCEL</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
@section('script')
    <script>
        /*----------- Suspend Data Start -----------*/
        $(document).on('click', '.suspend-info', function (e) {
            let actionURL = $(this).attr('data-action-url');

            $('.suspend-data').attr('data-action-url', actionURL);
            $('#suspendInfoModal').modal('show');
        });
        $(document).on('click', '.suspend-data', function (e) {
            let actionType = 'put';
            let loaderId = 'suspendData-loader';
            let closedModalId = 'suspendInfoModal';
            let suspendClass = $(this).attr('data-suspend-class');
            let actionURL = $(this).attr('data-action-url');
            let processData = {
                "_token": "{{ csrf_token() }}",
            };

            removeInfo(actionURL, actionType, processData, suspendClass, closedModalId, loaderId);
        });
        /*----------- Suspend Data End -----------*/
    </script>
@endsection
