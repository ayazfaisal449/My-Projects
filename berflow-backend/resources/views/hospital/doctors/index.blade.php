@extends('layouts.portal.master')
@section('title')
    Doctors
@endsection
@section('type')
    Hospital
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
            <div><img src="{{ asset('portal/assets/img/Doctors gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Doctors
            </li>
        </ol>
        <h6>Doctors</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header mb-0 pb-0 ">
                        <div class="d-lg-flex">
                            <div>
                                <h5 class="mb-0">Doctors</h5>

                            </div>
                            <div class="ms-auto my-auto mt-lg-0 mt-4">
                                <div class="ms-auto my-auto">
                                    <a href="{{ route('hospital.doctors.create') }}" class="btn btn-info "> ADD NEW</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    <div class="card-body my-0 py-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="products-list">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-dark opacity-9">ID</th>
                                        <th class="text-dark opacity-9">DOCTOR NAME</th>
                                        <th class="text-dark opacity-9">TITLE</th>
                                        <th class="text-dark opacity-9">DEPARTMENT</th>
                                        <th class="text-dark opacity-9">CONTACT</th>
                                        <th class="text-dark opacity-9">EMAIL</th>
                                        <th class="text-dark opacity-9">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (count($doctors) > 0)
                                        @foreach ($doctors as $key => $doctor)
                                            <tr>
                                                <td>
                                                    <h6 class=" my-auto">{{ $key + 1 }}</h6>
                                                </td>
                                                <td>
                                                    <div class="d-flex  py-1">
                                                        <div>
                                                            @if (
                                                                !empty($doctor->profile_picture) &&
                                                                    file_exists(public_path('portal/assets/upload/profile-images/' . $doctor->profile_picture)))
                                                                <img src="{{ asset('portal/assets/upload/profile-images/' . $doctor->profile_picture) }}"
                                                                    class="avatar border-radius-lg me-3 avatar-sm"
                                                                    alt="image" />
                                                            @else
                                                                <img src="{{ asset('portal/assets/images/user.png') }}"
                                                                    class="avatar border-radius-lg me-3 avatar-sm"
                                                                    alt="image" />
                                                            @endif


                                                        </div>
                                                        <div class="d-flex flex-column justify-content-center">
                                                            <h6 class="text-dark text-secondary mb-0">
                                                                {{ ($doctor->first_name ?? '') . ' ' . ($doctor->last_name ?? '') }}

                                                            </h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-sm">
                                                    <h6>{{ $doctor->doctor->specialty->title ?? '' }}</h6>
                                                </td>
                                                <td class="text-sm">{{ $doctor->doctor->department ?? '' }}</td>
                                                <td class="text-sm">{{ $doctor->doctor->phone_number ?? '' }}</td>
                                                <td class="text-sm">
                                                    {{ $doctor->email ?? '' }}
                                                </td>
                                                <td class="">
                                                    <a
                                                        href="{{ route('hospital.doctors.view', encrypt_id($doctor->doctor->id)) }}">
                                                        <i class="fas fa-eye text-secondary text-lg"></i>
                                                    </a>
                                                    <a href="" data-id="{{ encrypt_id($doctor->doctor->id) }}"
                                                        class="delete-doctor">
                                                        <i class="fas fa-trash  text-lg text-secondary"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
@section('script')
    <script>
        // on delete-doctor click
        $(document).on('click', '.delete-doctor', function(e) {
            e.preventDefault();
            var doctorId = $(this).data('id');
            var url = "{{ route('hospital.doctors.delete', ':id') }}";
            url = url.replace(':id', doctorId);
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire(
                                    'Deleted!',
                                    'The nurse has been deleted.',
                                    'success'
                                )
                                window.location =
                                    "{{ route('hospital.doctors.index') }}";
                            } else {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong.',
                                    'error'
                                )
                            }


                        },
                        error: function(xhr) {
                            Swal.fire(
                                'Error!',
                                'Something went wrong.',
                                'error'
                            )
                        }
                    });
                }
            })

        })
    </script>
@endsection
