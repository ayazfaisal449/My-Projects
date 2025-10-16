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
                <img src="{{ asset('portal/assets/images/booking-grey-icon.png') }}" alt="Bookings Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.bookings.index') }}">Bookings</a></li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="javascript:void(0)">Voucher</a></li>
        </ol>
        <h6 class="mt-0">Edit Voucher</h6>
    </nav>
@endsection
@section('style')
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div style="background-image: url({{ asset('portal/assets/images/service-details.png') }}); background-size: cover; background-repeat: no-repeat; background-position: center; text-align: center; padding: 2.3rem; position: relative; ">
            <h5 style="margin: 0; font-size: 1.5rem; color: white">
                Edit Voucher
            </h5>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div class="d-flex gap-2 align-items-center">
                                <h6 class="mb-0">Voucher Status</h6>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault" checked="" />
                                </div>
                            </div>
                            <div class="d-flex gap-2 align-items-center flex-wrap">
                                <div class="form-group mb-0 me-2" style="width: 200px">
                                    <select class="form-select">
                                        <option>Select Language</option>
                                        <option>Portuguese</option>
                                        <option>Spanish</option>
                                        <option>English</option>
                                        <option>French</option>
                                        <option>Dutch</option>
                                        <option>Irish</option>
                                        <option>Italian</option>
                                    </select>
                                </div>
                                <button class="btn mb-0" style="color: #0000ee; background-color: none; border: 1px solid #2e5492; box-shadow: none; text-decoration: underline; "
                                    onclick="window.location.href = '{{ route('admin.bookings.voucher.add') }}'">
                                    <img src="{{ asset('portal/assets/images/add-circle-icon.png') }}" class="me-1" alt="" />
                                    Create Voucher
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="custom-voucher-container">
                            <div class="container-fluid p-0">
                                <div class="row p-0 ms-0 me-0">
                                    <div class="col-12 col-md-4 p-0">
                                        <div class="custom-voucher-item custom-voucher-border-right d-flex gap-2 align-items-start">
                                            <img style="margin-top: 5px" src="{{ asset('portal/assets/images/slip.png') }}" alt="" />
                                            <div style="width: 100%">
                                                <h6 class="mb-0">A/Te:</h6>
                                                <input type="text" class="form-control" placeholder="FANTTUR - São Luís" style="margin-top: 16px" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4 p-0">
                                        <div class="custom-voucher-item custom-voucher-border-right d-flex gap-2 align-items-start">
                                            <img style="margin-top: 5px" src="{{ asset('portal/assets/images/phone.png') }}" alt="" />
                                            <div style="width: 100%">
                                                <h6 class="mb-0">Número De Contato/Contact No:</h6>
                                                <input type="text" class="form-control" placeholder="98 - 3082 3300" style="margin-top: 16px" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4 p-0">
                                        <div class="custom-voucher-item d-flex gap-2 align-items-start">
                                            <img style="margin-top: 5px" src="{{ asset('portal/assets/images/address.png') }}" alt="" />
                                            <div style="width: 100%">
                                                <h6 class="mb-0">Endereço/Address:</h6>
                                                <input type="text" class="form-control" placeholder="123 Main Street, Brazil,78903" style="margin-top: 16px" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row p-0 ms-0 me-0 custom-voucher-border-top custom-voucher-border-bottom">
                                    <div class="col-12 col-md-4 ms-0 me-0 ps-0 pe-0">
                                        <div class="custom-voucher-item">
                                            <h6 class="mb-0">
                                                Contra Esta Ordem, Forneça Ao Sr. (S):
                                            </h6>
                                            <h6 class="mb-0">
                                                Against This Order Please Provide To Mr (s):
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-8">
                                        <div class="custom-voucher-item">
                                            <textarea type="text" class="form-control" placeholder="- 1 - BERTOLINI - 2 - TORMENA - 3 - FOSCO - 4 - GOVERNATORI - 5 - BERNARDINI - 6 - POZZANA - 7 - CHIOMINTO - 8 - GANZ - 9 - BOETTCHER - 10 - RUNGGATSCHER" style="margin-top: 16px"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row p-0 ms-0 me-0">
                                    <div class="col-12 col-md-4 ms-0 me-0 ps-0 pe-0">
                                        <div class="custom-voucher-item custom-voucher-border-right d-flex gap-2 align-items-start">
                                            <img style="margin-top: 5px" src="{{ asset('portal/assets/images/date.png') }}" alt="" />
                                            <div style="width: 100%">
                                                <h6 class="mb-0">Data/Date:</h6>
                                                <input type="text" class="form-control" placeholder="FANTTUR - São Luís" style="margin-top: 16px" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 ms-0 me-0 ps-0 pe-0">
                                        <div class="custom-voucher-item custom-voucher-border-right d-flex gap-2 align-items-start">
                                            <img style="margin-top: 5px" src="{{ asset('portal/assets/images/time.png') }}" alt="" />
                                            <div style="width: 100%">
                                                <h6 class="mb-0">Tempo/Time:</h6>
                                                <input type="text" class="form-control" placeholder="98 - 3082 3300" style="margin-top: 16px" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-5 ms-0 me-0 ps-0 pe-0">
                                        <div class="custom-voucher-item d-flex gap-2">
                                            <div style="width: 100%">
                                                <h6 class="mb-0">
                                                    Contato de emergência/Emergency Contact:
                                                </h6>
                                                <div class="row">
                                                    <div class="col-12 col-md-6">
                                                        <div class="d-flex gap-2 align-items-center flex-wrap">
                                                            <h6 class="mb-0">Name:</h6>
                                                            <input type="text" class="form-control" placeholder="Francesco Catalani" style="width: 150px; margin-top: 16px" />
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <div class="d-flex gap-2 align-items-center flex-wrap">
                                                            <h6 class="mb-0">Contact No:</h6>
                                                            <input type="text" class="form-control" placeholder="98 - 3082 3300" style="width: 150px; margin-top: 16px" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row p-0 ms-0 me-0 custom-voucher-border-top custom-voucher-border-bottom">
                                    <div class="col-12 col-md-4 ms-0 me-0 ps-0 pe-0">
                                        <div class="custom-voucher-item">
                                            <h6 class="mb-0">Descrição/Desc:</h6>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-8">
                                        <div class="custom-voucher-item">
                                            <textarea type="text" class="form-control" placeholder="São Luís: Private Transfer from Airport to Hotel in air-conditioned vehicle." style="margin-top: 16px"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row p-0">
                                    <div class="col-12 col-md-2">
                                        <div class="custom-voucher-item d-flex gap-2 align-items-start">
                                            <img src="{{ asset('portal/assets/images/logo-centered.png') }}" alt="" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="custom-voucher-item d-flex flex-column gap-2 align-items-center justify-content-center">
                                            <img src="{{ asset('portal/assets/images/address.png') }}" alt="" />
                                            <input type="text" class="form-control" placeholder="EDIFICIO GOLDEN TOWER ONE 514 MARANHAO ESTADO, 1 - RENASCENCA ll, SÃO LUÍS - MA, CEP 65075-038-BRASIL" style="margin-top: 16px" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="custom-voucher-item d-flex flex-column gap-2 align-items-center justify-content-center">
                                            <img src="{{ asset('portal/assets/images/email.png') }}" alt="" />
                                            <input type="text" class="form-control" placeholder="BRASIL PLANET TOURISM FINANCEIRO@BRASILPLANET.COM.BR +55 (98) 32273944" style="margin-top: 16px" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-2">
                                        <div class="custom-voucher-item d-flex flex-column gap-2 align-items-center justify-content-center">
                                            <img src="{{ asset('portal/assets/images/award.png') }}" alt="" />
                                            <input type="text" class="form-control" placeholder="MINISTRY OF TOURISM 10020553100001-5" style="margin-top: 16px" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-2">
                                        <div class="custom-voucher-item d-flex flex-column gap-2 align-items-center justify-content-center">
                                            <img src="{{ asset('portal/assets/images/voucher.png') }}" alt="" />
                                            <input type="text" class="form-control" placeholder="VOUCHER NO 00050/2024" style="margin-top: 16px" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button class="btn mt-4" style="background-color: #2e5492; color: white" onclick="window.location.href = '{{ route('admin.bookings.voucher.index') }}'">
                                SAVE CHANGES
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
@endsection
