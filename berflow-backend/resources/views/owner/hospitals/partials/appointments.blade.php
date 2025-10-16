<div class="d-lg-flex">
    <h5>Appointment</h5>
    <div class="ms-auto gap-1 d-flex ">
        <div class="dropdown ">
            <button type="button"
                class="nav-link px-2 py-2 w-100 text-start btn btn-outline-secondary  align-items-start"
                id="dropdownMenuAccount" data-bs-toggle="dropdown" aria-expanded="false">
                Select
                <img src="{{ asset('portal/assets/img/down-arrow-white.svg') }} " alt="down-arrow"
                    class="arrow ms-1 d-lg-block d-none">

                <img src="{{ asset('portal/assets/img/down-arrow-dark.svg') }}" alt="down-arrow"
                    class="arrow ms-1 d-lg-none d-block">
            </button>
            <div class="dropdown-menu dropdown-menu-animation dropdown-md border-radius-xl p-3 mt-0 mt-lg-3"
                aria-labelledby="dropdownMenuAccount">
                <div class=" d-lg-flex">
                    <div class="ms-auto ">
                        <ul class="list-group">
                            <li class="nav-item dropdown dropdown-hover dropdown-subitem list-group-item border-0 p-0">
                                <a class="dropdown-item border-radius-md ps-3 d-flex align-items-center mb-1 text-dark"
                                    id="dropdownSignIn">

                                    <span>Doctors</span>
                                    <img src="{{ asset('portal/assets/img/down-arrow.svg') }}" alt="down-arrow"
                                        class="arrow ms-auto">
                                </a>
                                <div class="dropdown-menu mt-0 py-3 px-2" aria-labelledby="dropdownSignIn">
                                    @foreach ($doctorsDropdown as $doctor)
                                        <a class="dropdown-item ps-3 border-radius-md mb-1 font-weight-normal filter-sub-option"
                                            data-type="doctor" data-id="{{ encrypt_id($doctor?->id) }}" href="#">
                                            <label>{{ $doctor?->user?->first_name . ' ' . $doctor?->user?->last_name }}</label>
                                        </a>
                                    @endforeach



                                </div>
                            </li>
                            <li class="nav-item dropdown dropdown-hover dropdown-subitem list-group-item border-0 p-0">
                                <a class="dropdown-item border-radius-md ps-3 d-flex align-items-center mb-1 text-dark"
                                    id="dropdownSignUp">

                                    <span>Patients</span>
                                    <img src="{{ asset('portal/assets/img/down-arrow.svg') }}" alt="down-arrow"
                                        class="arrow ms-auto">
                                </a>
                                <div class="dropdown-menu mt-0 py-3 px-2" aria-labelledby="dropdownSignUp">
                                    @foreach ($patientsDropdown as $patient)
                                        <a class="dropdown-item ps-3 border-radius-md mb-1 font-weight-normal filter-sub-option"
                                            data-type="patient" data-id="{{ encrypt_id($patient?->id) }}"
                                            href="#">
                                            <label>{{ $patient?->user?->first_name . ' ' . $patient?->user?->last_name }}</label>
                                        </a>
                                    @endforeach



                                </div>
                            </li>

                        </ul>
                    </div>
                </div>

            </div>
        </div>
        <!-- <div class="dropdown  ">
                                                                                                                                                                                                                                                                                                                                                                                                        <button type="button" class="nav-link px-2 py-1 d-flex justify-content-between btn btn-outline-secondary
                                                        dropdown-toggle align-items-center" id="dropdownMenuAccount"
                                                                                                                                                                                                                                                                                                                                                                                                            data-bs-toggle="dropdown" aria-expanded="tru">
                                                                                                                                                                                                                                                                                                                                                                                                            <img src="../assets/img/filter.png" class="pe-2" />Doctors
                                                                                                                                                                                                                                                                                                                                                                                                            <img src="{{ asset('portal/assets/img/down-arrow-dark.svg') }}"
                                                                                                                                                                                                                                                                                                                                                                                                                alt="down-arrow" class="arrow ms-1 d-lg-none d-block">
                                                                                                                                                                                                                                                                                                                                                                                                        </button>
                                                                                                                                                                                                                                                                                                                                                                                                        <div class="dropdown-menu dropdown-menu-animation dropdown-md border-radius-xl p-3 mt-0 mt-lg-3"
                                                                                                                                                                                                                                                                                                                                                                                                            aria-labelledby="dropdownMenuAccount">
                                                                                                                                                                                                                                                                                                                                                                                                            <div class="d-none d-lg-flex">
                                                                                                                                                                                                                                                                                                                                                                                                                <div
                                                                                                                                                                                                                                                                                                                                                                                                                    class="col-md-12 ps-0 d-flex justify-content-center flex-column">
                                                                                                                                                                                                                                                                                                                                                                                                                    <ul class="list-group">
                                                                                                                                                                                                                                                                                                                                                                                                                        <li
                                                                                                                                                                                                                                                                                                                                                                                                                            class="nav-item dropdown dropdown-hover dropdown-subitem list-group-item border-0 p-0">
                                                                                                                                                                                                                                                                                                                                                                                                                            <a class="dropdown-item border-radius-md ps-3 d-flex align-items-center mb-1 text-dark"
                                                                                                                                                                                                                                                                                                                                                                                                                                id="dropdownSignIn">

                                                                                                                                                                                                                                                                                                                                                                                                                                <span>Doctors</span>
                                                                                                                                                                                                                                                                                                                                                                                                                            </a>
                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="dropdown-menu mt-0 py-3 px-2"
                                                                                                                                                                                                                                                                                                                                                                                                                                aria-labelledby="dropdownSignIn">
                                                                                                                                                                                                                                                                                                                                                                                                                                <a class="dropdown-item ps-3 border-radius-md mb-1 font-weight-normal"
                                                                                                                                                                                                                                                                                                                                                                                                                                    href="#">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <label>John Doe</label>
                                                                                                                                                                                                                                                                                                                                                                                                                                </a>
                                                                                                                                                                                                                                                                                                                                                                                                                                <a class="dropdown-item ps-3 border-radius-md mb-1 font-weight-normal"
                                                                                                                                                                                                                                                                                                                                                                                                                                    href="#">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <label>Adam Reid</label>
                                                                                                                                                                                                                                                                                                                                                                                                                                </a>
                                                                                                                                                                                                                                                                                                                                                                                                                                <a class="dropdown-item ps-3 border-radius-md font-weight-normal"
                                                                                                                                                                                                                                                                                                                                                                                                                                    href="#">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <label>Jose Barrett</label>
                                                                                                                                                                                                                                                                                                                                                                                                                                </a>
                                                                                                                                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                                                                                                                                        </li>
                                                                                                                                                                                                                                                                                                                                                                                                                        <li
                                                                                                                                                                                                                                                                                                                                                                                                                            class="nav-item dropdown dropdown-hover dropdown-subitem list-group-item border-0 p-0">
                                                                                                                                                                                                                                                                                                                                                                                                                            <a class="dropdown-item border-radius-md ps-3 d-flex align-items-center mb-1 text-dark"
                                                                                                                                                                                                                                                                                                                                                                                                                                id="dropdownSignUp">

                                                                                                                                                                                                                                                                                                                                                                                                                                <span>Patients</span>
                                                                                                                                                                                                                                                                                                                                                                                                                             </a>
                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="dropdown-menu mt-0 py-3 px-2"
                                                                                                                                                                                                                                                                                                                                                                                                                                aria-labelledby="dropdownSignUp">
                                                                                                                                                                                                                                                                                                                                                                                                                                <a class="dropdown-item ps-3 border-radius-md mb-1 font-weight-normal"
                                                                                                                                                                                                                                                                                                                                                                                                                                    href="#">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <label>John Doe</label>
                                                                                                                                                                                                                                                                                                                                                                                                                                </a>
                                                                                                                                                                                                                                                                                                                                                                                                                                <a class="dropdown-item ps-3 border-radius-md mb-1"
                                                                                                                                                                                                                                                                                                                                                                                                                                    href="#">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <label>Adam Reid</label>
                                                                                                                                                                                                                                                                                                                                                                                                                                </a>
                                                                                                                                                                                                                                                                                                                                                                                                                                <a class="dropdown-item ps-3 border-radius-md font-weight-normal"
                                                                                                                                                                                                                                                                                                                                                                                                                                    href="#">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <label>Jose Barrett</label>
                                                                                                                                                                                                                                                                                                                                                                                                                                </a>
                                                                                                                                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                                                                                                                                        </li>

                                                                                                                                                                                                                                                                                                                                                                                                                    </ul>
                                                                                                                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                                                                                                                            </div>

                                                                                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                                                                                    </div> -->
        <div>
            <div class="input-group">
                <span class="input-group-text text-body"><i class="fas fa-search" aria-hidden="true"></i></span>
                <input type="text" id="appointment-search" class="form-control" placeholder="Type here...">
            </div>
        </div>
    </div>
</div>
<div id="appointments-container">
    <div class="row">
        @if (empty($appointments))
            <div class="col-md-12">
                <div class="text-center">
                    <h5 class="text-danger">No Appointments Found</h5>
                </div>
            </div>
        @else
            @foreach ($appointments as $key => $app)
                @if ($app && $app->doctor && $app->doctor && $app->doctor->doctorCharges && $app->doctor->specialty)
                    <div class="col-md-3">
                        <div class="card py-4 my-4">
                            @if (file_exists(public_path('portal/assets/upload' . $app->patient->user->profile_picture) &&
                                        $app->patient?->user?->profile_picture))
                                <div class="d-flex justify-content-center">
                                    <img src="{{ asset('portal/assets/upload' . $app->patient?->user?->profile_picture) }}') }}"
                                        class="w-25 rounded-circle " />
                                    <i class="fa fa-circle {{ $app?->status == 'Completed' ? 'text-danger' : 'text-success' }} active-circle"
                                        aria-hidden="true"></i>
                                </div>
                            @else
                                <div class="d-flex justify-content-center">
                                    <img src="{{ asset('portal/assets/images/user.png') }}"
                                        class="w-25 rounded-circle " />
                                    <i class="fa fa-circle {{ $app->status == 'Completed' ? 'text-danger' : 'text-success' }} active-circle"
                                        aria-hidden="true"></i>
                                </div>
                            @endif

                            <div class="text-center">
                                <h6 class="">
                                    {{ $app?->patient?->user?->first_name . ' ' . $app->patient?->user?->last_name }}
                                </h6>

                                @php
                                    $appointmentTypes = array_filter([
                                        $app->doctor->doctorCharges->status_video_call_appointment === 'Yes'
                                            ? 'Video Call'
                                            : null,
                                        $app->doctor->doctorCharges->status_audio_call_appointment === 'Yes'
                                            ? 'Audio Call'
                                            : null,
                                        $app->doctor->doctorCharges->status_physical_appointment === 'Yes'
                                            ? 'Physical'
                                            : null,
                                    ]);
                                @endphp

                                @if (!empty($appointmentTypes))
                                    <p class="text-danger">
                                        {{ implode(', ', $appointmentTypes) }}
                                    </p>
                                @endif

                                <hr class="horizontal dark" />

                                @if ($app->doctor->specialty->title)
                                    <a href="#" style="color: #1F36C7;">
                                        <p class="text-decoration-underline">
                                            {{ $app->doctor->specialty->title }}
                                        </p>
                                    </a>
                                @endif

                                <p>Doctor Name:
                                    {{ $app->doctor->user->first_name . ' ' . $app->doctor->user->last_name }}
                                </p>

                                @if ($app->date)
                                    <p>Date:
                                        {{ \Carbon\Carbon::parse($app->date)->format('d/m/Y') }}
                                    </p>
                                @endif

                                @if ($app->time)
                                    <p>Time:
                                        {{ \Carbon\Carbon::parse($app->time)->format('h:i A') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        @endif

    </div>
</div>
@if ($appointments->hasPages())
    <div class="row mt-4">
        <div class="col-12 d-flex justify-content-center">
            <nav aria-label="Page navigation">
                <ul class="pagination">
                    {{-- Previous Page Link --}}
                    <li class="page-item @if ($appointments->onFirstPage()) disabled @endif">
                        <a class="page-link" href="#" data-page="{{ $appointments->currentPage() - 1 }}"
                            @if ($appointments->onFirstPage()) aria-disabled="true" @endif>
                            &laquo;
                        </a>
                    </li>

                    {{-- Pagination Elements --}}
                    @for ($i = 1; $i <= $appointments->lastPage(); $i++)
                        <li class="page-item @if ($i == $appointments->currentPage()) active @endif">
                            <a class="page-link" href="#" data-page="{{ $i }}">
                                {{ $i }}
                            </a>
                        </li>
                    @endfor

                    {{-- Next Page Link --}}
                    <li class="page-item @if (!$appointments->hasMorePages()) disabled @endif">
                        <a class="page-link" href="#" data-page="{{ $appointments->currentPage() + 1 }}"
                            @if (!$appointments->hasMorePages()) aria-disabled="true" @endif>
                            &raquo;
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
@endif
