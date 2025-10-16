@extends('layout.portal.master')
@section('title')
    Templates
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Templates
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/dashboard-grey-icon.png') }}" alt="Dashboard Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        </ol>
        <h6 class="mt-0">Templates</h6>
    </nav>
@endsection
@section('style')
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div style="background-image: url({{ asset('portal/assets/images/service-details.png') }}); background-size: cover; background-repeat: no-repeat; background-position: center; text-align: center; padding: 2.3rem; position: relative; ">
            <h5 style="margin: 0; font-size: 1.5rem; color: white">Templates</h5>
        </div>
        <form id="saveTemplate-form" enctype="multipart/form-data" method="POST">
            @csrf
            <div class="row mt-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-2">Creating Template</h6>
                            <div class="container-fluid p-0">
                                <input type="hidden" name="template_id" id="template_id" value="{{ @$template->id ?? '' }}" />
                                <div class="row">
                                    <div class="col-12 col-md-4">
                                        <label>Departure Date <span style="color: #f94343">*</span></label>
                                        <input type="date" name="departure_date" placeholder="Departure Date" class="form-control" value="{{ @$template->departure_date ?? '' }}" />
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label>End Date <span style="color: #f94343">*</span></label>
                                        <input type="date" name="end_date" placeholder="Departure Date" class="form-control" value="{{ @$template->end_date ?? '' }}" />
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label>Departure Time <span style="color: #f94343">*</span>
                                        </label>
                                        <input type="time" name="departure_time" placeholder="Departure Time" class="form-control" value="{{ @$template->departure_time ?? '' }}" />
                                    </div>
                                </div>
                            </div>

                            <h6 class="mb-2 mt-3">Service Details</h6>

                            <div id="service-repeater">
                                @if ($template && count($template->services) > 0)
                                    @foreach ($template->services as $serviceIndex => $service)
                                        <div class="service-item" data-index="{{ $serviceIndex }}">
                                            <input type="hidden" name="services[{{ $serviceIndex }}][template_service_id]" value="{{ $service->id }}">

                                            <div class="row">
                                                <div class="col-12 col-md-6">
                                                    <label>Service Date</label>
                                                    <input type="date" name="services[{{ $serviceIndex }}][service_date]" class="form-control" value="{{ $service->service_date ?? '' }}" />
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <label>Service Time</label>
                                                    <input type="time" name="services[{{ $serviceIndex }}][service_time]" class="form-control" value="{{ $service->service_time ?? '' }}" />
                                                </div>
                                            </div>

                                            <div class="container-fluid p-0 mt-2">
                                                <div class="row">
                                                    <div class="col-12 col-md-5">
                                                        <label>Service</label>
                                                        <select class="form-control" name="services[{{ $serviceIndex }}][service_id]">
                                                            <option value="">Select Service</option>
                                                            @foreach ($service_list as $option)
                                                                <option value="{{ Crypt::encrypt($option->id) }}" {{ $service->service_id == $option->id ? 'selected' : '' }}>{{ $option->service_name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-12 col-md-5">
                                                        <label>Voucher Text</label>
                                                        <input type="text" name="services[{{ $serviceIndex }}][service_voucher_text]" placeholder="Voucher Text" class="form-control" value="{{ $service->service_voucher_text ?? '' }}" />
                                                    </div>
                                                    <div class="col-12 col-md-2">
                                                        <label>Price</label>
                                                        <input type="text" name="services[{{ $serviceIndex }}][service_price]" placeholder="Price" class="form-control" value="{{ $service->service_price }}" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="description-repeater mt-2">
                                                @foreach ($service->descriptions as $descIndex => $description)
                                                    <div class="description-item">
                                                        <input type="hidden" name="services[{{ $serviceIndex }}][descriptions][{{ $descIndex }}][id]" value="{{ $description->id }}">
                                                        <label>Description</label>
                                                        <div class="d-flex align-items-center">
                                                            <textarea name="services[{{ $serviceIndex }}][descriptions][{{ $descIndex }}][description]" placeholder="Description" class="form-control">{{ $description->description }}</textarea>
                                                            <div class="action-icons">
                                                                <img src="{{ asset('portal/assets/images/drag-icon.png') }}" class="cursor-pointer drag-handle" draggable="true" />
                                                                @if ($descIndex === 0)
                                                                    <img src="{{ asset('portal/assets/images/add-circle-green-icon.png') }}" class="cursor-pointer add-description" />
                                                                @endif
                                                                <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}" class="cursor-pointer remove-description" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>

                                            <div class="d-flex justify-content-end mt-3 mb-3">
                                                <button type="button" class="btn btn-sm btn-danger remove-service">Remove Service</button>
                                            </div>
                                            <hr style="border: 1px solid #ddd;">
                                        </div>
                                    @endforeach
                                @else
                                    <div class="service-item" data-index="0">
                                        <div class="row">
                                            <div class="col-12 col-md-6">
                                                <label>Service Date</label>
                                                <input type="date" name="services[0][service_date]" class="form-control" />
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label>Service Time</label>
                                                <input type="time" name="services[0][service_time]" class="form-control" />
                                            </div>
                                        </div>

                                        <div class="container-fluid p-0 mt-2">
                                            <div class="row">
                                                <div class="col-12 col-md-5">
                                                    <label>Service</label>
                                                    <select class="form-control" name="services[0][service_id]">
                                                        <option value="">Select Service</option>
                                                        @foreach ($service_list as $option)
                                                            <option value="{{ Crypt::encrypt($option->id) }}">{{ $option->service_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-12 col-md-5">
                                                    <label>Voucher Text</label>
                                                    <input type="text" name="services[0][service_voucher_text]" placeholder="Voucher Text" class="form-control" />
                                                </div>
                                                <div class="col-12 col-md-2">
                                                    <label>Price</label>
                                                    <input type="text" name="services[0][service_price]" placeholder="Price" class="form-control" />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="description-repeater mt-2">
                                            <div class="description-item">
                                                <label>Description</label>
                                                <div class="d-flex align-items-center">
                                                    <textarea name="services[0][descriptions][0][description]" placeholder="Description" class="form-control"></textarea>
                                                    <div class="action-icons">
                                                        <img src="{{ asset('portal/assets/images/drag-icon.png') }}" class="cursor-pointer drag-handle" draggable="true" />
                                                        <img src="{{ asset('portal/assets/images/add-circle-green-icon.png') }}" class="cursor-pointer add-description" />
                                                        <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}" class="cursor-pointer remove-description" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end mt-3 mb-3">
                                            <button type="button" class="btn btn-sm btn-danger remove-service">Remove Service</button>
                                        </div>
                                        <hr style="border: 1px solid #ddd;">
                                    </div>
                                @endif
                            </div>

                            <div class="d-flex justify-content-end mt-3">
                                <button type="button" class="btn btn-secondary me-3" id="add-service">Add Another Service</button>
                                <button class="btn save-template-info" type="button" style="background-color: #2e5492; color: white" data-action-url="{{ route('admin.template.store') }}">
                                    SAVE
                                    <div id="saveTemplate-loader" class="spinner-border text-green-700 d-none overflow-hidden" role="status"
                                        style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('#add-service').click(function() {
                const serviceCount = $('.service-item').length;
                const newIndex = serviceCount;

                const newServiceHtml = `
                    <div class="service-item" data-index="${newIndex}">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <label>Service Date</label>
                                <input type="date" name="services[${newIndex}][service_date]" class="form-control" />
                            </div>
                            <div class="col-12 col-md-6">
                                <label>Service Time</label>
                                <input type="time" name="services[${newIndex}][service_time]" class="form-control" />
                            </div>
                        </div>

                        <div class="container-fluid p-0 mt-2">
                            <div class="row">
                                <div class="col-12 col-md-5">
                                    <label>Service</label>
                                    <select class="form-control" name="services[${newIndex}][service_id]">
                                        <option value="">Select Service</option>
                                        @foreach ($service_list as $option)
                                            <option value="{{ Crypt::encrypt($option->id) }}">{{ $option->service_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-md-5">
                                    <label>Voucher Text</label>
                                    <input type="text" name="services[${newIndex}][service_voucher_text]" placeholder="Voucher Text" class="form-control" />
                                </div>
                                <div class="col-12 col-md-2">
                                    <label>Price</label>
                                    <input type="text" name="services[${newIndex}][service_price]" placeholder="Price" class="form-control" />
                                </div>
                            </div>
                        </div>

                        <div class="description-repeater mt-2">
                            <div class="description-item">
                                <label>Description</label>
                                <div class="d-flex align-items-center">
                                    <textarea name="services[${newIndex}][descriptions][0][description]" placeholder="Description" class="form-control"></textarea>
                                    <div class="action-icons">
                                        <img src="{{ asset('portal/assets/images/drag-icon.png') }}" class="cursor-pointer drag-handle" draggable="true" />
                                        <img src="{{ asset('portal/assets/images/add-circle-green-icon.png') }}" class="cursor-pointer add-description" />
                                        <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}" class="cursor-pointer remove-description" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-3 mb-3">
                            <button type="button" class="btn btn-sm btn-danger remove-service">Remove Service</button>
                        </div>
                        <hr style="border: 1px solid #ddd;">
                    </div>
                `;

                $('#service-repeater').append(newServiceHtml);
            });

            $(document).on('click', '.remove-service', function() {
                if ($('.service-item').length > 1) {
                    $(this).closest('.service-item').remove();
                    $('.service-item').each(function(index) {
                        $(this).attr('data-index', index);
                        $(this).find('[name^="services["]').each(function() {
                            const name = $(this).attr('name').replace(/services\[\d+\]/, `services[${index}]`);
                            $(this).attr('name', name);
                        });
                    });
                } else {
                    alert('At least one service is required.');
                }
            });

            $(document).on('click', '.add-description', function() {
                const serviceItem = $(this).closest('.service-item');
                const serviceIndex = serviceItem.data('index');
                const descriptionCount = serviceItem.find('.description-item').length;

                const newDescriptionHtml = `
                    <div class="description-item">
                        <label>Description</label>
                        <div class="d-flex align-items-center">
                            <textarea name="services[${serviceIndex}][descriptions][${descriptionCount}][description]" placeholder="Description" class="form-control"></textarea>
                            <div class="action-icons">
                                <img src="{{ asset('portal/assets/images/drag-icon.png') }}" class="cursor-pointer drag-handle" draggable="true" />
                                <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}" class="cursor-pointer remove-description" />
                            </div>
                        </div>
                    </div>
                `;

                $(this).closest('.description-repeater').append(newDescriptionHtml);
            });

            $(document).on('click', '.remove-description', function() {
                if ($(this).closest('.description-repeater').find('.description-item').length > 1) {
                    $(this).closest('.description-item').remove();
                } else {
                    alert('At least one description is required per service.');
                }
            });

            let draggedItem = null;

            $(document).on('dragstart', '.drag-handle', function(e) {
                draggedItem = $(this).closest('.description-item');
                setTimeout(() => draggedItem.addClass('dragging'), 0);
            });

            $(document).on('dragend', '.drag-handle', function() {
                draggedItem.removeClass('dragging');
                draggedItem = null;
            });

            $(document).on('dragover', '.description-repeater', function(e) {
                e.preventDefault();
                const afterElement = getDragAfterElement(this, e.clientY);
                if (afterElement == null) {
                    $(this).append(draggedItem);
                } else {
                    $(afterElement).before(draggedItem);
                }
            });

            function getDragAfterElement(container, y) {
                const draggableElements = [...$(container).find('.description-item:not(.dragging)')];

                return draggableElements.reduce((closest, child) => {
                    const box = child.getBoundingClientRect();
                    const offset = y - box.top - box.height / 2;
                    if (offset < 0 && offset > closest.offset) {
                        return {
                            offset: offset,
                            element: child
                        };
                    } else {
                        return closest;
                    }
                }, {
                    offset: Number.NEGATIVE_INFINITY
                }).element;
            }

            $('#saveTemplate-form').validate({
                rules: {
                    departure_date: {
                        required: true
                    },
                    departure_time: {
                        required: true
                    },
                    end_date: {
                        required: true
                    },
                    'services[0][service_date]': {
                        required: true
                    },
                    'services[0][service_time]': {
                        required: true
                    },
                    'services[0][service_id]': {
                        required: true
                    },
                    'services[0][descriptions][0][description]': {
                        required: true
                    }
                },
                messages: {
                    departure_date: {
                        required: "Departure date is required"
                    },
                    departure_time: {
                        required: "Departure Time is required",
                    },
                    end_date: {
                        required: "End date is required",
                    },
                    'services[0][service_date]': {
                        required: "Service date is required",
                    },
                    'services[0][service_time]': {
                        required: "Service time is required",
                    },
                    'services[0][service_id]': {
                        required: "Service is required",
                    },
                    'services[0][descriptions][0][description]': {
                        required: "Description is required",
                    }
                },
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    if (element.parent('.input-group').length) {
                        error.insertAfter(element.parent());
                    } else {
                        error.insertAfter(element);
                    }
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                }
            });

            $(document).on('click', '.save-template-info', function(e) {
                if ($('#saveTemplate-form').valid()) {
                    let actionType = 'post';
                    let loaderId = 'saveTemplate-loader';
                    let actionURL = $(this).attr('data-action-url');
                    let processData = $('#saveTemplate-form').serialize();
                    saveInfo(actionURL, actionType, processData, loaderId);
                }
            });
        });
    </script>
@endsection
