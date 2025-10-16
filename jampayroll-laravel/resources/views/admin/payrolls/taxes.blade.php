@extends('admin.layouts.app') 
@section('page_heading', 'Payroll Management') 
@section('content') 
@include('admin.payrolls.tabs')
<div class="container-fluid py-1">
       @php
        $currencies = ['$', '%'];
        $ferquencies = ['monthly'=>'Monthly', 'per_period'=>'Per Pay Period'];
    @endphp
    <div class="row mt-2">
        <div class="col-12">
            <div class="card">
                <!-- Card header -->
                <div class="card-header pb-0">
                    <div class="text-end my-2">
                        <div class="row">
                            <div class="col-7 h5 text-start">Taxes</div>
                            <div class="col-3">
                                <div class="input-group input-group-outline">
                                    <input type="text" class="form-control" id="mysearch" placeholder="Search here" />
                                </div>
                            </div>
                            <div class="col-2 ps-0 align-content-start">
                                <button type="submit" data-bs-toggle="modal" data-bs-target="#add-tax" class="btn btn-success text-xxs green-gradient border-radius-md px-5 mb-0">
                                    Add Taxes
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="table table-responsive">
                        <table class="table align-items-center mb-0" id="datatable-search">
                            <thead class="bg-lightgreen">
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Tax Name
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Amount/Month
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Percentage/Month
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Status
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($taxes as $tax)
                                            <tr>
                                                <td class="px-4 py-1">
                                                    {{ $tax->tax_name ?? '' }}
                                                </td>
                                                <td class="px-4 py-1">
                                                    @if ($tax->amount_currency == '%')
                                                        {{ $tax->tax_amount }} %
                                                    @else
                                                        {{ $tax->amount_currency }} {{ $tax->tax_amount }}
                                                    @endif
                                                </td>
                                                <td class="px-4 py-1">
                                                    @if ($tax->threshold_currency == '%')
                                                            {{ $tax->tax_threshold }} %
                                                        @else 
                                                            {{ $tax->threshold_currency }} {{ $tax->tax_threshold }}
                                                    @endif 
                                                </td> 
                                                <td class="d-flex align-items-center">
                                                    <span id="status_tax_{{ $tax->id ?? '' }}" class="status-label badge {{ $tax->status ? 'badge-success' : 'badge-danger' }}">
                                                        {{ $tax->status ? 'Active' : 'Inactive' }}
                                                    </span>
                                                    <div class="mx-2 form-check form-switch my-auto is-filled"><input class="form-check-input tax-status" type="checkbox" data-id="{{ $tax->id }}" {{ $tax->status ? 'checked' : '' }}></div>
                                                </td>

                                                <td class="px-2 py-1">
                                                    <a href="" data-bs-toggle="modal" data-bs-target="#add-tax-{{ $tax->id }}" class="btn btn-sm rounded-circle shadow text-success p-2 py-1">
                                                        <i class="fa fa-edit fa-sm"></i>
                                                    </a>
                                                    <a href="javascript:void(0)" class="btn btn-sm rounded-circle shadow text-danger p-2 py-1 delete-tax" data-id="{{ $tax->id }}">
                                                        <i class="fa fa-trash fa-sm"></i>
                                                    </a>

                                                    <!-- Modal -->
                                                    <div class="modal fade" id="add-tax-{{ $tax->id }}" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
                                                        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
                                                            <div class="modal-content" style="background: white;">
                                                                <div class="modal-header">
                                                                    <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Taxes</h6>
                                                                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">×</span>
                                                                    </button>
                                                                </div>
                                                                <form id="taxEditForm_{{ $tax->id ?? '' }}" action="{{ route('setting.tax.update', $tax->id) }}" method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <div class="modal-body">
                                                                        <div class="py-1">
                                                                            <label class="form-label text-bold mb-0">Add Tax </label>
                                                                            <div class="input-group input-group-outline my-1">
                                                                                <input type="text" class="form-control w-100 rounded" name="tax_name" value="{{ old('tax_name', $tax->tax_name ?? '') }}" placeholder="Tax Name" required />
                                                                            </div>
                                                                            <label class="form-label text-bold mb-0 mt-3">Amount</label>
                                                                            <div class="row my-2">
                                                                                <div class="col-8">
                                                                                    <div class="input-group input-group-outline my-1">
                                                                                        <input type="text" class="form-control w-100 rounded" name="tax_amount" value="{{ old('tax_amount', $tax->tax_amount ?? '') }}" placeholder="Tax Amount" required />
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-4">
                                                                                    <select class="form-select px-2 my-1 w-100 rounded border" name="amount_currency" value="{{ old('amount_currency', $tax->amount_currency ?? '') }}" required>
                                                                                        @foreach ($currencies as $currency)
                                                                                            <option @selected($currency == $tax->amount_currency) value="{{ $currency }}">
                                                                                                {{ $currency }}
                                                                                            </option>
                                                                                        @endforeach
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <label class="form-label text-bold mb-0 mt-3">Threshold</label>
                                                                            <div class="row my-2">
                                                                                <div class="col-8">
                                                                                    <div class="input-group input-group-outline my-1">
                                                                                        <input type="number" class="form-control w-100 rounded" name="tax_threshold" value="{{ old('tax_threshold', $tax->tax_threshold ?? '') }}" placeholder="0" required />
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-4">
                                                                                    <select class="form-select px-2 my-1 w-100 rounded border" name="threshold_currency" value="{{ old('threshold_currency', $tax->threshold_currency ?? '') }}" required>
                                                                                        @foreach ($currencies as $currency)
                                                                                            <option @selected($currency == $tax->threshold_currency) value="{{ $currency }}">
                                                                                                {{ $currency }}
                                                                                            </option>
                                                                                        @endforeach
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="py-1 my-3 px-2 text-end">
                                                                        <button class="btn btn-sm btn-success border-radius-md green-gradient px-5 btnEditTax" id="{{ $tax->id ?? '' }}" type="submit">
                                                                            Update
                                                                        </button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="10" class="text-center">
                                                    {{ __('No Tax Found !!') }}
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="add-tax" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Taxes</h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="createTaxForm" action="{{ route('setting.tax.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="py-1">
                            <label class="form-label text-bold mb-0">Tax Name </label>
                            <div class="input-group input-group-outline my-1">
                                <input type="text" class="form-control w-100 rounded" name="tax_name" placeholder="Tax Name" required />
                            </div>
                            <label class="form-label text-bold mb-0 mt-3">Amount</label>
                            <div class="row my-2">
                                <div class="col-8">
                                    <div class="input-group input-group-outline my-1">
                                        <input type="number" class="form-control w-100 rounded" name="tax_amount" placeholder="Tax Amount" required />
                                    </div>
                                </div>
                                <div class="col-4">
                                    <select class="form-select px-2 my-1 w-100 rounded" name="amount_currency" required>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency }}">
                                                {{ $currency }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <label class="form-label text-bold mb-0 mt-3">Threshold</label>
                            <div class="row my-2">
                                <div class="col-8">
                                    <div class="input-group input-group-outline my-1">
                                        <input type="number" class="form-control w-100 rounded" name="tax_threshold" placeholder="0" required />
                                    </div>
                                </div>
                                <div class="col-4">
                                    <select class="form-select px-2 my-1 w-100 rounded" name="threshold_currency" required>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency }}">
                                                {{ $currency }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="py-1 my-3 px-2 text-end">
                        <button class="btn btn-sm btn-success border-radius-md green-gradient px-5" type="submit">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection @push('custom-css')
<style>
    .small-icon {
        font-size: 20px;
        /* Adjust the size as needed */
    }

    .nav-pills .nav-link {
        color: #333;
        /* Default color for non-active tabs */
        background-color: transparent;
        /* Ensure no background color */
        border-bottom: 2px solid transparent;
        /* Invisible underline for non-active tabs */
    }

    .nav-pills .nav-link.active {
        color: #09c063;
        /* Active tab color */
        background-color: transparent;
        box-shadow: none;
        /* Remove background color */
        border-bottom: 3px solid #09c063;
        border-radius: 0%;
        /* Green underline for active tab */
    }

    .form-switch .form-check-input:checked {
        border-color: #09c063;
        background-color: #09c063;
    }

    .bg-greengradient {
        background: #8ac267;
    }
</style>
@endpush 
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const dataTableSearch = new simpleDatatables.DataTable("#datatable-search", {
        searchable: false,
        fixedHeight: true,
        perPageSelect: false,
    });
    $("#mysearch").on("keyup", function () {
        dataTableSearch.search(this.value).draw();
    });
</script>
<script>
    var win = navigator.platform.indexOf("Win") > -1;
    if (win && document.querySelector("#sidenav-scrollbar")) {
        var options = {
            damping: "0.5",
        };
        Scrollbar.init(document.querySelector("#sidenav-scrollbar"), options);
    }
    $(document).ready(function () {
        $(document).on("click", ".delete-tax", function () {
            let taxId = $(this).data("id");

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
                        action: `/settings/tax/${taxId}`
                    });

                    deleteForm.append('<input type="hidden" name="_token" value="{{ csrf_token() }}">');
                    deleteForm.append('<input type="hidden" name="_method" value="DELETE">');

                    $("body").append(deleteForm);
                    deleteForm.submit();
                }
            });
        });

        let rulesForTax = {
            tax_name: {required: true,minlength: 3,maxlength: 100},
            tax_amount:{required: true,number: true},
            amount_currency:{required: true},
            tax_threshold:{required: true,number: true},
            threshold_currency:{required: true},
        };
        let messagesForTax = {
            tax_name: {required: "Please enter a tax name.",minlength: "Tax name must be at least 3 characters long.",maxlength: "Tax name cannot exceed 100 characters."},
            tax_amount:{required: "Please enter an amount.",number: "Please enter a valid number."},
            amount_currency:{required: "Please select an amount currency."},
            tax_threshold:{required: "Please enter a threshold.",number: "Please enter a valid number."},
            threshold_currency:{required: "Please select a threshold currency."},
        };
        $('#createTaxForm').validate({rules: rulesForTax,messages: messagesForTax});
        
        $('.btnEditTax').click(function (e) {
            let tax_id = $(this).attr('id');
            $('#taxEditForm_'+tax_id).validate({rules: rulesForTax,messages: messagesForTax});
        });

        $(document).on('change','.tax-status',function () {
            var id = $(this).data("id");
            var isChecked = $(this).prop("checked");

            $.ajax({
                url: "{{ route('setting.tax.status') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id
                },
                success: function (response) {
                    if (response.success) {
                        let statusLabel = $("#status_tax_" + id);

                        // Update badge text and color
                        if (isChecked) {
                            statusLabel.text("Active").removeClass("badge-danger").addClass("badge-success");
                        } else {
                            statusLabel.text("Inactive").removeClass("badge-success").addClass("badge-danger");
                        }
                    } else {
                        alert("Failed to update status!");
                    }
                },
                error: function () {
                    alert("Error updating status!");
                }
            });
        });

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
    });
</script>
@endsection
