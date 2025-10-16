@extends('layout.portal.master')
@section('title')
    Vehicle List
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Vehicle List
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/supplier-grey-icon.png') }}" alt="Car Type Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark"
                    href="{{ route('admin.services.car.type.index') }}">Vehicle List</a></li>
        </ol>
        <h6 class="mt-0">Vehicle List</h6>
    </nav>
@endsection
@section('style')
    <style>
        .current-photos {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }

        .current-photo {
            position: relative;
            width: 80px;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .current-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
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
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                            <div class="d-flex gap-2 align-items-center">
                                <h5 class="mb-0">Vehicle List</h5>
                            </div>
                            <div class="d-flex gap-2 align-items-center">
                                <div class="input-group me-2 w-100">
                                    <span class="input-group-text" id="basic-addon1">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text" id="dataTableSearchBox" class="form-control"
                                        placeholder="Search" />
                                </div>
                                <button type="button" class="btn mb-0 w-100"
                                    style="background-color: #2e5492; color: white" data-bs-toggle="modal"
                                    data-bs-target="#addServiceAgendaModal">
                                    ADD NEW
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="car-type-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th
                                            class="text-uppercase text-secondary w-10 text-xxs font-weight-bolder opacity-7">
                                            ID
                                        </th>
                                        <th
                                            class="text-uppercase text-secondary w-10 text-xxs font-weight-bolder opacity-7">
                                            LOGO
                                        </th>
                                        <th
                                            class="text-uppercase text-secondary w-15 text-xxs font-weight-bolder opacity-7">
                                            INTERNAL NAME
                                        </th>
                                        <th
                                            class="text-uppercase text-secondary w-15 text-xxs font-weight-bolder opacity-7">
                                            TITLE
                                        </th>
                                        <th
                                            class="text-uppercase text-secondary w-15 text-xxs font-weight-bolder opacity-7">
                                            PERSONS
                                        </th>
                                        <th
                                            class="text-uppercase text-secondary w-15 text-xxs font-weight-bolder opacity-7">
                                            PHOTOS
                                        </th>
                                        <th
                                            class="text-uppercase text-secondary w-10 text-xxs font-weight-bolder opacity-7">
                                            DATE
                                        </th>
                                        <th
                                            class="text-uppercase text-secondary w-10 text-xxs font-weight-bolder opacity-7">
                                            ACTION
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php($car_type_no = 0)
                                    @foreach ($car_types as $car_type)
                                        @php($car_type_no++)
                                        <tr class="remove_car_type_{{ $car_type_no }}">
                                            <td class="text-sm font-weight-normal">{{ $loop->iteration }}</td>
                                            <td class="text-sm font-weight-normal">
                                                @if ($car_type->logo)
                                                    <img src="{{ $car_type->logo_url }}" alt="{{ $car_type->name }}"
                                                        style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                                                @else
                                                    <div
                                                        style="width: 40px; height: 40px; background-color: #f8f9fa; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-car text-muted"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                <span style="font-weight: bold"
                                                    class="ms-2">{{ $car_type->internal_name ?? $car_type->name }}</span>
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                <span class="ms-2">{{ $car_type->title ?? 'N/A' }}</span>
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                <span
                                                    class="badge bg-primary">{{ $car_type->persons_allowed ?? 'N/A' }}</span>
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                @if ($car_type->photos && count($car_type->photos_urls) > 0)
                                                    <span class="badge bg-info">{{ count($car_type->photos_urls) }}
                                                        photos</span>
                                                @else
                                                    <span class="text-muted">No photos</span>
                                                @endif
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                {{ $car_type->created_at->format('Y-m-d') }}</td>
                                            <td class="text-sm font-weight-normal">
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="{{ asset('portal/assets/images/edit-icon.png') }}"
                                                        alt=""
                                                        class="cursor-pointer table-action-icon editCarType-info"
                                                        data-car-type-id="{{ Crypt::encrypt($car_type->id) }}"
                                                        data-action-url="{{ route('admin.services.car.type.update', Crypt::encrypt($car_type->id)) }}">

                                                    <img src="{{ asset('portal/assets/images/delete-icon.png') }}"
                                                        alt=""
                                                        class="cursor-pointer table-action-icon delete-serviceAgenda-info"
                                                        data-removed-class="remove_car_type_{{ $car_type_no }}"
                                                        data-action-url="{{ route('admin.services.car.type.delete', Crypt::encrypt($car_type->id)) }}">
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
        </div>
    </div>

    <!-- TODO: MODALS  -->
    <div class="modal fade" id="addServiceAgendaModal" tabindex="-1" aria-labelledby="addContentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="addServiceAgenda-form" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header d-flex justify-content-between align-items-center">
                        <h5 class="modal-title" id="addContentModalLabel">
                            Add Vehicle
                        </h5>
                        <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal"
                            aria-label="Close" style="cursor: pointer" alt="" />
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <label class="form-label">Internal Name <span style="color: #f94343">*</span></label>
                                <input type="text" name="name" class="form-control"
                                    placeholder="Enter Internal Name" />
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <label class="form-label">Title for Public Use</label>
                                <input type="text" name="title" class="form-control"
                                    placeholder="Enter Public Title" />
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <label class="form-label">Multilingual Description <span
                                        style="color: #f94343">*</span></label>
                                <div class="multilingual-tabs">
                                    <!-- Language Tabs -->
                                    <ul class="nav nav-tabs" id="addDescriptionTabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="add-desc-pt-br-tab" data-bs-toggle="tab"
                                                data-bs-target="#add-desc-pt-br" type="button" role="tab"
                                                title="Portuguese">
                                                <x-flag-country-br class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="add-desc-en-us-tab" data-bs-toggle="tab"
                                                data-bs-target="#add-desc-en-us" type="button" role="tab"
                                                title="English">
                                                <x-flag-country-us class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="add-desc-it-it-tab" data-bs-toggle="tab"
                                                data-bs-target="#add-desc-it-it" type="button" role="tab"
                                                title="Italian">
                                                <x-flag-country-it class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="add-desc-fr-fr-tab" data-bs-toggle="tab"
                                                data-bs-target="#add-desc-fr-fr" type="button" role="tab"
                                                title="French">
                                                <x-flag-country-fr class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="add-desc-es-es-tab" data-bs-toggle="tab"
                                                data-bs-target="#add-desc-es-es" type="button" role="tab"
                                                title="Spanish">
                                                <x-flag-country-es class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>

                                    </ul>

                                    <!-- Tab Content -->
                                    <div class="tab-content" id="addDescriptionTabContent">
                                        <div class="tab-pane fade show active" id="add-desc-pt-br" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Description (Portuguese) <span
                                                            style="color: #f94343">*</span></label>
                                                    <textarea name="descriptions[pt-BR][description]" class="form-control" rows="3"
                                                        placeholder="Enter vehicle description in Portuguese"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="add-desc-en-us" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Description (English) <span
                                                            style="color: #f94343">*</span></label>
                                                    <textarea name="descriptions[en-US][description]" class="form-control" rows="3"
                                                        placeholder="Enter vehicle description in English"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="add-desc-it-it" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Description (Italian) <span
                                                            style="color: #f94343">*</span></label>
                                                    <textarea name="descriptions[it-IT][description]" class="form-control" rows="3"
                                                        placeholder="Enter vehicle description in Italian"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="add-desc-fr-fr" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Description (French) <span
                                                            style="color: #f94343">*</span></label>
                                                    <textarea name="descriptions[fr-FR][description]" class="form-control" rows="3"
                                                        placeholder="Enter vehicle description in French"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="add-desc-es-es" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Description (Spanish) <span
                                                            style="color: #f94343">*</span></label>
                                                    <textarea name="descriptions[es-ES][description]" class="form-control" rows="3"
                                                        placeholder="Enter vehicle description in Spanish"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <label class="form-label">Persons Allowed <span style="color: #f94343">*</span></label>
                                <input type="number" name="persons_allowed" class="form-control"
                                    placeholder="Enter number of persons allowed" min="1" max="50" />
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <label class="form-label">Logo</label>
                                <input type="file" name="logo" class="form-control" accept="image/*" />
                                <small class="text-muted">Upload a logo for this vehicle (optional)</small>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <label class="form-label">Vehicle Photos</label>
                                <input type="file" name="photos[]" class="form-control" accept="image/*" multiple />
                                <small class="text-muted">You can select multiple photos for vouchers and travel documents
                                    (Max 2MB each)</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 0">
                        <button type="button" class="btn add-car-type" style="background-color: #2e5492; color: white"
                            data-action-url="{{ route('admin.services.car.type.store') }}">
                            ADD
                            <div id="addServiceAgenda-loader" class="spinner-border text-green-700 d-none overflow-hidden"
                                role="status"
                                style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="updateServiceAgendaModal" tabindex="-1" aria-labelledby="updateServiceAgendaLabel"
        aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between align-items-center">
                    <h5 class="modal-title" id="addContentModalLabel">
                        Update Vehicle
                    </h5>
                    <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal"
                        aria-label="Close" style="cursor: pointer" alt="" />
                </div>
                <div id="editServiceAgenda-loader" class="d-none text-center">
                    <span class="spinner-border spinner-border-lg" role="status" aria-hidden="true"></span>
                </div>
                <form id="updateServiceAgenda-form" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mt-3">
                                <label class="form-label mb-0">Internal Name <span style="color: #f94343">*</span></label>
                                <input type="text" name="name" id="editName" class="form-control"
                                    placeholder="Enter Internal Name" />
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <label class="form-label mb-0">Title for Public Use</label>
                                <input type="text" name="title" id="editTitle" class="form-control"
                                    placeholder="Enter Public Title" />
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <label class="form-label mb-0">Multilingual Description <span
                                        style="color: #f94343">*</span></label>
                                <div class="multilingual-tabs">
                                    <!-- Language Tabs -->
                                    <ul class="nav nav-tabs" id="editDescriptionTabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="edit-desc-pt-br-tab" data-bs-toggle="tab"
                                                data-bs-target="#edit-desc-pt-br" type="button" role="tab"
                                                title="Portuguese">
                                                <x-flag-country-br class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="edit-desc-en-us-tab" data-bs-toggle="tab"
                                                data-bs-target="#edit-desc-en-us" type="button" role="tab"
                                                title="English">
                                                <x-flag-country-us class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="edit-desc-it-it-tab" data-bs-toggle="tab"
                                                data-bs-target="#edit-desc-it-it" type="button" role="tab"
                                                title="Italian">
                                                <x-flag-country-it class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="edit-desc-fr-fr-tab" data-bs-toggle="tab"
                                                data-bs-target="#edit-desc-fr-fr" type="button" role="tab"
                                                title="French">
                                                <x-flag-country-fr class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="edit-desc-es-es-tab" data-bs-toggle="tab"
                                                data-bs-target="#edit-desc-es-es" type="button" role="tab"
                                                title="Spanish">
                                                <x-flag-country-es class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>

                                    </ul>

                                    <!-- Tab Content -->
                                    <div class="tab-content" id="editDescriptionTabContent">
                                        <div class="tab-pane fade show active" id="edit-desc-pt-br" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Description (Portuguese) <span
                                                            style="color: #f94343">*</span></label>
                                                    <textarea name="descriptions[pt-BR][description]" id="editDescPtBr" class="form-control" rows="3"
                                                        placeholder="Enter vehicle description in Portuguese"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="edit-desc-en-us" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Description (English) <span
                                                            style="color: #f94343">*</span></label>
                                                    <textarea name="descriptions[en-US][description]" id="editDescEnUs" class="form-control" rows="3"
                                                        placeholder="Enter vehicle description in English"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="edit-desc-it-it" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Description (Italian) <span
                                                            style="color: #f94343">*</span></label>
                                                    <textarea name="descriptions[it-IT][description]" id="editDescItIt" class="form-control" rows="3"
                                                        placeholder="Enter vehicle description in Italian"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="edit-desc-fr-fr" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Description (French) <span
                                                            style="color: #f94343">*</span></label>
                                                    <textarea name="descriptions[fr-FR][description]" id="editDescFrFr" class="form-control" rows="3"
                                                        placeholder="Enter vehicle description in French"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="edit-desc-es-es" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Description (Spanish) <span
                                                            style="color: #f94343">*</span></label>
                                                    <textarea name="descriptions[es-ES][description]" id="editDescEsEs" class="form-control" rows="3"
                                                        placeholder="Enter vehicle description in Spanish"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <label class="form-label mb-0">Persons Allowed <span
                                        style="color: #f94343">*</span></label>
                                <input type="number" name="persons_allowed" id="editPersonsAllowed"
                                    class="form-control" placeholder="Enter number of persons allowed" min="1"
                                    max="50" />
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <label class="form-label mb-0">Current Logo</label>
                                <div id="currentLogoPreview" class="mb-2">
                                    <!-- Current logo will be displayed here -->
                                </div>
                                <label class="form-label mb-0">Upload New Logo</label>
                                <input type="file" name="logo" class="form-control" accept="image/*" />
                                <small class="text-muted">Upload a new logo to replace the current one (optional)</small>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <label class="form-label mb-0">Current Photos</label>
                                <div id="currentPhotosPreview" class="mb-3">
                                    <!-- Current photos will be displayed here -->
                                </div>
                                <label class="form-label mb-0">Upload New Photos</label>
                                <input type="file" name="photos[]" class="form-control" accept="image/*" multiple />
                                <small class="text-muted">Upload new photos to replace the current ones (Max 2MB
                                    each)</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 0">
                        <button type="button" class="btn updateServiceAgenda-info"
                            style="background-color: #2e5492; color: white" data-action-url="">
                            UPDATE
                            <div id="updateServiceAgenda-loader"
                                class="spinner-border text-green-700 d-none overflow-hidden" role="status"
                                style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="deleteInfoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        role="dialog" aria-labelledby="deleteInfoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered " role="document" style="">
            <div class="modal-content">
                <div class="modal-body p-5">
                    <div class="d-flex justify-content-center">
                        <img src="{{ asset('portal/assets/images/warning.png') }}" alt="icon" />
                    </div>
                    <div class="text-center">
                        <h3>Are you sure?</h3>
                        <p class="text-dark font-weight-bold">You won't be able to revert this!</p>
                    </div>
                    <div class="conformation">
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button"
                                class="btn btn-danger float-end btn-md mt-3 mb-0 text-white removed-data">
                                <div id="removedData-loader" class="d-none">
                                    <span class="spinner-border spinner-border-sm" role="status"
                                        aria-hidden="true"></span>
                                </div>
                                <span>YES DELETE IT</span>
                            </button>
                            <button type="button" class="btn btn-secondary float-end btn-md mt-3 mb-0 text-white"
                                data-bs-dismiss="modal" aria-label="Close">
                                <span>CANCEL</span>
                            </button>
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
        const serviceAgendaTableSearch = new simpleDatatables.DataTable("#car-type-table", {
            searchable: true,
            fixedHeight: false,
            perPage: 10,
            labels: {
                placeholder: "Search...",
                perPage: "{select} entries per page",
                noRows: `<div style="text-align: center;">
                            <img src="{{ asset('portal/assets/img/no-data-found.png') }}" alt="No Data Available" style="width: 200px; height: auto; margin: 20px 0;" />
                            <br />
                            <p class="font-weight-bold">No entries found</p>
                        </div> `,
                info: "Showing {start} to {end} of {rows} entries"
            }
        });

        document.getElementById('dataTableSearchBox').addEventListener('input', function(e) {
            serviceAgendaTableSearch.search(e.target.value);
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#addServiceAgenda-form').validate({
                rules: {
                    name: {
                        required: true
                    },
                    persons_allowed: {
                        required: true,
                        min: 1,
                        max: 50
                    },
                },
                messages: {
                    name: {
                        required: "Internal name is required"
                    },
                    persons_allowed: {
                        required: "Number of persons allowed is required",
                        min: "Minimum 1 person required",
                        max: "Maximum 50 persons allowed"
                    },
                },
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    error.insertAfter(element);
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                }
            });

            $(document).on('click', '.add-car-type', function(e) {
                if ($('#addServiceAgenda-form').valid()) {
                    let actionURL = $(this).attr('data-action-url');
                    let $button = $(this);
                    let $loader = $('#addServiceAgenda-loader');

                    // Show loading
                    $button.prop('disabled', true);
                    $loader.removeClass('d-none');

                    // Use FormData for file uploads
                    let formData = new FormData($('#addServiceAgenda-form')[0]);

                    $.ajax({
                        url: actionURL,
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                $.notify({
                                    title: 'Success!',
                                    message: response.message,
                                    icon: 'fa fa-check',
                                }, {
                                    type: 'success',
                                    z_index: 2000,
                                    animate: {
                                        enter: 'animated bounceInDown',
                                        exit: 'animated bounceOutUp'
                                    },
                                    template: `<div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert" style="color: white;">
                                        <span data-notify="icon"></span>
                                        <span data-notify="title" style="color: white;">{1}</span>
                                        <span data-notify="message" style="color: white;">{2}</span></div>`
                                });

                                // Reset form and close modal
                                $('#addServiceAgenda-form')[0].reset();
                                $('#addServiceAgendaModal').modal('hide');

                                // Reload page to show new data
                                if (response.redirect_url) {
                                    window.location.href = response.redirect_url;
                                } else {
                                    location.reload();
                                }
                            }
                        },
                        error: function(xhr) {
                            let errorMessage = 'An error occurred. Please try again.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }

                            $.notify({
                                title: 'Error!',
                                message: errorMessage,
                                icon: 'fa fa-exclamation',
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
                                    <span data-notify="message" style="color: white;">{2}</span></div>`
                            });
                        },
                        complete: function() {
                            $button.prop('disabled', false);
                            $loader.addClass('d-none');
                        }
                    });
                }
            });

            $(document).on('click', '.editCarType-info', function(e) {
                let carTypeId = $(this).attr('data-car-type-id');
                let actionURL = $(this).attr('data-action-url');
                let showHide = 'updateServiceAgenda-form';
                let loaderId = 'editServiceAgenda-loader';

                // Show loader and hide form
                $('#' + loaderId).removeClass('d-none');
                $('#' + showHide).addClass('d-none');

                // Fetch car type data with translations
                $.ajax({
                    url: '{{ route('admin.services.car.type.edit', ':id') }}'.replace(':id',
                        carTypeId),
                    method: 'GET',
                    success: function(response) {
                        if (response.success) {
                            // Clear all form fields first
                            $('#editName').val('');
                            $('#editTitle').val('');
                            $('#editPersonsAllowed').val('');

                            // Clear all multilingual description fields
                            const fieldMapping = {
                                'pt-BR': 'editDescPtBr',
                                'en-US': 'editDescEnUs',
                                'it-IT': 'editDescItIt',
                                'fr-FR': 'editDescFrFr',
                                'es-ES': 'editDescEsEs',
                            };

                            // Clear all description fields
                            Object.values(fieldMapping).forEach(function(fieldId) {
                                $('#' + fieldId).val('');
                            });

                            // Set the form values
                            $('#editName').val(response.carType.internal_name || response
                                .carType.name);
                            $('#editTitle').val(response.carType.title || '');
                            $('#editPersonsAllowed').val(response.carType.persons_allowed);

                            // Populate multilingual description fields
                            if (response.translations) {
                                Object.keys(response.translations).forEach(function(langCode) {
                                    const fieldId = fieldMapping[langCode];
                                    if (fieldId) {
                                        $('#' + fieldId).val(response.translations[
                                            langCode].description || '');
                                    }
                                });
                            }

                            // Display current logo
                            let logoPreview = $('#currentLogoPreview');
                            if (response.carType.logo && response.carType.logo !== 'null') {
                                logoPreview.html(
                                    `<img src="/portal/assets/upload/car-type-logos/${response.carType.logo}" alt="Current Logo" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;">`
                                );
                            } else {
                                logoPreview.html(
                                    `<div style="width: 60px; height: 60px; background-color: #f8f9fa; border-radius: 4px; display: flex; align-items: center; justify-content: center; border: 1px solid #ddd;"><i class="fas fa-car text-muted"></i></div>`
                                );
                            }

                            // Display current photos
                            let photosPreview = $('#currentPhotosPreview');
                            if (response.carType.photos && response.carType.photos !== 'null' &&
                                response.carType.photos !== '[]') {
                                try {
                                    let photosArray = JSON.parse(response.carType.photos);
                                    if (photosArray && photosArray.length > 0) {
                                        let photosHtml = '<div class="current-photos">';
                                        photosArray.forEach(function(photo, index) {
                                            photosHtml += `
                                                <div class="current-photo">
                                                    <img src="/portal/assets/upload/vehicle-photos/${photo}" alt="Photo ${index + 1}">
                                                    <button type="button" class="remove-photo" onclick="removeCurrentPhoto(${index})" title="Remove photo">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            `;
                                        });
                                        photosHtml += '</div>';
                                        photosPreview.html(photosHtml);
                                    } else {
                                        photosPreview.html(
                                            '<span class="text-muted">No photos</span>');
                                    }
                                } catch (e) {
                                    photosPreview.html(
                                        '<span class="text-muted">No photos</span>');
                                }
                            } else {
                                photosPreview.html('<span class="text-muted">No photos</span>');
                            }


                            // Set the action URL for the update form
                            $('.updateServiceAgenda-info').attr('data-action-url', actionURL);

                            // Hide loader and show form
                            $(`#${loaderId}`).addClass('d-none');
                            $(`#${showHide}`).removeClass('d-none');
                            $('#updateServiceAgendaModal').modal('show');

                            $.notify({
                                title: 'Success!',
                                message: '<br>Car type information retrieved successfully.',
                                icon: 'fa fa-check',
                            }, {
                                type: 'success',
                                z_index: 2000,
                                animate: {
                                    enter: 'animated bounceInDown',
                                    exit: 'animated bounceOutUp'
                                }
                            });
                        } else {
                            $.notify({
                                title: 'Error!',
                                message: '<br>Failed to load car type data.',
                                icon: 'fa fa-times',
                            }, {
                                type: 'danger',
                                z_index: 2000,
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading car type:', error);
                        $('#' + loaderId).addClass('d-none');
                        $('#' + showHide).removeClass('d-none');

                        $.notify({
                            title: 'Error!',
                            message: '<br>Failed to load car type data: ' + error,
                            icon: 'fa fa-times',
                        }, {
                            type: 'danger',
                            z_index: 2000,
                        });
                    }
                });
            });
            $('#updateServiceAgenda-form').validate({
                rules: {
                    name: {
                        required: true
                    },
                    persons_allowed: {
                        required: true,
                        min: 1,
                        max: 50
                    },
                },
                messages: {
                    name: {
                        required: "Internal name is required"
                    },
                    persons_allowed: {
                        required: "Number of persons allowed is required",
                        min: "Minimum 1 person required",
                        max: "Maximum 50 persons allowed"
                    },
                },
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    error.insertAfter(element);
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                }
            });

            $(document).on('click', '.updateServiceAgenda-info', function(e) {
                if ($('#updateServiceAgenda-form').valid()) {
                    let actionURL = $(this).attr('data-action-url');
                    let $button = $(this);
                    let $loader = $('#updateServiceAgenda-loader');

                    // Show loading
                    $button.prop('disabled', true);
                    $loader.removeClass('d-none');

                    // Use FormData for file uploads
                    let formData = new FormData($('#updateServiceAgenda-form')[0]);
                    formData.append('_method', 'PUT');

                    $.ajax({
                        url: actionURL,
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                $.notify({
                                    title: 'Success!',
                                    message: response.message,
                                    icon: 'fa fa-check',
                                }, {
                                    type: 'success',
                                    z_index: 2000,
                                    animate: {
                                        enter: 'animated bounceInDown',
                                        exit: 'animated bounceOutUp'
                                    },
                                    template: `<div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert" style="color: white;">
                                        <span data-notify="icon"></span>
                                        <span data-notify="title" style="color: white;">{1}</span>
                                        <span data-notify="message" style="color: white;">{2}</span></div>`
                                });

                                // Close modal
                                $('#updateServiceAgendaModal').modal('hide');

                                // Reload page to show updated data
                                if (response.redirect_url) {
                                    window.location.href = response.redirect_url;
                                } else {
                                    location.reload();
                                }
                            }
                        },
                        error: function(xhr) {
                            let errorMessage = 'An error occurred. Please try again.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }

                            $.notify({
                                title: 'Error!',
                                message: errorMessage,
                                icon: 'fa fa-exclamation',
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
                                    <span data-notify="message" style="color: white;">{2}</span></div>`
                            });
                        },
                        complete: function() {
                            $button.prop('disabled', false);
                            $loader.addClass('d-none');
                        }
                    });
                }
            });
            /*----------- Edit Member end -----------*/

            /*----------- Removed Data Start -----------*/
            $(document).on('click', '.delete-serviceAgenda-info', function(e) {
                let removedClass = $(this).attr('data-removed-class');
                let actionURL = $(this).attr('data-action-url');

                $('.removed-data').attr('data-removed-class', removedClass);
                $('.removed-data').attr('data-action-url', actionURL);
                $('#deleteInfoModal').modal('show');
            });
            $(document).on('click', '.removed-data', function(e) {
                let actionType = 'delete';
                let loaderId = 'removedData-loader';
                let closedModalId = 'deleteInfoModal';
                let removedClass = $(this).attr('data-removed-class');
                let actionURL = $(this).attr('data-action-url');
                let processData = {
                    "_token": "{{ csrf_token() }}",
                };

                removeInfo(actionURL, actionType, processData, removedClass, closedModalId, loaderId);
            });
            /*----------- Removed Data End -----------*/

        });
    </script>
@endsection
