@extends('layouts.portal.master')
@section('title')
    Edit Invoice
@endsection
@section('type')
    Client
@endsection

@section('style')
    <style>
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

        .document-item {
            display: flex;
            align-items: center;
            padding: 8px;
            border: 1px solid #eee;
            border-radius: 4px;
            margin-bottom: 5px;
        }

        .document-actions {
            margin-left: auto;
        }
    </style>
@endsection

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/order-grey-icon.png') }}" alt="Dashboard Icon" />
            </li>
            <li class="breadcrumb-item text-dark">Invoices</li>
            <li class="breadcrumb-item text-dark">Edit</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="container-fluid py-2">
        <div class="card p-4">
            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
                background-image: url('{{ asset('portal/assets/images/Rectangle.png') }}');
                background-size: cover; background-repeat: no-repeat; border-radius: 20px; padding: 2rem 3rem;"
                class="responsive-container">
                <div style="flex: 1; min-width: 260px">
                    <h6 style="font-size: 1.2rem; font-weight: 600;">
                        <a href="{{ route('client.invoices.index') }}" class="text-white">
                            <i class="fa-solid fa-arrow-left"></i> Edit Invoice
                        </a>
                    </h6>
                </div>
            </div>
            @if (session('success'))
                <div class="alert alert-success mt-3">
                    {{ session('success') }}
                </div>
            @endif
            <div class="card mt-3" style="border: 1px solid #DBDBDD;">
                <form action="{{ route('client.invoices.update', $invoice->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf


                    <div class="row p-3">
                        <h5>Invoice Details</h5>

                        <!-- Broker Selection -->
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label opacity-9">Broker Codes</label>
                                <select name="broker_id" class="form-select" style="background-color: #f0f0f021;" required>
                                    <option value="">Select Broker</option>
                                    @foreach ($brokers as $broker)
                                        <option value="{{ $broker->id }}"
                                            {{ $invoice->broker_id == $broker->id ? 'selected' : '' }}>
                                            {{ $broker->code }} - {{ $broker->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('broker_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Invoice Info -->
                        <div class="row mt-2">
                            {{-- <div class="col-md-4">
                                <label class="form-label opacity-9">Invoice Number</label>
                                <input name="invoice_no" class="form-control" type="text"
                                    value="{{ old('invoice_no', $invoice->invoice_no) }}"
                                    style="background-color: #f0f0f021;" required>
                                @error('invoice_no')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div> --}}
                            <div class="col-md-4">
                                <label class="form-label opacity-9">Create Date</label>
                                <input class="form-control" type="date"
                                    value="{{ $invoice->created_at ? $invoice->created_at->format('Y-m-d') : '' }}"
                                    disabled style="background-color: #f0f0f021;">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label opacity-9">Due Date</label>
                                <input name="due_date" class="form-control" type="date"
                                    value="{{ old('due_date', $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d') : '') }}"
                                    style="background-color: #f0f0f021;" required min="{{ now()->format('Y-m-d') }}">
                                @error('due_date')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Customer Info -->
                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label class="form-label opacity-9">Customer Name</label>
                                <input name="customer_name" class="form-control" type="text"
                                    value="{{ old('customer_name', $invoice->customer_name) }}"
                                    style="background-color: #f0f0f021;" required>
                                @error('customer_name')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label opacity-9">Customer Contact</label>
                                <input name="customer_phone" class="form-control" type="text"
                                    value="{{ old('customer_phone', $invoice->customer_phone) }}"
                                    style="background-color: #f0f0f021;" required>
                                @error('customer_phone')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label opacity-9">Customer Email</label>
                                <input name="customer_email" class="form-control" type="email"
                                    value="{{ old('customer_email', $invoice->customer_email) }}"
                                    style="background-color: #f0f0f021;" required>
                                @error('customer_email')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Amount and Currency -->
                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label class="form-label opacity-9">Invoice Amount</label>
                                <input name="amount" class="form-control" type="number" step="0.01"
                                    value="{{ old('amount', $invoice->amount) }}" style="background-color: #f0f0f021;"
                                    required>
                                @error('amount')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label opacity-9">Currency</label>
                                <select name="currency" class="form-select" style="background-color: #f0f0f021;" required>
                                    <option value="USD" {{ $invoice->currency == 'USD' ? 'selected' : '' }}>USD</option>
                                    <option value="EUR" {{ $invoice->currency == 'EUR' ? 'selected' : '' }}>EUR</option>
                                    <option value="GBP" {{ $invoice->currency == 'GBP' ? 'selected' : '' }}>GBP</option>
                                </select>
                                @error('currency')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <label class="form-label opacity-9">Additional Notes</label>
                                <textarea name="note" placeholder="Enter Text" rows="3" class="form-control"
                                    style="background-color: #f0f0f021;">{{ old('note', $invoice->note) }}</textarea>
                                @error('note')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Document Management -->
                        <div id="upload-container">
                            <label class="form-label opacity-9 mt-3 mb-0">Attached Documents</label>

                            <!-- Existing Documents -->
                            @foreach ($invoice->documents as $document)
                                <div class="document-item">
                                    <div>
                                        <i class="fas fa-file-pdf text-danger me-2"></i>
                                        {{ $document->name }}
                                    </div>
                                    <div class="document-actions">
                                        <a href="{{ route('client.invoices.download', ['invoice' => $invoice->id, 'document' => $document->id]) }}"
                                            class="btn btn-sm btn-outline-primary me-2">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <label class="btn btn-sm btn-outline-danger">
                                            <input type="checkbox" name="delete_documents[]" value="{{ $document->id }}"
                                                class="me-1">
                                            Delete
                                        </label>
                                    </div>
                                </div>
                            @endforeach

                            <!-- New Document Upload -->
                            <div class="upload-row mt-3">
                                <div class="input-wrapper">
                                    <label class="custom-upload">
                                        <input type="file" name="documents[]" onchange="handleFileLabel(this)"
                                            multiple>
                                        <span class="upload-label"><i class="fa fa-upload" aria-hidden="true"></i> Upload
                                            New Documents</span>
                                    </label>
                                </div>
                                <div class="icon-buttons">
                                    <button type="button" class="icon-btn green" onclick="addInput()">
                                        <i class="fa fa-plus text-lg"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-5">
                            <button type="submit" class="btn btn-info mb-0">
                                Update Invoice
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        function addInput() {
            const container = document.getElementById('upload-container');
            const newRow = document.createElement('div');
            newRow.className = 'upload-row mt-2';

            newRow.innerHTML = `
                <div class="input-wrapper">
                    <label class="custom-upload">
                        <input type="file" name="documents[]" onchange="handleFileLabel(this)">
                        <span class="upload-label"><i class="fa fa-upload"></i> Upload</span>
                    </label>
                </div>
                <div class="icon-buttons">
                    <button type="button" class="icon-btn red" onclick="removeInput(this)">
                        <i class="fa fa-times text-lg"></i>
                    </button>
                </div>
            `;

            container.appendChild(newRow);
        }

        function removeInput(button) {
            button.closest('.upload-row').remove();
        }

        function handleFileLabel(input) {
            const label = input.nextElementSibling;
            if (input.files.length > 0) {
                if (input.files.length > 1) {
                    label.textContent = `${input.files.length} files selected`;
                } else {
                    label.textContent = input.files[0].name;
                }
            } else {
                label.innerHTML = '<i class="fa fa-upload"></i> Upload';
            }
        }
    </script>
@endsection
