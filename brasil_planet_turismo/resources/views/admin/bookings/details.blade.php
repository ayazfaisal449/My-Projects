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
                <img src="{{ asset('portal/assets/images/booking-grey-icon.png') }}" alt="Booking Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.bookings.index') }}">Bookings</a></li>
        </ol>
        <h6 class="mt-0">Booking Details</h6>
    </nav>
@endsection
@section('style')
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div style="background-image: url({{ asset('portal/assets/images/service-details.png') }}); background-size: cover; background-repeat: no-repeat; background-position: center; text-align: center; padding: 2.3rem; position: relative; ">
            <h5 style="margin: 0; font-size: 1.5rem; color: white">Booking Details</h5>
            <img src="{{ asset('portal/assets/images/edit-green-icon.png') }}" alt="" style="position: absolute; right: 16px; top: 50%; bottom: 50%; transform: translateY(-50%); cursor: pointer; "
                onclick="window.location.href = '{{ route('admin.bookings.edit') }}'" />
        </div>
        <div class="row">
            <div class="card mt-3">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                    <div class="d-flex gap-2 align-items-center">
                        <h5 class="mb-0">Customer Details</h5>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="table-responsive custom-table-header" style="overflow-y: hidden">
                        <table class="table table-flush" id="datatable-basic">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CUSTOMER DATE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        DESTINATION
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CUSTOMER
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        OBSERVATION FOR THIS CLIENT
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        REMARKS FOR THIS RESERVATION
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        RANDOM PAYMENT
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        LAST MODIFIED
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        TO ALTER
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        ELIMINATE
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-sm font-weight-bold">
                                        01/12/2024 <br />
                                        - <br />
                                        08/12/2024
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        Lorem ipsum
                                    </td>
                                    <td class="text-sm font-weight-normal">Ryan Doe</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum is a dummy text</td>
                                    <td class="text-sm font-weight-normal">
                                        Lorem ipsum is a dummy text
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        $100
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        Ryan Doe <br />
                                        <p class="mb-0 text-sm">Whose client is this?</p>
                                        <button class="btn btn-sm mt-3" style="background-color: #004d73; color: white" onclick="window.location.href = '{{ route('admin.bookings.voucher.add') }}'">
                                            CREATE VOUCHER
                                        </button>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <button class="btn btn-sm mt-3" style="background-color: #004d73; color: white">
                                            TO ALTER
                                        </button>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <button class="btn btn-sm mt-3" style="background-color: #004d73; color: white">
                                            ELIMINATE
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="card mt-3">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                    <div class="d-flex gap-2 align-items-center">
                        <h5 class="mb-0">Associated Services</h5>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="table-responsive custom-table-header" style="overflow-y: hidden">
                        <table class="table table-flush" id="datatable-basic2">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        SERVICE DAY
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        SUPPLIER
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        SERVICE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        COST
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        NOTES FOR <br> SUPPLIER
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        AMOUNT <br> RECEIVABLE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PAID
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PAY <br> DAY
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        LAST <br> MODIFIED
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        BOOKING <br> CREATOR
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PAYMENTS OF <br> SUPPLIERS
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        TO ALTER
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        ELIMINATE
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-sm font-weight-bold">
                                        01/12/2024
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <span style="color: #0000EE; font-weight: bold; text-decoration: underline; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#userModal">ALDIMAR BOAZ</span>
                                        <br>
                                        <span>- São Luis</span>
                                    </td>
                                    <td class="text-sm font-weight-normal" style="min-width: 200px; white-space: wrap;">SSA - Trf IN - 02 pax' s Sedan WITHOUT GUIDE day (from 07:00 to 20:00) (Other States)</td>
                                    <td class="text-sm font-weight-normal">123</td>
                                    <td class="text-sm font-weight-normal">
                                        Lorem ipsum is a dummy text
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        123
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-red-status">Node</div>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        123
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        John Doe
                                        <br>
                                        01/12/2024
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        John Doe
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-green-status">CONFIRMED</div>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <button class="btn btn-sm mt-3" style="background-color: #004d73; color: white">
                                            TO ALTER
                                        </button>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <button class="btn btn-sm mt-3" style="background-color: #004d73; color: white">
                                            ELIMINATE
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-bold">
                                        01/12/2024
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <span style="color: #0000EE; font-weight: bold; text-decoration: underline; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#userModal">ALDIMAR BOAZ</span>
                                        <br>
                                        <span>- São Luis</span>
                                    </td>
                                    <td class="text-sm font-weight-normal" style="min-width: 200px; white-space: wrap;">SSA - Trf IN - 02 pax' s Sedan WITHOUT GUIDE day (from 07:00 to 20:00) (Other States)</td>
                                    <td class="text-sm font-weight-normal">123</td>
                                    <td class="text-sm font-weight-normal">
                                        Lorem ipsum is a dummy text
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        123
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-red-status">Node</div>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        123
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        John Doe
                                        <br>
                                        01/12/2024
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        John Doe
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-purple-status">NOT CONFRIMED</div>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="card mt-3">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                    <div class="d-flex gap-2 align-items-center">
                        <h5 class="mb-0">Associated Hotels</h5>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="table-responsive custom-table-header" style="overflow-y: hidden">
                        <table class="table table-flush" id="datatable-basic3">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CHECK-IN <br> DAY
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CHECK-OUT <br> DAY
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        HOTEL
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        ROOM
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PEOPLE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        COST
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        NOTES FOR <br> SUPPLIER
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        AMOUNT <br> RECEIVABLE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PAID
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PAY <br> DAY
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        BOOKING <br> CREATOR
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        SERVICE <br> STATUS
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        TO ALTER
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        ELIMINATE
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-sm font-weight-bold">
                                        01/12/2024
                                    </td>
                                    <td class="text-sm font-weight-bold">
                                        01/12/2024
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        Pousada Do Buriti <br> - Barreirinhas
                                    </td>
                                    <td class="text-sm font-weight-normal">Double Twin <br> (Standard)</td>
                                    <td class="text-sm font-weight-normal">
                                        Client 1 Client 2
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        123
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        Lorem ipsum is <br> a dummy text
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        2
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-red-status">Node</div>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        2
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        John Doe
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-green-status">CONFIRMED</div>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <button class="btn btn-sm mt-3" style="background-color: #004d73; color: white">
                                            TO ALTER
                                        </button>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <button class="btn btn-sm mt-3" style="background-color: #004d73; color: white">
                                            ELIMINATE
                                        </button>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="text-sm font-weight-bold">
                                        01/12/2024
                                    </td>
                                    <td class="text-sm font-weight-bold">
                                        01/12/2024
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        Pousada Do Buriti <br> - Barreirinhas
                                    </td>
                                    <td class="text-sm font-weight-normal">Double Twin <br> (Standard)</td>
                                    <td class="text-sm font-weight-normal">
                                        Client 1 Client 2
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        123
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        Lorem ipsum is <br> a dummy text
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        2
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-red-status">Node</div>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        2
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        John Doe
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-red-status">REJECTED</div>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <button class="btn btn-sm mt-3" style="background-color: #004d73; color: white">
                                            TO ALTER
                                        </button>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <button class="btn btn-sm mt-3" style="background-color: #004d73; color: white">
                                            ELIMINATE
                                        </button>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="text-sm font-weight-bold">
                                        01/12/2024
                                    </td>
                                    <td class="text-sm font-weight-bold">
                                        01/12/2024
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        Pousada Do Buriti <br> - Barreirinhas
                                    </td>
                                    <td class="text-sm font-weight-normal">Double Twin <br> (Standard)</td>
                                    <td class="text-sm font-weight-normal">
                                        Client 1 Client 2
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        123
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        Lorem ipsum is a <br> dummy text
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        2
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-red-status">Node</div>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        2
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        John Doe
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-purple-status">NOT CONFRIMED</div>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <button class="btn btn-sm mt-3" style="background-color: #004d73; color: white">
                                            TO ALTER
                                        </button>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <button class="btn btn-sm mt-3" style="background-color: #004d73; color: white">
                                            ELIMINATE
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- TODO: MODAL  -->
        <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="addContentModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header d-flex justify-content-between align-items-center">
                        <h5 class="modal-title" id="addContentModalLabel">
                            ALDIMAR BOAZ
                        </h5>
                        <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal" aria-label="Close" style="cursor: pointer" alt="" />
                    </div>
                    <div class="modal-body">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-12 col-md-10">
                                    <h6>Bank Details</h6>
                                    <div class="row">
                                        <div class="col-12 col-md-6">
                                            <h6>
                                                Bank Name:
                                                <span style="font-weight: normal">Bank of America</span>
                                            </h6>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <h6>
                                                Account Number:
                                                <span style="font-weight: normal">1234567890</span>
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-md-6">
                                            <h6>Payment Terms</h6>
                                            <p>Advance Payment</p>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <h6>System Access</h6>
                                            <p>Independently</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-2">
                                    <img src="{{ asset('portal/assets/images/team-2.jpg') }}" alt="" class="img-fluid" style="border-radius: 16px" />
                                </div>
                                <div class="d-flex gap-3 mt-2 flex-wrap">
                                    <h6>Remarks:</h6>
                                    <p>
                                        Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                                        sed do eiusmod tempor incididunt ut labore et dolore magna
                                        aliqua.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
@endsection
