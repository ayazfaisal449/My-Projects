@extends('agent.layout.master')
@section('title')
    Orders
@endsection
@section('type')
    Agent
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm text-dark font-weight-bold" aria-current="page">Orders</li>
        </ol>
    </nav>
@endsection
@section('style')
    <style>
        .avatar-edit {
            position: relative;
            right: 0;
            bottom: 0;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            z-index: 1;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .avatar-profile {
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            border-radius: 50rem;
            height: 90px;
            width: 90px;
            transition: all .2s ease-in-out;
        }

        .avatar-edit input {
            display: none;
        }

        .avatar-edit label {
            display: inline-block;
            width: 100%;
            height: 100%;
            margin-left: 120px;
            position: absolute;
            z-index: 1;
            cursor: pointer;
            background: url("{{ asset('portal/assets/img/camera.svg') }}") center center no-repeat;
            background-size: 100%;
        }

        .tabbable-panel {
            border: 1px solid #eee;
            padding: 10px;
        }

        .tabbable-line>.nav-tabs {
            border: none;
            margin: 0;
        }

        .tabbable-line>.nav-tabs>li {
            margin: 13px;
        }

        .tabbable-line>.nav-tabs>li>a {
            border: 0;
            margin-right: 0;
            color: #737373;
        }

        .tabbable-line>.nav-tabs>li>a>i {
            color: #a6a6a6;
        }

        .tabbable-line>.nav-tabs>li.open>a,
        .tabbable-line>.nav-tabs>li:hover>a {
            border: 0;
            background: none !important;
            color: #2E5069;
        }

        .tabbable-line>.nav-tabs>li.open>a>i,
        .tabbable-line>.nav-tabs>li:hover>a>i {
            color: #a6a6a6;
        }

        .tabbable-line>.nav-tabs>li.open .dropdown-menu,
        .tabbable-line>.nav-tabs>li:hover .dropdown-menu {
            margin-top: 0;
        }

        .tabbable-line>.nav-tabs>li.active {
            border-bottom: 4px solid #2E5069;
            position: relative;
        }

        .tabbable-line>.nav-tabs>li.active>a {
            border: 0;
            color: #2E5069;
            font-weight: bolder !important;

        }

        .tabbable-line>.nav-tabs>li.active>a>i {
            color: #404040;
        }

        .tabbable-line>.tab-content {
            margin-top: -3px;
            background-color: #fff;
            border: 0;
            border-top: 1px solid #eee;
            /* padding: 15px 0; */
        }

        .portlet .tabbable-line>.tab-content {
            padding-bottom: 0;
        }

        /*//Datatable Search Hide//*/
        input.dataTable-input {
            display: none !important;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="col-lg-12 d-flex justify-content-between">
            @session('paypal_message')
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 1100">
                    <div class="toast align-items-center text-white bg-secondary border-0 show" style="width:500px;background-color: #c5c5c8 !important;" role="alert">
                        <div class="d-flex">
                            <div class="toast-body p-4 text-dark">
                                <p>
                                    <b>{{ session('paypal_message') }}</b>
                                </p>
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                        </div>
                    </div>
                </div>
            @endsession
            <div>
                <h5 class="py-2 pb-0 px-2">Orders</h5>
            </div>
            <div class="d-flex">
                <div class="dropdown d-inline" id="allOrders" style=" width: 230px;">
                    <select class="form-control" name="choices-category" id="choices-category">
                        <option value="" selected="">Select Status</option>
                        <option value="Pending">Pending</option>
                        <option value="Started">Started</option>
                        <option value="Signs Picked Up from Agent">Signs Picked Up from Agent</option>
                        <option value="Signs Placed For Open House">Signs Placed For Open House</option>
                        <option value="Review by Agent">Review by Agent</option>
                        <option value="Approved by Agent">Approved by Agent</option>
                        <option value="Signs Dropped Off to Agent">Signs Dropped Off to Agent</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <div class="ms-2">
                    <div class="input-group">
                        <span class="input-group-text text-body"><i class="fas fa-search" aria-hidden="true"></i></span>
                        <input type="text" class="form-control" id="dataTableSearchBox" placeholder="Type here...">
                    </div>
                </div>
                <div class="px-2 pe-0" id="btnAllOrder" style="display: block;">
                    <a href="{{ route('agent.orders.create') }}">
                        <button type="button" class="btn btn-primary btn-sl mb-0">Create Order</button>
                    </a>
                </div>
            </div>
        </div>
        <div class="row mx-0 d-none">
            <div class="d-lg-flex">
                <h5 class="py-2 pb-0">Orders</h5>
                <div class="ms-auto d-flex gap-2" id="button-container">
                    <div class="w-75" id="allorders" style="display: block;">
                        <select class="form-control" name="choices-category" id="choices-category">
                            <option value="Choice 0" selected="">Select Status</option>
                            <option value="Choice 1">Reached</option>
                            <option value="Choice 2">Picked</option>
                            <option value="Choice 3">Delivered</option>
                            <option value="Choice 4">Accepted</option>
                            <option value="Choice 5">Retrieved</option>
                            <option value="Choice 6">Completed</option>
                            <option value="Choice 7">Signs Returned</option>
                            <option value="Choice 8">Pending</option>
                        </select>
                    </div>
                    <div class="w-75" id="activeOrder" style="display: none;">
                        <select class="form-control" name="choices-sizes" id="choices-sizes">
                            <option value="Choice 0" selected="">Select Status</option>
                            <option value="Choice 1">Reached</option>
                            <option value="Choice 2">Picked</option>
                            <option value="Choice 3">Delivered</option>
                            <option value="Choice 4">Accepted</option>
                        </select>
                    </div>
                    <div class="w-75" id="historyOrder" style="display: none;">
                        <select class="form-control" name="choices-currency" id="choices-currency">
                            <option value="Choice 0" selected="">Select Status</option>
                            <option value="Choice 1">Retrieved</option>
                            <option value="Choice 2">Completed</option>
                            <option value="Choice 3">Signs Returned</option>
                            <option value="Choice 4">Pending</option>
                        </select>
                    </div>
                    <div class="w-75">
                        <div class="input-group">
                            <span class="input-group-text text-body">
                                <i class="fas fa-search" aria-hidden="true"></i>
                            </span>
                            <input type="text" class="form-control" placeholder="Type here...">
                        </div>
                    </div>
                    <div class="w-60" id="btnAllOrder" style="display: block;">
                        <a href="{{ route('agent.orders.create') }}">
                            <button type="button" class="btn btn-primary btn-sl mb-0">Create Order</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12" style="border-radius: 10%;box-shadow:none; ">
            <div class="tabbable-line">
                <ul class="nav nav-tabs">
                    <li data-tab="all-orders"
                        class="{{ request('tab') == 'all-orders' ? 'active' : '' }} tab-link-update px-3">
                        <a href="#tab_all_orders" data-toggle="tab" class="font-weight-bold text-md"
                            id="all-orders-tab">All Orders<span
                                class="text-xs ps-2">({{ count($ordersList) ?? 0 }})</span></a>
                    </li>
                    <li data-tab="active-orders"
                        class="{{ request('tab') == 'active-orders' ? 'active' : '' }} tab-link-update px-3">
                        <a href="#tab_active_orders" data-toggle="tab" class="font-weight-bold text-md"
                            id="active-orders-tab">Active Orders<span
                                class="text-xs ps-2">({{ count($activeOrders) ?? 0 }})</span></a>
                    </li>
                    <li data-tab="history-orders"
                        class="{{ request('tab') == 'history-orders' ? 'active' : '' }} tab-link-update px-3">
                        <a href="#tab_history_orders" data-toggle="tab" class="font-weight-bold text-md"
                            id="history-orders-tab">History<span
                                class="text-xs ps-2">({{ count($completedOrders) ?? 0 }})</span></a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane {{ request('tab') == 'all-orders' ? 'active' : '' }}" id="tab_all_orders">
                        <div class="card p-3 pb-1">
                            <div class="table-responsive">
                                <table class="table table-flush" id="orders-list">
                                    <thead class="" style="background-color: #E9EDF0;">
                                        <tr>
                                            <th class="text-dark opacity-9">ID</th>
                                            <th class="text-dark opacity-9">No of Signs</th>
                                            <th class="text-dark opacity-9">Pickup Address</th>
                                            <th class="text-dark opacity-9">Return Address</th>
                                            <th class="text-dark opacity-9">Date</th>
                                            <th class="text-dark opacity-9">Time</th>
                                            <th class="text-dark opacity-9">Order Type</th>
                                            <th class="text-dark opacity-9">Driver Name</th>
                                            <th class="text-dark opacity-9">Bill</th>
                                            <th class="text-dark opacity-9">Status</th>
                                            <th class="text-dark opacity-9">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php($order_no = 0)
                                        @foreach ($ordersList as $order)
                                            @php($order_no++)
                                            <tr class="remove_order_{{ $order_no ?? '' }}">
                                                <td class="text-xs ">
                                                    {{ $order->order_id ?? '-' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->no_of_signs ?? '-' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->signs_pick_up_address_from_agent ?? '-' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->signs_drop_off_address_to_agent ?? '-' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->signs_drop_off_address_to_agent_date ?? '-' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->signs_drop_off_address_to_agent_time ?? '-' }}
                                                </td>
                                                <td class="text-xs ">
                                                    Accepted - {{ $order->request_status }}
                                                </td>
                                                <td>
                                                    {{ $order->orderRequest?->driver?->first_name }}
                                                    {{ $order->orderRequest?->driver?->last_name }}

                                                    {{-- <div class="d-flex py-1">
                                                    <div>
                                                        <img src="{{ asset('portal/assets/img/team-3.jpg') }}" class="avatar rounded-circle me-3 avatar-sm" alt="image">
                                                    </div>
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <p class="text-xs text-secondary mb-0">Johnny Barrett</p>
                                                    </div>
                                                </div> --}}
                                                </td>
                                                <td class="text-xs ">
                                                    ${{ $order->charges }}
                                                    {{-- @if ($order->request_status == 'Full Service')
                                                        ${{ number_format($order->placementPricing->drivers_pay ?? 0.0, 2) }}
                                                    @elseif ($order->request_status == 'Sign Pickup only')
                                                        ${{ number_format(($order->placementPricing->drivers_pay ?? 0.0) / 2, 2) }}
                                                    @elseif ($order->request_status == 'Sign Dropoff only')
                                                        ${{ number_format(($order->placementPricing->drivers_pay ?? 0.0) / 2, 2) }}
                                                    @else
                                                        -
                                                    @endif --}}
                                                </td>
                                                <td class="text-xs">
                                                    <span
                                                        class="badge {{ $order->status === 'Cancelled' ? 'badge-danger' : 'badge-info' }} w-100">{{ $order->status ?? '-' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if ($order->status === 'Cancelled')
                                                        <a
                                                            href="{{ route('agent.orders.detail', \Illuminate\Support\Facades\Crypt::encrypt($order->id)) }}">
                                                            <img alt="icon"
                                                                src="{{ asset('portal/assets/img/delete-svgrepo-com-1.png') }}" />
                                                        </a>
                                                    @elseif ($order->status === 'Completed')
                                                        {{-- Delete Button --}}
                                                        <a href="javascript:">
                                                            <img alt="icon" class="deleteOrder-info"
                                                                data-removed-class="remove_order_{{ $order_no ?? '' }}"
                                                                data-action-url="{{ route('admin.orders.delete', Crypt::encrypt($order->id)) }}"
                                                                src="{{ asset('portal/assets/img/delete-svgrepo-com.png') }}" />
                                                        </a>
                                                        {{-- Edit Button --}}
                                                        <a
                                                            href="{{ route('agent.orders.edit', \Illuminate\Support\Facades\Crypt::encrypt($order->id)) }}">
                                                            <img alt="icon"
                                                                src="{{ asset('portal/assets/img/delete-svgrepo-com-2.png') }}" />
                                                        </a>
                                                        {{-- View Detail Button --}}
                                                        <a
                                                            href="{{ route('agent.orders.detail', \Illuminate\Support\Facades\Crypt::encrypt($order->id)) }}">
                                                            <img alt="icon"
                                                                src="{{ asset('portal/assets/img/delete-svgrepo-com-1.png') }}" />
                                                        </a>
                                                    @else
                                                        {{-- Cancel Button --}}
                                                        <a href="javascript:">
                                                            <img alt="icon" class="cancelOrder-info"
                                                                src="{{ asset('portal/assets/img/block.png') }}"
                                                                style="width: 22px;"
                                                                data-removed-class="remove_order_{{ $order_no ?? '' }}"
                                                                data-action-url-penalty="{{ route('admin.orders.cancel.penalty', Crypt::encrypt($order->id)) }}"
                                                                data-action-url-penalty-payment="{{ route('admin.orders.cancel.penalty.payment', Crypt::encrypt($order->id)) }}"
                                                                data-action-url-cancel="{{ route('admin.orders.cancel', Crypt::encrypt($order->id)) }}" />
                                                        </a>
                                                        {{-- Delete Button --}}
                                                        {{-- <a href="javascript:">
                                                            <img alt="icon" class="deleteOrder-info"
                                                                data-removed-class="remove_order_{{ $order_no ?? '' }}"
                                                                data-action-url="{{ route('admin.orders.delete', Crypt::encrypt($order->id)) }}"
                                                                src="{{ asset('portal/assets/img/delete-svgrepo-com.png') }}" />
                                                        </a> --}}
                                                        {{-- Edit Button --}}
                                                        {{-- <a
                                                            href="{{ route('agent.orders.edit', \Illuminate\Support\Facades\Crypt::encrypt($order->id)) }}">
                                                            <img alt="icon"
                                                                src="{{ asset('portal/assets/img/delete-svgrepo-com-2.png') }}" />
                                                        </a> --}}
                                                        {{-- View Detail Button --}}
                                                        <a
                                                            href="{{ route('agent.orders.detail', \Illuminate\Support\Facades\Crypt::encrypt($order->id)) }}">
                                                            <img alt="icon"
                                                                src="{{ asset('portal/assets/img/delete-svgrepo-com-1.png') }}" />
                                                        </a>

                                                        {{-- View Edit Button --}}
                                                        <a
                                                            href="{{ route('agent.orders.edit', \Illuminate\Support\Facades\Crypt::encrypt($order->id)) }}">
                                                            <img alt="icon"
                                                                src="{{ asset('portal/assets/img/delete-svgrepo-com-2.png') }}" />
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane {{ request('tab') == 'active-orders' ? 'active' : '' }}" id="tab_active_orders">
                        <div class="card p-3 pb-1">
                            <div class="table-responsive">
                                <table class="table table-flush" id="active-order-list">
                                    <thead class="" style="background-color: #E9EDF0;">
                                        <tr>
                                            <th class="text-dark opacity-9">ID</th>
                                            <th class="text-dark opacity-9">No of Signs</th>
                                            <th class="text-dark opacity-9">Pickup Address</th>
                                            <th class="text-dark opacity-9">Return Address</th>
                                            <th class="text-dark opacity-9">Date</th>
                                            <th class="text-dark opacity-9">Time</th>
                                            <th class="text-dark opacity-9">Order Type</th>
                                            <th class="text-dark opacity-9">Driver Name</th>
                                            <th class="text-dark opacity-9">Compensation</th>
                                            <th class="text-dark opacity-9">Status</th>
                                            <th class="text-dark opacity-9">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php($order_no = 0)
                                        @foreach ($activeOrders as $order)
                                            @php($order_no++)
                                            <tr class="remove_order_{{ $order_no ?? '' }}">
                                                <td class="text-xs ">
                                                    {{ $order->order_id ?? '-' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->no_of_signs ?? '-' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->signs_pick_up_address_from_agent ?? '-' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->signs_drop_off_address_to_agent ?? '-' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->signs_drop_off_address_to_agent_date ?? '' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->signs_drop_off_address_to_agent_time ?? '' }}
                                                </td>
                                                <td class="text-xs ">
                                                    Accepted - {{ $order->request_status }}
                                                </td>
                                                <td>
                                                    {{ $order->orderRequest?->driver?->first_name }}
                                                    {{ $order->orderRequest?->driver?->last_name }}
                                                    {{-- <div class="d-flex py-1">
                                                    <div>
                                                        <img src="{{ asset('portal/assets/img/team-3.jpg') }}" class="avatar rounded-circle me-3 avatar-sm" alt="image">
                                                    </div>
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <p class="text-xs text-secondary mb-0">Johnny Barrett</p>
                                                    </div>
                                                </div> --}}
                                                </td>
                                                <td class="text-xs ">
                                                    {{-- @if ($order->request_status == 'Full Service')
                                                        ${{ number_format($order->placementPricing->drivers_pay ?? 0.0, 2) }}
                                                    @elseif ($order->request_status == 'Sign Pickup only')
                                                        ${{ number_format(($order->placementPricing->drivers_pay ?? 0.0) / 2, 2) }}
                                                    @elseif ($order->request_status == 'Sign Dropoff only')
                                                        ${{ number_format(($order->placementPricing->drivers_pay ?? 0.0) / 2, 2) }}
                                                    @else
                                                        -
                                                    @endif --}}
                                                    ${{ $order->charges }}
                                                </td>
                                                <td class="text-xs">
                                                    {{-- <span class="badge badge-secondary w-100">Retrieved</span>
                                                <span class="badge badge-success w-100">Completed</span>
                                                <span class="badge badge-danger w-100">Signs Returned</span> --}}
                                                    <span
                                                        class="badge {{ $order->status === 'Cancelled' ? 'badge-danger' : 'badge-info' }} w-100">{{ $order->status ?? '-' }}</span>
                                                </td>
                                                <td>
                                                    @if ($order->status === 'Cancelled')
                                                        <a
                                                            href="{{ route('agent.orders.detail', \Illuminate\Support\Facades\Crypt::encrypt($order->id)) }}">
                                                            <img alt="icon"
                                                                src="{{ asset('portal/assets/img/delete-svgrepo-com-1.png') }}" />
                                                        </a>
                                                    @else
                                                        {{-- View Cancel Button --}}
                                                        <a href="javascript:">
                                                            <img alt="icon" class="cancelOrder-info"
                                                                src="{{ asset('portal/assets/img/block.png') }}"
                                                                style="width: 22px;"
                                                                data-removed-class="remove_order_{{ $order_no ?? '' }}"
                                                                data-action-url-penalty="{{ route('admin.orders.cancel.penalty', Crypt::encrypt($order->id)) }}"
                                                                data-action-url-penalty-payment="{{ route('admin.orders.cancel.penalty.payment', Crypt::encrypt($order->id)) }}"
                                                                data-action-url-cancel="{{ route('admin.orders.cancel', Crypt::encrypt($order->id)) }}" />
                                                        </a>
                                                        {{-- <a href="javascript:">
                                                            <img alt="icon" class="deleteOrder-info"
                                                                data-removed-class="remove_order_{{ $order_no ?? '' }}"
                                                                data-action-url="{{ route('admin.orders.delete', Crypt::encrypt($order->id)) }}"
                                                                src="{{ asset('portal/assets/img/delete-svgrepo-com.png') }}" />
                                                        </a> --}}
                                                        {{-- View Detail Button --}}
                                                        <a
                                                            href="{{ route('agent.orders.detail', \Illuminate\Support\Facades\Crypt::encrypt($order->id)) }}">
                                                            <img alt="icon"
                                                                src="{{ asset('portal/assets/img/delete-svgrepo-com-1.png') }}" />
                                                        </a>
                                                        {{-- <a
                                                            href="{{ route('agent.orders.edit', \Illuminate\Support\Facades\Crypt::encrypt($order->id)) }}">
                                                            <img alt="icon"
                                                                src="{{ asset('portal/assets/img/delete-svgrepo-com-2.png') }}" />
                                                        </a> --}}
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane {{ request('tab') == 'history-orders' ? 'active' : '' }}"
                        id="tab_history_orders">
                        <div class="card p-3 pb-1">
                            <div class="table-responsive">
                                <table class="table table-flush" id="completed-order-list">
                                    <thead class="" style="background-color: #E9EDF0;">
                                        <tr>
                                            <th class="text-dark opacity-9">ID</th>
                                            <th class="text-dark opacity-9">No of Signs</th>
                                            <th class="text-dark opacity-9">Pickup Address</th>
                                            <th class="text-dark opacity-9">Return Address</th>
                                            <th class="text-dark opacity-9">Date</th>
                                            <th class="text-dark opacity-9">Time</th>
                                            <th class="text-dark opacity-9">Order Type</th>
                                            <th class="text-dark opacity-9">Driver Name</th>
                                            <th class="text-dark opacity-9">Compensation</th>
                                            <th class="text-dark opacity-9">Status</th>
                                            <th class="text-dark opacity-9">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php($order_no = 0)
                                        @foreach ($completedOrders as $order)
                                            @php($order_no++)
                                            <tr class="remove_order_{{ $order_no ?? '' }}">
                                                <td class="text-xs ">
                                                    {{ $order->order_id ?? '-' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->no_of_signs ?? '-' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->signs_pick_up_address_from_agent ?? '-' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->signs_drop_off_address_to_agent ?? '-' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->signs_drop_off_address_to_agent_date ?? '' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->signs_drop_off_address_to_agent_time ?? '' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->request_status }}
                                                </td>
                                                <td>
                                                    {{ $order->orderRequest?->driver?->first_name }}
                                                    {{ $order->orderRequest?->driver?->last_name }}

                                                    {{-- <div class="d-flex py-1">
                                                    <div>
                                                        <img src="{{ asset('portal/assets/img/team-3.jpg') }}" class="avatar rounded-circle me-3 avatar-sm" alt="image">
                                                    </div>
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <p class="text-xs text-secondary mb-0">Johnny Barrett</p>
                                                    </div>
                                                </div> --}}
                                                </td>
                                                <td class="text-xs ">
                                                    {{-- @if ($order->request_status == 'Full Service')
                                                        ${{ number_format($order->placementPricing->drivers_pay ?? 0.0, 2) }}
                                                    @elseif ($order->request_status == 'Sign Pickup only')
                                                        ${{ number_format(($order->placementPricing->drivers_pay ?? 0.0) / 2, 2) }}
                                                    @elseif ($order->request_status == 'Sign Dropoff only')
                                                        ${{ number_format(($order->placementPricing->drivers_pay ?? 0.0) / 2, 2) }}
                                                    @else
                                                        -
                                                    @endif --}}
                                                    ${{ $order->charges }}
                                                </td>
                                                <td class="text-xs">
                                                    {{-- <span class="badge badge-secondary w-100">Retrieved</span>
                                                <span class="badge badge-success w-100">Completed</span>
                                                <span class="badge badge-danger w-100">Signs Returned</span> --}}
                                                    <span
                                                        class="badge {{ $order->status === 'Cancelled' ? 'badge-danger' : 'badge-info' }} w-100">{{ $order->status ?? '-' }}</span>
                                                </td>
                                                <td>
                                                    @if ($order->status === 'Cancelled')
                                                        <a
                                                            href="{{ route('agent.orders.detail', \Illuminate\Support\Facades\Crypt::encrypt($order->id)) }}">
                                                            <img alt="icon"
                                                                src="{{ asset('portal/assets/img/delete-svgrepo-com-1.png') }}" />
                                                        </a>
                                                    @else
                                                        {{-- <a href="javascript:">
                                                            <img alt="icon" class="cancelOrder-info"
                                                                src="{{ asset('portal/assets/img/block.png') }}"
                                                                style="width: 22px;"
                                                                data-removed-class="remove_order_{{ $order_no ?? '' }}"
                                                                data-action-url-penalty="{{ route('admin.orders.cancel.penalty', Crypt::encrypt($order->id)) }}"
                                                                data-action-url-penalty-payment="{{ route('admin.orders.cancel.penalty.payment', Crypt::encrypt($order->id)) }}"
                                                                data-action-url-cancel="{{ route('admin.orders.cancel', Crypt::encrypt($order->id)) }}" />
                                                        </a> --}}
                                                        <a href="javascript:">
                                                            <img alt="icon" class="deleteOrder-info"
                                                                data-removed-class="remove_order_{{ $order_no ?? '' }}"
                                                                data-action-url="{{ route('admin.orders.delete', Crypt::encrypt($order->id)) }}"
                                                                src="{{ asset('portal/assets/img/delete-svgrepo-com.png') }}" />
                                                        </a>
                                                        <a
                                                            href="{{ route('agent.orders.detail', \Illuminate\Support\Facades\Crypt::encrypt($order->id)) }}">
                                                            <img alt="icon"
                                                                src="{{ asset('portal/assets/img/delete-svgrepo-com-1.png') }}" />
                                                        </a>
                                                        <a
                                                            href="{{ route('agent.orders.edit', \Illuminate\Support\Facades\Crypt::encrypt($order->id)) }}">
                                                            <img alt="icon"
                                                                src="{{ asset('portal/assets/img/delete-svgrepo-com-2.png') }}" />
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="cancelInfoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            role="dialog" aria-labelledby="cancelInfoModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered " role="document" style="">
                <div class="modal-content">
                    <div class="modal-body p-5 d-none" id="cancelOrderInfo-loader">
                        <div class="text-center mt-3">
                            <span class="spinner-border spinner-border-xl" role="status" aria-hidden="true"></span>
                        </div>
                    </div>
                    <div class="modal-body p-5 cancelOrderConfirmation d-none">
                        <div class="d-flex justify-content-center">
                            <img src="{{ asset('portal/assets/img/Path 79277.png') }}" alt="icon" />
                        </div>
                        <div class="text-center">
                            <h3>Are you sure?</h3>
                            <p class="text-dark font-weight-bold">You won't be able to revert this!</p>
                        </div>
                        <div class="conformation">
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button"
                                    class="d-flex btn btn-primary float-end btn-md mt-3 mb-0 text-white cancel-order">
                                    <span>YES CANCEL IT</span>
                                    <div id="cancelOrder-loader" class="mx-2 me-0 d-none">
                                        <span class="spinner-border spinner-border-sm" role="status"
                                            aria-hidden="true"></span>
                                    </div>
                                </button>
                                <button type="button" class="btn btn-danger float-end btn-md mt-3 mb-0 text-white"
                                    data-bs-dismiss="modal" aria-label="Close">
                                    <span>BACK</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body p-5 cancelOrderPenalty d-none">
                        <div class="d-flex justify-content-center">
                            <img src="{{ asset('portal/assets/img/cancelling.svg') }}" alt="icon" />
                        </div>
                        <div class="text-center">
                            <p class="text-dark font-weight-bold pt-3 mb-2 text-lg">You are cancelling this order after
                                <br><b>24 hours</b> you have to pay a penalty for this
                            </p>
                        </div>
                        <div class="conformation">
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button"
                                    class="d-flex btn btn-primary float-end btn-md mt-3 mb-0 text-white cancelOrder-penalty">
                                    <span>YES CANCEL IT</span>
                                    <div id="cancelOrderPenalty-loader" class="mx-2 me-0 d-none">
                                        <span class="spinner-border spinner-border-sm" role="status"
                                            aria-hidden="true"></span>
                                    </div>
                                </button>
                                <button type="button" class="btn btn-danger float-end btn-md mt-3 mb-0 text-white"
                                    data-bs-dismiss="modal" aria-label="Close">
                                    <span>BACK</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body p-5 cancelOrderPenaltyPaymentConfirmation d-none">
                        <div class="d-flex justify-content-center">
                            <img src="{{ asset('portal/assets/img/cancelling.svg') }}" alt="icon" />
                        </div>
                        <div class="text-center">
                            <p class="text-dark font-weight-bold pt-3 mb-2 text-lg">Your Order has been cancelled</p>
                            <h3 class="text-danger">Penalty : ${{ $penalty ?? 0 }}</h3>
                        </div>
                        <div class="conformation">
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button"
                                    class="d-flex btn btn-primary float-end btn-md mt-3 mb-0 text-white cancelOrderPenalty-payment">
                                    <span>CONTINUE</span>
                                    <div id="cancelOrderPenaltyPayment-loader" class="mx-2 me-0 d-none">
                                        <span class="spinner-border spinner-border-sm" role="status"
                                            aria-hidden="true"></span>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="deleteInfoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            role="dialog" aria-labelledby="deleteInfoModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered " role="document" style="">
                <div class="modal-content">
                    <div class="modal-body p-5">
                        <div class="d-flex justify-content-center">
                            <img src="{{ asset('portal/assets/img/Path 79277.png') }}" alt="icon" />
                        </div>
                        <div class="text-center">
                            <h3>Are you sure?</h3>
                            <p class="text-dark font-weight-bold">You won't be able to revert this!</p>
                        </div>
                        <div class="conformation">
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button"
                                    class="d-flex btn btn-primary float-end btn-md mt-3 mb-0 text-white removed-order">
                                    <span>YES DELETE IT</span>
                                    <div id="deleteOrder-loader" class="mx-2 me-0 d-none">
                                        <span class="spinner-border spinner-border-sm" role="status"
                                            aria-hidden="true"></span>
                                    </div>
                                </button>
                                <button type="button" class="btn btn-danger float-end btn-md mt-3 mb-0 text-white"
                                    data-bs-dismiss="modal" aria-label="Close">
                                    <span>CANCEL</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="paypalPaymentSuccess" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="transferPaymentSuccessInfoModalLabel" aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered" role="document">
            <div class="modal-content p-3">
                <div class="">
                    <button type="button" class="btn-close float-end text-dark" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-2">
                    <div class="d-flex justify-content-center">
                        <img alt="icon" src="{{ asset('portal/assets/img/payment-transferred-successfully.svg') }}" width="200px"/>
                    </div>

                    <div class="text-center mt-4">
                        <h5 class="text-success">Transfer Payment</h5>
                        <p class="text-lg font-weight-bold">Amount has been transferred
                            <br>
                            <b class="text-dark font-weight-bolder"> successfully</b>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('portal/assets/js/plugins/dropzone.min.js') }}"></script>
    <script src="{{ asset('portal/assets/js/plugins/datatables.js') }}"></script>
    <script src="{{ asset('portal/assets/js/plugins/choices.min.js') }}"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>
    <script>
        @if (session('paypal_success'))
            document.addEventListener('DOMContentLoaded', function() {
                var paypalModal = new bootstrap.Modal(document.getElementById('paypalPaymentSuccess'));
                paypalModal.show();
            });
        @endif
        /*----------- Sections Start -----------*/
        document.addEventListener("DOMContentLoaded", () => {
            // Get all tabs and containers
            const tabs = document.querySelectorAll(".nav-tabs a");
            const containers = {
                allOrders: document.getElementById("allorders"),
                btnAllOrder: document.getElementById("btnAllOrder"),
                activeOrder: document.getElementById("activeOrder"),
                historyOrder: document.getElementById("historyOrder"),

            };

            // Add click event listeners to tabs
            tabs.forEach(tab => {
                tab.addEventListener("click", (event) => {
                    // Hide all containers
                    Object.values(containers).forEach(container => container.style.display =
                        "none");

                    // Show the relevant container based on the clicked tab
                    if (tab.id === "all-orders-tab") {
                        containers.allOrders.style.display = "block";
                        containers.btnAllOrder.style.display = "block";
                    } else if (tab.id === "active-orders-tab") {
                        containers.activeOrder.style.display = "block";
                    } else if (tab.id === "history-orders-tab") {
                        containers.historyOrder.style.display = "block";
                    }
                });
            });
        });
        /*----------- Sections End -----------*/

        /*----------- Orders DataTable Start -----------*/
        // Initialize the DataTable
        const ordersDataTableSearch = new simpleDatatables.DataTable("#orders-list", {
            searchable: true,
            fixedHeight: false,
            perPage: 10,
            labels: {
                placeholder: "Search...", // Default search placeholder text
                perPage: "{select} entries per page", // Entries per page dropdown text
                noRows: `<div style="text-align: center;">
                            <img src="{{ asset('portal/assets/img/no-data-found.png') }}" alt="No Data Available" style="width: 200px; height: auto; margin: 20px 0;" />
                            <br />
                            <p class="font-weight-bold">No entries found</p>
                        </div> `, // Shown when there are no rows
                info: "Showing {start} to {end} of {rows} entries" // Table info text
            }
        });

        // Search Box Functionality
        document.getElementById('dataTableSearchBox').addEventListener('input', function(e) {
            ordersDataTableSearch.search(e.target.value); // Perform the search
        });
        /*----------- DataTable End -----------*/

        /*----------- Active Order DataTable Start -----------*/
        // Initialize the DataTable
        const activeOrderDataTableSearch = new simpleDatatables.DataTable("#active-order-list", {
            searchable: true,
            fixedHeight: false,
            perPage: 10,
            labels: {
                placeholder: "Search...", // Default search placeholder text
                perPage: "{select} entries per page", // Entries per page dropdown text
                noRows: `<div style="text-align: center;">
                            <img src="{{ asset('portal/assets/img/no-data-found.png') }}" alt="No Data Available" style="width: 200px; height: auto; margin: 20px 0;" />
                            <br />
                            <p class="font-weight-bold">No entries found</p>
                        </div> `, // Shown when there are no rows
                info: "Showing {start} to {end} of {rows} entries" // Table info text
            }
        });

        // Search Box Functionality
        document.getElementById('dataTableSearchBox').addEventListener('input', function(e) {
            activeOrderDataTableSearch.search(e.target.value); // Perform the search
        });
        /*----------- DataTable End -----------*/

        /*----------- Completed Order DataTable Start -----------*/
        // Initialize the DataTable
        const completedOrderDataTableSearch = new simpleDatatables.DataTable("#completed-order-list", {
            searchable: true,
            fixedHeight: false,
            perPage: 10,
            labels: {
                placeholder: "Search...", // Default search placeholder text
                perPage: "{select} entries per page", // Entries per page dropdown text
                noRows: `<div style="text-align: center;">
                            <img src="{{ asset('portal/assets/img/no-data-found.png') }}" alt="No Data Available" style="width: 200px; height: auto; margin: 20px 0;" />
                            <br />
                            <p class="font-weight-bold">No entries found</p>
                        </div> `, // Shown when there are no rows
                info: "Showing {start} to {end} of {rows} entries" // Table info text
            }
        });

        // Search Box Functionality
        document.getElementById('dataTableSearchBox').addEventListener('input', function(e) {
            completedOrderDataTableSearch.search(e.target.value); // Perform the search
        });
        /*----------- DataTable End -----------*/

        /*----------- Category Start -----------*/
        if (document.getElementById('choices-category')) {
            var element = document.getElementById('choices-category');
            const example = new Choices(element, {
                searchEnabled: false,
                shouldSort: false
            });
        }

        if (document.getElementById('choices-sizes')) {
            var element = document.getElementById('choices-sizes');
            const example = new Choices(element, {
                searchEnabled: false,
                shouldSort: false
            });
        }

        if (document.getElementById('choices-currency')) {
            var element = document.getElementById('choices-currency');
            const example = new Choices(element, {
                searchEnabled: false,
                shouldSort: false
            });
        }

        if (document.getElementById('choices-tags')) {
            var element = document.getElementById('choices-tags');
            const example = new Choices(element, {
                searchEnabled: false,
                shouldSort: false
            });
        }
        /*----------- Category End -----------*/

        /*----------- Cancel Order Start -----------*/
        $(document).on('click', '.cancelOrder-info', function(e) {
            let actionType = 'get';
            let loaderId = 'cancelOrderInfo-loader';
            let showHideOrderConfirmationClass = 'cancelOrderConfirmation';
            let showHideOrderPenaltyClass = 'cancelOrderPenalty';
            let showHideOrderPenaltyConfirmationClass = 'cancelOrderPenaltyPaymentConfirmation';
            let showModalId = 'cancelInfoModal';
            let actionURL = $(this).attr('data-action-url-penalty');
            let actionURLPenaltyPayment = $(this).attr('data-action-url-penalty-payment');
            let actionURLCancel = $(this).attr('data-action-url-cancel');
            let processData = {
                "_token": "{{ csrf_token() }}",
            };

            $('.cancel-order').attr('data-action-url', actionURLCancel);
            $('.cancelOrderPenalty-payment').attr('data-action-url', actionURLPenaltyPayment);
            cancelOrderPenaltyInfo(actionURL, actionType, processData, showModalId, showHideOrderConfirmationClass,
                showHideOrderPenaltyClass, showHideOrderPenaltyConfirmationClass, loaderId);
        });

        $(document).on('click', '.cancel-order', function(e) {
            let actionType = 'get';
            let loaderId = 'cancelOrder-loader';
            let closedModalId = 'cancelInfoModal';
            let actionURL = $(this).attr('data-action-url');
            let processData = {
                "_token": "{{ csrf_token() }}",
            };

            cancelOrderPenaltyPaymentInfo(actionURL, actionType, processData, closedModalId, loaderId);
        });

        $(document).on('click', '.cancelOrder-penalty', function(e) {
            let loaderId = 'cancelOrderPenalty-loader';
            let hideClass = 'cancelOrderPenalty';
            let showClass = 'cancelOrderPenaltyPaymentConfirmation';

            $(`#${loaderId}`).removeClass('d-none');
            setTimeout(function() {
                $(`.${hideClass}`).addClass('d-none');
                $(`.${showClass}`).removeClass('d-none');
                $(`#${loaderId}`).addClass('d-none');
            }, 1000);

        });

        $(document).on('click', '.cancelOrderPenalty-payment', function(e) {
            let actionType = 'get';
            let loaderId = 'cancelOrderPenaltyPayment-loader';
            let closedModalId = 'deleteInfoModal';
            let actionURL = $(this).attr('data-action-url');
            let processData = {
                "_token": "{{ csrf_token() }}",
            };

            cancelOrderPenaltyPaymentInfo(actionURL, actionType, processData, closedModalId, loaderId);
        });
        /*----------- Cancel Order End -----------*/

        /*----------- Removed Order Start -----------*/
        $(document).on('click', '.deleteOrder-info', function(e) {
            let removedClass = $(this).attr('data-removed-class');
            let actionURL = $(this).attr('data-action-url');

            $('.removed-order').attr('data-removed-class', removedClass);
            $('.removed-order').attr('data-action-url', actionURL);
            $('#deleteInfoModal').modal('show');
        });

        $(document).on('click', '.removed-order', function(e) {
            let actionType = 'delete';
            let loaderId = 'deleteOrder-loader';
            let closedModalId = 'deleteInfoModal';
            let removedClass = $(this).attr('data-removed-class');
            let actionURL = $(this).attr('data-action-url');
            let processData = {
                "_token": "{{ csrf_token() }}",
            };

            removeInfo(actionURL, actionType, processData, removedClass, closedModalId, loaderId);
        });
        /*----------- Removed Order End -----------*/

        /*----------- Select Status Dropdown Start -----------*/
        document.getElementById('choices-category').addEventListener('change', function() {
            const selectedStatus = this.value.toLowerCase();
            console.log('Filtering for status:', selectedStatus);

            // Find the table and its rows
            const table = document.querySelector('table');
            if (!table) {
                console.error('No table found on the page');
                return;
            }

            const rows = table.querySelectorAll('tbody tr');
            console.log(`Found ${rows.length} table rows`);

            if (!selectedStatus) {
                // Show all rows if no filter is selected
                rows.forEach(row => row.style.display = '');
                return;
            }

            let visibleCount = 0;

            rows.forEach(row => {
                // Find the status cell - we need to determine which column contains the status
                // Based on your console output, it seems to be one of the last columns
                const cells = row.querySelectorAll('td');
                let status = '';

                // Try to find the status cell by checking cell content
                for (let i = cells.length - 1; i >= 0; i--) {
                    const cellText = cells[i].textContent.toLowerCase().trim();
                    if (cellText.includes('pending') || cellText.includes('completed') ||
                        cellText.includes('approved') || cellText.includes('started')) {
                        status = cellText;
                        break;
                    }
                }

                console.log('Row status:', status);

                if (status === selectedStatus) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            console.log(`Found ${visibleCount} rows with status: ${selectedStatus}`);
        });
        /*----------- Select Status Dropdown End -----------*/
    </script>
@endsection
