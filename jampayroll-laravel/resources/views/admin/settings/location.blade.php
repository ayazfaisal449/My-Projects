@extends('admin.layouts.app') 
@section('page_heading', 'Settings') 
@section('content')
<main class="main-content mt-0 px-2">
    <div class="container-fluid py-1">
        <div class="row mb-5">
            <div class="col-lg-3">
                @include('admin.settings.tabs')
            </div>
            <div class="col-lg-9 mt-lg-0 mt-4">
                <div class="card card-body" id="basic-info">
                    <div class="card-header">
                        <x-validation-error />
                        <div class="row">
                            <div class="col-6">
                                <h5 class="">Locations</h5>
                            </div>
                            <div class="col-6 text-end">
                                <button data-bs-toggle="modal" data-bs-target="#next-step" class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0">Add Location</button>
                            </div>
                        </div>
                    </div>

                    <div class="row px-3">
                        @forelse ($locations as $location)
                        <div class="col-md-12 mb-4">
                            <div class="bg-white rounded shadow-sm p-3 position-relative py-4">
                                <!-- Top-right edit & delete buttons -->
                                <div class="position-absolute top-0 end-0 mt-2 me-3">
                                    <a href="javascript:void(0)" id="{{ $location->id ?? '' }}" data-bs-toggle="modal" data-bs-target="#next-step-{{ $location->id }}" style="background-color:#8080800d;" class="btn btn-sm text-success p-1 px-2 shadow rounded-circle editLocBtn">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="javascript:void(0)" class="btn btn-sm text-danger p-1 px-2 shadow rounded-circle delete-location" style="background-color:#8080800d;" data-id="{{ $location->id }}">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </div>

                                <!-- Location Info -->
                                <div class="text-muted small mb-2">Location Address</div>
                                <div class="fw-semibold text-dark mb-1"><i class="fa fa-map-marker-alt me-1"></i> {{ $location->location_name ?? 'No Location Name' }}</div>
                                <div class="text-muted small">
                                    {!! nl2br(e($location->location_address ?? 'No address available')) !!}
                                </div>
                            </div>
                        </div>

                        <!-- Edit Location Modal -->
                        <div class="modal fade" id="next-step-{{ $location->id }}" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
                            <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Location</h6>
                                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                    </div>

                                    <form id="editLocation_{{ $location->id }}" action="{{ isset($location) ? route('setting.location.update', $location->id) : route('setting.location.store') }}" method="POST">
                                        @csrf 
                                        @method('PUT')

                                        <div class="modal-body">
                                            <div class="py-1">
                                                <label class="form-label text-bold mb-0">Location name</label>
                                                <div class="input-group input-group-outline my-1">
                                                    <input type="text" class="form-control  w-100 rounded" name="location_name" value="{{ old('location_name', $location->location_name ?? '') }}" placeholder="Location Name" required />
                                                </div>
                                            </div>

                                            <div class="py-1">
                                                <label class="form-label text-bold mb-0">Address</label>
                                                <div class="input-group input-group-outline my-1">
                                                    <textarea name="location_address" class="form-control w-100 rounded" cols="10" rows="7" required>{{ old('location_address', $location->location_address ?? '') }}</textarea>
                                                </div>
                                            </div>

                                            <div class="py-1 my-3 text-end">
                                                <button class="btn btn-sm btn-success border-radius-md green-gradient px-5" type="submit">
                                                    {{ isset($location) ? 'Update' : 'Save' }}
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                            <div class="col-md-12 text-center">
                                {{ __('No location found !!') }}
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Location Modal -->

    <div class="modal fade" id="next-step" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Location</h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="locationCreateForm" action="{{ route('setting.location.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="py-1">
                            <label class="form-label text-bold mb-0">Location name</label>
                            <div class="input-group input-group-outline my-1">
                                <input type="text" name="location_name" class="form-control w-100 rounded" placeholder="Location Name" />
                            </div>
                        </div>

                        <div class="py-1">
                            <label class="form-label text-bold mb-0">Address</label>
                            <div class="input-group input-group-outline my-1">
                                <textarea name="location_address" class="form-control w-100 rounded" cols="10" rows="7"></textarea>
                            </div>
                        </div>

                        <div class="py-1 my-3 text-end">
                            <button class="btn btn-sm btn-success border-radius-md green-gradient px-5" type="submit">
                                Save
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection @push('custom-css')
<style>
    .small-icon {
        font-size: 20px;
    }
</style>
@endpush 
@section('scripts') 
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        $(document).on("click", ".delete-location", function () {
            let locationId = $(this).data("id");

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    let deleteForm = $("<form>", {
                        method: "POST",
                        action: `/settings/location/${locationId}`
                    });

                    deleteForm.append('<input type="hidden" name="_token" value="{{ csrf_token() }}">');
                    deleteForm.append('<input type="hidden" name="_method" value="DELETE">');

                    $("body").append(deleteForm);
                    deleteForm.submit();
                }
            });
        });

        // Display success message if session has 'success'
        @if(session('success'))
            Swal.fire({
                title: "Success!",
                text: @json(session('success')),
                icon: "success",
                confirmButtonText: "OK"
            });
        @endif
        @if(session('error'))
            Swal.fire({
                title: "Error!",
                text: @json(session('error')),
                icon: "error",
                confirmButtonText: "OK"
            });
        @endif

        $('#locationCreateForm').validate({
            rules: {
                location_name: {
                    required: true,
                    minlength: 3,
                    maxlength: 150,
                },
                location_address: {
                    required: true,
                    minlength: 3,
                    maxlength: 200,
                }
            },
            messages: {
                location_name: {
                    required: "Location name is required",
                    minlength: "Location name must be at least 3 characters long",
                    maxlength: "Location name must be at most 150 characters long"
                },
                location_address: {
                    required: "Location address is required",
                    minlength: "Location address must be at least 3 characters long",
                    maxlength: "Location address must be at most 200 characters long"
                }
            }
        });

        $(document).on("click", ".editLocBtn", function () {
            let locationId = $(this).attr("id");
            $('#editLocation_'+locationId).validate({
                rules: {
                    location_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 150,
                    },
                    location_address: {
                        required: true,
                        minlength: 3,
                        maxlength: 200,
                    }
                },
                messages: {
                    location_name: {
                        required: "Location name is required",
                        minlength: "Location name must be at least 3 characters long",
                        maxlength: "Location name must be at most 150 characters long"
                    },
                    location_address: {
                        required: "Location address is required",
                        minlength: "Location address must be at least 3 characters long",
                        maxlength: "Location address must be at most 200 characters long"
                    }
                }
            });
        });
    });
</script>
@endsection
