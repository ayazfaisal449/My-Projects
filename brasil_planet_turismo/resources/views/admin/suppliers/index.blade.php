@extends('layout.portal.master')
@section('title')
    Suppliers
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Suppliers
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/supplier-grey-icon.png') }}" alt="Suppliers Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.suppliers.index') }}">Suppliers</a></li>
        </ol>
        <h6 class="mt-0">Suppliers</h6>
    </nav>
@endsection
@section('style')
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row g-3">

            <div class="col-lg-3 col-sm-6">
                <div class="card cursor-pointer" id="card-total">
                    <div class="card-body p-3">
                        <p class="mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                            Total Suppliers
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                        {{ $total_suppliers }}
                                        <span class="text-success text-sm font-weight-bolder">0%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto">
                                <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #2a4885; width: 45px; height: 45px; display: flex; justify-content: center; align-items: center;">
                                    <img src="{{ asset('portal/assets/images/supplier-white-icon.png') }}" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="card cursor-pointer" id="card-active">
                    <div class="card-body p-3">
                        <p class="mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                            Active Suppliers
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                        {{ $active_suppliers }}
                                        <span class="text-success text-sm font-weight-bolder">0%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto">
                                <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #2e924c; width: 45px; height: 45px; display: flex; justify-content: center; align-items: center;">
                                    <img src="{{ asset('portal/assets/images/supplier-white-icon.png') }}" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="card cursor-pointer" id="card-inactive">
                    <div class="card-body p-3">
                        <p class="mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                            Inactive Suppliers
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                        {{ $in_active_suppliers }}
                                        <span class="text-danger text-sm font-weight-bolder">0%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto">
                                <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #d45765; width: 45px; height: 45px; display: flex; justify-content: center; align-items: center;">
                                    <img src="{{ asset('portal/assets/images/supplier-white-icon.png') }}" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="card cursor-pointer">
                    <a href="{{ route('admin.services.index') }}">
                        <div class="card-body p-3">
                            <p class="mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                                Active Services
                            </p>
                            <div class="row">
                                <div class="col-8 d-flex align-items-end">
                                    <div class="numbers">
                                        <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                            {{ $active_services->count() }}
                                            <span class="text-success text-sm font-weight-bolder">0%</span>
                                        </h5>
                                    </div>
                                </div>
                                <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto">
                                    <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #2e924c; width: 45px; height: 45px; display: flex; justify-content: center; align-items: center; ">
                                        <img src="{{ asset('portal/assets/images/service-white-icon.png') }}" alt="" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                <h5 class="mb-0 col-12 col-md-3">Suppliers</h5>
                <div class="d-flex flex-wrap justify-content-end align-items-center col-12 col-md-9 gap-2">
                    <div class="form-group mb-0 me-2 w-100 w-md-auto" style="min-width: 150px">
                        <select class="form-select" id="dataTableSearchDropDown">
                            <option>Service Type</option>
                            <option>Standard</option>
                            <option>Apartment</option>
                            <option>Deluxe</option>
                        </select>
                    </div>
                    <div class="input-group me-2 w-100 w-md-auto">
                        <span class="input-group-text" id="basic-addon1">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="dataTableSearchBox" class="form-control" placeholder="Search" />
                    </div>
                    <a class="btn mb-0 w-100 w-md-auto" style="background-color: #2e5492; color: white" href="{{ route('admin.suppliers.create') }}?tab=add-supplier">
                        ADD NEW
                    </a>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive custom-table-header" style="overflow-y: hidden">
                    <table class="table table-flush" id="suppliers-table">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    ID
                                </th>
                                <th class="text-uppercase text-secondary text-xxs w-15 font-weight-bolder opacity-7">
                                    SUPPLIER NAME
                                </th>
                                <th class="text-uppercase text-secondary text-xxs w-15 font-weight-bolder opacity-7">
                                    EMAIL
                                </th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    SERVICE TYPE
                                </th>
                                <th class="text-uppercase text-secondary text-xxs w-15 font-weight-bolder opacity-7">
                                    CONTACT NO
                                </th>
                                {{--<th class="text-uppercase text-secondary text-xxs w-15 font-weight-bolder opacity-7">
                                    VEHICLE
                                </th>--}}
                                <th class="text-uppercase text-secondary text-xxs w-15 font-weight-bolder opacity-7">
                                    STATUS
                                </th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    ACTION
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($suppliers as $supplier)
                                @php
                                    $serviceInfo = $supplier->serviceInfo ?? [];
                                    $serviceType = '';
                                    foreach ($serviceInfo as $service_info){
                                        $service_type = $service_info->ServiceInfo?->type ?? '';
                                        $serviceType .= $service_type.'<br>';
                                    }
                                @endphp
                                <tr data-status="{{ strtolower($supplier->user?->status) }}">
                                    <td class="text-sm font-weight-bold">{{ $loop->iteration }}</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center gap-2 cursor-pointer" data-bs-toggle="modal" data-bs-target="#viewHotelModal">
                                                <img src="{{ $supplier->user?->getUserPic() }}" alt="" class="avatar" />
                                                <span class="font-weight-bold">{{ $supplier->user?->name }}</span>
                                            </div>
                                            <!-- Actions Tray Button -->
                                            <div class="dropdown">
                                                <button class="btn btn-link p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border: none; background: none; color: #6c757d;">
                                                    <i class="fas fa-ellipsis-h" style="font-size: 12px;"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end" style="min-width: 200px; font-size: 11px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); border-radius: 6px;">
                                                    <li class="d-flex gap-1 justify-content-center px-3 py-2">
                                                        <a href="{{ route('admin.suppliers.details', Crypt::encrypt($supplier->user?->id)) }}" class="btn btn-outline-info btn-xs" title="View" style="padding: 4px 8px; font-size: 12px;">
                                                            <i class="fas fa-eye" style="font-size: 10px;"></i>
                                                        </a>
                                                        <a href="{{ route('admin.suppliers.edit', Crypt::encrypt($supplier->user?->id)) }}" class="btn btn-outline-primary btn-xs" title="Edit" style="padding: 4px 8px; font-size: 12px;">
                                                            <i class="fas fa-edit" style="font-size: 10px;"></i>
                                                        </a>
                                                        <a href="#" onclick="deleteSupplier('{{ Crypt::encrypt($supplier->user?->id) }}')" class="btn btn-outline-danger btn-xs" title="Delete" style="padding: 4px 8px; font-size: 12px;">
                                                            <i class="fas fa-trash" style="font-size: 10px;"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-sm font-weight-normal">{{ $supplier->user?->email }}</td>
                                    <td class="text-sm font-weight-normal">{!! $serviceType !!}</td>
                                    <td class="text-sm font-weight-normal">{{ $supplier->user?->contact_no }}</td>
                                    {{--<td class="text-sm font-weight-normal">
                                        <div class="d-flex align-items-center gap-2 cursor-pointer" data-bs-toggle="modal" data-bs-target="#viewHotelModal">
                                           --}}{{-- <img src="{{ $supplier->services[0]?->details[0]?->getVehicleIcon() }}" style=" width: 60px; border-radius: 6px; " alt="" />--}}{{--
                                            <span class="font-weight-bold"></span>
                                        </div>
                                    </td>--}}
                                    <td class="text-sm font-weight-normal">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" {{ $supplier->user?->status == 'Active' ? 'checked' : '' }} />
                                        </div>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="d-flex align-items-center gap-3">
                                            <a href="{{ route('admin.suppliers.details', Crypt::encrypt($supplier->user?->id)) }}">
                                                <img src="{{ asset('portal/assets/images/view-icon.png') }}" alt="" />
                                            </a>
                                            <a href="{{ route('admin.suppliers.edit', Crypt::encrypt($supplier->user?->id)) }}">
                                                <img src="{{ asset('portal/assets/images/edit-icon.png') }}" alt="" />
                                            </a>
                                            <a href="#">
                                                <img src="{{ asset('portal/assets/images/delete-icon.png') }}" alt="" />
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- TODO: MODALS  -->
    <div class="modal fade" id="viewHotelModal" tabindex="-1" aria-labelledby="addContentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between align-items-center">
                    <h5 class="modal-title" id="addContentModalLabel">
                        Luxury Hotel
                    </h5>
                    <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal" aria-label="Close" style="cursor: pointer" alt="" />
                </div>
                <div class="modal-body">
                    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                        <h6 class="mb-0 text-sm">Room Category 1</h6>
                        <img src="{{ asset('portal/assets/images/close.png') }}" alt="" />
                    </div>

                    <div class="d-flex flex-column flex-md-row gap-1 p-3 align-items-start mt-2" style="background-color: rgba(0, 77, 115, 0.03)">
                        <img src="{{ asset('portal/assets/images/hotel.png') }}" alt="Hotel Image" class="img-fluid hotel-image" style="max-width: 100%; height: auto" />
                        <div class="container-fluid p-0">
                            <div class="row">
                                <div class="col-sm-12 col-md-4">
                                    <h6 class="mb-0">Room Category</h6>
                                    <p class="mb-0 text-sm">Category 1</p>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <h6 class="mb-0">Check-In</h6>
                                    <p class="mb-0 text-sm">12/28/2024</p>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <h6 class="mb-0">Check-Out</h6>
                                    <p class="mb-0 text-sm">12/28/2024</p>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-sm-12">
                                    <h6 class="mb-0">Details</h6>
                                    <p class="mb-0 text-sm">
                                        John Doe : Standard : Single Room
                                    </p>
                                    <p class="mb-0 text-sm">
                                        Ronnie & Louis : King Size : Double Room
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mt-3">
                        <h6 class="mb-0 text-sm">Room Category 2</h6>
                        <img src="{{ asset('portal/assets/images/close.png') }}" alt="" />
                    </div>

                    <div class="d-flex flex-column flex-md-row gap-1 p-3 align-items-start mt-2" style="background-color: rgba(0, 77, 115, 0.03)">
                        <img src="{{ asset('portal/assets/images/hotel.png') }}" alt="Hotel Image" class="img-fluid hotel-image" style="max-width: 100%; height: auto" />
                        <div class="container-fluid p-0">
                            <div class="row">
                                <div class="col-sm-12 col-md-4">
                                    <h6 class="mb-0">Room Category</h6>
                                    <p class="mb-0 text-sm">Category 2</p>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <h6 class="mb-0">Check-In</h6>
                                    <p class="mb-0 text-sm">12/28/2024</p>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <h6 class="mb-0">Check-Out</h6>
                                    <p class="mb-0 text-sm">12/28/2024</p>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-sm-12">
                                    <h6 class="mb-0">Details</h6>
                                    <p class="mb-0 text-sm">
                                        John Doe : Standard : Single Room
                                    </p>
                                    <p class="mb-0 text-sm">
                                        Ronnie & Louis : King Size : Double Room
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

@section('style')
    <style>
        .dropdown-menu {
            z-index: 1050 !important;
        }
        @media (max-width: 768px) {
            .dropdown-menu {
                min-width: 100px !important;
                font-size: 10px !important;
            }
        }
    </style>
@endsection

@section('script')
    <script src="{{ asset('portal/assets/js/plugins/datatables.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const suppliersTableSearch = new simpleDatatables.DataTable("#suppliers-table", {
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

            function filterByStatus(status) {
                const rows = document.querySelectorAll('#suppliers-table tbody tr');
                rows.forEach(row => {
                    const rowStatus = row.getAttribute('data-status');
                    if (status === 'all') {
                        row.style.display = '';
                    } else {
                        row.style.display = rowStatus === status ? '' : 'none';
                    }
                });
            }

            document.getElementById('card-total').addEventListener('click', () => filterByStatus('all'));
            document.getElementById('card-active').addEventListener('click', () => filterByStatus('active'));
            document.getElementById('card-inactive').addEventListener('click', () => filterByStatus('in-active'));

            // Search Box Functionality
            const searchInput = document.getElementById('dataTableSearchBox');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    suppliersTableSearch.search(e.target.value); // Perform the search
                });
            }

            // Delete supplier function
            window.deleteSupplier = function(supplierId) {
                if (confirm('Are you sure you want to delete this supplier? This action cannot be undone.')) {
                    // Add your delete logic here
                    console.log('Deleting supplier with ID:', supplierId);
                    alert('Supplier deleted successfully!');
                }
            }
        });
    </script>
@endsection
