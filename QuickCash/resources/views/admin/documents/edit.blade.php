@extends('layouts.portal.master')
@section('title')
    Edit Document
@endsection
@section('type')
    Admin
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

        .file-preview {
            margin-top: 10px;
            padding: 10px;
            border: 1px solid #eee;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/grey-dashboard.png') }}" alt="Dashboard Icon" />
            </li>
            <li class="breadcrumb-item text-dark">Edit Document</li>
        </ol>
    </nav>
@endsection
@section('content')
    <div class="container-fluid py-2">
        <div class="card p-4">
            <div style="
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                background-image: url('../assets/images/Rectangle.png');
                background-size: cover;
                background-repeat: no-repeat;
                border-radius: 20px;
                padding: 2rem 3rem;
              "
                class="responsive-container">
                <div style="flex: 1;min-width: 260px">
                    <h6 style="font-size: 1.2rem; font-weight: 600;">
                        <a href="{{ route('admin.documents.index') }}" class="text-white">
                            <i class="fa-solid fa-arrow-left"></i> Back to Documents
                        </a>
                    </h6>
                </div>
            </div>
            <div class="card mt-3" style="border: 1px solid #DBDBDD;">
                <form action="{{ route('admin.documents.update', $document->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row p-3">
                        <h5>Edit Document</h5>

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
                                        value="{{ old('document_name', $document->name) }}" required>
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
                                        value="{{ old('create_date', $document->created_at->format('Y-m-d')) }}" required>
                                    @error('create_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="form-label opacity-9">Current Document</label>
                            <div class="file-preview">
                                <i class="fas fa-file-{{ $document->extension === 'pdf' ? 'pdf' : 'word' }} me-2"></i>
                                {{ $document->name }}.{{ $document->extension }}
                                @php
                                    $storagePath = str_replace('storage/', '', $document->path);
                                @endphp
                                <a href="{{ Storage::url($storagePath) }}" target="_blank" class="ms-2">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </div>
                        </div>

                        <div id="upload-container" class="mt-3">
                            <label class="form-label opacity-9 mb-0">Replace Document (Optional)</label>
                            @error('file')
                                <div class="text-danger small mb-2">{{ $message }}</div>
                            @enderror

                            <div class="col-md-12">
                                <div class="upload-row">
                                    <div class="input-wrapper">
                                        <label class="custom-upload">
                                            <input type="file" name="file" onchange="handleFileLabel(this)">
                                            <span class="upload-label"><i class="fa fa-upload" aria-hidden="true"></i>
                                                Choose File</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-5">
                            {{-- <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                data-bs-target="#deleteModal">
                                <i class="fas fa-trash me-1"></i> Delete
                            </button> --}}
                            <button type="submit" class="btn btn-info">
                                <i class="fas fa-save me-1"></i> Update Document
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="overflow: hidden; border: none">
                <div class="d-flex flex-column align-items-center pt-5 pb-3 px-3">
                    <img src="{{ asset('portal/assets/images/delete.png') }}" alt="" class="w-20" />
                    <b class="mb-0 my-4 text-dark" style="font-size: 22px; text-align: center; font-weight: 600;">
                        Are you sure you want to delete<br /> the Document "{{ $document->name }}"
                    </b>
                </div>
                <div style="background-color: white; width: 100%"
                    class="d-flex justify-content-center pb-3 my-4 align-items-center gap-2">
                    <button class="mb-0 btn btn-lg btn-outline-danger" style="color: #DF4861;" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <form action="{{ route('admin.documents.destroy', $document->id) }}" method="POST"
                        style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="mb-0 btn btn-lg bg-info" style="color:#fff;">
                            Confirm Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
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
