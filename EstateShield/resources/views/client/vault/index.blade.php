@extends('client.layouts.master')
@section('style')
@endsection
@section('content')
    <div class="container-fluid py-2" style="overflow: hidden;">
        <div class="12">
            <div class="d-lg-flex">
                <div class="row">
                    <div class="col-lg-12 mb-0">
                        <h6 class="mb-0">My Vault</h6>
                        <div class="d-flex">
                            <p class="font-weight-bolder text-xs">My Vault</p>
                            <ul>
                                <li class="text-xs">List</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="ms-auto my-auto mt-lg-0 mt-4">
                    <div class="ms-auto my-auto">
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="row  ">
                        <div class="col-lg-12">
                            <div class="container" style="padding: 0px;">
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs bg-light">
                                    <li class="nav-item">
                                        <a class="nav-link active "
                                            data-text="Document Manager" data-bs-toggle="tab"
                                            href="#documentnanager">Vault</a>
                                    </li>

                                </ul>

                                <!-- Tab panes -->
                                <div class="tab-content">
                                    <!-- Document Manager -->
                                    <div class="tab-pane active"
                                        id="documentnanager">

                                        <ul class="nav nav-tabs bg-light">
                                            <li class="nav-item">
                                                <a class="nav-link active"
                                                    data-bs-toggle="tab" href="#tab_default_1">Supporting Documents</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link "
                                                    data-bs-toggle="tab" href="#tab_default_2">Deliverables</a>
                                            </li>
                                        </ul>

                                        <div class="tab-content px-3 my-3">
                                            <div class="tab-pane active"
                                                id="tab_default_1">
                                                <div class="card p-3">
                                                    <div class="col-lg-12 d-flex justify-content-between">

                                                        <div class="col-lg-8">
                                                            @foreach ($clientDocuments as $document)
                                                                @if ($document->document_type == 1)
                                                                    <div class="d-flex  mt-2 "
                                                                        style="border: 1px solid #efefef;border-radius: 5px;">
                                                                        {{-- <a href="{{getDropboxTemporaryLink($document->file)  }}" --}}
                                                                            <a  href="{{ route('dropbox.force.download', basename($document->file)) }}"
                                                                            rel="tooltip"
                                                                            title="{{ $document->name }}">
                                                                            <div class="d-flex">
                                                                                <span
                                                                                    class="material-symbols-outlined font-weight-bolder flex-grow-1"
                                                                                    style="font-size: 35px;color: #00669E;">
                                                                                    description
                                                                                </span>
                                                                                <h6 class="my-2 mx-3 ">
                                                                                    {{ $document->name ?? '' }}.{{ $document->file_type ?? '' }}
                                                                                </h6>
                                                                            </div>
                                                                        </a>
                                                                        <p class="my-2 text-sm px-6">
                                                                            {{ $document->created_at->format('d-m-Y h:m A') }}
                                                                        </p>
                                                                        <p class="text-xs font-weight-normal mb-0">
                                                                        <div class="dropstart ms-auto pt-2">
                                                                            <a href="javascript:;" class="text-secondary"
                                                                                id="dropdownMarketingCard"
                                                                                data-bs-toggle="dropdown"
                                                                                aria-expanded="false">
                                                                                <i
                                                                                    class="material-icons text-xl">more_vert</i>
                                                                            </a>
                                                                            <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                                                aria-labelledby="dropdownMarketingCard">
                                                                                <li>
                                                                                    <div
                                                                                        class="d-flex align-items-center py-1">
                                                                                        <div class="ms-2">
                                                                                            {{-- <a href="{{getDropboxTemporaryLink($document->file)  }}" --}}
                                                                                                  <a  href="{{ route('dropbox.force.download', basename($document->file)) }}"

                                                                                                rel="tooltip"
                                                                                                title="{{ $document->name }}">
                                                                                                <h6
                                                                                                    class="text-xs font-weight-normal my-auto">
                                                                                                    View
                                                                                                </h6>
                                                                                            </a>
                                                                                        </div>
                                                                                    </div>
                                                                                </li>

                                                                            </ul>
                                                                        </div>
                                                                        </p>
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                        <div class="col-lg-4 px-1">
                                                            <form action="{{ route('client-document.store') }}"
                                                                method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                <input type="hidden" name="document_type"
                                                                    value="1">
                                                                <input type="hidden" name="client_id"
                                                                    value="{{ Auth::id() }}">
                                                                {{-- <input type="hidden" name="case_id"
                                                                    value="{{ $clientCase->id }}"> --}}
                                                                <input type="hidden" name="added_by"
                                                                    value="{{ Auth::id() }}">
                                                                <div class="card align-items-center py-2 "
                                                                    style="margin-left: 18px">

                                                                    <div id="profile-container">
                                                                        <img id="profileImage"
                                                                            src="{{ asset('backend/assets/img/UploadnewFile.png') }}" />

                                                                    </div>

                                                                    <input id="imageUpload" type="file" name="file"
                                                                        required capture>

                                                                    <button type="submit"
                                                                        class="btn btn-ls mt-2   text-white"
                                                                        style="background-color: #00A6FF; text-transform: none; ">

                                                                        <span class=" ">Upload</span></button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane "
                                                id="tab_default_2">
                                                <div class="card p-3">
                                                    <div class="col-lg-12 d-flex justify-content-between">

                                                        <div class="col-lg-8">

                                                            @foreach ($clientDocuments as $document)
                                                                @if ($document->document_type == 3 && $document->is_signed == 1)
                                                                    <div class="d-flex  mt-2 "
                                                                        style="border: 1px solid #efefef;border-radius: 5px;">
                                                                        {{-- <a href="{{getDropboxTemporaryLink($document->file)}}" --}}
                                                                            <a  href="{{ route('dropbox.force.download', basename($document->file)) }}"
                                                                             rel="tooltip"
                                                                            title="{{ $document->name }}">
                                                                            <div class="d-flex">
                                                                                <span
                                                                                    class="material-symbols-outlined font-weight-bolder flex-grow-1"
                                                                                    style="font-size: 35px;color: #00669E;">
                                                                                    description
                                                                                </span>
                                                                                <h6 class="my-2 mx-3 ">
                                                                                    {{ $document->name ?? '' }}.{{ $document->file_type ?? '' }}
                                                                                </h6>
                                                                            </div>
                                                                        </a>
                                                                        <p class="my-2 text-sm px-6">
                                                                            {{ $document->created_at->format('d-m-Y h:m A') }}
                                                                        </p>
                                                                        <p class="text-xs font-weight-normal mb-0">
                                                                        <div class="dropstart ms-auto pt-2">
                                                                            <a href="javascript:;" class="text-secondary"
                                                                                id="dropdownMarketingCard"
                                                                                data-bs-toggle="dropdown"
                                                                                aria-expanded="false">
                                                                                <i
                                                                                    class="material-icons text-xl">more_vert</i>
                                                                            </a>
                                                                            <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                                                aria-labelledby="dropdownMarketingCard">
                                                                                <li>
                                                                                    <div
                                                                                        class="d-flex align-items-center py-1">
                                                                                        <div class="ms-2">
                                                                                            {{-- <a href="{{getDropboxTemporaryLink($document->file)}}" --}}
                                                                                                <a  href="{{ route('dropbox.force.download', basename($document->file)) }}"

                                                                                                rel="tooltip"
                                                                                                title="{{ $document->name }}">
                                                                                                <h6
                                                                                                    class="text-xs font-weight-normal my-auto">
                                                                                                    View
                                                                                                </h6>
                                                                                            </a>
                                                                                        </div>
                                                                                    </div>
                                                                                </li>

                                                                            </ul>
                                                                        </div>
                                                                        </p>
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection
