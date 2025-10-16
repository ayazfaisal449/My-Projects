@extends('layouts.portal.master')
@section('title')
    Labs
@endsection
@section('type')
    Doctor
@endsection
@section('style')
    <style>
        .fc-event {
            border-radius: 30px !important;
            /* Rounded corners */
            padding: 5px 10px;
            /* Add some padding */
            font-size: 14px;
            /* Adjust font size */
            color: white;
            /* Text color */
            border: none;
            /* Remove borders */
        }

        .active-circle {
            position: absolute;
            margin-left: 45px;
        }

        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 1,
                'wght' 700,
                'GRAD' 0,
                'opsz' 24
        }


        /* Remove default card styles */
        .banner-container {
            position: relative;
            border-radius: 21px;
            overflow: hidden;
            height: 170px;
            /* Default height */
        }

        /* Background image */
        .banner-background {
            object-fit: cover;
            height: 100%;
        }

        /* Text and content styling */
        .banner-content {
            background: transparent;

            height: 100%;
            padding: 30px;
            z-index: 1;
        }

        .banner-content h4 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .banner-container {
                height: 150px;
                /* Adjust height for smaller screens */
            }

            .banner-content h4 {
                font-size: 18px;
                /* Adjust font size for smaller screens */
            }
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Labs gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Labs
            </li>
        </ol>
        <h6>Labs</h6>

    </nav>
@endsection
@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible text-white fade show" role="alert" id="success-alert">
            <span class="text-sm"><b>Success!</b> {{ session('success') ?? 'Success' }}</span>
            <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible text-white fade show" role="alert" id="error-alert">
            <span class="text-sm"><b>Error!</b> {{ session('error') ?? 'Error' }}</span>
            <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="d-lg-flex">
                            <div class="col-md-6">
                                <h5 class="mb-0">Labs </h5>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex gap-2 flex-wrap justify-content-end ">
                                    <div class="flex-shrink-0">
                                        {{-- <div class="input-group">
                                            <span class="input-group-text text-body"><i class="fas fa-search"
                                                    aria-hidden="true"></i></span>
                                            <input type="text" class="form-control" placeholder="Type here...">
                                        </div> --}}
                                    </div>
                                    <div class="flex-shrink-0">

                                        @if (empty(auth()->user()->added_by))
                                            <a href="#" class="btn btn-info px-3" data-bs-toggle="modal"
                                                data-bs-target="#addimport">
                                                ADD NEW
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="ajax-loader"
                        style="
                        position: fixed;
                        top: 50%;
                        left: 50%;
                        transform: translate(-50%, -50%);
                        z-index: 9999;
                        display: none;
                    ">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-flush" id="products-list">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-dark opacity-9">ID</th>
                                    <th class="text-dark opacity-9">LAB NAME</th>
                                    <th class="text-dark opacity-9">LAB INCHARGE</th>
                                    <th class="text-dark opacity-9">CONTACT</th>
                                    <th class="text-dark opacity-9">EMAIL</th>
                                    <th class="text-dark opacity-9">LOCATION</th>
                                    <th class="text-dark opacity-9 w-25">STATUS</th>
                                    <th class="text-dark opacity-9">ACTION</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($labs as $i => $lab)
                                    <tr>
                                        <td class="text-sm">
                                            <h6>{{ $i + 1 }}</h6>
                                        </td>
                                        <td class="text-sm">
                                            <h6>{{ $lab->name }}</h6>
                                        </td>
                                        <td class="text-sm">
                                            <h6>{{ $lab->in_charge }}</h6>
                                        </td>
                                        <td class="text-sm">
                                            {{ $lab->contact }}
                                        </td>
                                        <td class="text-sm">
                                            {{ $lab->email }}
                                        </td>
                                        <td class="text-sm">
                                            {{ $lab->location }}
                                        </td>
                                        <td class="text-sm">
                                            <select
                                                class="form-select status-dropdown
                                                    {{ $lab->status === 'Active' ? 'bg-success-subtle text-success border-success' : 'bg-danger-subtle text-danger border-danger' }}"
                                                data-id="{{ encrypt_id($lab->id) }}" onchange="updateStatusStyle(this)"
                                                style="font-size: 16px; border-radius: 5px; cursor: pointer;">
                                                <option value="Active" {{ $lab->status === 'Active' ? 'selected' : '' }}>
                                                    Active</option>
                                                <option value="In-active"
                                                    {{ $lab->status === 'In-active' ? 'selected' : '' }}>In-active</option>
                                            </select>
                                        </td>

                                        <td class="">
                                            <a href="{{ route('doctor.labs.prescription.view', encrypt_id($lab->id)) }}">
                                                <img src="{{ asset('portal/assets/img/view.png') }}" />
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

    <div class="modal fade" id="addimport" tabindex="-1" role="dialog" aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-title-default">Add New Lab</h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form method="post" action="{{ route('doctor.labs.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="col-md-12">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Lab Name<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="name" class="form-control" placeholder="Enter Lab Name">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Lab Incharge<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="in_charge" class="form-control"
                                    placeholder="Enter Lab Incharge">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Location<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="location" class="form-control" placeholder="Enter Location">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Contact<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="contact" class="form-control" placeholder="Enter Contact">
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Email<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="email" class="form-control" placeholder="Enter Email">
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">

                        <button type="submit" class="btn btn-info  ml-auto" data-bs-dismiss="modal">Add</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        setTimeout(function() {
            const success = document.getElementById('success-alert');
            const error = document.getElementById('error-alert');

            if (success) {
                success.classList.remove('show');
                success.classList.add('fade');
                success.style.display = 'none';
            }

            if (error) {
                error.classList.remove('show');
                error.classList.add('fade');
                error.style.display = 'none';
            }
        }, 2000); // 1 second
    </script>


    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });

        function updateStatusStyle(select) {
            const labId = select.dataset.id;
            const newStatus = select.value;

            // Remove existing status-related classes
            select.classList.remove(
                'bg-success-subtle', 'text-success', 'border-success',
                'bg-danger-subtle', 'text-danger', 'border-danger'
            );

            // Add new class based on status
            if (newStatus === 'Active') {
                select.classList.add('bg-success-subtle', 'text-success', 'border-success');
            } else if (newStatus === 'In-active') {
                select.classList.add('bg-danger-subtle', 'text-danger', 'border-danger');
            }

            // Show loader
            document.getElementById('ajax-loader').style.display = 'block';

            // AJAX call
            const url = `{{ url('doctor/labs/update') }}/${labId}`;
            $.post(url, {
                    status: newStatus
                })
                .done(function() {
                    // Success - do nothing or show toast
                })
                .fail(function() {
                    alert('Failed to update status');
                })
                .always(function() {
                    // Always hide loader
                    document.getElementById('ajax-loader').style.display = 'none';
                });
        }
    </script>
@endsection
