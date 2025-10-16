@extends('admin.layouts.app-auth')
@section('content')
<main class="main-content mt-0 px-5">
    <div class="min-vh-60 m-3 border-radius-xl bg-lightgreen shadow">
        <!-- Form -->
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form id="locationForm" action="{{ route('location.store', ['company_id' => request()->company_id]) }}" method="POST">
            @csrf
            <input type="hidden" name="company_id" value="{{ request()->company_id }}" />
            <div class="row">
                <div class="col-md-8 col-sm-12 p-6 pb-0">
                    <h2 class="mb-3">Would you like to add company's locations?</h2>
                    <div class="w-70 mx-3">
                        <div class="row">
                            <div id="locationWrapper">
                                @forelse ($locations as $location)
                                    <div class="location-row">
                                        <div class="col-12">
                                            <label class="form-label text-bold text-dark">Location Name</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="hidden" name="locations[{{ $loop->index }}][id]" value="{{ $location->id ?? '' }}" />
                                                <input type="text" name="locations[{{ $loop->index }}][location_name]" value="{{ $location->location_name ?? '' }}" class="form-control w-100 rounded" placeholder="Location Official Main City Address" />
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label text-bold text-dark">Address</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <textarea name="locations[{{ $loop->index }}][location_address]" class="form-control w-100 rounded" rows="5" placeholder="Address">{{ $location->location_address ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="location-row">
                                        <div class="col-12">
                                            <label class="form-label text-bold text-dark">Location Name</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="hidden" name="locations[0][id]" value="0" />
                                                <input type="text" name="locations[0][location_name]" class="form-control w-100 rounded" placeholder="Location Official Main City Address" />
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label text-bold text-dark">Address</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <textarea name="locations[0][location_address]" class="form-control w-100 rounded" rows="5" placeholder="Address"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                            <div class="col-12">
                                <a href="javascript:void(0)" onclick="locationForm()" class="text-decoration-underline text-info">+ Add More</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-4 d-lg-inline d-none p-5 pb-0">
                    <img src="{{ asset('assets/img/payroll-setup.png') }}" width="100%" alt="payroll-setup" />
                </div>

                <div class="col-6 text-end pb-3 px-5">
                    <a href="{{ route('department', ['company_id' => request()->company_id]) }}" class="btn btn-outline-danger ms-3 px-4 py-2 mb-0 skip_btn"> Skip <span class="fa fa-step-forward text-dark"></span> </a>
                    <button class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0" type="submit">Next</button>
                </div>
            </div>
        </form>
    </div>
</main>
<div class="modal fade" id="next-step" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
    <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="py-3 text-center">
                    <img src="{{asset('assets/img/question.svg')}}" width="25%" alt="questions" />
                    <h5 class="text-gradient text-dark mt-4">Do you want to continue to adding more employees?</h5>
                </div>
                <div class="py-3 my-3 text-center">
                    <a href="{{url('/dashboard')}}" class="btn btn-sm btn-outline-success text-dark my-4 border-radius-md px-2 mx-1">
                        Go to Dashboard
                    </a>
                    <a href="{{url('/addemployee')}}" class="btn btn-sm btn-success my-4 border-radius-md green-gradient px-5">
                        Yes
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('custom-css')
<style>
    body {
        overflow-x: hidden !important;
    }
    .position-relative {
        position: relative;
    }

    .card-footer-buttons {
        position: absolute;
        bottom: 1rem; /* Adjusts the bottom spacing */
        right: 0;
        width: 50%; /* col-6 equivalent */
        padding: 0 1rem; /* Optional: add padding for spacing */
        display: flex;
        justify-content: flex-end;
    }
</style>
@endpush
@section('scripts')
<script>
    const locationCount = {{ $locations->count() }};
    let count = locationCount > 0 ? locationCount : 1;

    function locationForm() {
        const wrapper = document.getElementById("locationWrapper");
        const newDiv = document.createElement("div");
        newDiv.classList.add("location-row", "mt-3");
        newDiv.innerHTML = `
            <div class="col-12">
                <label class="form-label text-bold text-dark">Location Name</label>
                <div class="input-group input-group-outline mb-3">
                    <input type="hidden" name="locations[${count}][id]" value="0" />
                    <input type="text" name="locations[${count}][location_name]" class="form-control w-100 rounded" placeholder="Location Official Main City Address">
                </div>
            </div>

            <div class="col-12">
                <label class="form-label text-bold text-dark">Address</label>
                <div class="input-group input-group-outline mb-3">
                    <textarea name="locations[${count}][location_address]" class="form-control w-100 rounded" rows="5" placeholder="Address"></textarea>
                </div>
            </div>
        `;
        wrapper.appendChild(newDiv);

        // Add jQuery validation rules dynamically
        $(`[name="locations[${count}][location_name]"]`).rules("add", {
            required: true,
            // minlength: 3,
            maxlength: 100,
            messages: {
                required: "Please enter location name",
            },
        });

        $(`[name="locations[${count}][location_address]"]`).rules("add", {
            required: true,
            // minlength: 3,
            maxlength: 150,
            messages: {
                required: "Please enter location address",
            },
        });
        count++;
    }
</script>
<script>
$(document).ready(function () {
    $("#locationForm").validate({
        rules: {
            "locations[0][location_name]": {
                required: true,
                // minlength: 3,
                maxlength: 100,
            },
            "locations[0][location_address]": {
                required: true,
                // minlength: 3,
                maxlength: 150,
            },
        },
        messages: {
            "locations[0][location_name]": {
                required: "Please enter location name",
            },
            "locations[0][location_address]": {
                required: "Please enter location address",
            },
        },
    });
});   
</script>
@endsection
