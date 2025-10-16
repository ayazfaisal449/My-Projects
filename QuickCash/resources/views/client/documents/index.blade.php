@extends('layouts.portal.master')
@section('title')
    Documents
@endsection
@section('type')
    Client
@endsection
@section('style')
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/order-grey-icon.png') }}" alt="Dashboard Icon" />
            </li>
            <li class="breadcrumb-item text-dark ">Documents</li>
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
            </div>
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
                        @if ($documents->isEmpty())
                            <tr>
                                <td colspan="5" class="text-center text-muted">No documents found.</td>
                            </tr>
                        @else
                            @foreach ($documents as $index => $document)
                                <tr>
                                    <td class="text-sm">{{ $index + 1 }}</td>
                                    <td class="text-sm">{{ $document->extension ?? 'N/A' }}</td>
                                    <td class="text-sm">{{ $document->name }}</td>
                                    <td class="text-sm">

                                        {{ $document->created_at ? Carbon\Carbon::parse($document->created_at)->format('m/d/Y') : 'N/A' }}
                                    </td>
                                    <td class="">
                                        <a href="{{ route('client.documents.download', $document->id) }}">
                                            <span class="badge bg-warning">
                                                <i class="fa-solid fa-download text-sm"></i>
                                            </span>
                                        </a>
                                        <a href="{{ route('client.documents.view', $document->id) }}" target="_blank">
                                            <span class="badge bg-info m">
                                                <i class="fa fa-eye text-sm"></i>
                                            </span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @endif


                    </tbody>

                </table>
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
        if (document.querySelector('.datetimepicker')) {
            flatpickr('.datetimepicker', {
                allowInput: true
            }); // flatpickr
        }
    </script>
@endsection
