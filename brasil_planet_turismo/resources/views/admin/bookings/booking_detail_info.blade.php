@extends('layout.portal.master')
@section('title')
    Bookings
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Bookings
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/booking-grey-icon.png') }}" alt="Booking Icon" class="mx-1"/>
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.bookings.index') }}">Bookings</a></li>
        </ol>
        <h6 style="font-size: 15px;" class="mt-0">Booking Details</h6>
    </nav>
@endsection
@section('style')
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div style="background-image: url({{ asset('portal/assets/images/service-details.png') }}); background-size: cover; background-repeat: no-repeat; background-position: center; text-align: center; padding: 2.3rem; position: relative; ">
            <h5 style="margin: 0; font-size: 1.5rem; color: white">Booking Details</h5>
        </div>
        <div class="row">
            <div class="card mt-3">
                <div class="basic-information">
                    <div class="d-flex flex-wrap justify-content-between align-items-center p-4">
                        <div class="d-flex gap-2 align-items-center">
                            <h5 class="mb-0">Basic Information</h5>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row">
                            <div class="col-12 col-md-5">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Trip Name</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Name</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Number of Person</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Number of Person</p></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="horizontal dark"/>

                <div class="user-information">
                    <div class="d-flex flex-wrap justify-content-between align-items-center p-4">
                        <div class="d-flex gap-2 align-items-center">
                            <h5 class="mb-0">User Information</h5>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row mb-3">
                            <div class="col-12 col-md-5">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Tour Operator</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Yes</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Operator Name</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Name</p></div>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Name</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Name</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Nationality</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Nationality</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">State</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">State</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">City</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">City</p></div>
                                </div>
                            </div>
                        </div>
                        <hr class="horizontal dark"/>
                        <div class="row mb-3">
                            <div class="d-flex gap-2 mb-3 align-items-center">
                                <h6 class="mb-0">Person 1</h6>
                            </div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Name</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Name</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">DOB</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">DOB</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Passport No</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Passport No</p></div>
                                </div>
                            </div>
                        </div>
                        <hr class="horizontal dark"/>
                        <div class="row">
                            <div class="d-flex gap-2 mb-3 align-items-center">
                                <h6 class="mb-0">Person 2</h6>
                            </div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Name</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Name</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">DOB</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">DOB</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Passport No</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Passport No</p></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="horizontal dark"/>

                <div class="booking-information">
                    <div class="d-flex flex-wrap justify-content-between align-items-center p-4">
                        <div class="d-flex gap-2 align-items-center">
                            <h5 class="mb-0">Booking Information</h5>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row mb-3">
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Trip Start Date</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Date</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Trip End Date</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Date</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">First Contact Date</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Date</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Trip Confirmation Date</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Date</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">List of Itinerary</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Itinerary</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">How do you know about us?</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">about us</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Staff Member</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Member</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Notes</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Notes</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Do you want to add this in stats page?</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Yes</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Customers Notes</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Notes</p></div>
                                </div>
                            </div>
                        </div>
                        <hr class="horizontal dark"/>
                        <div class="row mb-3">
                            <div class="d-flex gap-2 mb-3 align-items-center">
                                <h6 class="mb-0">Payment Details</h6>
                            </div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Amount Date</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Date</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Amount Received</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Amount</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Bank Name</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Name</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Account No</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Account No</p></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="horizontal dark"/>

                <div class="rooming-list">
                    <div class="d-flex flex-wrap justify-content-between align-items-center p-4">
                        <div class="d-flex gap-2 align-items-center">
                            <h5 class="mb-0">Rooming List</h5>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row mb-3">
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Booking Notes</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Notes</p></div>
                                </div>
                            </div>
                        </div>
                        <hr class="horizontal dark"/>
                        <div class="row mb-3">
                            <div class="d-flex gap-2 mb-3 align-items-center">
                                <h6 style="font-size: 15px;" class="mb-0">Your Room</h6>
                            </div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Person</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Person</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Room Category</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Room Category</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Person</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Person</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Room Category</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Room Category</p></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="horizontal dark"/>

                <div class="insert-hotel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center p-4">
                        <div class="d-flex gap-2 align-items-center">
                            <h5 class="mb-0">Insert Hotel</h5>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row mb-3">
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Hotel</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Hotel</p></div>
                                </div>
                            </div>
                        </div>
                        <hr class="horizontal dark"/>
                        <div class="row mb-3">
                            <div class="d-flex gap-2 mb-3 align-items-center">
                                <h6 class="mb-0">Selected Room</h6>
                            </div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Hotel Name</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Name</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Person</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Select Person</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Room Category</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Room Category</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Room Type</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Room Type</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Check In Date</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Check In Date</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Check Out Date</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Check Out Date</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-2" style="width: 14%;"><h6 style="font-size: 15px;" class="mb-0">Notes</h6></div>
                                    <div class="col-12 col-md-2" style="width: 14%;">:</div>
                                    <div class="col-12 col-md-8"><p class="mb-0">Notes</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Extra Charges</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Extra Charges</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Special Discount</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Special Discount</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Special Discount</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Special Discount</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Special Discount Comments</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Special Discount Comments</p></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="horizontal dark"/>

                <div class="insert-service">
                    <div class="d-flex flex-wrap justify-content-between align-items-center p-4">
                        <div class="d-flex gap-2 align-items-center">
                            <h5 class="mb-0">Insert Service</h5>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row mb-3">
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Service Start Date</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Date</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Number of Person</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Person</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Participants (for this service)</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Name</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Services</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Services</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Service Time</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Service Time</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Supplier</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Supplier</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Price</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Price</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Extra Charges</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Extra Charges</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Special Discount</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Special Discount</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Extra Charges Comments</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Extra Charges Comments</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Special Discount Comments</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Special Discount Comments</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Extra Charges Comments</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Extra Charges Comments</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-2" style="width: 14%;"><h6 style="font-size: 15px;" class="mb-0">Notes</h6></div>
                                    <div class="col-12 col-md-2" style="width: 14%;">:</div>
                                    <div class="col-12 col-md-8"><p class="mb-0">Notes</p></div>
                                </div>
                            </div>
                            <div class="col-12 col-md-12 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-2" style="width: 14%;"><h6 style="font-size: 15px;" class="mb-0">Service Provider Notes</h6></div>
                                    <div class="col-12 col-md-2" style="width: 14%;">:</div>
                                    <div class="col-12 col-md-8"><p class="mb-0">Service Provider Notes</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Extra Charges</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Extra Charges</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Special Discount</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Special Discount</p></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Special Discount</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Special Discount</p></div>
                                </div>
                            </div>
                            <div class="col-2 col-md-2"></div>
                            <div class="col-12 col-md-5 mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-4"><h6 style="font-size: 15px;" class="mb-0">Special Discount Comments</h6></div>
                                    <div class="col-12 col-md-4">:</div>
                                    <div class="col-12 col-md-4"><p class="mb-0">Special Discount Comments</p></div>
                                </div>
                            </div>
                        </div>
                        <hr class="horizontal dark"/>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
