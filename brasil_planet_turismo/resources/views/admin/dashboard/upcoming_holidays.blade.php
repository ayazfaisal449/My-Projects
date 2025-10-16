@extends("layout.portal.master")
@section('title')
    Dashboard
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Dashboard
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/dashboard-grey-icon.png') }}" alt="Dashboard Icon" class="mx-1"/>
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        </ol>
        <h6 class="mt-0">Dashboard</h6>
    </nav>
@endsection
@section('style')
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                            <div class="d-flex gap-2 align-items-center">
                                <a href="{{ route('admin.dashboard') }}" style="margin-top: 5px">
                                    <i class="bi bi-arrow-left-short" style="font-size: 32px; color: #445573"></i>
                                </a>
                                <h5 class="mb-0">Upcoming Holidays</h5>
                            </div>
                            <button type="button" class="btn mb-0" style="background-color: #2e5492; color: white" data-bs-toggle="modal" data-bs-target="#addUpcomingHolidayModal">ADD NEW</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap" style="border: 1px solid #2e5492; padding: 24px; border-radius: 16px;">
                            <div class="d-flex gap-2 align-items-center flex-wrap">
                                <img src="{{ asset('portal/assets/images/calendar.png') }}" alt="" />
                                <div>
                                    <h6>New Year Eve's</h6>
                                    <p class="mb-0 text-sm">Starting from December 28th to January 3rd</p>
                                </div>
                            </div>
                            <div class="d-flex gap-2 align-items-center">
                                <div style="width: 10px; height: 10px; border-radius: 10px; background-color: #2e5492;"></div>
                                <p class="mb-0">December 28, 2024</p>
                            </div>
                        </div>

                        <div class="d-flex mt-4 justify-content-between align-items-start gap-2 flex-wrap" style="border: 1px solid #ff6f3c; padding: 24px; border-radius: 16px;">
                            <div class="d-flex gap-2 align-items-center flex-wrap">
                                <img src="{{ asset('portal/assets/images/calendar.png') }}" alt="" />
                                <div>
                                    <h6>New Year Eve's</h6>
                                    <p class="mb-0 text-sm">Starting from December 28th to January 3rd</p>
                                </div>
                            </div>
                            <div class="d-flex gap-2 align-items-center">
                                <div style="width: 10px; height: 10px; border-radius: 10px; background-color: #ff6f3c;"></div>
                                <p class="mb-0">December 28, 2024</p>
                            </div>
                        </div>

                        <div class="d-flex mt-4 justify-content-between align-items-start gap-2 flex-wrap" style="border: 1px solid #6bbf50; padding: 24px; border-radius: 16px;">
                            <div class="d-flex gap-2 align-items-center flex-wrap">
                                <img src="{{ asset('portal/assets/images/calendar.png') }}" alt="" />
                                <div>
                                    <h6>New Year Eve's</h6>
                                    <p class="mb-0 text-sm">Starting from December 28th to January 3rd</p>
                                </div>
                            </div>
                            <div class="d-flex gap-2 align-items-center">
                                <div style="width: 10px; height: 10px; border-radius: 10px; background-color: #6bbf50;"></div>
                                <p class="mb-0">December 28, 2024</p>
                            </div>
                        </div>

                        <div class="d-flex mt-4 justify-content-between align-items-start gap-2 flex-wrap" style="border: 1px solid #eec447; padding: 24px; border-radius: 16px;">
                            <div class="d-flex gap-2 align-items-center flex-wrap">
                                <img src="{{ asset('portal/assets/images/calendar.png') }}" alt="" />
                                <div>
                                    <h6>New Year Eve's</h6>
                                    <p class="mb-0 text-sm">Starting from December 28th to January 3rd</p>
                                </div>
                            </div>
                            <div class="d-flex gap-2 align-items-center">
                                <div style="width: 10px; height: 10px; border-radius: 10px; background-color: #eec447;"></div>
                                <p class="mb-0">December 28, 2024</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addUpcomingHolidayModal" tabindex="-1" aria-labelledby="addContentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between align-items-center">
                    <h5 class="modal-title" id="addContentModalLabel">Add New Upcoming Holidays</h5>
                    <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal" aria-label="Close" style="cursor: pointer" alt="" />
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label for="titleInput" class="form-label">Holidays Title</label>
                            <input type="text" class="form-control" id="titleInput" placeholder="Enter Holidays Title" />
                        </div>
                        <div class="mb-3">
                            <label for="startDateInput" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="startDateInput" placeholder="Enter Start Date" />
                        </div>
                        <div class="mb-3">
                            <label for="endDateInput" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="endDateInput" placeholder="Enter End Date" />
                        </div>
                    </form>
                </div>
                <div class="modal-footer" style="border-top: 0">
                    <button type="button" class="btn" style="background-color: #4573d2; color: white" data-bs-dismiss="modal" aria-label="Close">Add</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
@endsection
