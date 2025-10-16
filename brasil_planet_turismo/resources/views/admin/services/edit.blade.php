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
                <img src="{{ asset('portal/assets/images/service-grey-icon.png') }}" alt="Service Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark"
                    href="{{ route('admin.services.index') }}">Services</a></li>
        </ol>
        <h6 class="mt-0">Edit Service</h6>
    </nav>
@endsection
@section('style')
    <style>
        /* Service Agenda Dropdown Styling */
        .dropdown-menu .agenda-item:hover {
            background-color: #f8f9fa;
        }

        .dropdown-menu .form-check:hover {
            background-color: #f8f9fa;
        }

        .dropdown-menu .form-check-input:checked {
            background-color: #2e5492;
            border-color: #2e5492;
        }

        .dropdown-menu .form-check-input:focus {
            box-shadow: 0 0 0 0.2rem rgba(46, 84, 146, 0.25);
        }

        .dropdown-toggle::after {
            margin-left: auto;
        }

        .dropdown-text-agenda {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .multilingual-tabs .nav-tabs {
            border-bottom: 2px solid #e9ecef;
            margin-bottom: 0;
        }

        .multilingual-tabs .nav-tabs .nav-link {
            border: 1px solid transparent;
            border-top-left-radius: 0.375rem;
            border-top-right-radius: 0.375rem;
            color: #6c757d;
            font-size: 1.2rem;
            padding: 0.5rem 0.75rem;
            margin-right: 0.25rem;
            background-color: #f8f9fa;
            border-color: #dee2e6;
            min-width: 50px;
            text-align: center;
        }

        .multilingual-tabs .nav-tabs .nav-link:hover {
            border-color: #e9ecef #e9ecef #dee2e6;
            background-color: #e9ecef;
        }

        .multilingual-tabs .nav-tabs .nav-link.active {
            color: #495057;
            background-color: #fff;
            border-color: #dee2e6 #dee2e6 #fff;
            border-bottom: 2px solid #2e5492;
        }

        .multilingual-tabs .tab-content {
            border: 1px solid #dee2e6;
            border-top: none;
            padding: 1.5rem;
            background-color: #fff;
            border-radius: 0 0 0.375rem 0.375rem;
        }

        .multilingual-tabs .tab-pane {
            min-height: 200px;
        }

        /* Responsive tabs */
        @media (max-width: 768px) {
            .multilingual-tabs .nav-tabs {
                flex-wrap: wrap;
            }

            .multilingual-tabs .nav-tabs .nav-link {
                font-size: 1rem;
                padding: 0.375rem 0.5rem;
                margin-bottom: 0.25rem;
                min-width: 40px;
            }
        }

        /* Fix checkbox alignment */
        .dropdown-menu .form-check {
            display: flex;
            align-items: center;
            margin-bottom: 0;
        }

        .dropdown-menu .form-check-input {
            margin-top: 0;
            margin-right: 0.5rem;
            flex-shrink: 0;
        }

        .dropdown-menu .form-check-label {
            margin-bottom: 0;
            flex: 1;
        }





        .max-capacity-wrapper {
            transition: opacity 0.3s ease, max-height 0.3s ease;
            overflow: hidden;
        }

        .max-capacity-wrapper.hidden {
            opacity: 0;
            max-height: 0;
            margin: 0;
            padding: 0;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">

        <form id="updateService-form" enctype="multipart/form-data"
            action="{{ route('admin.services.update', Crypt::encrypt($service->id)) }}" method="POST">
            @csrf
            @method('PUT')
            <div id="service-step-1">
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0 text-center">Edit Service</h5>
                    </div>
                    <div class="card-body pt-0">

                        <div style="border: 1px solid #afafaf; border-radius: 16px; padding: 24px; ">
                            <div class="row">
                                {{-- <div class="col-12 col-md-4">
                                    <label>Belonging State</label>
                                    <select id="state" class="form-select" name="belonging_state_id">
                                        <option value="">Select State</option>
                                        @foreach ($states as $state)
                                            <option value="{{ Crypt::encrypt($state->id ?? '') }}" {{ optional($service)->belonging_state_id == $state->id ? 'selected' : '' }}>{{ $state->name ?? '' }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-md-4">
                                    <label>City</label>
                                    <select id="city_id" name="city_id" class="form-control" disabled>
                                        <option value="">Select a city</option>
                                    </select>
                                </div> --}}
                                <div class="col-12 col-md-8">
                                    <label>Service Name</label>
                                    <input type="text" name="service_name" class="form-control"
                                        placeholder="Service Name" value="{{ optional($service)->service_name }}" />
                                </div>
                                <div class="col-12 col-md-4">
                                    <label>Internal ID <span style="color: #f94343">*</span></label>
                                    <input type="text" name="internal_id" id="internal_id" class="form-control"
                                        placeholder="Enter unique internal ID" value="{{ optional($service)->internal_id }}"
                                        required />
                                    <small class="text-muted">Must be unique across all services</small>
                                </div>
                            </div>
                            <h6 class="mt-3">Add Service</h6>
                            <div id="service-form-container">
                                @forelse ($service_details as $index => $detail)
                                    <div class="service-form mt-3" data-is-new="false">

                                        <input type="hidden" name="services[{{ $index }}][service_detail_id]"
                                            value="{{ Crypt::encrypt($detail->id) }}">
                                        <h6 class="mb-2">Service Status</h6>
                                        <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                                            <div class="d-flex gap-5 align-items-center flex-wrap">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" data-group="status"
                                                        name="services[{{ $index }}][status]"
                                                        id="status_active_{{ $index }}" value="Active"
                                                        {{ $detail->status == 'Active' ? 'checked' : '' }} />
                                                    <label class="form-check-label"
                                                        for="status_active_{{ $index }}"> Active </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" data-group="status"
                                                        name="services[{{ $index }}][status]"
                                                        id="status_deactivated_{{ $index }}" value="Deactivated"
                                                        {{ $detail->status != 'Active' ? 'checked' : '' }} />
                                                    <label class="form-check-label"
                                                        for="status_deactivated_{{ $index }}"> Deactivated </label>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-3">
                                                <!-- Service removal functionality removed - single service only -->
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-12 col-md-4">
                                                <label class="form-label">Service Agenda</label>
                                                <div class="dropdown">
                                                    <button class="btn btn-outline-secondary dropdown-toggle w-100"
                                                        style="height: 38px; border: 1px solid #d2d6da; text-align: left;"
                                                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="dropdown-text-agenda-{{ $index }}">Select
                                                            Service Agenda</span>
                                                    </button>
                                                    <span class="error-message text-danger"
                                                        id="error-service-agenda-{{ $index }}"></span>
                                                    <ul class="dropdown-menu w-100"
                                                        style="max-height: 300px; overflow-y: auto; border: 1px solid #d2d6da; border-radius: 0.375rem; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);">
                                                        <li class="px-2 py-2"
                                                            style="display: block !important; visibility: visible !important;">
                                                            <input type="text"
                                                                class="form-control agenda-search-{{ $index }}"
                                                                placeholder="🔍 Search agendas..."
                                                                style="font-size: 14px; border: 1px solid #007bff; border-radius: 0.375rem; background-color: #f8f9fa; display: block !important; visibility: visible !important; width: 100% !important; height: 38px !important;">
                                                        </li>
                                                        <li>
                                                            <hr class="dropdown-divider my-2">
                                                        </li>
                                                        <li class="px-3 py-1">
                                                            <div class="form-check px-3 py-1">
                                                                <input
                                                                    class="form-check-input select-all-agenda-{{ $index }}"
                                                                    type="checkbox"
                                                                    id="selectAllAgenda{{ $index }}">
                                                                <label
                                                                    class="form-check-label select-label-agenda-{{ $index }} fw-bold"
                                                                    for="selectAllAgenda{{ $index }}"
                                                                    style="color: #2e5492;">
                                                                    Select All
                                                                </label>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <hr class="dropdown-divider my-1">
                                                        </li>
                                                        @if (count($service_agenda) > 0)
                                                            @foreach ($service_agenda as $agenda)
                                                                @php
                                                                    $selectedAgendas =
                                                                        json_decode(
                                                                            $detail->service_agenda_id ?? '[]',
                                                                            true,
                                                                        ) ?:
                                                                        [];
                                                                    $isSelected = in_array(
                                                                        $agenda->id,
                                                                        $selectedAgendas,
                                                                    );
                                                                @endphp
                                                                <li class="agenda-item-{{ $index }} px-3 py-1">
                                                                    <div class="form-check px-3 py-1">
                                                                        <input
                                                                            class="form-check-input checkbox-agenda-{{ $index }}"
                                                                            type="checkbox"
                                                                            name="services[{{ $index }}][service_agenda_id][]"
                                                                            value="{{ Crypt::encrypt($agenda->id ?? '') }}"
                                                                            id="agenda_{{ $index }}_{{ $agenda->id }}"
                                                                            {{ $isSelected ? 'checked' : '' }}>
                                                                        <label class="form-check-label"
                                                                            for="agenda_{{ $index }}_{{ $agenda->id }}"
                                                                            style="font-size: 14px;">
                                                                            {{ $agenda->name ?? '' }}
                                                                        </label>
                                                                    </div>
                                                                </li>
                                                            @endforeach
                                                        @else
                                                            <li class="px-3 py-2 text-muted">
                                                                <small>No agendas available</small>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                                <!-- Hidden input to ensure array is always submitted -->
                                                <input type="hidden"
                                                    name="services[{{ $index }}][service_agenda_id][]"
                                                    value="">
                                                <small class="text-muted">Select one or more agendas (optional)</small>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <label class="form-label">Vehicle Type</label>
                                                <select class="form-select"
                                                    name="services[{{ $index }}][vehicle_type_id]"
                                                    id="vehicle-type-select-{{ $index }}">
                                                    <option value="">Select Vehicle Type</option>
                                                    @foreach ($car_types as $vehicle)
                                                        <option value="{{ Crypt::encrypt($vehicle->id) }}"
                                                            data-capacity="{{ $vehicle->persons_allowed ?? 0 }}"
                                                            {{ $detail->vehicle_type_id == $vehicle->id ? 'selected' : '' }}>
                                                            {{ $vehicle->title ?? $vehicle->name }}
                                                            ({{ $vehicle->persons_allowed ?? 0 }} passengers)
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-4 max-capacity-wrapper"
                                                data-service-index="{{ $index }}">
                                                <label class="form-label">Maximum Capacity</label>
                                                <input type="number" name="services[{{ $index }}][max_capacity]"
                                                    class="form-control" placeholder="Max passengers" readonly
                                                    id="max-capacity-display-{{ $index }}" min="1"
                                                    step="1" value="{{ $detail->max_capacity ?? 0 }}" />
                                                <small class="text-muted">Auto-filled from selected vehicle</small>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <label class="form-label">Multilingual Descriptions <span
                                                        style="color: #f94343">*</span></label>
                                                <div class="multilingual-tabs">
                                                    <!-- Language Tabs -->
                                                    <ul class="nav nav-tabs" id="service-{{ $index }}-desc-tabs"
                                                        role="tablist">
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link active"
                                                                id="service-{{ $index }}-desc-pt-br-tab"
                                                                data-bs-toggle="tab"
                                                                data-bs-target="#service-{{ $index }}-desc-pt-br"
                                                                type="button" role="tab" title="Portuguese">
                                                                <x-flag-country-br class="me-1"
                                                                    style="width: 20px; height: 15px;" />
                                                            </button>
                                                        </li>
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link"
                                                                id="service-{{ $index }}-desc-en-us-tab"
                                                                data-bs-toggle="tab"
                                                                data-bs-target="#service-{{ $index }}-desc-en-us"
                                                                type="button" role="tab" title="English">
                                                                <x-flag-country-us class="me-1"
                                                                    style="width: 20px; height: 15px;" />
                                                            </button>
                                                        </li>
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link"
                                                                id="service-{{ $index }}-desc-it-it-tab"
                                                                data-bs-toggle="tab"
                                                                data-bs-target="#service-{{ $index }}-desc-it-it"
                                                                type="button" role="tab" title="Italian">
                                                                <x-flag-country-it class="me-1"
                                                                    style="width: 20px; height: 15px;" />
                                                            </button>
                                                        </li>
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link"
                                                                id="service-{{ $index }}-desc-fr-fr-tab"
                                                                data-bs-toggle="tab"
                                                                data-bs-target="#service-{{ $index }}-desc-fr-fr"
                                                                type="button" role="tab" title="French">
                                                                <x-flag-country-fr class="me-1"
                                                                    style="width: 20px; height: 15px;" />
                                                            </button>
                                                        </li>
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link"
                                                                id="service-{{ $index }}-desc-es-es-tab"
                                                                data-bs-toggle="tab"
                                                                data-bs-target="#service-{{ $index }}-desc-es-es"
                                                                type="button" role="tab" title="Spanish">
                                                                <x-flag-country-es class="me-1"
                                                                    style="width: 20px; height: 15px;" />
                                                            </button>
                                                        </li>

                                                    </ul>

                                                    <!-- Tab Content -->
                                                    <div class="tab-content"
                                                        id="service-{{ $index }}-desc-tab-content">
                                                        <div class="tab-pane fade show active"
                                                            id="service-{{ $index }}-desc-pt-br" role="tabpanel">
                                                            <div class="row mt-3">
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Short Description
                                                                        (Portuguese) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[{{ $index }}][descriptions][pt-BR][short_description]" class="form-control"
                                                                        placeholder="Brief description for vouchers in Portuguese" rows="3">{{ $detail->getTranslatedShortDescription('pt-BR') }}</textarea>
                                                                    <small class="text-muted">For vouchers and customer
                                                                        display</small>
                                                                </div>
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Detailed Description
                                                                        (Portuguese) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[{{ $index }}][descriptions][pt-BR][detailed_description]" class="form-control"
                                                                        placeholder="Detailed description in Portuguese" rows="3">{{ $detail->getTranslatedDetailedDescription('pt-BR') }}</textarea>
                                                                    <small class="text-muted">For travel itinerary</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="tab-pane fade"
                                                            id="service-{{ $index }}-desc-en-us" role="tabpanel">
                                                            <div class="row mt-3">
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Short Description (English)
                                                                        <span style="color: #f94343">*</span></label>
                                                                    <textarea name="services[{{ $index }}][descriptions][en-US][short_description]" class="form-control"
                                                                        placeholder="Brief description for vouchers in English" rows="3">{{ $detail->getTranslatedShortDescription('en-US') }}</textarea>
                                                                    <small class="text-muted">For vouchers and customer
                                                                        display</small>
                                                                </div>
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Detailed Description
                                                                        (English) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[{{ $index }}][descriptions][en-US][detailed_description]" class="form-control"
                                                                        placeholder="Detailed description in English" rows="3">{{ $detail->getTranslatedDetailedDescription('en-US') }}</textarea>
                                                                    <small class="text-muted">For travel itinerary</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="tab-pane fade"
                                                            id="service-{{ $index }}-desc-it-it" role="tabpanel">
                                                            <div class="row mt-3">
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Short Description (Italian)
                                                                        <span style="color: #f94343">*</span></label>
                                                                    <textarea name="services[{{ $index }}][descriptions][it-IT][short_description]" class="form-control"
                                                                        placeholder="Brief description for vouchers in Italian" rows="3">{{ $detail->getTranslatedShortDescription('it-IT') }}</textarea>
                                                                    <small class="text-muted">For vouchers and customer
                                                                        display</small>
                                                                </div>
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Detailed Description
                                                                        (Italian) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[{{ $index }}][descriptions][it-IT][detailed_description]" class="form-control"
                                                                        placeholder="Detailed description in Italian" rows="3">{{ $detail->getTranslatedDetailedDescription('it-IT') }}</textarea>
                                                                    <small class="text-muted">For travel itinerary</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="tab-pane fade"
                                                            id="service-{{ $index }}-desc-fr-fr" role="tabpanel">
                                                            <div class="row mt-3">
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Short Description (French)
                                                                        <span style="color: #f94343">*</span></label>
                                                                    <textarea name="services[{{ $index }}][descriptions][fr-FR][short_description]" class="form-control"
                                                                        placeholder="Brief description for vouchers in French" rows="3">{{ $detail->getTranslatedShortDescription('fr-FR') }}</textarea>
                                                                    <small class="text-muted">For vouchers and customer
                                                                        display</small>
                                                                </div>
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Detailed Description (French)
                                                                        <span style="color: #f94343">*</span></label>
                                                                    <textarea name="services[{{ $index }}][descriptions][fr-FR][detailed_description]" class="form-control"
                                                                        placeholder="Detailed description in French" rows="3">{{ $detail->getTranslatedDetailedDescription('fr-FR') }}</textarea>
                                                                    <small class="text-muted">For travel itinerary</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="tab-pane fade"
                                                            id="service-{{ $index }}-desc-es-es" role="tabpanel">
                                                            <div class="row mt-3">
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Short Description (Spanish)
                                                                        <span style="color: #f94343">*</span></label>
                                                                    <textarea name="services[{{ $index }}][descriptions][es-ES][short_description]" class="form-control"
                                                                        placeholder="Brief description for vouchers in Spanish" rows="3">{{ $detail->getTranslatedShortDescription('es-ES') }}</textarea>
                                                                    <small class="text-muted">For vouchers and customer
                                                                        display</small>
                                                                </div>
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Detailed Description
                                                                        (Spanish) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[{{ $index }}][descriptions][es-ES][detailed_description]" class="form-control"
                                                                        placeholder="Detailed description in Spanish" rows="3">{{ $detail->getTranslatedDetailedDescription('es-ES') }}</textarea>
                                                                    <small class="text-muted">For travel itinerary</small>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="service-form mt-3" data-is-new="true">
                                        <h6 class="mb-2">Service Status</h6>
                                        <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                                            <div class="d-flex gap-5 align-items-center flex-wrap">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" data-group="status"
                                                        name="services[0][status]" id="status_active_0" value="Active" />
                                                    <label class="form-check-label" for="status_active_0"> Active </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" data-group="status"
                                                        name="services[0][status]" id="status_deactivated_0"
                                                        value="Deactivated" checked />
                                                    <label class="form-check-label" for="status_deactivated_0">
                                                        Deactivated </label>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-3">
                                                <!-- Service removal functionality removed - single service only -->
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-12 col-md-4">
                                                <label class="form-label">Service Agenda</label>
                                                <div class="dropdown">
                                                    <button class="btn btn-outline-secondary dropdown-toggle w-100"
                                                        style="height: 38px; border: 1px solid #d2d6da; text-align: left;"
                                                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="dropdown-text-agenda-0">Select Service Agenda</span>
                                                    </button>
                                                    <span class="error-message text-danger"
                                                        id="error-service-agenda-0"></span>
                                                    <ul class="dropdown-menu w-100"
                                                        style="max-height: 300px; overflow-y: auto; border: 1px solid #d2d6da; border-radius: 0.375rem; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);">
                                                        <li class="px-2 py-2"
                                                            style="display: block !important; visibility: visible !important;">
                                                            <input type="text" class="form-control agenda-search-0"
                                                                placeholder="🔍 Search agendas..."
                                                                style="font-size: 14px; border: 1px solid #007bff; border-radius: 0.375rem; background-color: #f8f9fa; display: block !important; visibility: visible !important; width: 100% !important; height: 38px !important;">
                                                        </li>
                                                        <li>
                                                            <hr class="dropdown-divider my-2">
                                                        </li>
                                                        <li class="px-3 py-1">
                                                            <div class="form-check px-3 py-1">
                                                                <input class="form-check-input select-all-agenda-0"
                                                                    type="checkbox" id="selectAllAgenda0">
                                                                <label
                                                                    class="form-check-label select-label-agenda-0 fw-bold"
                                                                    for="selectAllAgenda0" style="color: #2e5492;">
                                                                    Select All
                                                                </label>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <hr class="dropdown-divider my-1">
                                                        </li>
                                                        @if (count($service_agenda) > 0)
                                                            @foreach ($service_agenda as $agenda)
                                                                <li class="agenda-item-0 px-3 py-1">
                                                                    <div class="form-check px-3 py-1">
                                                                        <input class="form-check-input checkbox-agenda-0"
                                                                            type="checkbox"
                                                                            name="services[0][service_agenda_id][]"
                                                                            value="{{ Crypt::encrypt($agenda->id ?? '') }}"
                                                                            id="agenda_0_{{ $agenda->id }}">
                                                                        <label class="form-check-label"
                                                                            for="agenda_0_{{ $agenda->id }}"
                                                                            style="font-size: 14px;">
                                                                            {{ $agenda->name ?? '' }}
                                                                        </label>
                                                                    </div>
                                                                </li>
                                                            @endforeach
                                                        @else
                                                            <li class="px-3 py-2 text-muted">
                                                                <small>No agendas available</small>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                                <!-- Hidden input to ensure array is always submitted -->
                                                <input type="hidden" name="services[0][service_agenda_id][]"
                                                    value="">
                                                <small class="text-muted">Select one or more agendas (optional)</small>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <label class="form-label">Vehicle Type</label>
                                                <select class="form-select" name="services[0][vehicle_type_id]"
                                                    id="vehicle-type-select-0">
                                                    <option value="">Select Vehicle Type</option>
                                                    @foreach ($car_types as $vehicle)
                                                        <option value="{{ Crypt::encrypt($vehicle->id) }}"
                                                            data-capacity="{{ $vehicle->persons_allowed ?? 0 }}">
                                                            {{ $vehicle->title ?? $vehicle->name }}
                                                            ({{ $vehicle->persons_allowed ?? 0 }} passengers)
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-4 max-capacity-wrapper" data-service-index="0">
                                                <label class="form-label">Maximum Capacity</label>
                                                <input type="number" name="services[0][max_capacity]"
                                                    class="form-control" placeholder="Max passengers" readonly
                                                    id="max-capacity-display-0" min="1" step="1"
                                                    value="0" />
                                                <small class="text-muted">Auto-filled from selected vehicle</small>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <label class="form-label">Multilingual Descriptions <span
                                                        style="color: #f94343">*</span></label>
                                                <div class="multilingual-tabs">
                                                    <!-- Language Tabs -->
                                                    <ul class="nav nav-tabs" id="service-0-desc-tabs" role="tablist">
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link active" id="service-0-desc-pt-br-tab"
                                                                data-bs-toggle="tab"
                                                                data-bs-target="#service-0-desc-pt-br" type="button"
                                                                role="tab" title="Portuguese">
                                                                <x-flag-country-br class="me-1"
                                                                    style="width: 20px; height: 15px;" />
                                                            </button>
                                                        </li>
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link" id="service-0-desc-en-us-tab"
                                                                data-bs-toggle="tab"
                                                                data-bs-target="#service-0-desc-en-us" type="button"
                                                                role="tab" title="English">
                                                                <x-flag-country-us class="me-1"
                                                                    style="width: 20px; height: 15px;" />
                                                            </button>
                                                        </li>
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link" id="service-0-desc-it-it-tab"
                                                                data-bs-toggle="tab"
                                                                data-bs-target="#service-0-desc-it-it" type="button"
                                                                role="tab" title="Italian">
                                                                <x-flag-country-it class="me-1"
                                                                    style="width: 20px; height: 15px;" />
                                                            </button>
                                                        </li>
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link" id="service-0-desc-fr-fr-tab"
                                                                data-bs-toggle="tab"
                                                                data-bs-target="#service-0-desc-fr-fr" type="button"
                                                                role="tab" title="French">
                                                                <x-flag-country-fr class="me-1"
                                                                    style="width: 20px; height: 15px;" />
                                                            </button>
                                                        </li>
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link" id="service-0-desc-es-es-tab"
                                                                data-bs-toggle="tab"
                                                                data-bs-target="#service-0-desc-es-es" type="button"
                                                                role="tab" title="Spanish">
                                                                <x-flag-country-es class="me-1"
                                                                    style="width: 20px; height: 15px;" />
                                                            </button>
                                                        </li>

                                                    </ul>

                                                    <!-- Tab Content -->
                                                    <div class="tab-content" id="service-0-desc-tab-content">
                                                        <div class="tab-pane fade show active" id="service-0-desc-pt-br"
                                                            role="tabpanel">
                                                            <div class="row mt-3">
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Short Description
                                                                        (Portuguese) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][pt-BR][short_description]" class="form-control"
                                                                        placeholder="Brief description for vouchers in Portuguese" rows="3"></textarea>
                                                                    <small class="text-muted">For vouchers and customer
                                                                        display</small>
                                                                </div>
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Detailed Description
                                                                        (Portuguese) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][pt-BR][detailed_description]" class="form-control"
                                                                        placeholder="Detailed description in Portuguese" rows="3"></textarea>
                                                                    <small class="text-muted">For travel itinerary</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="tab-pane fade" id="service-0-desc-en-us"
                                                            role="tabpanel">
                                                            <div class="row mt-3">
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Short Description (English)
                                                                        <span style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][en-US][short_description]" class="form-control"
                                                                        placeholder="Brief description for vouchers in English" rows="3"></textarea>
                                                                    <small class="text-muted">For vouchers and customer
                                                                        display</small>
                                                                </div>
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Detailed Description
                                                                        (English) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][en-US][detailed_description]" class="form-control"
                                                                        placeholder="Detailed description in English" rows="3"></textarea>
                                                                    <small class="text-muted">For travel itinerary</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="tab-pane fade" id="service-0-desc-it-it"
                                                            role="tabpanel">
                                                            <div class="row mt-3">
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Short Description (Italian)
                                                                        <span style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][it-IT][short_description]" class="form-control"
                                                                        placeholder="Brief description for vouchers in Italian" rows="3"></textarea>
                                                                    <small class="text-muted">For vouchers and customer
                                                                        display</small>
                                                                </div>
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Detailed Description
                                                                        (Italian) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][it-IT][detailed_description]" class="form-control"
                                                                        placeholder="Detailed description in Italian" rows="3"></textarea>
                                                                    <small class="text-muted">For travel itinerary</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="tab-pane fade" id="service-0-desc-fr-fr"
                                                            role="tabpanel">
                                                            <div class="row mt-3">
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Short Description (French)
                                                                        <span style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][fr-FR][short_description]" class="form-control"
                                                                        placeholder="Brief description for vouchers in French" rows="3"></textarea>
                                                                    <small class="text-muted">For vouchers and customer
                                                                        display</small>
                                                                </div>
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Detailed Description (French)
                                                                        <span style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][fr-FR][detailed_description]" class="form-control"
                                                                        placeholder="Detailed description in French" rows="3"></textarea>
                                                                    <small class="text-muted">For travel itinerary</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="tab-pane fade" id="service-0-desc-es-es"
                                                            role="tabpanel">
                                                            <div class="row mt-3">
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Short Description (Spanish)
                                                                        <span style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][es-ES][short_description]" class="form-control"
                                                                        placeholder="Brief description for vouchers in Spanish" rows="3"></textarea>
                                                                    <small class="text-muted">For vouchers and customer
                                                                        display</small>
                                                                </div>
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Detailed Description
                                                                        (Spanish) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][es-ES][detailed_description]" class="form-control"
                                                                        placeholder="Detailed description in Spanish" rows="3"></textarea>
                                                                    <small class="text-muted">For travel itinerary</small>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforelse
                            </div>

                            <div class="row mt-3">
                                <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                                    <h6 class="mb-2">Service By</h6>
                                    <div class="d-flex gap-5 align-items-center flex-wrap">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" id="service_by_per_person"
                                                name="service_by" value="Per Person"
                                                {{ optional($service)->service_by == 'Per Person' ? 'checked' : '' }} />
                                            <label class="form-check-label" for="service_by_per_person">Per Person</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" id="service_by_service"
                                                name="service_by" value="Service"
                                                {{ optional($service)->service_by == 'Service' ? 'checked' : '' }} />
                                            <label class="form-check-label" for="service_by_service">Service</label>
                                        </div>
                                    </div>
                                </div>
                            </div>



                        </div>

                        <div class="d-flex justify-content-end mt-3">
                            <button class="btn update-service-info" type="button"
                                style="background-color: #004d73; color: white">
                                <span>UPDATE</span>
                                <div id="editService-loader" class="spinner-border text-white d-none overflow-hidden"
                                    role="status"
                                    style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;">
                                    <span class="sr-only">Loading...</span>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- <div id="service-step-2" class="d-none">
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0 text-center">Linking Service</h5>
                    </div>
                    <div class="card-body pt-0">
                        <div style="border: 1px solid #AFAFAF; border-radius: 16px; padding: 24px;">
                            <h6>Creating Periods</h6>
                            <div class="container-fluid p-0">
                                <div id="existing-period-inputs">
                                    @foreach ($service->details->flatMap->periods->unique('id') as $period)
                                        <div class="row dynamic-row existing-period-row mb-2" data-period-id="period_{{ $period->id }}">
                                            <input type="hidden" name="periods[{{ $loop->index }}][period_id]" value="{{ Crypt::encrypt($period->id) }}">
                                            <div class="col-12 col-md-5">
                                                <label>Period Name</label>
                                                <input type="text" name="periods[{{ $loop->index }}][name]" class="form-control" placeholder="Period Name" value="{{ $period->name }}">
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <label>From</label>
                                                <input type="date" name="periods[{{ $loop->index }}][from_date]" class="form-control" placeholder="From" value="{{ $period->from }}">
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <label>To</label>
                                                <input type="date" name="periods[{{ $loop->index }}][to_date]" class="form-control" placeholder="To" value="{{ $period->to }}">
                                            </div>
                                            <div class="col-12 col-md-1 d-flex align-items-end pb-1">
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}" alt="Remove Period" class="cursor-pointer period-subtract-icon">
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div id="new-period-input-template">
                                    <div class="row dynamic-row new-period-row">
                                        <div class="col-12 col-md-5">
                                            <label>Period Name</label>
                                            <input type="text" class="form-control period-name-input" placeholder="Period Name">
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <label>From</label>
                                            <input type="date" class="form-control period-from-input" placeholder="From">
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <label>To</label>
                                            <input type="date" class="form-control period-to-input" placeholder="To">
                                        </div>
                                        <div class="col-12 col-md-1 d-flex align-items-end pb-1">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('portal/assets/images/add-circle-green-icon.png') }}" alt="Add Period" class="cursor-pointer period-add-icon">
                                                <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}" alt="Clear Row" class="cursor-pointer period-clear-icon">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="periods-wrapper" style="border: 1px solid #AFAFAF; border-radius: 16px; padding: 24px;" class="mt-3">
                            @foreach ($service->details->flatMap->periods->unique('id') as $period)
                                @php
                                    $generatedId = 'period_' . $period->id;
                                @endphp
                                <div class="period-section mb-4 existing-period" id="{{ $generatedId }}_section" data-period-id="{{ $generatedId }}">
                                    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
                                        <h6 class="mb-0 period-title">{{ $period->name }} ({{ $period->from ?? 'N/A' }} to {{ $period->to ?? 'N/A' }})</h6>
                                        <div class="d-flex align-items-center gap-2">
                                            <p class="mb-0">Last Updated: {{ \Carbon\Carbon::parse($period->updated_at)->format('m/d/Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="table-responsive custom-table-header">
                                        <table class="table table-flush">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th class="w-25">Service</th>
                                                    <th class="w-25">Service Agenda</th>
                                                    <th class="w-25">Set Price</th>
                                                    <th class="w-15">Extra</th>
                                                    <th class="w-10">%</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($service_details as $detail_index => $detail)
                                                    @php
                                                        $price = $period->price->where('service_detail_id', $detail->id)->first();
                                                        $encryptedDetailId = Crypt::encrypt($detail->id);
                                                    @endphp
                                                    <tr data-service-index="{{ $detail_index }}" data-service-detail-id="{{ $encryptedDetailId }}">
                                                        <td>{{ $detail->title }}</td>
                                                        <td data-agenda-id="{{ Crypt::encrypt($detail->service_agenda_id) }}">{{ @$detail->agenda->name ?? '' }}</td>
                                                        <td>
                                                            <input type="text" name="pricing[{{ $generatedId }}][{{ $encryptedDetailId }}][price]" class="form-control" value="{{ optional($price)->price }}" placeholder="Price" required>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="pricing[{{ $generatedId }}][{{ $encryptedDetailId }}][extra]" class="form-control" value="{{ optional($price)->extra }}" placeholder="Extra">
                                                        </td>
                                                        <td>
                                                            <div style="background-color: #F2F2F2; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; border-radius: 8px;">%</div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-between mt-3">
                            <button class="btn btn-secondary step-1" type="button">BACK</button>
                            <button class="btn update-service-info" type="button" style="background-color: #004d73; color: white">
                                <span>UPDATE</span>
                                <div id="editService-loader" class="spinner-border text-white d-none overflow-hidden" role="status" style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;">
                                    <span class="sr-only">Loading...</span>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </div> --}}
        </form>

        <!-- TODO: MODAL  -->
        <div class="modal fade" id="priceModal" tabindex="-1" aria-labelledby="addContentModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body p-0" style="background-color: #2E5492;">
                        <div class="d-flex flex-column justify-content-center align-items-center py-5">
                            <img src="{{ asset('portal/assets/images/bell.png') }}" alt="">
                            <h4 style="color: white;">"Outdated Prices"</h4>
                        </div>
                        <a href="javascript:void(0)"
                            style="color: #0000EE; display: block; background-color: white; text-align: center; padding: 16px;">
                            Continue
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal for Image Preview -->
        <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel"
            aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body p-0">
                        <div class="d-flex flex-column justify-content-center align-items-center py-5">
                            <img id="previewImage" src="" alt="Image Preview"
                                style="max-width: 100%; max-height: 400px;">
                            <h4 style="color: white;">Image Preview</h4>
                        </div>
                        <a href="javascript:void(0)"
                            style="color: #0000EE; display: block; background-color: white; text-align: center; padding: 16px;"
                            data-bs-dismiss="modal">
                            Close
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {

            toggleMaxCapacityVisibility();
            $(document).on('change', 'input[name="service_by"]', function() {
                toggleMaxCapacityVisibility();

                // Re-validate vehicle type selection if needed
                if (!$(this).val() || $(this).val() === 'Per Person') {
                    // Clear vehicle type selection when switching to Per Person
                    $('select[name*="[vehicle_type_id]"]').val('').trigger('change');
                }
            });

            let selectedCityId = @json(Crypt::encrypt($service->city_id ?? ''));
            let selectedStateId = $('#state').val();
            let url = @json(route('get.data'));
            if (selectedStateId) {
                getCitiesByState(url, selectedStateId, 'city_id', selectedCityId);
            }

            $('#state').on('change', function() {
                getCitiesByState(url, $(this).val(), 'city_id');
            });

            const formContainer = $('#service-form-container');

            let formCounter = @json($service_details->count());
            let newPeriodJsCounter = 0;
            let newPeriodInputCounter = @json($service->details->flatMap->periods->unique('id')->count());
            const $form = $('#updateService-form');
            const $saveButton = $('.update-service-info');
            const loader_id = 'editService-loader';

            initializeValidation();
            setupEventHandlers();
            // handleVehicleTypeSelection("{{ optional($service)->type }}");


            // Service form controls functionality removed - single service only

            function initializeValidation() {
                const validator = $form.validate({
                    rules: {
                        'service_name': {
                            required: true
                        },
                        'internal_id': {
                            required: true
                        },
                        'belonging_state_id': {
                            required: true
                        },
                        'city_id': {
                            required: true
                        },
                        'service_by': {
                            required: true
                        },
                        'type': {
                            required: true
                        },
                        'car_type_id': {
                            required: function() {
                                return $('#selectedServiceType').val() === 'Car';
                            }
                        },
                        'flight_no': {
                            required: function() {
                                return $('#selectedServiceType').val() === 'Flight';
                            }
                        }
                    },
                    messages: {
                        'service_name': "Service name is required.",
                        'belonging_state_id': "State is required.",
                        'city_id': "City is required.",
                        'service_by': "Service provider is required.",
                        'type': "Vehicle type is required.",
                        'car_type_id': "Please select a car type.",
                        'flight_no': "Flight number is required."
                    },
                    errorElement: 'div',
                    errorClass: 'invalid-feedback',
                    errorPlacement: function(error, element) {
                        error.addClass('invalid-feedback');
                        if (element.closest('.input-group').length) {
                            error.insertAfter(element.closest('.input-group'));
                        } else if (element.is(':radio')) {
                            error.appendTo(element.closest('.d-flex.gap-5'));
                        } else if (element.is('select')) {
                            error.insertAfter(element);
                        } else if (element.closest('.col-12').length) {
                            error.appendTo(element.closest('.col-12'));
                        } else {
                            error.insertAfter(element);
                        }
                    },
                    highlight: function(element, errorClass, validClass) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function(element, errorClass, validClass) {
                        $(element).removeClass('is-invalid');
                        $(element).closest('.col-12, .d-flex').find('.invalid-feedback').remove();
                    },
                    ignore: [],
                });

                addValidationRulesForServices();
                addValidationRulesForPeriods();
                addValidationRulesForPricing();
            }

            function addValidationRulesForServices() {
                formContainer.find('.service-form').each(function() {
                    const $form = $(this);
                    const nameAttr = $form.find('[name^="services["]').first().attr('name');
                    const match = nameAttr ? nameAttr.match(/\[(\d+)\]/) : null;
                    if (!match) return;
                    const index = match[1];

                    const baseName = `services[${index}]`;

                    $form.find(`input[name="${baseName}[title]"]`).rules('add', {
                        required: true,
                        messages: {
                            required: "Title is required."
                        }
                    });
                    $form.find(`select[name="${baseName}[service_agenda_id]"]`).rules('add', {
                        required: true,
                        messages: {
                            required: "Service agenda is required."
                        }
                    });
                    /*$form.find(`textarea[name="${baseName}[summary_description]"]`).rules('add', {
                        required: true,
                        messages: {
                            required: "Summary description is required."
                        }
                    });*/
                    $form.find(`textarea[name="${baseName}[detailed_description]"]`).rules('add', {
                        required: true,
                        messages: {
                            required: "Detailed description is required."
                        }
                    });
                    $form.find(`input[name="${baseName}[status]"]`).rules('add', {
                        required: true,
                        messages: {
                            required: "Status is required."
                        }
                    });
                    const hasExistingIcon = $form.find(`input[name="${baseName}[existing_vehicle_icon]"]`)
                        .length > 0;
                    if ($form.data('is-new') || !hasExistingIcon) {
                        $form.find(`input[name="${baseName}[vehicle_icon]"]`).rules('add', {
                            required: true,
                            messages: {
                                required: "Vehicle icon is required."
                            }
                        });
                    } else {
                        $form.find(`input[name="${baseName}[vehicle_icon]"]`).rules('add', {
                            required: false
                        });
                    }

                    const serviceByValue = $('input[name="service_by"]:checked').val();
                    const isPerPerson = serviceByValue === 'Per Person';

                    const $maxCapacityInput = $(`input[name="${baseName}[max_capacity]"]`);
                    if (isPerPerson) {
                        $maxCapacityInput.rules('add', {
                            required: false
                        });
                    } else {
                        $maxCapacityInput.rules('add', {
                            required: true,
                            min: 1,
                            messages: {
                                required: "Maximum capacity is required for Service billing.",
                                min: "Capacity must be at least 1."
                            }
                        });
                    }
                });
            }

            function addValidationRulesForPeriods() {
                $('#existing-period-inputs .dynamic-row').each(function() {
                    const $row = $(this);
                    const nameAttr = $row.find('[name^="periods["]').first().attr('name');
                    const match = nameAttr ? nameAttr.match(/\[(\d+)\]/) : null;
                    if (!match) return;
                    const index = match[1];
                    const baseName = `periods[${index}]`;

                    if ($row.find(`input[name="${baseName}[delete]"]`).val() === '1') {
                        $row.find(':input').each(function() {
                            $(this).rules('remove');
                        });
                        return;
                    }

                    $row.find(`input[name="${baseName}[name]"]`).rules('add', {
                        required: true,
                        messages: {
                            required: "Period name is required."
                        }
                    });
                    $row.find(`input[name="${baseName}[from_date]"]`).rules('add', {
                        required: true,
                        dateISO: true,
                        messages: {
                            required: "From date is required.",
                            dateISO: "Invalid date format."
                        }
                    });
                    $row.find(`input[name="${baseName}[to_date]"]`).rules('add', {
                        required: true,
                        dateISO: true,
                        messages: {
                            required: "To date is required.",
                            dateISO: "Invalid date format."
                        }
                    });
                });
            }

            function addValidationRulesForPricing() {
                $('#periods-wrapper .period-section tbody tr').each(function() {
                    const $row = $(this);
                    const $priceInput = $row.find('input[name$="[price]"]');
                    const $extraInput = $row.find('input[name$="[extra]"]');

                    $priceInput.rules('add', {
                        required: true,
                        number: true,
                        messages: {
                            required: "Price is required.",
                            number: "Invalid number."
                        }
                    });
                    $extraInput.rules('add', {
                        required: false,
                        number: true,
                        messages: {
                            number: "Invalid number for extra."
                        }
                    });
                });
            }

            function validateInternalId() {
                const internalId = $(this).val().trim();
                const internalIdField = $(this);

                if (internalId) {
                    // Check uniqueness via AJAX
                    $.ajax({
                        url: '{{ route('check.internal.id') }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            internal_id: internalId
                        },
                        success: function(response) {
                            if (response.exists) {
                                internalIdField.addClass('is-invalid');
                                internalIdField.next('.invalid-feedback').remove();
                                internalIdField.after(
                                    '<div class="invalid-feedback">This Internal ID already exists. Please choose a different one.</div>'
                                );
                            } else {
                                internalIdField.removeClass('is-invalid');
                                internalIdField.next('.invalid-feedback').remove();
                            }
                        },
                        error: function() {
                            console.log('Error checking internal ID uniqueness');
                        }
                    });
                } else {
                    internalIdField.removeClass('is-invalid');
                    internalIdField.next('.invalid-feedback').remove();
                }
            }

            function setupEventHandlers() {
                // Service removal functionality removed - single service only


                $(document).on('change', 'select[name="services[0][vehicle_type_id]"]', handleVehicleTypeChange);

                $(document).on('change', 'input[name="service_by"]', function() {
                    toggleMaxCapacityVisibility();

                    // Optional: Clear vehicle type and capacity when switching to Per Person
                    if ($(this).val() === 'Per Person') {
                        $('select[name*="[vehicle_type_id]"]').val('').trigger('change');
                        $('.max-capacity-wrapper input[name*="[max_capacity]"]').val('');
                    }
                });

                // Handle internal ID validation for uniqueness
                $(document).on('blur', 'input[name="internal_id"]', validateInternalId);

                $saveButton.on('click', handleSaveServiceInfo);

                $('.step-1').on('click', goToStep1);
                $('.step-2').on('click', goToStep2);

                $('#service-step-2').on('click', '.period-add-icon', handleAddPeriodInputRow);
                $('#service-step-2').on('click', '.period-subtract-icon', handleRemovePeriodInputRow);
                $('#service-step-2').on('click', '.period-clear-icon', handleClearPeriodInputRow);

                $(document).on("click", ".preview-image-btn", previewImage);
            }


            // Service removal functionality removed - single service only

            function handleVehicleTypeSelection(type = null) {
                let selectedType, $targetElement, isInitial = false;

                if (typeof type === 'string') {
                    selectedType = type;
                    $targetElement = $(`.vehicle-option[data-type="${selectedType}"]`);
                    isInitial = true;
                } else {
                    $targetElement = $(this);
                    selectedType = $targetElement.data("type");
                }

                $('#selectedServiceType').val(selectedType);

                $("#flightNoField").hide();
                $("#carTypeField").hide();
                if (selectedType === "Car") {
                    $("#carTypeField").show();
                } else if (selectedType === "Flight") {
                    $("#flightNoField").show();
                }

                if (!isInitial) {
                    $("input[name='flight_no']").val('');
                    $("select[name='car_type_id']").val('').trigger('change');
                }

                $(".vehicle-option").removeClass("selected").each(function() {
                    const img = $(this).find("img");
                    const src = img.attr("src");
                    if (src && src.includes("-white.svg")) {
                        img.attr("src", src.replace("-white.svg", ".svg"));
                    }
                });
                $targetElement.addClass("selected");
                const selectedImg = $targetElement.find("img");
                const selectedSrc = selectedImg.attr("src");
                if (selectedSrc && !selectedSrc.includes("-white.svg")) {
                    selectedImg.attr("src", selectedSrc.replace(".svg", "-white.svg"));
                }

                $form.validate().element("input[name='flight_no']");
                $form.validate().element("select[name='car_type_id']");
                $form.validate().element("#selectedServiceType");
            }

            function goToStep1() {
                $('#service-step-2').addClass('d-none');
                $('#service-step-1').removeClass('d-none');
            }

            function goToStep2(e) {
                if (e) e.preventDefault();
                if (validateStep1()) {
                    const currentServiceIndices = [];
                    const serviceIndexMap = new Map();
                    formContainer.find('.service-form').each(function() {
                        const $form = $(this);
                        const nameAttr = $form.find('[name^="services["]').first().attr('name');
                        const match = nameAttr ? nameAttr.match(/\[(\d+)\]/) : null;
                        if (match) {
                            const index = parseInt(match[1], 10);
                            currentServiceIndices.push(index);
                            serviceIndexMap.set(index, $form);
                        } else {
                            console.error(
                                "goToStep2: Could not extract index from name attribute for a service form.",
                                $form);
                        }
                    });

                    $('#periods-wrapper .period-section').each(function() {
                        const $periodSection = $(this);
                        const $tbody = $periodSection.find('tbody');
                        const periodId = $periodSection.data('period-id');

                        $tbody.find('tr').each(function() {
                            const $row = $(this);
                            const rowIndex = parseInt($row.data('service-index'), 10);

                            if (!isNaN(rowIndex) && !currentServiceIndices.includes(rowIndex)) {
                                $row.remove();
                            }
                        });

                        serviceIndexMap.forEach(($form, serviceIndex) => {
                            const rowExists = $tbody.find(
                                `tr[data-service-index="${serviceIndex}"]`).length > 0;
                            const serviceTitle = $form.find(
                                `input[name="services[${serviceIndex}][title]"]`).val() || 'N/A';
                            const $selectedAgendaOption = $form.find(
                                `select[name="services[${serviceIndex}][service_agenda_id]"] option:selected`
                            );
                            const agendaText = $selectedAgendaOption.text() || 'N/A';
                            const agendaId = $selectedAgendaOption.val() || '';

                            if (!rowExists) {
                                const isNew = $form.attr('data-is-new') === 'true';
                                const serviceDetailIdInput = $form.find(
                                    `input[type="hidden"][name="services[${serviceIndex}][service_detail_id]"]`
                                );
                                const serviceIdentifier = serviceDetailIdInput.length > 0 ?
                                    serviceDetailIdInput.val() : `new_${serviceIndex}`;
                                const newRowHtml = createPricingTableRowHtml(periodId, serviceIndex,
                                    serviceIdentifier, serviceTitle, agendaId, agendaText, isNew
                                );
                                $tbody.append(newRowHtml);
                                const $newRow = $tbody.find(
                                    `tr[data-service-index="${serviceIndex}"]`);
                                addValidationRulesForPricingRow($newRow);
                            } else {
                                const $existingRow = $tbody.find(
                                    `tr[data-service-index="${serviceIndex}"]`);
                                $existingRow.find('td:nth-child(1)').text(serviceTitle);
                                $existingRow.find('td:nth-child(2)').text(agendaText).attr(
                                    'data-agenda-id', agendaId);
                            }
                        });
                    });

                    $('#service-step-1').addClass('d-none');
                    $('#service-step-2').removeClass('d-none');
                    addValidationRulesForPeriods();
                    addValidationRulesForPricing();
                }
            }

            function validateStep1() {
                let isValid = true;
                if (!$form.validate().element('input[name="service_name"]')) isValid = false;
                if (!$form.validate().element('input[name="internal_id"]')) isValid = false;
                if (!$form.validate().element('select[name="belonging_state_id"]')) isValid = false;
                if (!$form.validate().element('select[name="city_id"]')) isValid = false;
                if (!$form.validate().element('input[name="service_by"]:checked')) isValid = false;
                if (!$form.validate().element('#selectedServiceType')) isValid = false;
                if ($('#selectedServiceType').val() === 'Car' && !$form.validate().element(
                        'select[name="car_type_id"]')) isValid = false;
                if ($('#selectedServiceType').val() === 'Flight' && !$form.validate().element(
                        'input[name="flight_no"]')) isValid = false;

                formContainer.find('.service-form').each(function() {
                    const $serviceForm = $(this);
                    let formSectionValid = true;
                    $serviceForm.find(':input').each(function() {
                        const name = $(this).attr('name');
                        if (name && name.match(/^services\[\d+\]\[.+\]$/)) {
                            if (!$form.validate().element(this)) {
                                formSectionValid = false;
                                isValid = false;
                            }
                        }
                    });
                    const statusRadioName = $serviceForm.find('input[type="radio"][data-group="status"]')
                        .attr('name');
                    if (statusRadioName && !$form.validate().element(
                            `input[name="${statusRadioName}"]:checked`)) {
                        isValid = false;
                        formSectionValid = false;
                        const radioGroupContainer = $serviceForm.find(`input[name="${statusRadioName}"]`)
                            .closest('.d-flex.gap-5');
                        if (radioGroupContainer.find('.invalid-feedback').length === 0) {
                            radioGroupContainer.append(
                                '<div class="invalid-feedback" style="display:block;">Status is required.</div>'
                            );
                        }
                    } else if (statusRadioName) {
                        $serviceForm.find(`input[name="${statusRadioName}"]`).closest('.d-flex.gap-5').find(
                            '.invalid-feedback').remove();
                    }
                });

                if (!isValid) {
                    $('html, body').animate({
                        scrollTop: $('.is-invalid').first().offset().top - 100
                    }, 500);
                }
                return isValid;
            }

            function createPricingTableRowHtml(periodId, serviceIndex, serviceIdentifier, serviceTitle, agendaId,
                agendaText, isNew) {
                return `
                    <tr data-service-index="${serviceIndex}" data-service-detail-id="${serviceIdentifier}" data-is-new-row="${isNew}">
                        <td>${serviceTitle}</td>
                        <td data-agenda-id="${agendaId}">${agendaText}</td>
                        <td>
                            <input type="text" name="pricing[${periodId}][${serviceIdentifier}][price]" class="form-control" placeholder="Price" required>
                        </td>
                        <td>
                            <input type="text" name="pricing[${periodId}][${serviceIdentifier}][extra]" class="form-control" placeholder="Extra">
                        </td>
                        <td>
                            <div style="background-color: #F2F2F2; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; border-radius: 8px;">%</div>
                        </td>
                    </tr>`;
            }


            function addValidationRulesForPricingRow($row) {
                const $priceInput = $row.find('input[name$="[price]"]');
                const $extraInput = $row.find('input[name$="[extra]"]');
                $priceInput.rules('remove');
                $extraInput.rules('remove');
                $priceInput.rules('add', {
                    required: true,
                    number: true,
                    messages: {
                        required: "Price is required.",
                        number: "Invalid number."
                    }
                });
                $extraInput.rules('add', {
                    required: false,
                    number: true,
                    messages: {
                        number: "Invalid number for extra."
                    }
                });
            }

            function handleAddPeriodInputRow() {
                const $templateContainer = $('#new-period-input-template');
                const $templateRow = $templateContainer.find('.dynamic-row');

                const periodName = $templateRow.find('.period-name-input').val().trim();
                const fromDate = $templateRow.find('.period-from-input').val();
                const toDate = $templateRow.find('.period-to-input').val();

                let periodInputValid = true;
                if (!periodName) {
                    $templateRow.find('.period-name-input').addClass('is-invalid');
                    periodInputValid = false;
                } else {
                    $templateRow.find('.period-name-input').removeClass('is-invalid');
                }
                if (!fromDate) {
                    $templateRow.find('.period-from-input').addClass('is-invalid');
                    periodInputValid = false;
                } else {
                    $templateRow.find('.period-from-input').removeClass('is-invalid');
                }
                if (!toDate) {
                    $templateRow.find('.period-to-input').addClass('is-invalid');
                    periodInputValid = false;
                } else {
                    $templateRow.find('.period-to-input').removeClass('is-invalid');
                }

                if (!periodInputValid) {
                    alert("Please fill in Period Name, From, and To dates before adding.");
                    return;
                }
                if (fromDate && toDate && new Date(toDate) < new Date(fromDate)) {
                    alert("The 'To' date cannot be earlier than the 'From' date.");
                    $templateRow.find('.period-to-input').addClass('is-invalid');
                    return;
                }
                $templateRow.find('.is-invalid').removeClass('is-invalid');

                const $newInputRow = $templateRow.clone();

                const newPeriodIndex = newPeriodInputCounter;
                const uniqueJsPeriodId = `period_new_${newPeriodJsCounter}`;

                $newInputRow.removeClass('new-period-row').addClass('existing-period-row mb-2');
                $newInputRow.attr('data-period-id', uniqueJsPeriodId);
                $newInputRow.find('.period-add-icon').remove();
                $newInputRow.find('.period-clear-icon').replaceWith('<img src="' + @json(asset('portal/assets/images/subtract-circle-icon.png')) +
                    '" alt="Remove Period" class="cursor-pointer period-subtract-icon">');

                $newInputRow.find('.period-name-input').attr('name', `periods[${newPeriodIndex}][name]`);
                $newInputRow.find('.period-from-input').attr('name', `periods[${newPeriodIndex}][from_date]`);
                $newInputRow.find('.period-to-input').attr('name', `periods[${newPeriodIndex}][to_date]`);
                $newInputRow.prepend(`<input type="hidden" name="periods[${newPeriodIndex}][is_new]" value="1">`);

                $('#existing-period-inputs').append($newInputRow);
                addValidationRulesForPeriods();

                createPricingTableForPeriod(periodName, fromDate, toDate, uniqueJsPeriodId);

                $templateRow.find('input').val('');
                $templateRow.find('.is-invalid').removeClass('is-invalid');

                newPeriodJsCounter++;
                newPeriodInputCounter++;
            }

            function handleRemovePeriodInputRow() {
                const $rowToRemove = $(this).closest('.dynamic-row');
                const periodId = $rowToRemove.data('period-id');

                if (periodId) {
                    $(`#${periodId}_section`).remove();
                }

                $rowToRemove.find(':input').each(function() {
                    $(this).rules('remove');
                });

                const existingPeriodInput = $rowToRemove.find('input[name$="[period_id]"]');
                if (existingPeriodInput.length > 0) {
                    const nameAttr = $rowToRemove.find('[name^="periods["]').first().attr('name');
                    const match = nameAttr ? nameAttr.match(/\[(\d+)\]/) : null;
                    if (match) {
                        const periodIndex = match[1];

                        let deleteInput = $rowToRemove.find(`input[name="periods[${periodIndex}][delete]"]`);
                        if (deleteInput.length === 0) {
                            $rowToRemove.append(
                                `<input type="hidden" name="periods[${periodIndex}][delete]" value="1">`);
                        } else {
                            deleteInput.val('1');
                        }
                        $rowToRemove.hide();
                    } else {
                        console.error("Could not determine index for period deletion.");
                        $rowToRemove.remove();
                    }
                } else {
                    $rowToRemove.remove();
                }
            }

            function handleClearPeriodInputRow() {
                $(this).closest('.dynamic-row.new-period-row').find('input').val('');
                $(this).closest('.dynamic-row.new-period-row').find('.is-invalid').removeClass('is-invalid');
            }

            function createPricingTableForPeriod(name, from, to, uniquePeriodId) {
                let servicesHTML = '';
                $('#service-form-container .service-form').each(function(index) {
                    const $form = $(this);
                    const serviceTitle = $form.find('input[name$="[title]"]').val() || 'N/A';
                    const $selectedAgendaOption = $form.find(
                        'select[name$="[service_agenda_id]"] option:selected');
                    const agendaId = $selectedAgendaOption.val() || '';
                    const agendaText = $selectedAgendaOption.text() || 'N/A';
                    const serviceDetailIdInput = $form.find(
                        'input[type="hidden"][name$="[service_detail_id]"]');
                    const serviceIdentifier = serviceDetailIdInput.length > 0 ? serviceDetailIdInput.val() :
                        `new_${index}`;
                    const isNew = $form.attr('data-is-new') ===
                        'true'; // Check if the service form itself is new

                    servicesHTML += createPricingTableRowHtml(uniquePeriodId, index, serviceIdentifier,
                        serviceTitle, agendaId, agendaText, isNew);
                });

                const tableHTML = `
                    <div id="${uniquePeriodId}_section" class="period-section mb-4 new-period" data-period-id="${uniquePeriodId}">
                        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
                            <h6 class="mb-0 period-title">${name} (${from || 'N/A'} to ${to || 'N/A'})</h6>
                            <div class="d-flex align-items-center gap-2">
                                <p class="mb-0">Newly Added</p>
                            </div>
                        </div>
                        <div class="table-responsive custom-table-header">
                            <table class="table table-flush">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="w-25">Service</th>
                                        <th class="w-25">Service Agenda</th>
                                        <th class="w-25">Set Price</th>
                                        <th class="w-15">Extra</th>
                                        <th class="w-10">%</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${servicesHTML}
                                </tbody>
                            </table>
                        </div>
                    </div>`;

                $('#periods-wrapper').append(tableHTML);

                $(`#${uniquePeriodId}_section tbody tr`).each(function() {
                    addValidationRulesForPricingRow($(this));
                });
            }

            function previewImage() {
                var imagePath = $(this).data('image-path');
                $('#previewImage').attr('src', imagePath);
                $('#imagePreviewModal').modal('show');
            }

            function handleSaveServiceInfo(event) {
                event.preventDefault();

                addValidationRulesForServices();
                addValidationRulesForPeriods();
                addValidationRulesForPricing();

                if (!$form.valid()) {
                    $('html, body').animate({
                        scrollTop: $('.is-invalid').first().offset().top - 100
                    }, 500);
                    console.log("Form is invalid. Please check highlighted fields.");
                    return;
                }

                const formData = prepareFormData();
                const actionURL = $form.attr('action');

                $.ajax({
                    url: actionURL,
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        loader_id !== null ? $(`#${loader_id}`).removeClass('d-none') : '';
                    },
                    success: function(response) {
                        let responseTitle = response.title;
                        let responseMessage = response.message;
                        let responseIcon = response.icon;
                        let responseStatus = response.status;
                        let responseRenderData = response.rendered_info;

                        $.notify({
                            title: responseTitle,
                            message: responseMessage,
                            icon: responseIcon,
                        }, {
                            type: responseStatus,
                            z_index: 2000,

                            animate: {
                                enter: 'animated bounceInDown',
                                exit: 'animated bounceOutUp'
                            },
                            template: `<div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert" style="color: white;">
                                            <span data-notify="icon"></span>
                                            <span data-notify="title" style="color: white;">{1}</span>
                                            <span data-notify="message" style="color: white;">{2}</span>
                                        </div>`
                        });

                        setTimeout(function() {
                            if (response.redirect_url) {
                                window.location.href = response.redirect_url;
                            }
                        }, 1000);
                    },
                    error: function(response) {
                        let responseMessage = "An error occurred. Please try again.";

                        if (response.status === 422 && response.responseJSON.errors) {
                            let errors = response.responseJSON.errors;
                            responseMessage = '<ul>';
                            $.each(errors, function(key, value) {
                                if (Array.isArray(value)) {
                                    responseMessage += `<li>${value[0]}</li>`;
                                } else {
                                    responseMessage += `<li>${value}</li>`;
                                }
                            });
                            responseMessage += '</ul>';
                        } else if (response.responseJSON && response.responseJSON.message) {
                            responseMessage = response.responseJSON.message;
                        }

                        $.notify({
                            title: '<strong>Error!</strong>',
                            message: responseMessage,
                            icon: 'fa fa-exclamation-triangle',
                        }, {
                            type: 'danger',
                            z_index: 2000,
                            animate: {
                                enter: 'animated bounceInDown',
                                exit: 'animated bounceOutUp'
                            },
                            template: `<div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert" style="color: white;">
                                        <span data-notify="icon"></span>
                                        <span data-notify="title" style="color: white;">{1}</span>
                                        <span data-notify="message" style="color: white;">{2}</span>
                                    </div>`
                        });
                    },

                    complete: function(data) {
                        loader_id !== null ? $(`#${loader_id}`).addClass('d-none') : '';
                    }
                });
            }

            function prepareFormData() {
                const formElement = document.getElementById('updateService-form');
                const formData = new FormData(formElement);

                const keysToDelete = [];
                for (let key of formData.keys()) {
                    if (key.startsWith('periods[') || key.startsWith('pricing[')) {
                        if (!key.endsWith('[period_id]') && !key.endsWith('[is_new]') && !key.endsWith(
                                '[delete]')) {
                            keysToDelete.push(key);
                        }
                    }
                    if (/^services\[\d+\]\[(status|title|service_agenda_id|summary_description|detailed_description|vehicle_icon|existing_vehicle_icon|service_detail_id)\]$/
                        .test(key)) {
                        keysToDelete.push(key);
                    }
                }
                keysToDelete.forEach(key => formData.delete(key));

                $('#service-form-container .service-form').each(function(index) {
                    const $serviceForm = $(this);
                    const serviceDetailId = $serviceForm.find(
                        'input[type="hidden"][name$="[service_detail_id]"]').val();

                    // Basic service fields
                    formData.append(`services[${index}][status]`, $serviceForm.find(
                        'input[type="radio"][name$="[status]"]:checked').val());
                    formData.append(`services[${index}][vehicle_type_id]`, $serviceForm.find(
                        'select[name$="[vehicle_type_id]"]').val());
                    formData.append(`services[${index}][short_description]`, $serviceForm.find(
                        'textarea[name$="[short_description]"]').val());
                    formData.append(`services[${index}][detailed_description]`, $serviceForm.find(
                        'textarea[name$="[detailed_description]"]').val());
                    formData.append(`services[${index}][max_capacity]`, $serviceForm.find(
                        'input[name$="[max_capacity]"]').val());

                    // Handle service agenda IDs as array
                    const selectedAgendas = [];
                    $serviceForm.find('input[name$="[service_agenda_id][]"]:checked').each(function() {
                        selectedAgendas.push($(this).val());
                    });

                    // Always append service_agenda_id as array (even if empty)
                    if (selectedAgendas.length > 0) {
                        selectedAgendas.forEach(agendaId => {
                            formData.append(`services[${index}][service_agenda_id][]`, agendaId);
                        });
                    } else {
                        // Ensure empty array is submitted - add a dummy value that will be filtered out
                        formData.append(`services[${index}][service_agenda_id][]`, '');
                    }


                    if (serviceDetailId) {
                        formData.append(`services[${index}][service_detail_id]`, serviceDetailId);
                    }
                });

                const servicePeriods = [];
                $('#existing-period-inputs .dynamic-row').each(function() {
                    const $periodInputRow = $(this);
                    const periodJsId = $periodInputRow.data('period-id');
                    const encryptedPeriodId = $periodInputRow.find('input[name$="[period_id]"]').val();
                    const isNewPeriod = $periodInputRow.find('input[name$="[is_new]"]').val() === '1';
                    const isMarkedForDelete = $periodInputRow.find('input[name$="[delete]"]').val() === '1';
                    const $pricingSection = $('#' + periodJsId + '_section');

                    if (isMarkedForDelete) {
                        if (encryptedPeriodId) {
                            servicePeriods.push({
                                period_id: encryptedPeriodId,
                                delete: true
                            });
                        }
                        return;
                    }

                    if (!$pricingSection.length) {
                        console.warn(`Pricing section not found for period input row: ${periodJsId}`);
                        return;
                    }

                    const periodData = {
                        name: $periodInputRow.find('input[name$="[name]"]').val().trim(),
                        from_date: $periodInputRow.find('input[name$="[from_date]"]').val(),
                        to_date: $periodInputRow.find('input[name$="[to_date]"]').val(),
                        is_new: isNewPeriod,
                        services: []
                    };
                    if (encryptedPeriodId) {
                        periodData.period_id = encryptedPeriodId;
                    }
                    periodData.js_period_id = periodJsId;

                    $pricingSection.find('tbody tr').each(function() {
                        const $pricingRow = $(this);
                        periodData.services.push({
                            service_index: $pricingRow.data('service-index'),
                            service_detail_id_key: $pricingRow.data('service-detail-id'),
                            price: $pricingRow.find('input[name$="[price]"]').val(),
                            extra: $pricingRow.find('input[name$="[extra]"]').val()
                        });
                    });
                    servicePeriods.push(periodData);
                });

                formData.append('service_periods', JSON.stringify(servicePeriods));

                return formData;
            }

            // Initialize agenda dropdowns for existing forms
            function initializeAgendaDropdowns() {
                $('.service-form').each(function(index) {
                    initializeAgendaDropdown(index);
                });
            }

            // Initialize agenda dropdown for a specific form
            function initializeAgendaDropdown(formIndex) {
                // Search functionality for service agendas
                $(document).on('input', `.agenda-search-${formIndex}`, function() {
                    const searchTerm = $(this).val().toLowerCase().trim();
                    console.log(`🔍 Searching agendas for form ${formIndex}:`, searchTerm);

                    let visibleCount = 0;

                    // Hide/show agenda items based on search
                    $(`.agenda-item-${formIndex}`).each(function() {
                        const $item = $(this);
                        const agendaText = $item.find('label').text().toLowerCase().trim();

                        if (searchTerm === '' || agendaText.includes(searchTerm)) {
                            $item.show();
                            visibleCount++;
                        } else {
                            $item.hide();
                        }
                    });

                    // Update select all functionality based on visible items
                    updateSelectAllAgenda(formIndex);
                });

                // Handle individual agenda checkbox changes
                $(document).on('change', `.checkbox-agenda-${formIndex}`, function() {
                    updateAgendaCount(formIndex);
                    updateSelectAllAgenda(formIndex);
                });

                // Handle select all agenda checkbox
                $(document).on('change', `.select-all-agenda-${formIndex}`, function() {
                    const isChecked = $(this).is(':checked');
                    const searchTerm = $(`.agenda-search-${formIndex}`).val().trim();

                    if (searchTerm) {
                        // In search mode: only affect visible items
                        $(`.agenda-item-${formIndex}:visible .checkbox-agenda-${formIndex}`).prop('checked',
                            isChecked);
                    } else {
                        // Normal mode: affect all items
                        $(`.checkbox-agenda-${formIndex}`).prop('checked', isChecked);
                    }

                    updateAgendaCount(formIndex);
                });
            }

            function updateAgendaCount(formIndex) {
                const checkedCount = $(`.checkbox-agenda-${formIndex}:checked`).length;
                const totalCount = $(`.checkbox-agenda-${formIndex}`).length;

                if (checkedCount === 0) {
                    $(`.dropdown-text-agenda-${formIndex}`).text('Select Service Agenda');
                } else if (checkedCount === 1) {
                    const selectedText = $(`.checkbox-agenda-${formIndex}:checked`).closest(
                        `.agenda-item-${formIndex}`).find('label').text().trim();
                    $(`.dropdown-text-agenda-${formIndex}`).text(selectedText);
                } else {
                    $(`.dropdown-text-agenda-${formIndex}`).text(`${checkedCount} Agendas Selected`);
                }
            }

            function updateSelectAllAgenda(formIndex) {
                const searchTerm = $(`.agenda-search-${formIndex}`).val().trim();
                let visibleTotal, visibleChecked;

                if (searchTerm) {
                    // In search mode: only consider visible items
                    visibleTotal = $(`.agenda-item-${formIndex}:visible .checkbox-agenda-${formIndex}`).length;
                    visibleChecked = $(`.agenda-item-${formIndex}:visible .checkbox-agenda-${formIndex}:checked`)
                        .length;
                } else {
                    // Normal mode: consider all items
                    visibleTotal = $(`.checkbox-agenda-${formIndex}`).length;
                    visibleChecked = $(`.checkbox-agenda-${formIndex}:checked`).length;
                }

                if (visibleTotal > 0) {
                    $(`.select-all-agenda-${formIndex}`).prop('checked', visibleChecked === visibleTotal);
                    $(`.select-label-agenda-${formIndex}`).text(visibleChecked === visibleTotal ? ' Deselect All' :
                        ' Select All');
                }
            }

            // Handle vehicle type selection and capacity display
            function handleVehicleTypeChange() {
                const selectedOption = $(this).find('option:selected');
                const capacity = parseInt(selectedOption.data('capacity')) || 0;
                const formIndex = $(this).attr('id').split('-').pop();
                const maxCapacityInput = $(`#max-capacity-display-${formIndex}`);

                console.log('Vehicle selected:', selectedOption.text(), 'Capacity:', capacity);
                console.log('Capacity input found:', maxCapacityInput.length);

                // Ensure capacity is always a valid number
                maxCapacityInput.val(Math.max(1, capacity));
            }

            // Initialize vehicle type change handlers
            function initializeVehicleTypeHandlers() {
                $(document).on('change', 'select[name*="[vehicle_type_id]"]', handleVehicleTypeChange);
            }


            function toggleMaxCapacityVisibility() {
                const serviceByValue = $('input[name="service_by"]:checked').val();
                const isPerPerson = serviceByValue === 'Per Person';
                const isService = serviceByValue === 'Service';

                $('.max-capacity-wrapper').toggleClass('hidden', isPerPerson);

                // Also clear the value when hiding for Per Person
                if (isPerPerson) {
                    $('.max-capacity-wrapper input[name*="[max_capacity]"]').val('');
                }

                if (isService) {
                    const selectedOption = $('select[name*="[vehicle_type_id]"] option:selected');
                    const capacity = parseInt(selectedOption.data('capacity')) || 0;
                    $('.max-capacity-wrapper input[name*="[max_capacity]"]').val(capacity);
                }
            }

            // Initialize all functionality
            initializeAgendaDropdowns();
            initializeVehicleTypeHandlers();
        });
    </script>
@endsection
