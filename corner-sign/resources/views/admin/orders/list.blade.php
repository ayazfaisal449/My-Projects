@extends('admin.layout.master')
@section('title')
    Orders
@endsection
@section('type')
    Super Admin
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
                        <option value="Sign Placement Only">Sign Placement Only</option>
                        <option value="Approved by Agent">Approved by Agent</option>
                        <option value="Signs Dropped Off to Agent">Signs Dropped Off to Agent</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <div class="ms-2">
                    <div class="input-group">
                        <span class="input-group-text text-body"><i class="fas fa-search" aria-hidden="true"></i></span>
                        <input type="text" class="form-control" id="dataTableSearchBox" placeholder="Type here...">
                        {{-- <input type="text" class="form-control" id="dataTableSearchBox" placeholder="Type here...">
                        <input type="text" class="form-control" id="dataTableSearchBox" placeholder="Type here..."> --}}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12" style="border-radius: 10%;box-shadow:none; ">
            <div class="tabbable-line">
                <ul class="nav nav-tabs">
                    <li data-tab="all-orders"
                        class="{{ request('tab') == 'all-orders' ? 'active' : '' }} tab-link-update px-3">
                        <a href="#tab_all_orders" data-toggle="tab" class="font-weight-bold text-md" id="all-orders-tab">All
                            Orders<span class="text-xs ps-2">({{ count($ordersList) ?? 0 }})</span></a>
                    </li>
                    <li data-tab="active-orders"
                        class="{{ request('tab') == 'active-orders' ? 'active' : '' }} tab-link-update px-3">
                        <a href="#tab_active_orders" data-toggle="tab" class="font-weight-bold text-md"
                            id="active-orders-tab">Active Orders<span
                                class="text-xs ps-2">({{ count($activeOrders) ?? 0 }})</span></a>
                    </li>
                    <li data-tab="completed-orders"
                        class="{{ request('tab') == 'completed-orders' ? 'active' : '' }} tab-link-update px-3">
                        <a href="#tab_completed_orders" data-toggle="tab" class="font-weight-bold text-md"
                            id="completed-orders-tab">Completed Orders<span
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
                                            <th class="text-dark opacity-9">Driver Name</th>
                                            <th class="text-dark opacity-9">Agent Name</th>
                                            <th class="text-dark opacity-9">Compensation</th>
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
                                                    {{ $order->signs_drop_off_address_to_agent_date ? \Carbon\Carbon::parse($order->signs_drop_off_address_to_agent_date)->format('m/d/Y') : '' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->signs_drop_off_address_to_agent_time ?? '-' }}
                                                </td>
                                                <td class="text-xs ">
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
                                                    <div class="d-flex py-1">
                                                        <div>
                                                            <img src="{{ $order->userInfo?->getUserPic() ?? '' }}"
                                                                class="avatar rounded-circle me-3 avatar-sm" alt="image">
                                                        </div>
                                                        <div class="d-flex flex-column justify-content-center">
                                                            <p class="text-xs text-secondary mb-0">
                                                                {{ $order->userInfo?->full_name ?? '' }}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-xs ">
                                                    ${{ $order->charges ?? '0' }}
                                                </td>
                                                <td class="text-xs">
                                                    {{-- <span class="badge badge-secondary w-100">Retrieved</span>
                                                <span class="badge badge-success w-100">Completed</span>
                                                <span class="badge badge-danger w-100">Signs Returned</span> --}}
                                                    <span
                                                        class="badge {{ $order->status === 'Cancelled' ? 'badge-danger' : 'badge-info' }} ms-2 rounded-pill">{{ $order->status ?? '-' }}</span>
                                                </td>
                                                <td>
                                                    <a
                                                        href="{{ route('admin.orders.detail', \Illuminate\Support\Facades\Crypt::encrypt($order->id)) }}">
                                                        <img alt="icon"
                                                            src="{{ asset('portal/assets/img/delete-svgrepo-com-1.png') }}" />
                                                    </a>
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
                                            <th class="text-dark opacity-9">Driver Name</th>
                                            <th class="text-dark opacity-9">Agent Name</th>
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
                                                    {{ $order->signs_drop_off_address_to_agent_date ? \Carbon\Carbon::parse($order->signs_drop_off_address_to_agent_date)->format('m/d/Y') : '' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->signs_drop_off_address_to_agent_time ?? '-' }}
                                                </td>
                                                <td class="text-xs ">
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
                                                    <div class="d-flex py-1">
                                                        <div>
                                                            <img src="{{ $order->userInfo?->getUserPic() ?? '' }}"
                                                                class="avatar rounded-circle me-3 avatar-sm"
                                                                alt="image">
                                                        </div>
                                                        <div class="d-flex flex-column justify-content-center">
                                                            <p class="text-xs text-secondary mb-0">
                                                                {{ $order->userInfo?->full_name ?? '' }}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-xs ">
                                                    ${{ $order->charges ?? '0' }}
                                                </td>
                                                <td class="text-xs">
                                                    {{-- <span class="badge badge-secondary w-100">Retrieved</span>
                                                <span class="badge badge-success w-100">Completed</span>
                                                <span class="badge badge-danger w-100">Signs Returned</span> --}}
                                                    <span
                                                        class="badge {{ $order->status === 'Cancelled' ? 'badge-danger' : 'badge-info' }} ms-2 rounded-pill">{{ $order->status ?? '-' }}</span>
                                                </td>
                                                <td>
                                                    <a
                                                        href="{{ route('admin.orders.detail', \Illuminate\Support\Facades\Crypt::encrypt($order->id)) }}">
                                                        <img alt="icon"
                                                            src="{{ asset('portal/assets/img/delete-svgrepo-com-1.png') }}" />
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane {{ request('tab') == 'completed-orders' ? 'active' : '' }}"
                        id="tab_completed_orders">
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
                                            <th class="text-dark opacity-9">Driver Name</th>
                                            <th class="text-dark opacity-9">Agent Name</th>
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
                                                    {{ $order->signs_drop_off_address_to_agent_date ? \Carbon\Carbon::parse($order->signs_drop_off_address_to_agent_date)->format('m/d/Y') : '' }}
                                                </td>
                                                <td class="text-xs ">
                                                    {{ $order->signs_drop_off_address_to_agent_time ?? '-' }}
                                                </td>
                                                <td class="text-xs ">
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
                                                    <div class="d-flex py-1">
                                                        <div>
                                                            <img src="{{ $order->userInfo?->getUserPic() ?? '' }}"
                                                                class="avatar rounded-circle me-3 avatar-sm"
                                                                alt="image">
                                                        </div>
                                                        <div class="d-flex flex-column justify-content-center">
                                                            <p class="text-xs text-secondary mb-0">
                                                                {{ $order->userInfo?->full_name ?? '' }}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-xs ">
                                                    ${{ $order->charges ?? '0' }}
                                                </td>
                                                <td class="text-xs">
                                                    {{-- <span class="badge badge-secondary w-100">Retrieved</span>
                                                <span class="badge badge-success w-100">Completed</span>
                                                <span class="badge badge-danger w-100">Signs Returned</span> --}}
                                                    <span
                                                        class="badge {{ $order->status === 'Cancelled' ? 'badge-danger' : 'badge-info' }} ms-2 rounded-pill">{{ $order->status ?? '-' }}</span>
                                                </td>
                                                <td>
                                                    <a
                                                        href="{{ route('admin.orders.detail', \Illuminate\Support\Facades\Crypt::encrypt($order->id)) }}">
                                                        <img alt="icon"
                                                            src="{{ asset('portal/assets/img/delete-svgrepo-com-1.png') }}" />
                                                    </a>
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
    </div>
@endsection
@section('script')
    <script src="{{ asset('portal/assets/js/plugins/dropzone.min.js') }}"></script>
    <script src="{{ asset('portal/assets/js/plugins/datatables.js') }}"></script>
    <script src="{{ asset('portal/assets/js/plugins/choices.min.js') }}"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>
    <script>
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
            productsDataTableSearch.search(e.target.value); // Perform the search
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

        if (document.getElementById('choices-category')) {
            var element = document.getElementById('choices-category');
            const example = new Choices(element, {
                searchEnabled: false,
                shouldSort: false
            });
        };

        if (document.getElementById('choices-sizes')) {
            var element = document.getElementById('choices-sizes');
            const example = new Choices(element, {
                searchEnabled: false,
                shouldSort: false
            });
        };

        if (document.getElementById('choices-currency')) {
            var element = document.getElementById('choices-currency');
            const example = new Choices(element, {
                searchEnabled: false,
                shouldSort: false
            });
        };

        if (document.getElementById('choices-tags')) {
            var element = document.getElementById('choices-tags');
            const example = new Choices(element, {
                searchEnabled: false,
                shouldSort: false
            });
        };
        imageUpload.addEventListener("change", function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    avatarImage.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        function switchDocument() {
            if (document.getElementById('Divone')) {

                if (document.getElementById('Divone').style.display == 'none') {
                    document.getElementById('Divone').style.display = 'block';
                    document.getElementById('Divtwo').style.display = 'none';
                } else {
                    document.getElementById('Divone').style.display = 'none';
                    document.getElementById('Divtwo').style.display = 'block';
                }
            }
        }
    </script>
    <script>
        const datatablecompletedorder = new simpleDatatables.DataTable("#Completed-order", {
            searchable: false,
            fixedHeight: false,
            perPageSelect: false
        });

        const datatablereterivedorder = new simpleDatatables.DataTable("#Reterived-order", {
            searchable: false,
            fixedHeight: false,
            perPageSelect: false
        });
    </script>
    <script>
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
