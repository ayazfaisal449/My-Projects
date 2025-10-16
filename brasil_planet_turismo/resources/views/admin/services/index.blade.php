@extends('layout.portal.master')
@section('title')
    Services
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Services
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/service-grey-icon.png') }}" alt="Suppliers Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark"
                    href="{{ route('admin.services.index') }}">Services</a></li>
        </ol>
        <h6 class="mt-0">Services</h6>
    </nav>
@endsection
@section('style')
    <style>
        @media (min-width: 992px) {
            .col-lg-2 {
                flex: 0 0 auto;
                width: 19.666667%;
            }
        }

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

@section('content')
    <div class="container-fluid py-4">
        <div class="row g-3">

            <div class="col-lg-2 col-sm-6">
                <div class="card cursor-pointer" id="card-total">
                    <div class="card-body p-3">
                        <p class="mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                            Total Services
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                        {{ $total_services }}
                                        <span class="text-success text-sm font-weight-bolder">0%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto">
                                <div class="icon icon-shape shadow text-center border-radius-md"
                                    style="background-color: #2a4885; width: 45px; height: 45px; display: flex; justify-content: center; align-items: center; ">
                                    <img src="{{ asset('portal/assets/images/service-white-icon.png') }}" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-sm-6">
                <div class="card cursor-pointer" id="card-active">
                    <div class="card-body p-3">
                        <p class="mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                            Active Services
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                        {{ $active_services }}
                                        <span class="text-success text-sm font-weight-bolder">0%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto">
                                <div class="icon icon-shape shadow text-center border-radius-md"
                                    style="background-color: #2e924c; width: 45px; height: 45px; display: flex; justify-content: center; align-items: center; ">
                                    <img src="{{ asset('portal/assets/images/service-white-icon.png') }}" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-sm-6">
                <div class="card cursor-pointer" id="card-inactive">
                    <div class="card-body p-3">
                        <p class="mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                            Inactive Services
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                        {{ $inactive_services }}
                                        <span class="text-danger text-sm font-weight-bolder">0%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto">
                                <div class="icon icon-shape shadow text-center border-radius-md"
                                    style="background-color: #d45765; width: 45px; height: 45px; display: flex; justify-content: center; align-items: center; ">
                                    <img src="{{ asset('portal/assets/images/service-white-icon.png') }}" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-sm-6">
                <div class="card cursor-pointer" id="card-agenda"
                    onclick="window.location.href = '{{ route('admin.services.agenda.index') }}'">
                    <div class="card-body p-3">
                        <p class="mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                            Service Agenda
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                        {{ $service_agenda ?? 0 }}
                                        <span class="text-danger text-sm font-weight-bolder">0%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto">
                                <div class="icon icon-shape shadow text-center border-radius-md"
                                    style="background-color: #d45765; width: 45px; height: 45px; display: flex; justify-content: center; align-items: center; ">
                                    <img src="{{ asset('portal/assets/images/service-white-icon.png') }}" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-sm-6">
                <div class="card cursor-pointer" id="card-vehicles"
                    onclick="window.location.href = '{{ route('admin.services.car.type.index') }}'">
                    <div class="card-body p-3">
                        <p class="mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                            Vehicle List
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                        {{ $service_car_type ?? 0 }}
                                        <span class="text-danger text-sm font-weight-bolder">0%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto">
                                <div class="icon icon-shape shadow text-center border-radius-md"
                                    style="background-color: #d45765; width: 45px; height: 45px; display: flex; justify-content: center; align-items: center; ">
                                    <img src="{{ asset('portal/assets/images/service-white-icon.png') }}"
                                        alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="card mt-3">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                <h5 class="mb-0 col-12 col-md-3">Services</h5>
                <div class="d-flex flex-wrap justify-content-end align-items-center col-12 col-md-9 gap-2">
                    <div class="input-group me-2 w-100 w-md-auto">
                        <span class="input-group-text" id="basic-addon1">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="dataTableSearchBox" class="form-control" placeholder="Search" />
                    </div>
                    <a class="btn mb-0 w-100 w-md-auto" style="background-color: #2e5492; color: white"
                        href="{{ route('admin.suppliers.create') }}?tab=add-service">
                        ADD NEW
                    </a>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive custom-table-header" style="overflow-y: hidden">
                    <table class="table table-flush" id="services-table">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ID</th>
                                <th class="text-uppercase text-secondary text-xxs w-15 font-weight-bolder opacity-7">
                                    Service Name</th>
                                <th class="text-uppercase text-secondary text-xxs w-15 font-weight-bolder opacity-7">
                                    Internal ID</th>
                                <th class="text-uppercase text-secondary text-xxs w-15 font-weight-bolder opacity-7">
                                    Service By</th>
                                <th class="text-uppercase text-secondary text-xxs w-15 font-weight-bolder opacity-7">
                                    Vehicle Type</th>
                                <th class="text-uppercase text-secondary text-xxs w-15 font-weight-bolder opacity-7">Max
                                    Capacity</th>
                                <th class="text-uppercase text-secondary text-xxs w-15 font-weight-bolder opacity-7">STATUS
                                </th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($services as $service)
                                <tr>
                                    <td class="text-sm font-weight-bold">{{ $loop->iteration }}</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span>{{ $service->service_name }}</span>
                                            <!-- Actions Tray Button -->
                                            <div class="dropdown">
                                                <button class="btn btn-link p-0" type="button" data-bs-toggle="dropdown"
                                                    aria-expanded="false"
                                                    style="border: none; background: none; color: #6c757d;">
                                                    <i class="fas fa-ellipsis-h" style="font-size: 12px;"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end"
                                                    style="min-width: 200px; font-size: 11px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); border-radius: 6px;">
                                                    <li class="d-flex gap-1 justify-content-center px-3 py-2">
                                                        <a href="{{ route('admin.services.details', Crypt::encrypt($service->id)) }}"
                                                            class="btn btn-outline-info btn-xs" title="View"
                                                            style="padding: 4px 8px; font-size: 12px;">
                                                            <i class="fas fa-eye" style="font-size: 10px;"></i>
                                                        </a>
                                                        <a href="{{ route('admin.services.edit', Crypt::encrypt($service->id)) }}"
                                                            class="btn btn-outline-primary btn-xs" title="Edit"
                                                            style="padding: 4px 8px; font-size: 12px;">
                                                            <i class="fas fa-edit" style="font-size: 10px;"></i>
                                                        </a>
                                                        <a href="#"
                                                            onclick="deleteService('{{ Crypt::encrypt($service->id) }}')"
                                                            class="btn btn-outline-danger btn-xs" title="Delete"
                                                            style="padding: 4px 8px; font-size: 12px;">
                                                            <i class="fas fa-trash" style="font-size: 10px;"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <span class="badge bg-light text-dark">{{ $service->internal_id ?? 'N/A' }}</span>
                                    </td>
                                    <td class="text-sm font-weight-normal">{{ $service->service_by }}</td>
                                    <td class="text-sm font-weight-normal">
                                        @if (count($service->details) > 0 && $service->details[0]->vehicleType)
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="position-relative">
                                                    <img src="{{ $service->details[0]->vehicleType->getLogoUrlAttribute() }}"
                                                        style="width: 40px; height: 40px; border-radius: 6px; object-fit: cover; border: 2px solid #e9ecef;"
                                                        alt="Vehicle Logo"
                                                        onerror="this.src='{{ asset('portal/assets/images/vehicle.png') }}'" />
                                                    @if ($service->details[0]->vehicleType->logo)
                                                        <div class="position-absolute top-0 end-0 translate-middle badge rounded-pill bg-success"
                                                            style="font-size: 8px; padding: 2px 4px;">
                                                            <i class="fas fa-check"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="fw-bold text-dark">
                                                        {{ $service->details[0]->vehicleType->title ?? $service->details[0]->vehicleType->name }}
                                                    </div>
                                                    <small
                                                        class="text-muted">{{ $service->details[0]->vehicleType->internal_name ?? '' }}</small>
                                                </div>
                                            </div>
                                        @else
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="{{ asset('portal/assets/images/vehicle.png') }}"
                                                    style="width: 40px; height: 40px; border-radius: 6px; object-fit: cover; opacity: 0.5;"
                                                    alt="No Vehicle" />
                                                <span class="text-muted">No vehicle assigned</span>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        @if (count($service->details) > 0 && $service->details[0]->max_capacity)
                                            <span class="badge bg-info">{{ $service->details[0]->max_capacity }}
                                                passengers</span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input service-status-toggle" type="checkbox"
                                                id="statusToggle{{ $service->id }}"
                                                data-service-id="{{ Crypt::encrypt($service->id) }}"
                                                {{ count($service->details) > 0 && $service->details[0]->status == 'Active' ? 'checked' : '' }} />
                                        </div>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="d-flex align-items-center gap-3">
                                            <a href="{{ route('admin.services.details', Crypt::encrypt($service->id)) }}">
                                                <img src="{{ asset('portal/assets/images/view-icon.png') }}"
                                                    alt="" />
                                            </a>
                                            <a href="{{ route('admin.services.edit', Crypt::encrypt($service->id)) }}">
                                                <img src="{{ asset('portal/assets/images/edit-icon.png') }}"
                                                    alt="" />
                                            </a>
                                            <a href="">
                                                <img src="{{ asset('portal/assets/images/delete-icon.png') }}"
                                                    alt="" />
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
    <div class="modal fade" id="viewHotelModal" tabindex="-1" aria-labelledby="addContentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between align-items-center">
                    <h5 class="modal-title" id="addContentModalLabel">
                        Luxury Hotel
                    </h5>
                    <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal"
                        aria-label="Close" style="cursor: pointer" alt="" />
                </div>
                <div class="modal-body">
                    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                        <h6 class="mb-0 text-sm">Room Category 1</h6>
                        <img src="{{ asset('portal/assets/images/close.png') }}" alt="" />
                    </div>

                    <div class="d-flex flex-column flex-md-row gap-1 p-3 align-items-start mt-2"
                        style="background-color: rgba(0, 77, 115, 0.03)">
                        <img src="{{ asset('portal/assets/images/hotel.png') }}" alt="Hotel Image"
                            class="img-fluid hotel-image" style="max-width: 100%; height: auto" />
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

                    <div class="d-flex flex-column flex-md-row gap-1 p-3 align-items-start mt-2"
                        style="background-color: rgba(0, 77, 115, 0.03)">
                        <img src="{{ asset('portal/assets/images/hotel.png') }}" alt="Hotel Image"
                            class="img-fluid hotel-image" style="max-width: 100%; height: auto" />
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

@section('script')
    <script src="{{ asset('portal/assets/js/plugins/datatables.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const servicesTableSearch = new simpleDatatables.DataTable("#services-table", {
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
                servicesTableSearch.search(e.target.value); // Perform the search
            });

            // Service Status Toggle Functionality
            document.querySelectorAll('.service-status-toggle').forEach(function(toggle) {
                toggle.addEventListener('change', function() {
                    const serviceId = this.getAttribute('data-service-id');
                    const isActive = this.checked;
                    const status = isActive ? 'Active' : 'Deactivated';

                    // Show loading state
                    this.disabled = true;
                    const originalClass = this.className;
                    this.className = originalClass + ' opacity-50';

                    // Make AJAX request to update status
                    fetch('{{ route('admin.services.update-status') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                service_id: serviceId,
                                status: status
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Update count displays with new values
                                if (data.counts) {
                                    updateCountDisplays(data.counts);
                                }
                                // Show success notification
                                showNotification('success', 'Status updated successfully!');
                            } else {
                                // Revert toggle state on error
                                this.checked = !isActive;
                                showNotification('error', data.message ||
                                    'Failed to update status');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            // Revert toggle state on error
                            this.checked = !isActive;
                            showNotification('error',
                            'An error occurred while updating status');
                        })
                        .finally(() => {
                            // Remove loading state
                            this.disabled = false;
                            this.className = originalClass;
                        });
                });
            });

            // Function to update count displays
            function updateCountDisplays(counts) {
                // Update Total Services count
                const totalElement = document.querySelector('#card-total .numbers h5');
                if (totalElement) {
                    const spanElement = totalElement.querySelector('span');
                    const spanHTML = spanElement ? spanElement.outerHTML : '';
                    totalElement.innerHTML = counts.total_services + ' ' + spanHTML;
                }

                // Update Active Services count
                const activeElement = document.querySelector('#card-active .numbers h5');
                if (activeElement) {
                    const spanElement = activeElement.querySelector('span');
                    const spanHTML = spanElement ? spanElement.outerHTML : '';
                    activeElement.innerHTML = counts.active_services + ' ' + spanHTML;
                }

                // Update Inactive Services count
                const inactiveElement = document.querySelector('#card-inactive .numbers h5');
                if (inactiveElement) {
                    const spanElement = inactiveElement.querySelector('span');
                    const spanHTML = spanElement ? spanElement.outerHTML : '';
                    inactiveElement.innerHTML = counts.inactive_services + ' ' + spanHTML;
                }

                // Add visual feedback with a brief highlight animation
                [totalElement, activeElement, inactiveElement].forEach(element => {
                    if (element) {
                        element.style.transition = 'background-color 0.3s ease';
                        element.style.backgroundColor = 'rgba(46, 84, 146, 0.1)';
                        element.style.borderRadius = '5px';
                        element.style.padding = '2px 5px';

                        setTimeout(() => {
                            element.style.backgroundColor = 'transparent';
                            element.style.padding = '0';
                        }, 500);
                    }
                });
            }

            // Notification function
            function showNotification(type, message) {
                // You can replace this with your preferred notification system
                if (type === 'success') {
                    // Simple success notification
                    const notification = document.createElement('div');
                    notification.className = 'alert alert-success alert-dismissible fade show position-fixed';
                    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                    notification.innerHTML = `
                        <strong>Success!</strong> ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                    document.body.appendChild(notification);

                    // Auto remove after 3 seconds
                    setTimeout(() => {
                        if (notification.parentNode) {
                            notification.parentNode.removeChild(notification);
                        }
                    }, 3000);
                } else {
                    // Simple error notification
                    const notification = document.createElement('div');
                    notification.className = 'alert alert-danger alert-dismissible fade show position-fixed';
                    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                    notification.innerHTML = `
                        <strong>Error!</strong> ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                    document.body.appendChild(notification);

                    // Auto remove after 5 seconds
                    setTimeout(() => {
                        if (notification.parentNode) {
                            notification.parentNode.removeChild(notification);
                        }
                    }, 5000);
                }
            }

            // Delete service function
            window.deleteService = function(serviceId) {
                if (confirm('Are you sure you want to delete this service? This action cannot be undone.')) {
                    // Add your delete logic here
                    console.log('Deleting service with ID:', serviceId);
                    showNotification('success', 'Service deleted successfully!');
                }
            }
        });
    </script>
@endsection
