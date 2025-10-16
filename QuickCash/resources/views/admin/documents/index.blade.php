@extends('layouts.portal.master')
@section('title')
    Documents
@endsection
@section('type')
    Admin
@endsection
@section('style')
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/grey-dashboard.png') }}" alt="Dashboard Icon" />
            </li>
            <li class="breadcrumb-item text-dark">Documents</li>
        </ol>
    </nav>
@endsection
@section('content')
    <div class="container-fluid py-2">

        <div class="card p-4 ">

            <div class="d-lg-flex">
                <div>
                    <h5 class="mb-0">Documents</h5>
                </div>

                <div class="ms-auto">
                    <div>

                        <button type="button" class="btn   mb-0 btn-info"
                            onclick="window.location.href = '{{ route('admin.documents.create') }}'">
                            Upload Document
                        </button>

                    </div>

                </div>
            </div>
            @if (session('success'))
                <div class="alert alert-success mt-3">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-flush" id="products-list">
                    <colgroup>
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                        <col style="width: 50%;">

                    </colgroup>
                    <thead class="thead-light">
                        <tr>
                            <th class="text-dark opacity-9">ID</th>
                            <th class="text-dark opacity-9">DOCUMENT TYPE</th>
                            <th class="text-dark opacity-9">DOCUMENT NAME</th>
                            <th class="text-dark opacity-9">CREATE DATE</th>


                            <th class="text-dark opacity-9">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($documents->count() > 0)
                            @foreach ($documents as $index => $document)
                                <tr>
                                    <td class="text-sm">{{ $index + 1 }}</td>
                                    <td class="text-sm">{{ $document->extension ?? 'N/A' }}</td>
                                    <td class="text-sm">{{ $document->name }}</td>
                                    <td class="text-sm">

                                        {{ $document->created_at ? Carbon\Carbon::parse($document->created_at)->format('m/d/Y') : 'N/A' }}
                                    </td>
                                    <td class="">
                                        <a href="{{ route('admin.documents.edit', $document->id) }}">
                                            <span class="badge bg-success ">
                                                <i class="fa-solid fa-pen text-sm"></i>
                                            </span>
                                        </a>

                                        <span class="badge me-3" style="background-color: #F22C35;">
                                            <i class="fa-solid fa-trash text-sm delete-btn cursor-pointer"
                                                data-id="{{ $document->id }}" data-name="{{ $document->name }}"
                                                data-bs-toggle="modal" data-bs-target="#confirmModal"></i>
                                        </span>

                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="9" class="text-center">No Documents Found</td>
                            </tr>
                        @endif


                    </tbody>

                </table>
            </div>
        </div>
        <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="overflow: hidden; border: none">
                    <div class="d-flex flex-column align-items-center pt-5 pb-3 px-3">
                        <img src="{{ asset('portal/assets/images/delete.png') }}" alt="" class="w-20" />
                        <b class="mb-0 my-4 text-dark" style="font-size: 22px; text-align: center; font-weight: 600;">
                            Are you sure you want to delete<br /> the Document "<span id="documentName"></span>"?
                        </b>
                    </div>
                    <div style="background-color: white; width: 100%"
                        class="d-flex justify-content-center pb-3 my-4 align-items-center gap-2">
                        <button class="mb-0 btn btn-lg btn-outline-danger" style="color: #DF4861;" data-bs-dismiss="modal"
                            id="cancelButton">
                            No
                        </button>
                        <form id="deleteForm" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="mb-0 btn btn-lg bg-info" style="color:#fff;" id="confirmButton">
                                <span id="buttonText">Yes</span>
                                <span id="buttonSpinner" class="spinner-border spinner-border-sm d-none" role="status"
                                    aria-hidden="true"></span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        if (document.getElementById('products-list')) {
            const dataTableSearch = new simpleDatatables.DataTable("#products-list", {
                searchable: true,
                fixedHeight: false,
                perPage: 10
            });
        }
        document.addEventListener("DOMContentLoaded", function() {
            var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            var popoverList = popoverTriggerList.map(function(popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });
        });
        if (document.getElementById('datatable-basic')) {
            const dataTableSearch = new simpleDatatables.DataTable("#datatable-basic", {
                searchable: true,
                fixedHeight: true,
                // perPage: ture
            });
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Set up delete functionality
            const deleteButtons = document.querySelectorAll('.delete-btn');
            const deleteForm = document.getElementById('deleteForm');
            const documentNameSpan = document.getElementById('documentName');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const documentId = this.getAttribute('data-id');
                    const documentName = this.getAttribute('data-name');

                    // Update the modal content
                    documentNameSpan.textContent = documentName;

                    // Set the form action
                    deleteForm.action = `/admin/documents/${documentId}`;
                });
            });

            // Handle form submission
            deleteForm.addEventListener('submit', function(e) {
                e.preventDefault();

                document.getElementById('buttonText').classList.add('d-none');
                document.getElementById('buttonSpinner').classList.remove('d-none');
                document.getElementById('confirmButton').disabled = true;
                document.getElementById('cancelButton').disabled = true;

                fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            _method: 'DELETE'
                        })
                    })
                    .then(response => {
                        if (response.ok) {
                            Toaster.show('Document deleted successfully', {
                                type: 'success',
                                title: '<strong>Success!</strong>',
                                icon: '<i class="fa fa-check"></i>',
                                duration: 5000,
                                dismissible: true,
                                onHide: () => {
                                    window.location.reload();
                                }

                            })


                        } else {
                            response.json().then(data => {
                                Toaster.show(data.message || 'Failed to delete document', {
                                    type: 'error',
                                    title: '<strong>Error!</strong>',
                                    icon: '<i class="fa fa-exclamation-triangle"></i>',
                                    duration: 5000,
                                    dismissible: true
                                })

                            });
                            resetButtonState();
                        }
                    })
                    .catch(error => {
                        Toaster.show(error.message || 'Failed to delete document', {
                            type: 'error',
                            title: '<strong>Error!</strong>',
                            icon: '<i class="fa fa-exclamation-triangle"></i>',
                            duration: 5000,
                            dismissible: true
                        })
                        resetButtonState();
                    });
            });
        });

        function resetButtonState() {
            document.getElementById('buttonText').classList.remove('d-none');
            document.getElementById('buttonSpinner').classList.add('d-none');
            document.getElementById('confirmButton').disabled = false;
            document.getElementById('cancelButton').disabled = false;
        }
    </script>
@endsection
