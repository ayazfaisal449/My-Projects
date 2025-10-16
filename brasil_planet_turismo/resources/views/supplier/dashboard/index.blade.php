@extends('layout.portal.master')
@section('title')
    Dashboard
@endsection
@section('type')
    Supplier
@endsection
@section('page')
    Dashboard
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/dashboard-grey-icon.png') }}" alt="Dashboard Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        </ol>
        <h6 class="mt-0">Dashboard</h6>
    </nav>
@endsection
@section('style')
@endsection

@section('content')
@endsection

@section('script')
@endsection
