@extends('layout.portal.master')
@section('title')
    Room Type
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Room Type
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/dashboard-grey-icon.png') }}" alt="Room Type Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark"
                    href="{{ route('admin.room.type.index') }}">Room Type</a></li>
        </ol>
        <h6 class="mt-0">Room Type</h6>
    </nav>
@endsection
@section('style')
    <style>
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
                                <h5 class="mb-0">Room Type</h5>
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
                                    data-bs-target="#addRoomTypeModal">
                                    ADD NEW
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="room-type-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th
                                            class="text-uppercase text-secondary w-10 text-xxs font-weight-bolder opacity-7">
                                            ID
                                        </th>
                                        <th
                                            class="text-uppercase text-secondary w-15 text-xxs font-weight-bolder opacity-7">
                                            ICON
                                        </th>
                                        <th
                                            class="text-uppercase text-secondary w-20 text-xxs font-weight-bolder opacity-7">
                                            TYPE NAME
                                        </th>
                                        <th
                                            class="text-uppercase text-secondary w-15 text-xxs font-weight-bolder opacity-7">
                                            MAX GUESTS
                                        </th>
                                        <th
                                            class="text-uppercase text-secondary w-25 text-xxs font-weight-bolder opacity-7">
                                            DESCRIPTION
                                        </th>
                                        <th
                                            class="text-uppercase text-secondary w-15 text-xxs font-weight-bolder opacity-7">
                                            DATE
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            ACTION
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php($room_type_no = 0)
                                    @foreach ($room_types as $room_type)
                                        @php($room_type_no++)
                                        <tr class="remove_type_{{ $room_type_no }}">
                                            <td class="text-sm font-weight-normal">{{ $room_type_no }}</td>
                                            <td class="text-sm font-weight-normal">
                                                @if ($room_type->icon)
                                                    <img src="{{ $room_type->icon_url }}" alt="Room Type Icon"
                                                        style="width: 40px; height: 40px; object-fit: cover; border-radius: 8px;"
                                                        data-fallback="{{ asset('portal/assets/images/room-type-default.png') }}"
                                                        onerror="this.src=this.dataset.fallback">
                                                @else
                                                    <div
                                                        style="width: 40px; height: 40px; background-color: #f8f9fa; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-bed text-muted"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                @if ($room_type->translations->count() > 0)
                                                    <div>
                                                        @foreach ($room_type->translations->take(3) as $translation)
                                                            <small class="badge bg-light text-dark me-1 mb-1">
                                                                {{ $translation->language->flag }} {{ $translation->name }}
                                                            </small>
                                                        @endforeach
                                                        @if ($room_type->translations->count() > 3)
                                                            <small
                                                                class="text-muted">+{{ $room_type->translations->count() - 3 }}
                                                                more</small>
                                                        @endif
                                                    </div>
                                                @else
                                                    <span class="text-muted">No translations available</span>
                                                @endif
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                @if ($room_type->max_guests)
                                                    <span class="badge bg-info">{{ $room_type->max_guests }} guests</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                @if ($room_type->translations->count() > 0)
                                                    @foreach ($room_type->translations->take(1) as $translation)
                                                        @if ($translation->description)
                                                            <span class="text-truncate d-inline-block"
                                                                style="max-width: 200px;"
                                                                title="{{ $translation->description }}">
                                                                {{ Str::limit($translation->description, 50) }}
                                                            </span>
                                                            <small
                                                                class="text-muted d-block">{{ $translation->language->flag }}
                                                                {{ $translation->language->name }}</small>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    @endforeach
                                                @else
                                                    <span class="text-muted">No translations</span>
                                                @endif
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                {{ $room_type->created_at->format('Y-m-d') }}</td>
                                            <td class="text-sm font-weight-normal">
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="{{ asset('portal/assets/images/edit-icon.png') }}"
                                                        alt=""
                                                        class="cursor-pointer table-action-icon editRoomType-info"
                                                        data-user-id="{{ $room_type->id }}"
                                                        data-encrypted-id="{{ Crypt::encrypt($room_type->id) }}"
                                                        data-room-type="{{ $room_type->name }}"
                                                        data-max-guests="{{ $room_type->max_guests }}"
                                                        data-description="{{ $room_type->description }}"
                                                        data-icon="{{ $room_type->icon }}"
                                                        data-action-url="{{ route('admin.room.type.update', Crypt::encrypt($room_type->id)) }}">
                                                    <img src="{{ asset('portal/assets/images/delete-icon.png') }}"
                                                        alt=""
                                                        class="cursor-pointer table-action-icon delete-roomType-info"
                                                        data-removed-class="remove_type_{{ $room_type_no }}"
                                                        data-action-url="{{ route('admin.room.type.delete', Crypt::encrypt($room_type->id)) }}">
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
    <div class="modal fade" id="addRoomTypeModal" tabindex="-1" aria-labelledby="addContentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="addRoomType-form">
                    @csrf
                    <div class="modal-header d-flex justify-content-between align-items-center">
                        <h5 class="modal-title" id="addContentModalLabel">
                            Room Type
                        </h5>
                        <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal"
                            aria-label="Close" style="cursor: pointer" alt="" />
                    </div>
                    <div class="modal-body">
                        {{-- <div class="row">
                            <div class="form-group mb-0 me-2 w-100">
                                <div class="col-12">
                                    <label class="form-label">Category Name <span style="color: #f94343">*</span></label>
                                    <select class="form-select" name="category">
                                        <option>Select Category</option>
                                        @foreach ($room_categories as $room_category)
                                            <option value="{{ $room_category->id ?? '' }}">{{ $room_category->name }}</option>
                    @endforeach
                    </select>
                </div>
        </div>
    </div> --}}
                        <!-- Multilingual Name and Description -->
                        <div class="row mt-3">
                            <div class="col-12">
                                <label class="form-label">Multilingual Content <span
                                        style="color: #f94343">*</span></label>
                                <div class="multilingual-tabs">
                                    <!-- Language Tabs -->
                                    <ul class="nav nav-tabs" id="addLanguageTabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="add-pt-br-tab" data-bs-toggle="tab"
                                                data-bs-target="#add-pt-br" type="button" role="tab"
                                                title="Portuguese">
                                                <x-flag-country-br class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="add-en-us-tab" data-bs-toggle="tab"
                                                data-bs-target="#add-en-us" type="button" role="tab"
                                                title="English">
                                                <x-flag-country-us class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="add-it-it-tab" data-bs-toggle="tab"
                                                data-bs-target="#add-it-it" type="button" role="tab"
                                                title="Italian">
                                                <x-flag-country-it class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="add-fr-fr-tab" data-bs-toggle="tab"
                                                data-bs-target="#add-fr-fr" type="button" role="tab"
                                                title="French">
                                                <x-flag-country-fr class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="add-es-es-tab" data-bs-toggle="tab"
                                                data-bs-target="#add-es-es" type="button" role="tab"
                                                title="Spanish">
                                                <x-flag-country-es class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>

                                    </ul>

                                    <!-- Tab Content -->
                                    <div class="tab-content" id="addLanguageTabContent">
                                        <div class="tab-pane fade show active" id="add-pt-br" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Name (Portuguese) <span
                                                            style="color: #f94343">*</span></label>
                                                    <input type="text" name="translations[pt-BR][name]"
                                                        class="form-control"
                                                        placeholder="Enter room type name in Portuguese" />
                                                </div>
                                                <div class="col-12 mt-3">
                                                    <label class="form-label">Description (Portuguese)</label>
                                                    <textarea name="translations[pt-BR][description]" class="form-control" placeholder="Enter description in Portuguese"
                                                        rows="3"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="add-en-us" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Name (English) <span
                                                            style="color: #f94343">*</span></label>
                                                    <input type="text" name="translations[en-US][name]"
                                                        class="form-control"
                                                        placeholder="Enter room type name in English" />
                                                </div>
                                                <div class="col-12 mt-3">
                                                    <label class="form-label">Description (English)</label>
                                                    <textarea name="translations[en-US][description]" class="form-control" placeholder="Enter description in English"
                                                        rows="3"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="add-it-it" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Name (Italian) <span
                                                            style="color: #f94343">*</span></label>
                                                    <input type="text" name="translations[it-IT][name]"
                                                        class="form-control"
                                                        placeholder="Enter room type name in Italian" />
                                                </div>
                                                <div class="col-12 mt-3">
                                                    <label class="form-label">Description (Italian)</label>
                                                    <textarea name="translations[it-IT][description]" class="form-control" placeholder="Enter description in Italian"
                                                        rows="3"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="add-fr-fr" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Name (French) <span
                                                            style="color: #f94343">*</span></label>
                                                    <input type="text" name="translations[fr-FR][name]"
                                                        class="form-control"
                                                        placeholder="Enter room type name in French" />
                                                </div>
                                                <div class="col-12 mt-3">
                                                    <label class="form-label">Description (French)</label>
                                                    <textarea name="translations[fr-FR][description]" class="form-control" placeholder="Enter description in French"
                                                        rows="3"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="add-es-es" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Name (Spanish) <span
                                                            style="color: #f94343">*</span></label>
                                                    <input type="text" name="translations[es-ES][name]"
                                                        class="form-control"
                                                        placeholder="Enter room type name in Spanish" />
                                                </div>
                                                <div class="col-12 mt-3">
                                                    <label class="form-label">Description (Spanish)</label>
                                                    <textarea name="translations[es-ES][description]" class="form-control" placeholder="Enter description in Spanish"
                                                        rows="3"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <label class="form-label">Icon</label>
                                <input type="file" name="icon" class="form-control" accept="image/*" />
                                <small class="text-muted">Upload an icon for this room type (JPEG, PNG, JPG, GIF - Max
                                    2MB)</small>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <label class="form-label">Maximum Number of Guests</label>
                                <input type="number" name="max_guests" class="form-control"
                                    placeholder="Enter maximum number of guests" min="1" />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 0">
                        <button type="button" class="btn add-room-type" style="background-color: #2e5492; color: white"
                            data-action-url="{{ route('admin.room.type.store') }}">
                            ADD
                            <div id="addRoomType-loader" class="spinner-border text-green-700 d-none overflow-hidden"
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
    <div class="modal fade" id="updateRoomTypeModal" tabindex="-1" aria-labelledby="updateRoomTypeLabel"
        aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between align-items-center">
                    <h5 class="modal-title" id="addContentModalLabel">
                        Update Room Type
                    </h5>
                    <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal"
                        aria-label="Close" style="cursor: pointer" alt="" />
                </div>
                <div id="editRoomType-loader" class="d-none text-center">
                    <span class="spinner-border spinner-border-lg" role="status" aria-hidden="true"></span>
                </div>
                <form id="updateRoomType-form">
                    @csrf
                    <input type="hidden" name="pivot_id" id="editPivotId">
                    <div class="modal-body">
                        <div class="row">



                            <!-- Multilingual Title and Description for Edit -->
                            <div class="col-12 mt-3">
                                <label class="form-label">Multilingual Content <span
                                        style="color: #f94343">*</span></label>
                                <div class="multilingual-tabs">
                                    <!-- Language Tabs -->
                                    <ul class="nav nav-tabs" id="editLanguageTabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="edit-pt-br-tab" data-bs-toggle="tab"
                                                data-bs-target="#edit-pt-br" type="button" role="tab"
                                                title="Portuguese">
                                                <x-flag-country-br class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="edit-en-us-tab" data-bs-toggle="tab"
                                                data-bs-target="#edit-en-us" type="button" role="tab"
                                                title="English">
                                                <x-flag-country-us class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="edit-it-it-tab" data-bs-toggle="tab"
                                                data-bs-target="#edit-it-it" type="button" role="tab"
                                                title="Italian">
                                                <x-flag-country-it class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="edit-fr-fr-tab" data-bs-toggle="tab"
                                                data-bs-target="#edit-fr-fr" type="button" role="tab"
                                                title="French">
                                                <x-flag-country-fr class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="edit-es-es-tab" data-bs-toggle="tab"
                                                data-bs-target="#edit-es-es" type="button" role="tab"
                                                title="Spanish">
                                                <x-flag-country-es class="me-1" style="width: 20px; height: 15px;" />
                                            </button>
                                        </li>

                                    </ul>

                                    <!-- Tab Content -->
                                    <div class="tab-content" id="editLanguageTabContent">
                                        <div class="tab-pane fade show active" id="edit-pt-br" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Name (Portuguese) <span
                                                            style="color: #f94343">*</span></label>
                                                    <input type="text" name="translations[pt-BR][name]"
                                                        id="editNamePtBr" class="form-control"
                                                        placeholder="Enter room type name in Portuguese" />
                                                </div>
                                                <div class="col-12 mt-3">
                                                    <label class="form-label">Description (Portuguese)</label>
                                                    <textarea name="translations[pt-BR][description]" id="editDescPtBr" class="form-control"
                                                        placeholder="Enter description in Portuguese" rows="3"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="edit-en-us" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Name (English) <span
                                                            style="color: #f94343">*</span></label>
                                                    <input type="text" name="translations[en-US][name]"
                                                        id="editNameEnUs" class="form-control"
                                                        placeholder="Enter room type name in English" />
                                                </div>
                                                <div class="col-12 mt-3">
                                                    <label class="form-label">Description (English)</label>
                                                    <textarea name="translations[en-US][description]" id="editDescEnUs" class="form-control"
                                                        placeholder="Enter description in English" rows="3"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="edit-it-it" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Name (Italian) <span
                                                            style="color: #f94343">*</span></label>
                                                    <input type="text" name="translations[it-IT][name]"
                                                        id="editNameItIt" class="form-control"
                                                        placeholder="Enter room type name in Italian" />
                                                </div>
                                                <div class="col-12 mt-3">
                                                    <label class="form-label">Description (Italian)</label>
                                                    <textarea name="translations[it-IT][description]" id="editDescItIt" class="form-control"
                                                        placeholder="Enter description in Italian" rows="3"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="edit-fr-fr" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Name (French) <span
                                                            style="color: #f94343">*</span></label>
                                                    <input type="text" name="translations[fr-FR][name]"
                                                        id="editNameFrFr" class="form-control"
                                                        placeholder="Enter room type name in French" />
                                                </div>
                                                <div class="col-12 mt-3">
                                                    <label class="form-label">Description (French)</label>
                                                    <textarea name="translations[fr-FR][description]" id="editDescFrFr" class="form-control"
                                                        placeholder="Enter description in French" rows="3"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="edit-es-es" role="tabpanel">
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label">Name (Spanish) <span
                                                            style="color: #f94343">*</span></label>
                                                    <input type="text" name="translations[es-ES][name]"
                                                        id="editNameEsEs" class="form-control"
                                                        placeholder="Enter room type name in Spanish" />
                                                </div>
                                                <div class="col-12 mt-3">
                                                    <label class="form-label">Description (Spanish)</label>
                                                    <textarea name="translations[es-ES][description]" id="editDescEsEs" class="form-control"
                                                        placeholder="Enter description in Spanish" rows="3"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <label class="form-label">Icon</label>
                                <input type="file" name="icon" id="editIcon" class="form-control"
                                    accept="image/*" />
                                <small class="text-muted">Upload an icon for this room type (JPEG, PNG, JPG, GIF - Max
                                    2MB)</small>
                                <div id="currentIcon" class="mt-2" style="display: none;">
                                    <label class="form-label">Current Icon:</label>
                                    <img id="currentIconImg" src="" alt="Current Icon"
                                        style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <label class="form-label">Maximum Number of Guests</label>
                                <input type="number" name="max_guests" id="editMaxGuests" class="form-control"
                                    placeholder="Enter maximum number of guests" min="1" />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 0">
                        <button type="button" class="btn updateRoomType-info"
                            style="background-color: #2e5492; color: white" data-action-url="">
                            UPDATE
                            <div id="updateRoomType-loader" class="spinner-border text-green-700 d-none overflow-hidden"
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
    <div class="modal fade" id="deleteInfoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        role="dialog" aria-labelledby="deleteInfoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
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
        const roomTypeTableSearch = new simpleDatatables.DataTable("#room-type-table", {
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
            roomTypeTableSearch.search(e.target.value);
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#addRoomType-form').validate({
                rules: {
                    max_guests: {
                        min: 1
                    },
                    icon: {
                        extension: "jpg|jpeg|png|gif"
                    },
                    'translations[pt-BR][name]': {
                        required: true
                    },
                    'translations[en-US][name]': {
                        required: true
                    },
                    'translations[it-IT][name]': {
                        required: true
                    },
                    'translations[fr-FR][name]': {
                        required: true
                    },
                    'translations[es-ES][name]': {
                        required: true
                    },

                },
                messages: {
                    max_guests: {
                        min: "Maximum guests must be at least 1"
                    },
                    icon: {
                        extension: "Please upload a valid image file (JPG, JPEG, PNG, GIF)"
                    },
                    'translations[pt-BR][name]': {
                        required: "Portuguese name is required"
                    },
                    'translations[en-US][name]': {
                        required: "English name is required"
                    },
                    'translations[it-IT][name]': {
                        required: "Italian name is required"
                    },
                    'translations[fr-FR][name]': {
                        required: "French name is required"
                    },
                    'translations[es-ES][name]': {
                        required: "Spanish name is required"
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

            $(document).on('click', '.add-room-type', function(e) {
                if ($('#addRoomType-form').valid()) {
                    let actionType = 'post';
                    let loaderId = 'addRoomType-loader';
                    let actionURL = $(this).attr('data-action-url');
                    let reset_form_id = 'addRoomType-form';
                    let close_modal_id = 'addRoomTypeModal';
                    let formData = new FormData($('#addRoomType-form')[0]);
                    saveInfoWithFile(actionURL, actionType, formData, loaderId, reset_form_id, null,
                        close_modal_id);
                }
            });

            $(document).on('click', '.editRoomType-info', function(e) {
                let id = $(this).attr('data-user-id');
                let encryptedId = $(this).attr('data-encrypted-id');
                let typeName = $(this).attr('data-room-type');
                let maxGuests = $(this).attr('data-max-guests');
                let icon = $(this).attr('data-icon');
                let actionURL = $(this).attr('data-action-url');
                let showHide = 'updateRoomType-form';
                let loaderId = 'editRoomType-loader';

                // Set basic form values
                $('#editMaxGuests').val(maxGuests);

                // Handle current icon display
                if (icon) {
                    $('#currentIconImg').attr('src', '{{ asset('portal/assets/images/room-types/') }}/' +
                        icon);
                    $('#currentIcon').show();
                } else {
                    $('#currentIcon').hide();
                }

                $('.updateRoomType-info').attr('data-action-url', actionURL);
                $(`#${loaderId}`).removeClass('d-none');
                $(`#${showHide}`).addClass('d-none');
                $('#updateRoomTypeModal').modal('show');

                // Load translations via AJAX
                console.log('Loading translations for encrypted ID:', encryptedId);
                $.ajax({
                    url: '{{ route('admin.room.type.translations', ':id') }}'.replace(':id',
                        encryptedId),
                    type: 'GET',
                    success: function(response) {
                        console.log('AJAX Response:', response);
                        // Populate translation fields
                        if (response.translations) {
                            // Direct mapping for language codes to field IDs
                            const fieldMapping = {
                                'pt-BR': 'PtBr',
                                'en-US': 'EnUs',
                                'it-IT': 'ItIt',
                                'fr-FR': 'FrFr',
                                'es-ES': 'EsEs',
                            };

                            Object.keys(response.translations).forEach(function(langCode) {
                                const translation = response.translations[langCode];
                                const fieldSuffix = fieldMapping[langCode];

                                if (fieldSuffix) {
                                    $(`#editName${fieldSuffix}`).val(translation.name ||
                                        '');
                                    $(`#editDesc${fieldSuffix}`).val(translation
                                        .description || '');
                                }
                            });
                        }

                        $.notify({
                            title: 'Success!',
                            message: '<br>Room type information retrieved successfully.',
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

                        $(`#${loaderId}`).addClass('d-none');
                        $(`#${showHide}`).removeClass('d-none');
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', xhr.responseText);
                        $.notify({
                            title: 'Error!',
                            message: '<br>Failed to load room type translations. Check console for details.',
                            icon: 'fa fa-exclamation-triangle',
                        }, {
                            type: 'danger',
                            z_index: 2000,
                        });

                        $(`#${loaderId}`).addClass('d-none');
                        $(`#${showHide}`).removeClass('d-none');
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', xhr.responseText);
                        console.error('Status:', status);
                        console.error('Error:', error);

                        $.notify({
                            title: 'Error!',
                            message: '<br>Failed to load room type translations. Check console for details.',
                            icon: 'fa fa-exclamation-triangle',
                        }, {
                            type: 'danger',
                            z_index: 2000,
                        });

                        $(`#${loaderId}`).addClass('d-none');
                        $(`#${showHide}`).removeClass('d-none');
                    }
                });
            });
            $('#updateRoomType-form').validate({
                rules: {
                    max_guests: {
                        min: 1
                    },
                    icon: {
                        extension: "jpg|jpeg|png|gif"
                    },
                    'translations[pt-BR][name]': {
                        required: true
                    },
                    'translations[en-US][name]': {
                        required: true
                    },
                    'translations[it-IT][name]': {
                        required: true
                    },
                    'translations[fr-FR][name]': {
                        required: true
                    },
                    'translations[es-ES][name]': {
                        required: true
                    },

                },
                messages: {
                    max_guests: {
                        min: "Maximum guests must be at least 1"
                    },
                    icon: {
                        extension: "Please upload a valid image file (JPG, JPEG, PNG, GIF)"
                    },
                    'translations[pt-BR][name]': {
                        required: "Portuguese name is required"
                    },
                    'translations[en-US][name]': {
                        required: "English name is required"
                    },
                    'translations[it-IT][name]': {
                        required: "Italian name is required"
                    },
                    'translations[fr-FR][name]': {
                        required: "French name is required"
                    },
                    'translations[es-ES][name]': {
                        required: "Spanish name is required"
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

            $(document).on('click', '.updateRoomType-info', function(e) {
                if ($('#updateRoomType-form').valid()) {
                    let actionType = 'post';
                    let loaderId = 'updateRoomType-loader';
                    let actionURL = $(this).attr('data-action-url');
                    let close_modal_id = 'updateRoomTypeModal';
                    let reset_form_id = 'updateRoomType-form';
                    let formData = new FormData($('#updateRoomType-form')[0]);

                    // Remove _method field since we're using POST directly
                    formData.delete('_method');

                    saveInfoWithFile(actionURL, actionType, formData, loaderId, reset_form_id, null,
                        close_modal_id);
                }
            });
            /*----------- Edit Member end -----------*/

            /*----------- Removed Data Start -----------*/
            $(document).on('click', '.delete-roomType-info', function(e) {
                let removedClass = $(this).attr('data-removed-class');
                let pivotId = $(this).attr('data-pivot-id');
                let actionURL = $(this).attr('data-action-url');

                $('.removed-data').attr('data-removed-class', removedClass);
                $('.removed-data').attr('data-removed-pivot-id', pivotId);
                $('.removed-data').attr('data-action-url', actionURL);
                $('#deleteInfoModal').modal('show');
            });
            $(document).on('click', '.removed-data', function(e) {
                let actionType = 'delete';
                let loaderId = 'removedData-loader';
                let closedModalId = 'deleteInfoModal';
                let removedClass = $(this).attr('data-removed-class');
                let removedPivotId = $(this).attr('data-removed-pivot-id');
                let actionURL = $(this).attr('data-action-url');
                let processData = {
                    "_token": "{{ csrf_token() }}",
                    "removed_pivot_id": removedPivotId,
                };

                removeInfo(actionURL, actionType, processData, removedClass, closedModalId, loaderId);
            });
            /*----------- Removed Data End -----------*/

        });
    </script>
@endsection
