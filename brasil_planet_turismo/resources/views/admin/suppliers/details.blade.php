@extends('layout.portal.master')
@section('title')
    Supplier Details
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Supplier Details
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/supplier-grey-icon.png') }}" alt="Suppliers Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.suppliers.index') }}">Suppliers</a></li>
        </ol>
        <h6 class="mt-0">Supplier Details</h6>
    </nav>
@endsection
@section('style')
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="card p-3">
            <img src="{{ asset('portal/assets/images/welcome-bg.png') }}" alt="">
            <div class="d-flex justify-content-center" style="margin-top: -60px;">
                <div class="card" style="width: 95%;">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                            <div class="d-flex gap-2">
                                <img src="{{ $user->getUserPic() }}" alt="" style="width: 80px; height: 80px; border-radius: 8px;">
                                <div>
                                    <h4 class="d-flex gap-2 flex-wrap align-items-center">
                                        {{ $user->name }}
                                        <span style="width: 15px; height: 15px; border-radius: 10px; background-color: #6BBF50;"></span>
                                        <span>ID: S - {{ $user->id ?? 0 }}</span>
                                    </h4>
                                    <p class="mb-0" style="color: #EEC447;">{{ $user->type }}</p>
                                </div>
                            </div>
                            <div class="d-flex gap-2 align-items-start">
                                <img src="{{ asset('portal/assets/images/location-yellow.png') }}" alt="">
                                <p class="mb-0">{{ @$user->supplier->address }}</p>
                            </div>
                        </div>
                        <div class="card-body px-0">
                            <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                                <h6 class="mb-0">Supplier Details</h6>
                                <p class="mb-0" style="color: #2E5492;">{{ optional($user->supplier)->updated_at ? \Carbon\Carbon::parse($user->supplier->updated_at)->format('d/m/Y, h:i A') : '' }}</p>

                            </div>
                            <div style="width: 100%; height: 1px; background-color: rgba(151, 151, 151, 0.4); margin: 16px 0;"></div>
                            <div class="container-fluid px-0">
                                <div class="row">
                                    <div class="col-12 col-md-3">
                                        <h6 class="mb-0">Email:</h6>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <p class="mb-0">{{ $user->email }}</p>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <h6 class="mb-0">Contact no:</h6>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <p class="mb-0">{{ $user->contact_no }}</p>
                                    </div>
                                </div>
                                @if($user->hasContactEmails())
                                <div class="row mt-2">
                                    <div class="col-12 col-md-3">
                                        <h6 class="mb-0">Contact Emails:</h6>
                                    </div>
                                    <div class="col-12 col-md-9">
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach($user->getContactEmailsArray() as $email)
                                                <span class="badge bg-primary">{{ $email }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endif
                                <div class="row mt-2">
                                    <div class="col-12 col-md-3">
                                        <h6 class="mb-0">Payment Method:</h6>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <p class="mb-0">{{ @$user->supplier->paymentMethod->name }}</p>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <h6 class="mb-0">Currency Preference:</h6>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <p class="mb-0">{{ @$user->supplier->paymentMethod->iso_code }}</p>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-12 col-md-3">
                                        <h6 class="mb-0">Service Type:</h6>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <p class="mb-0">{{ $user->supplier->supplier_type ?? '' }}</p>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <h6 class="mb-0">Service By:</h6>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <p class="mb-0">{{ $user->supplier && $user->supplier->services->first() ? $user->supplier->services->first()->service_by : 'Not assigned' }}</p>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-12 col-md-3">
                                        <h6 class="mb-0">Vehicle:</h6>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <p class="mb-0">
                                            @if($user->supplier && $user->supplier->services->first() && $user->supplier->services->first()->details->first() && $user->supplier->services->first()->details->first()->vehicleType)
                                                {{ $user->supplier->services->first()->details->first()->vehicleType->title ?? $user->supplier->services->first()->details->first()->vehicleType->name }}
                                            @else
                                                Not assigned
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-12 col-md-3">
                                        <h6 class="mb-0">Supplier Notes:</h6>
                                    </div>
                                    <div class="col-12 col-md-9">
                                        <p class="mb-0">{{ $user->supplier->description ?? 'No notes available' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mt-5">
                                <h6 class="mb-0">Additional Comments</h6>
                            </div>
                            <div style="width: 100%; height: 1px; background-color: rgba(151, 151, 151, 0.4); margin: 16px 0;"></div>
                            <textarea name="" id="" placeholder="Additional Comments" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
@endsection
