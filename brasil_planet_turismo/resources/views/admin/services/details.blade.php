@extends('layout.portal.master')
@section('title')
    Service Details
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Service Details
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/service-grey-icon.png') }}" alt="Services Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1">
                <a class="opacity-5 text-dark" href="{{ route('admin.services.index') }}">Services</a>
            </li>
            <li class="breadcrumb-item text-dark mt-1">
                <a class="opacity-5 text-dark" href="javascript:void(0)">Details</a>
            </li>
        </ol>
        <h6 class="mt-0">Service Details - {{ $service->service_name }}</h6>
    </nav>
@endsection

@section('style')
    <style>
        .service-detail-card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border-radius: 0.75rem;
        }

        .service-detail-header {
            background: linear-gradient(135deg, #2e5492 0%, #4a7bc8 100%);
            color: white;
            border-radius: 0.75rem 0.75rem 0 0;
        }

        .info-badge {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            padding: 0.75rem;
        }

        .vehicle-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 0.75rem;
            border: 1px solid #dee2e6;
            transition: all 0.3s ease;
        }

        .vehicle-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .status-active {
            color: #28a745;
            background-color: rgba(40, 167, 69, 0.1);
            border: 1px solid rgba(40, 167, 69, 0.2);
        }

        .status-inactive {
            color: #dc3545;
            background-color: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.2);
        }

        .language-tabs {
            background-color: #f8f9fa;
            border-radius: 0.5rem;
            padding: 0.25rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.125rem;
            justify-content: flex-start;
        }

        .language-tabs .nav-item {
            flex: 0 0 auto;
            margin-bottom: 0.125rem;
        }

        .language-tabs .nav-link {
            border: none;
            background: transparent;
            color: #6c757d;
            padding: 0.5rem;
            border-radius: 50%;
            transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
            margin: 0;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid transparent;
        }

        .language-tabs .nav-link.active {
            background: rgba(46, 84, 146, 0.1) !important;
            border: 2px solid #2e5492 !important;
            transform: scale(1.1);
            box-shadow: 0 2px 8px rgba(46, 84, 146, 0.3);
            transition: none !important;
        }

        .language-tabs .nav-link:hover:not(.active) {
            background: rgba(46, 84, 146, 0.05);
            border: 2px solid rgba(46, 84, 146, 0.3);
            transform: scale(1.05);
        }

        /* Disable any sliding animations on nav pills */
        .language-tabs .nav-pills .nav-link {
            position: relative;
        }

        .language-tabs .nav-pills .nav-link.active::before {
            display: none !important;
        }

        /* Responsive language tabs for smaller screens */
        @media (max-width: 768px) {
            .language-tabs {
                flex-direction: column;
                align-items: stretch;
            }

            .language-tabs .nav-item {
                width: 100%;
                margin-bottom: 0.125rem;
            }

            .language-tabs .nav-link {
                text-align: center;
                justify-content: center;
                width: 100%;
            }
        }

        /* For containers with many languages - make tabs more compact */
        .language-tabs.compact .nav-link {
            width: 32px;
            height: 32px;
            padding: 0.25rem;
        }

        .language-tabs.compact .nav-link svg,
        .language-tabs.compact .nav-link img {
            width: 16px;
            height: 16px;
        }

        .supplier-card {
            border-left: 4px solid #2e5492;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <!-- Service Overview Card -->
        <div class="card service-detail-card mb-4">
            <div class="card-header service-detail-header">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="mb-1">{{ $service->service_name }}</h4>
                        <p class="mb-0 opacity-8">
                            <i class="fas fa-id-badge me-2"></i>
                            Internal ID: {{ $service->internal_id ?? 'Not assigned' }}
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="d-flex flex-column align-items-md-end gap-2">
                            @if ($service->details->count() > 0 && $service->details->first()->status)
                                <span
                                    class="badge px-3 py-2 {{ $service->details->first()->status == 'Active' ? 'status-active' : 'status-inactive' }}">
                                    <i
                                        class="fas {{ $service->details->first()->status == 'Active' ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
                                    {{ $service->details->first()->status }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="row g-4">
                    <!-- Basic Information -->
                    <div class="col-md-6">
                        <div class="info-badge h-100">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-info-circle me-2"></i>Basic Information
                            </h6>
                            <div class="row g-3">
                                <div class="col-6">
                                    <strong>Service By:</strong>
                                    <p class="mb-0 text-muted">{{ $service->service_by ?? 'Not specified' }}</p>
                                </div>
                                <div class="col-6">
                                    <strong>Added By:</strong>
                                    <p class="mb-0 text-muted">
                                        {{ $service->addedByUser->name ?? ($service->added_by ? 'User ID: ' . $service->added_by : 'System') }}
                                    </p>
                                </div>
                                @if ($service->city)
                                    <div class="col-6">
                                        <strong>City:</strong>
                                        <p class="mb-0 text-muted">{{ $service->city->name }}</p>
                                    </div>
                                @endif
                                @if ($service->state)
                                    <div class="col-6">
                                        <strong>State:</strong>
                                        <p class="mb-0 text-muted">{{ $service->state->name }}</p>
                                    </div>
                                @endif
                                <div class="col-12">
                                    <strong>Created:</strong>
                                    <p class="mb-0 text-muted">{{ $service->created_at->format('M d, Y \a\t g:i A') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Service Statistics -->
                    <div class="col-md-6">
                        <div class="info-badge h-100">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-chart-bar me-2"></i>Service Statistics
                            </h6>
                            <div class="row g-3 text-center">
                                <div class="col-4">
                                    <div class="border-end">
                                        <h4 class="text-primary mb-0">{{ $service->details->count() }}</h4>
                                        <small class="text-muted">Service Details</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border-end">
                                        <h4 class="text-success mb-0">{{ $service->suppliers->count() }}</h4>
                                        <small class="text-muted">Suppliers</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <h4 class="text-info mb-0">{{ $service->bookingServices->count() }}</h4>
                                    <small class="text-muted">Bookings</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Service Details -->
        @if ($service->details->count() > 0)
            @foreach ($service->details as $detail)
                <div class="card service-detail-card mb-4">
                    <div class="card-header bg-light">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5 class="mb-0">
                                    <i class="fas fa-cogs me-2 text-primary"></i>Service Configuration
                                </h5>
                            </div>
                            <div class="col-md-4 text-md-end">
                                @if ($detail->max_capacity)
                                    <span class="badge bg-info px-3 py-2">
                                        <i class="fas fa-users me-1"></i>{{ $detail->max_capacity }} passengers
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row g-4">
                            <!-- Vehicle Information -->
                            @if ($detail->vehicleType)
                                <div class="col-md-6">
                                    <div class="vehicle-card p-4">
                                        <div class="d-flex align-items-center gap-3 mb-3">
                                            <div class="position-relative">
                                                <img src="{{ $detail->vehicleType->getLogoUrlAttribute() }}"
                                                    style="width: 60px; height: 60px; border-radius: 8px; object-fit: cover; border: 2px solid #dee2e6;"
                                                    alt="Vehicle Logo"
                                                    onerror="this.src='{{ asset('portal/assets/images/vehicle.png') }}'" />
                                                @if ($detail->vehicleType->logo)
                                                    <div class="position-absolute top-0 end-0 translate-middle badge rounded-pill bg-success"
                                                        style="font-size: 10px;">
                                                        <i class="fas fa-check"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <h6 class="mb-1">
                                                    {{ $detail->vehicleType->title ?? $detail->vehicleType->name }}</h6>
                                                <p class="mb-0 text-muted small">
                                                    {{ $detail->vehicleType->internal_name ?? '' }}</p>
                                            </div>
                                        </div>

                                        @if ($detail->vehicleType->persons_allowed)
                                            <div class="mb-2">
                                                <strong>Capacity:</strong>
                                                <span class="text-muted">{{ $detail->vehicleType->persons_allowed }}
                                                    persons</span>
                                            </div>
                                        @endif

                                        <!-- Vehicle Type Multilingual Description -->
                                        @if ($detail->vehicleType->translations && $detail->vehicleType->translations->count() > 0)
                                            <div class="mt-3">
                                                <h6 class="mb-2">Vehicle Description:</h6>
                                                @php
                                                    $vehicleTranslationCount = $languages
                                                        ->filter(function ($lang) use ($detail) {
                                                            $trans = $detail->vehicleType->translationByCode(
                                                                $lang->code,
                                                            );
                                                            return $trans && $trans->description;
                                                        })
                                                        ->count();
                                                @endphp
                                                <ul class="nav nav-pills language-tabs mb-3 {{ $vehicleTranslationCount > 4 ? 'compact' : '' }}"
                                                    role="tablist">
                                                    @php $vehicleTabIndex = 0; @endphp
                                                    @foreach ($languages as $language)
                                                        @php
                                                            $translation = $detail->vehicleType->translationByCode(
                                                                $language->code,
                                                            );
                                                        @endphp
                                                        @if ($translation && $translation->description)
                                                            <li class="nav-item" role="presentation">
                                                                <button
                                                                    class="nav-link language-tab {{ $vehicleTabIndex == 0 ? 'active' : '' }}"
                                                                    id="vehicle-desc-tab-{{ $language->code }}-{{ $detail->id }}"
                                                                    data-bs-toggle="tab"
                                                                    data-bs-target="#vehicle-desc-{{ $language->code }}-{{ $detail->id }}"
                                                                    type="button" role="tab"
                                                                    aria-controls="vehicle-desc-{{ $language->code }}-{{ $detail->id }}"
                                                                    aria-selected="{{ $vehicleTabIndex == 0 ? 'true' : 'false' }}"
                                                                    title="{{ $language->name }}">
                                                                    @if ($language->code == 'pt-BR')
                                                                        <x-flag-country-br
                                                                            style="width: 20px; height: 20px;" />
                                                                    @elseif($language->code == 'en-US')
                                                                        <x-flag-country-us
                                                                            style="width: 20px; height: 20px;" />
                                                                    @elseif($language->code == 'it-IT')
                                                                        <x-flag-country-it
                                                                            style="width: 20px; height: 20px;" />
                                                                    @elseif($language->code == 'fr-FR')
                                                                        <x-flag-country-fr
                                                                            style="width: 20px; height: 20px;" />
                                                                    @elseif($language->code == 'es-ES')
                                                                        <x-flag-country-es
                                                                            style="width: 20px; height: 20px;" />
                                                                    @else
                                                                        <span
                                                                            style="width: 20px; height: 20px; display: inline-block; background: #ddd; border-radius: 3px;"></span>
                                                                    @endif
                                                                </button>
                                                            </li>
                                                            @php $vehicleTabIndex++; @endphp
                                                        @endif
                                                    @endforeach
                                                </ul>

                                                <div class="tab-content">
                                                    @php $vehicleContentIndex = 0; @endphp
                                                    @foreach ($languages as $language)
                                                        @php
                                                            $translation = $detail->vehicleType->translationByCode(
                                                                $language->code,
                                                            );
                                                        @endphp
                                                        @if ($translation && $translation->description)
                                                            <div class="tab-pane fade {{ $vehicleContentIndex == 0 ? 'show active' : '' }}"
                                                                id="vehicle-desc-{{ $language->code }}-{{ $detail->id }}"
                                                                role="tabpanel"
                                                                aria-labelledby="vehicle-desc-tab-{{ $language->code }}-{{ $detail->id }}">
                                                                <div class="p-3 bg-white rounded border">
                                                                    {{ $translation->description }}
                                                                </div>
                                                            </div>
                                                            @php $vehicleContentIndex++; @endphp
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Service Descriptions -->
                            @if ($detail->translations && $detail->translations->count() > 0)
                                <div class="col-md-6">
                                    <div class="info-badge h-100">
                                        <h6 class="text-primary mb-3">
                                            <i class="fas fa-language me-2"></i>Service Descriptions
                                        </h6>

                                        <!-- Language Tabs -->
                                        @php
                                            $serviceTranslationCount = $languages
                                                ->filter(function ($lang) use ($detail) {
                                                    $trans = $detail->translationByCode($lang->code);
                                                    return $trans &&
                                                        ($trans->short_description || $trans->detailed_description);
                                                })
                                                ->count();
                                        @endphp
                                        <ul class="nav nav-pills language-tabs mb-3 {{ $serviceTranslationCount > 4 ? 'compact' : '' }}"
                                            role="tablist">
                                            @php $serviceTabIndex = 0; @endphp
                                            @foreach ($languages as $language)
                                                @php
                                                    $translation = $detail->translationByCode($language->code);
                                                @endphp
                                                @if ($translation && ($translation->short_description || $translation->detailed_description))
                                                    <li class="nav-item" role="presentation">
                                                        <button
                                                            class="nav-link language-tab {{ $serviceTabIndex == 0 ? 'active' : '' }}"
                                                            id="service-desc-tab-{{ $language->code }}-{{ $detail->id }}"
                                                            data-bs-toggle="tab"
                                                            data-bs-target="#service-desc-{{ $language->code }}-{{ $detail->id }}"
                                                            type="button" role="tab"
                                                            aria-controls="service-desc-{{ $language->code }}-{{ $detail->id }}"
                                                            aria-selected="{{ $serviceTabIndex == 0 ? 'true' : 'false' }}"
                                                            title="{{ $language->name }}">
                                                            @if ($language->code == 'pt-BR')
                                                                <x-flag-country-br style="width: 20px; height: 20px;" />
                                                            @elseif($language->code == 'en-US')
                                                                <x-flag-country-us style="width: 20px; height: 20px;" />
                                                            @elseif($language->code == 'it-IT')
                                                                <x-flag-country-it style="width: 20px; height: 20px;" />
                                                            @elseif($language->code == 'fr-FR')
                                                                <x-flag-country-fr style="width: 20px; height: 20px;" />
                                                            @elseif($language->code == 'es-ES')
                                                                <x-flag-country-es style="width: 20px; height: 20px;" />
                                                            @else
                                                                <span
                                                                    style="width: 20px; height: 20px; display: inline-block; background: #ddd; border-radius: 3px;"></span>
                                                            @endif
                                                        </button>
                                                    </li>
                                                    @php $serviceTabIndex++; @endphp
                                                @endif
                                            @endforeach
                                        </ul>

                                        <!-- Tab Content -->
                                        <div class="tab-content">
                                            @php $serviceContentIndex = 0; @endphp
                                            @foreach ($languages as $language)
                                                @php
                                                    $translation = $detail->translationByCode($language->code);
                                                @endphp
                                                @if ($translation && ($translation->short_description || $translation->detailed_description))
                                                    <div class="tab-pane fade {{ $serviceContentIndex == 0 ? 'show active' : '' }}"
                                                        id="service-desc-{{ $language->code }}-{{ $detail->id }}"
                                                        role="tabpanel"
                                                        aria-labelledby="service-desc-tab-{{ $language->code }}-{{ $detail->id }}">
                                                        @if ($translation->short_description)
                                                            <div class="mb-3">
                                                                <strong class="text-primary">Short Description:</strong>
                                                                <div class="p-3 bg-white rounded border mt-1">
                                                                    {{ $translation->short_description }}
                                                                </div>
                                                            </div>
                                                        @endif

                                                        @if ($translation->detailed_description)
                                                            <div>
                                                                <strong class="text-primary">Detailed Description:</strong>
                                                                <div class="p-3 bg-white rounded border mt-1">
                                                                    {{ $translation->detailed_description }}
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    @php $serviceContentIndex++; @endphp
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Service Periods -->
                        @if ($detail->periods && $detail->periods->count() > 0)
                            <div class="mt-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-calendar-alt me-2"></i>Service Periods & Pricing
                                </h6>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Period</th>
                                                <th>From</th>
                                                <th>To</th>
                                                <th>Base Price</th>
                                                <th>Extra Charge</th>
                                                <th>Total</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($detail->periods as $period)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $period->name ?? 'Period ' . $loop->iteration }}</strong>
                                                    </td>
                                                    <td>{{ \Carbon\Carbon::parse($period->from)->format('M d, Y') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($period->to)->format('M d, Y') }}</td>
                                                    <td>
                                                        <span
                                                            class="badge bg-primary">{{ number_format($period->price ?? 0, 2) }}
                                                            €</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-secondary">{{ number_format($period->extra ?? 0, 2) }}
                                                            €</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-success">{{ number_format(($period->price ?? 0) + ($period->extra ?? 0), 2) }}
                                                            €</span>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $now = \Carbon\Carbon::now();
                                                            $periodFrom = \Carbon\Carbon::parse($period->from);
                                                            $periodTo = \Carbon\Carbon::parse($period->to);
                                                        @endphp
                                                        @if ($now->between($periodFrom, $periodTo))
                                                            <span class="badge bg-success">Active</span>
                                                        @elseif($now->lt($periodFrom))
                                                            <span class="badge bg-warning">Upcoming</span>
                                                        @else
                                                            <span class="badge bg-light text-dark">Expired</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        @endif

        <!-- Suppliers -->
        @if ($service->suppliers && $service->suppliers->count() > 0)
            <div class="card service-detail-card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-building me-2 text-primary"></i>Associated Suppliers
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach ($service->suppliers as $supplier)
                            <div class="col-md-6 col-lg-4">
                                <div class="supplier-card p-3 rounded">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="flex-shrink-0">
                                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center"
                                                style="width: 50px; height: 50px;">
                                                <i class="fas fa-building text-white"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $supplier->company_name ?? 'Unknown Company' }}</h6>
                                            <p class="mb-0 text-muted small">
                                                {{ $supplier->contact_person ?? 'No contact person' }}
                                            </p>
                                            @if ($supplier->email)
                                                <p class="mb-0 text-muted small">
                                                    <i class="fas fa-envelope me-1"></i>{{ $supplier->email }}
                                                </p>
                                            @endif
                                            @if ($supplier->phone)
                                                <p class="mb-0 text-muted small">
                                                    <i class="fas fa-phone me-1"></i>{{ $supplier->phone }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Services
            </a>
            <div class="gap-2 d-flex">
                <a href="{{ route('admin.services.edit', Crypt::encrypt($service->id)) }}" class="btn btn-primary">
                    <i class="fas fa-edit me-2"></i>Edit Service
                </a>
                @if ($service->suppliers->count() > 0)
                    <a href="{{ route('admin.suppliers.details', Crypt::encrypt($service->suppliers->first()->id)) }}"
                        class="btn btn-info">
                        <i class="fas fa-building me-2"></i>View Supplier
                    </a>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Ensure instant tab switching without sliding animation and fix active state
        document.addEventListener('DOMContentLoaded', function() {
            // Remove any potential sliding animations from Bootstrap
            const style = document.createElement('style');
            style.textContent = `
                .tab-content .tab-pane {
                    transition: none !important;
                }
            `;
            document.head.appendChild(style);

            // Disable Bootstrap's built-in tab functionality to prevent moving tabs
            document.querySelectorAll('[data-bs-toggle="tab"]').forEach(function(element) {
                element.removeAttribute('data-bs-toggle');
            });

            // Fix tab switching - ensure only clicked tab becomes active
            document.querySelectorAll('.language-tabs .nav-link').forEach(function(tab) {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    // Find the parent tab container
                    const tabContainer = this.closest('.language-tabs');
                    const targetId = this.getAttribute('data-bs-target');
                    const tabContentContainer = tabContainer.parentElement.querySelector(
                        '.tab-content');

                    // Remove active class from all tabs in this container
                    tabContainer.querySelectorAll('.nav-link').forEach(function(t) {
                        t.classList.remove('active');
                        t.setAttribute('aria-selected', 'false');
                    });

                    // Remove active class from all tab panes in this container
                    if (tabContentContainer) {
                        tabContentContainer.querySelectorAll('.tab-pane').forEach(function(pane) {
                            pane.classList.remove('show', 'active');
                        });
                    }

                    // Add active class to clicked tab
                    this.classList.add('active');
                    this.setAttribute('aria-selected', 'true');

                    // Show corresponding tab pane
                    if (targetId && tabContentContainer) {
                        const targetPane = tabContentContainer.querySelector(targetId);
                        if (targetPane) {
                            targetPane.classList.add('show', 'active');
                        }
                    }
                });
            });
        });
    </script>
@endsection
