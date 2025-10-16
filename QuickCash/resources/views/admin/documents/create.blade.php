@extends('layouts.portal.master')
@section('title')
    Add Document
@endsection
@section('type')
    Admin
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
                <img src="{{ asset('portal/assets/images/grey-dashboard.png') }}" alt="Dashboard Icon" />
            </li>
            <li class="breadcrumb-item text-dark">Add Document</li>
        </ol>
    </nav>
@endsection
@section('content')
    <div class="container-fluid py-2">
        <div class="card p-4 ">
            <div style='
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                background-image: url("{{ asset('portal/assets/images/Rectangle.png') }}");
                background-size: cover; background-repeat: no-repeat; border-radius: 20px; padding: 2rem 3rem; '
                class="responsive-container  ">
                <!-- Text Content -->
                <div style="flex: 1;min-width: 260px">
                    <h6 style="font-size: 1.2rem; font-weight: 600;">
                        <a href="document.html" class="text-white"> <i class="fa-solid  fa-arrow-left"></i> Upload
                            Document</a>
                    </h6>
                </div>
            </div>
            <div class="card mt-3" style="border: 1px solid #DBDBDD;">
                <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row p-3">
                        <h5>Document Details</h5>

                        <!-- Display general form errors -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row mt-2">
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <label class="form-label opacity-9">Document Name</label>
                                <div class="input-group">
                                    <input id="document_name" name="document_name"
                                        class="form-control @error('document_name') is-invalid @enderror" type="text"
                                        placeholder="Document Name" value="{{ old('document_name') }}" required>
                                    @error('document_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label opacity-9">Create Date</label>
                                <div class="input-group">
                                    <input id="create_date" name="create_date"
                                        class="form-control @error('create_date') is-invalid @enderror" type="date"
                                        value="{{ old('create_date') }}" required>
                                    @error('create_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div id="upload-container">
                            <label class="form-label opacity-9 mt-3 mb-0">Attach Documents</label>
                            @error('files')
                                <div class="text-danger small mb-2">{{ $message }}</div>
                            @enderror
                            @error('files.*')
                                <div class="text-danger small mb-2">{{ $message }}</div>
                            @enderror

                            <div class="col-md-12">
                                <div class="upload-row">
                                    <div class="input-wrapper">
                                        <label class="custom-upload">
                                            <input type="file" name="files[]" onchange="handleFileLabel(this)" required>
                                            <span class="upload-label"><i class="fa fa-upload" aria-hidden="true"></i>
                                                Upload</span>
                                        </label>
                                    </div>
                                    <div class="icon-buttons">
                                        <button type="button" class="icon-btn red" onclick="removeInput(this)">
                                            <i class="fa fa-times text-lg"></i>
                                        </button>
                                        <button type="button" class="icon-btn green" onclick="addInput()">
                                            <i class="fa fa-plus text-lg"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-5">
                            <button type="submit" class="btn mb-0 btn-info">
                                Upload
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
            const rows = container.querySelectorAll('.upload-row');

            // Only allow up to 5 files
            if (rows.length >= 5) {
                alert('Maximum 5 files allowed');
                return;
            }

            const row = document.createElement('div');
            row.className = 'upload-row';

            row.innerHTML = `
        <div class="input-wrapper">
            <label class="custom-upload">
                <input type="file" name="files[]" onchange="handleFileLabel(this)" required>
                <span class="upload-label"><i class="fa fa-upload" aria-hidden="true"></i> Upload</span>
            </label>
        </div>
        <div class="icon-buttons">
            <button type="button" class="icon-btn red" onclick="removeInput(this)"><i class="fa fa-times text-lg"></i></button>
            <button type="button" class="icon-btn green" onclick="addInput()"><i class="fa fa-plus text-lg"></i></button>
        </div>
    `;

            // Hide old "+" buttons
            const addButtons = container.querySelectorAll('.icon-btn.green');
            addButtons.forEach(btn => btn.style.display = 'none');

            container.appendChild(row);
        }

        function removeInput(btn) {
            const row = btn.closest('.upload-row');
            const container = document.getElementById('upload-container');
            container.removeChild(row);

            // Show "+" on the last row only
            const rows = container.querySelectorAll('.upload-row');
            if (rows.length > 0) {
                const lastRow = rows[rows.length - 1];
                const plusBtn = lastRow.querySelector('.icon-btn.green');
                if (plusBtn) plusBtn.style.display = 'inline-block';
            }
        }

        function handleFileLabel(input) {
            const label = input.nextElementSibling;
            if (input.files.length > 0) {
                label.textContent = input.files[0].name;
            } else {
                label.textContent = '⬆ Upload';
            }
        }
    </script>
@endsection
