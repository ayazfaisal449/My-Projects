@extends('admin.layouts.app-auth')
@section('content')
<main class="main-content  mt-0 px-5">
    <div class=" min-vh-60 m-3 border-radius-xl bg-lightgreen shadow">
        <form id="shiftForm" action="{{ route('shifts.store',['company_id' => request()->company_id]) }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-8 col-sm-12 p-6">
                    <h2 class="mb-3">
                        What shift timings would you like to set up?
                    </h2>
                    <div class="w-70 mx-3">
                        <div class="row" id="append_to">
                            @forelse ($shifts as $shift)
                                <div class="row shift-row" id="shift_{{ $loop->index }}">
                                    <div class="col-12">
                                        <label class="form-label text-bold text-dark">Title</label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="hidden" name="shifts[{{ $loop->index }}][id]" value="{{ $shift->id ?? '' }}" />
                                            <input type="text" class="form-control rounded w-100" value="{{ $shift->title ?? '' }}" name="shifts[{{ $loop->index ?? '' }}][title]" placeholder="Morning" />
                                        </div>
                                    </div>
                                    <label class="form-label text-bold text-dark">Shift Hours</label>
                                    <div class="col-6 d-flex">
                                        <label class="form-label text-bold text-dark my-2 mx-1">From </label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="time" class="form-control rounded w-100" value="{{ $shift->shift_start ? \Carbon\Carbon::parse($shift->shift_start)->format('H:i') : '' }}" name="shifts[{{ $loop->index ?? '' }}][shift_start]" />
                                        </div>
                                    </div>
                                    <div class="col-6 d-flex">
                                        <label class="form-label text-bold text-dark my-2 mx-1">To</label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="time" class="form-control rounded w-100" value="{{ $shift->shift_end ? \Carbon\Carbon::parse($shift->shift_end)->format('H:i') : '' }}" name="shifts[{{ $loop->index ?? '' }}][shift_end]" />
                                        </div>
                                    </div>

                                    <label class="form-label text-bold text-dark">Break Hours</label>
                                    <div class="col-6 d-flex">
                                        <label class="form-label text-bold text-dark my-2 mx-1">From</label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="time" class="form-control rounded w-100" value="{{ $shift->break_start ? \Carbon\Carbon::parse($shift->break_start)->format('H:i') : '' }}" name="shifts[{{ $loop->index ?? '' }}][break_start]" />
                                        </div>
                                    </div>
                                    <div class="col-6 d-flex">
                                        <label class="form-label text-bold text-dark my-2 mx-1">To</label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="time" class="form-control rounded w-100" value="{{ $shift->break_end ? \Carbon\Carbon::parse($shift->break_end)->format('H:i') : '' }}" name="shifts[{{ $loop->index ?? '' }}][break_end]" />
                                        </div>
                                    </div>

                                    <label class="form-label text-bold text-dark">Working Hours: <span class="working-hours">0 hrs</span></label>
                                    <div class="col-12">
                                        <label class="form-label text-bold text-dark">Note:</label>
                                        <div class="px-1">
                                            Note: Shift Hours - Break Time = Working Hours
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="row shift-row" id="shift_0">
                                    <div class="col-12">
                                        <label class="form-label text-bold text-dark">Title</label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="hidden" name="shifts[0][id]" value="0" />
                                            <input type="text" class="form-control rounded w-100" name="shifts[0][title]" placeholder="Morning" />
                                        </div>
                                    </div>
                                    <label class="form-label text-bold text-dark">Shift Hours</label>
                                    <div class="col-6 d-flex">
                                        <label class="form-label text-bold text-dark my-2 mx-1">From</label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="time" class="form-control rounded w-100" name="shifts[0][shift_start]" />
                                        </div>
                                    </div>
                                    <div class="col-6 d-flex">
                                        <label class="form-label text-bold text-dark my-2 mx-1">To</label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="time" class="form-control rounded w-100" name="shifts[0][shift_end]" />
                                        </div>
                                    </div>

                                    <label class="form-label text-bold text-dark">Break Hours</label>
                                    <div class="col-6 d-flex">
                                        <label class="form-label text-bold text-dark my-2 mx-1">From</label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="time" class="form-control rounded w-100" name="shifts[0][break_start]" />
                                        </div>
                                    </div>
                                    <div class="col-6 d-flex">
                                        <label class="form-label text-bold text-dark my-2 mx-1">To</label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="time" class="form-control rounded w-100" name="shifts[0][break_end]" />
                                        </div>
                                    </div>

                                    <label class="form-label text-bold text-dark">Working Hours: <span class="working-hours">0 hrs</span></label>
                                    <div class="col-12">
                                        <label class="form-label text-bold text-dark">Note:</label>
                                        <div class="px-1">
                                            Note: Shift Hours - Break Time = Working Hours
                                        </div>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                        <div class="col-12 mx-3">
                            <a href="javascript:void(0)" onclick="duplicateForm()" class="text-decoration-underline text-info">
                                + Add More
                            </a>
                        </div>
                        <div class="col-12 text-end">
                            <a href="{{url('/todo/step-2')}}" class="btn btn-outline-danger ms-3 px-4 py-2 mb-0 skip_btn">
                                Skip <span class="fa fa-step-forward text-dark"></span>
                            </a>
                            <button class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0" type="submit">
                                Next
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-4 d-lg-inline d-none p-5">
                    <img src="{{asset('assets/img/payroll-setup.png')}}" width="100%" alt="payroll-setup">
                </div>
            </div>
        </form>
    </div>

</main>
{{-- <div class="modal fade" id="next-step" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
    <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="py-3 text-center">
                    <img src="{{asset('assets/img/question.svg')}}" width="25%" alt="questions">
                    <h5 class="text-gradient text-dark  mt-4">Do you want to continue to adding more employees?</h5>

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
</div> --}}
@endsection
@section('scripts')
<script>
    let $shifts = {{ $shifts->count() }};
    let shiftCount = $shifts > 0 ? $shifts : 1;

    function duplicateForm() {
        let wrapper = document.getElementById('append_to');
        let newField = `
        <div class="row shift-row" id="shift_${shiftCount}">
            <div class="col-12">
                <label class="form-label text-bold text-dark">Title</label>
                <div class="input-group input-group-outline mb-3">
                    <input type="hidden" name="shifts[${shiftCount}][id]" value="0" />
                    <input type="text" class="form-control rounded w-100" name="shifts[${shiftCount}][title]" placeholder="Morning" />
                </div>
            </div>

            <label class="form-label text-bold text-dark">Shift Hours</label>
            <div class="col-6 d-flex">
                <label class="form-label text-bold text-dark my-2 mx-1">From</label>
                <div class="input-group input-group-outline mb-3">
                    <input type="time" class="form-control rounded w-100" name="shifts[${shiftCount}][shift_start]" />
                </div>
            </div>
            <div class="col-6 d-flex">
                <label class="form-label text-bold text-dark my-2 mx-1">To</label>
                <div class="input-group input-group-outline mb-3">
                    <input type="time" class="form-control rounded w-100" name="shifts[${shiftCount}][shift_end]" />
                </div>
            </div>

            <label class="form-label text-bold text-dark">Break Hours</label>
            <div class="col-6 d-flex">
                <label class="form-label text-bold text-dark my-2 mx-1">From</label>
                <div class="input-group input-group-outline mb-3">
                    <input type="time" class="form-control rounded w-100" name="shifts[${shiftCount}][break_start]" />
                </div>
            </div>
            <div class="col-6 d-flex">
                <label class="form-label text-bold text-dark my-2 mx-1">To</label>
                <div class="input-group input-group-outline mb-3">
                    <input type="time" class="form-control rounded w-100" name="shifts[${shiftCount}][break_end]" />
                </div>
            </div>

            <label class="form-label text-bold text-dark">Working Hours: <span class="working-hours">0 hrs</span></label>
            <div class="col-12">
                <label class="form-label text-bold text-dark">Note:</label>
                <div class="px-1">
                    Note: Shift Hours - Break Time = Working Hours
                </div>
            </div>

        </div>`;

        wrapper.insertAdjacentHTML('beforeend', newField);
        $(`[name="shifts[${shiftCount}][title]"]`).rules("add", {
            required: true,
            messages: {
                required: "Please enter shift title",
            },
        });
        $(`[name="shifts[${shiftCount}][shift_start]"]`).rules("add", {
            required: true,
            timeFormat: true,
            messages: {
                required: "Please enter shift start time",
            },
        });
        $(`[name="shifts[${shiftCount}][shift_end]"]`).rules("add", {
            required: true,
            timeFormat: true,
            afterTime: `[name="shifts[${shiftCount}][shift_start]"]`,
            messages: {
                required: "Please enter shift end time",
            },
        });
        $(`[name="shifts[${shiftCount}][break_start]"]`).rules("add", {
            required: true,
            timeFormat: true,
            afterOrEqualTime: `[name="shifts[${shiftCount}][shift_start]"]`,
            messages: {
                required: "Please enter break start time",
            },
        });
        $(`[name="shifts[${shiftCount}][break_end]"]`).rules("add", {
            required: true,
            timeFormat: true,
            afterTime: `[name="shifts[${shiftCount}][break_start]"]`,
            messages: {
                required: "Please enter break end time",
            },
        });

        shiftCount++;
    }

    $(document).ready(function () {
        jQuery.validator.addMethod("timeFormat", function (value, element) {
            return /^([01]\d|2[0-3]):([0-5]\d)$/.test(value);
        }, "Please enter a valid time in HH:mm format");

        // Check if end is after start
        jQuery.validator.addMethod("afterTime", function (value, element, params) {
            const startVal = $(params).val();
            return value > startVal;
        }, "End time must be after start time");

        // Check if time is after or equal to another
        jQuery.validator.addMethod("afterOrEqualTime", function (value, element, params) {
            const startVal = $(params).val();
            return value >= startVal;
        }, "This time must be after or equal to start time");


        $('#shiftForm').validate({
            rules: {
                'shifts[0][title]': {
                    required: true,
                    minlength: 3,
                },
                'shifts[0][shift_start]': {
                    required: true,
                    timeFormat: true
                },
                'shifts[0][shift_end]': {
                    required: true,
                    timeFormat: true,
                    afterTime: '[name="shifts[0][shift_start]"]'
                },
                'shifts[0][break_start]': {
                    required: true,
                    timeFormat: true,
                    afterOrEqualTime: '[name="shifts[0][shift_start]"]'
                },
                'shifts[0][break_end]': {
                    required: true,
                    timeFormat: true,
                    afterTime: '[name="shifts[0][break_start]"]'
                }
            },
            messages: {
                'shifts[0][title]': {
                    required: "Please enter shift title",
                },
                'shifts[0][shift_start]': {
                    required: "Please enter shift start time",
                },
                'shifts[0][shift_end]': {
                    required: "Please enter shift end time",
                },
                'shifts[0][break_start]': {
                    required: "Please enter break start time",
                },
                'shifts[0][break_end]': {
                    required: "Please enter break end time",
                }
            }
        });

        // Whenever shift_start changes, revalidate shift_end and break_start
        $('[name="shifts[0][shift_start]"]').on('change', function () {
            $('[name="shifts[0][shift_end]"]').valid();
        });

        // Whenever break_start changes, revalidate break_end
        $('[name="shifts[0][break_start]"]').on('change', function () {
            $('[name="shifts[0][break_end]"]').valid();
        });
    });
</script>
@endsection
