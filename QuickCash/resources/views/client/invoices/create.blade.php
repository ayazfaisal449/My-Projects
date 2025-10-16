@extends('layouts.portal.master')
@section('title')
    Create Invoice
@endsection
@section('type')
    Client
@endsection
@section('style')
    <style>
        /* #upload-container {
                                                                                                                                max-width: 600px;
                                                                                                                                margin-top: 16px;
                                                                                                                            } */

        .upload-row {
            display: flex;
            align-items: center;
            margin: 10px 0;
        }

        .input-wrapper {
            flex: 1;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 8px 12px;
            background-color: #fafafa;
            display: flex;
            align-items: center;
        }

        .custom-upload {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: #757575;
        }

        .custom-upload input {
            display: none;
        }

        /*
                                                                                                                            .upload-label::before {
                                                                                                                                content: "📤";
                                                                                                                                margin-right: 6px;
                                                                                                                            } */

        .icon-buttons {
            display: flex;
            gap: 6px;
            margin-left: 8px;
        }

        .icon-btn {
            border: none;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        .icon-btn.red {
            background-color: #e74c3c;
        }

        .icon-btn.green {
            background-color: #2ecc71;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/order-grey-icon.png') }}" alt="Dashboard Icon" />
            </li>
            <li class="breadcrumb-item text-dark ">Invoices</li>
        </ol>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-2">
        <div class="card p-4 ">
            <div style="
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                background-image: url('{{ asset('portal/assets/images/Rectangle.png') }}');
                background-size: cover;
                background-repeat: no-repeat;
                border-radius: 20px;
                padding: 2rem 3rem;
              "
                class="responsive-container  ">
                <!-- Text Content -->
                <div style="flex: 1;min-width: 260px">
                    <h6 style="font-size: 1.2rem; font-weight: 600;">
                        <a href="{{ route('client.invoices.index') }}" class="text-white"> <i
                                class="fa-solid  fa-arrow-left"></i> Upload
                            Invoice</a>
                    </h6>
                </div>
            </div>
            <form action="{{ route('client.invoices.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card mt-3" style="border: 1px solid #DBDBDD;">
                    <div class="row p-3">
                        <h5>Invoice Details</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label opacity-9">Broker</label>
                                <div class="form-group mb-0 w-90 w-md-auto" style="min-width: 90px;">
                                    <select name="broker_id" class="form-select @error('broker_id') is-invalid @enderror"
                                        style="background-color: #f0f0f021;" required>
                                        <option value="">Select Broker</option>
                                        @foreach ($brokers as $broker)
                                            <option value="{{ $broker->id }}" @selected(old('broker_id') == $broker->id)>
                                                {{ $broker->code }} - {{ $broker->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('broker_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            {{-- <div class="col-md-4">
                                <label class="form-label opacity-9">Invoice Number</label>
                                <div class="input-group">
                                    <input name="invoice_no" class="form-control @error('invoice_no') is-invalid @enderror"
                                        type="text" value="{{ old('invoice_no') }}" required>
                                    @error('invoice_no')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div> --}}
                            <div class="col-md-4">
                                <label class="form-label opacity-9">Create Date</label>
                                <div class="input-group">
                                    <input name="created_at" class="form-control" type="date"
                                        value="{{ now()->format('Y-m-d') }}" readonly style="background-color: #f0f0f021;">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label opacity-9">Due Date</label>
                                <div class="input-group">
                                    <input name="due_date" type="date"
                                        class="form-control @error('due_date') is-invalid @enderror"
                                        value="{{ old('due_date', now()->format('Y-m-d')) }}"
                                        min="{{ now()->format('Y-m-d') }}" required>
                                    @error('due_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label class="form-label opacity-9">Customer Name</label>
                                <div class="input-group">
                                    <input name="customer_name"
                                        class="form-control @error('customer_name') is-invalid @enderror" type="text"
                                        value="{{ old('customer_name') }}" required>
                                    @error('customer_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label opacity-9">Customer Contact</label>
                                <div class="input-group">
                                    <input name="customer_phone"
                                        class="form-control @error('customer_phone') is-invalid @enderror" type="text"
                                        value="{{ old('customer_phone') }}" required>
                                    @error('customer_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label opacity-9">Customer Email</label>
                                <div class="input-group">
                                    <input name="customer_email"
                                        class="form-control @error('customer_email') is-invalid @enderror" type="email"
                                        value="{{ old('customer_email') }}" required>
                                    @error('customer_email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label class="form-label opacity-9">Invoice Amount</label>
                                <div class="input-group">
                                    <input name="amount" class="form-control @error('amount') is-invalid @enderror"
                                        type="number" step="0.01" value="{{ old('amount') }}" required>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label opacity-9">Currency</label>
                                <div class="input-group">
                                    <select name="currency" class="form-select @error('currency') is-invalid @enderror"
                                        required>
                                        <option value="USD" @selected(old('currency') == 'USD')>USD</option>
                                        {{-- <option value="EUR" @selected(old('currency') == 'EUR')>EUR</option>
                                        <option value="GBP" @selected(old('currency') == 'GBP')>GBP</option> --}}
                                    </select>
                                    @error('currency')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-12">
                                <label class="form-label opacity-9">Additional Notes</label>
                                <textarea name="note" placeholder="Enter Text" rows="3" class="form-control">{{ old('note') }}</textarea>
                            </div>
                        </div>

                        <div id="upload-container">
                            <label class="form-label opacity-9 mt-3 mb-0">Attach Invoice Documents</label>
                            <div class="col-md-12">
                                <div class="upload-rows">
                                    <div class="upload-row">
                                        <div class="input-wrapper">
                                            <label class="custom-upload">
                                                <input type="file" name="documents[]"
                                                    onchange="handleFileLabel(this)">
                                                <span class="upload-label"><i class="fa fa-upload"
                                                        aria-hidden="true"></i> Upload</span>
                                            </label>
                                        </div>
                                        <div class="icon-buttons">
                                            <button type="button" class="icon-btn red" onclick="removeInput(this)"><i
                                                    class="fa fa-times text-lg"></i></button>
                                            <button type="button" class="icon-btn green" onclick="addInput()"><i
                                                    class="fa fa-plus text-lg"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <div class="d-flex justify-content-end mt-5">
                            <button type="submit" class="btn mb-0 btn-info">
                                Review Invoice
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function addInput() {
            const container = document.querySelector('.upload-rows');

            const row = document.createElement('div');
            row.className = 'upload-row';
            row.innerHTML = `
            <div class="input-wrapper">
                <label class="custom-upload">
                    <input type="file" name="documents[]" onchange="handleFileLabel(this)">
                    <span class="upload-label"><i class="fa fa-upload"></i> Upload</span>
                </label>
            </div>
            <div class="icon-buttons">
                <button type="button" class="icon-btn red" onclick="removeInput(this)"><i class="fa fa-times text-lg"></i></button>
                <button type="button" class="icon-btn green" onclick="addInput()"><i class="fa fa-plus text-lg"></i></button>
            </div>
        `;

            container.appendChild(row);

            // Hide all plus buttons except the last one
            const plusButtons = container.querySelectorAll('.icon-btn.green');
            plusButtons.forEach((btn, index) => {
                btn.style.display = index === plusButtons.length - 1 ? 'inline-block' : 'none';
            });
        }

        function removeInput(btn) {
            const row = btn.closest('.upload-row');
            const container = document.querySelector('.upload-rows');
            const rows = container.querySelectorAll('.upload-row');

            if (rows.length > 1) {
                row.remove();

                // Show plus button on the new last row
                const lastRow = container.lastElementChild;
                const plusBtn = lastRow.querySelector('.icon-btn.green');
                if (plusBtn) plusBtn.style.display = 'inline-block';
            }
        }

        function handleFileLabel(input) {
            const label = input.nextElementSibling;
            if (input.files.length > 0) {
                label.innerHTML = `<i class="fa fa-file"></i> ${input.files[0].name}`;
            } else {
                label.innerHTML = '<i class="fa fa-upload"></i> Upload';
            }
        }
    </script>

    <script>
        if (document.querySelector('.datetimepicker')) {
            flatpickr('.datetimepicker', {
                allowInput: true
            }); // flatpickr
        }
    </script>
@endsection
