@extends("admin.layout.master")
@section('title')
    Drivers
@endsection
@section('type')
    Super Admin
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm text-dark font-weight-bold" aria-current="page">Drivers</li>
        </ol>
    </nav>
@endsection
@section('style')
    <style>
        .avatar-edit {
            position: relative;
            right: 0;
            bottom: 0;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            z-index: 1;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .avatar-profile {
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            border-radius: 50rem;
            height: 90px;
            width: 90px;
            transition: all .2s ease-in-out;
        }

        .avatar-edit input {
            display: none;
        }

        .avatar-edit label {
            display: inline-block;
            width: 150%;
            height: 150%;
            margin-left: 140px;
            margin-top: -15px;
            position: absolute;
            z-index: 1;
            cursor: pointer;
            background: url("{{ asset('portal/assets/img/camera.svg') }}") center center no-repeat;
            background-size: 128%;
        }

        .tabbable-panel {
            border: 1px solid #eee;
            padding: 10px;
        }

        .tabbable-line > .nav-tabs {
            border: none;
            margin: 0;
        }

        .tabbable-line > .nav-tabs > li {
            margin: 13px;
        }

        .tabbable-line > .nav-tabs > li > a {
            border: 0;
            margin-right: 0;
            color: #737373;
        }

        .tabbable-line > .nav-tabs > li > a > i {
            color: #a6a6a6;
        }

        .tabbable-line > .nav-tabs > li.open > a,
        .tabbable-line > .nav-tabs > li:hover > a {
            border: 0;
            background: none !important;
            color: #2E5069;
        }

        .tabbable-line > .nav-tabs > li.open > a > i,
        .tabbable-line > .nav-tabs > li:hover > a > i {
            color: #a6a6a6;
        }

        .tabbable-line > .nav-tabs > li.open .dropdown-menu,
        .tabbable-line > .nav-tabs > li:hover .dropdown-menu {
            margin-top: 0;
        }

        .tabbable-line > .nav-tabs > li.active {
            border-bottom: 4px solid #2E5069;
            position: relative;
        }

        .tabbable-line > .nav-tabs > li.active > a {
            border: 0;
            color: #2E5069;
            font-weight: bolder !important;

        }

        .tabbable-line > .nav-tabs > li.active > a > i {
            color: #404040;
        }

        .tabbable-line > .tab-content {
            margin-top: -3px;
            background-color: #fff;
            border: 0;
            border-top: 1px solid #eee;
        }

        .portlet .tabbable-line > .tab-content {
            padding-bottom: 0;
        }

        /* Upload area styles */
        .upload-area {
            display: flex;
            justify-content: center;
            align-items: center;
            border: 2px dashed #b7b7b7;
            border-radius: 8px;
            height: 150px;
            background-color: #f9f9f9;
            cursor: pointer;
            text-align: center;
            color: #6c757d;
            transition: background-color 0.3s ease;
        }

        .upload-area:hover {
            background-color: #f1f1f1;
        }

        .upload-icon {
            font-size: 24px;
        }

        .upload-icon p {
            margin: 10px 0 0;
        }

        /* Hide file input */
        .file-input {
            display: none;
        }

        /* Preview section */
        .preview-area {
            margin-top: 16px;
            text-align: center;
        }

        .preview-area h4 {
            margin-bottom: 8px;
            font-size: 16px;
            color: #333;
        }

        #preview-image {
            max-width: 100%;
            max-height: 300px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-top: 8px;
        }

        /*//Datatable Search Hide//*/
        input.dataTable-input {
            display: none !important;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row mb-3 mx-3">
            <div class="d-lg-flex">
                <h5>Drivers</h5>
                <div class="ms-auto">
                    <div class="">
                        <div class="input-group">
                            <span class="input-group-text text-body"><i class="fas fa-search" aria-hidden="true"></i></span>
                            <input type="text" id="dataTableSearchBox" class="form-control" placeholder="Type here...">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mx-2" style="border-radius: 10%;box-shadow:none; ">
            <div class="tabbable-line">
                <div class="card p-3">
                    <div class="p-0 me-0 border-radius-lg">
                        <div class="table-responsive mt-4 mb-3">
                            <table class="table table-flush" id="drivers-table">
                                <thead style="background-color: #E9EDF0;">
                                <tr>
                                    <th class="text-dark opacity-9 w-5">ID</th>
                                    <th class="text-dark opacity-9 w-7">Driver Name</th>
                                    <th class="text-dark opacity-9 w-10">Email</th>
                                    <th class="text-dark opacity-9 w-5">Phone Number</th>
                                    <th class="text-dark opacity-9 w-7">SSN</th>
                                    <th class="text-dark opacity-9 w-7">Status</th>
                                    <th class="text-dark opacity-9 w-10">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($drivers as $key=>$driver)
                                    @php($driver_no = $key+1)
                                    <tr class="remove_driver_no_{{ $driver_no }}">
                                        <td class="text-xs text-secondary">ID-{{ $driver->id ?? '000' }}</td>
                                        <td>
                                            <div class="d-flex py-1">
                                                <div>
                                                    <img src="{{ $driver->getUserPic() }}" class="avatar rounded-circle me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <p class="text-xs text-secondary mb-0">{{ $driver->full_name ?? '-' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-xs text-secondary">{{ $driver->email ?? '-' }}</td>
                                        <td class="text-xs text-secondary">{{ $driver->userDetailInfo?->phone_number ?? '-' }}</td>
                                        <td class="text-xs text-secondary">{{ $driver->userDetailInfo?->ssn ?? '-' }}</td>
                                        <td class="text-xs text-secondary">
                                            <span class="rounded-pill badge me-2 {{ $driver->status == 'Active' ? 'badge-success' : 'badge-danger' }}">{{ $driver->status ?? '-' }}</span>
                                        </td>
                                        <td class="text-xs text-secondary">
                                            <span class="cursor-pointer delete-info"
                                              data-removed-class="remove_driver_no_{{ $driver_no ?? '' }}"
                                              data-action-url="{{ route('admin.drivers.delete', Crypt::encrypt($driver->id)) }}">
                                                <img alt="icon" src="{{ asset('portal/assets/img/delete-svgrepo-com.png') }}"/>
                                            </span>
                                            <a href="{{ route('admin.drivers.detail', Crypt::encrypt($driver->id)) }}">
                                                <img src="{{ asset('portal/assets/img/delete-svgrepo-com-1.png') }}" class="mx-1" alt="icon"/>
                                            </a>
                                            <a href="{{ route('admin.drivers.edit', Crypt::encrypt($driver->id)) }}">
                                                <img src="{{ asset('portal/assets/img/delete-svgrepo-com-2.png') }}" alt="icon"/>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="deleteInfoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="deleteInfoModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered " role="document" style="">
                <div class="modal-content">
                    <div class="modal-body p-5">
                        <div class="d-flex justify-content-center">
                            <img src="{{ asset('portal/assets/img/Path 79277.png') }}" alt="icon"/>
                        </div>
                        <div class="text-center">
                            <h3>Are you sure?</h3>
                            <p class="text-dark font-weight-bold">You won't be able to revert this!</p>
                        </div>
                        <div class="conformation">
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button" class="btn btn-primary float-end btn-md mt-3 mb-0 text-white removed-data">
                                    <div id="removedData-loader" class="d-none">
                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    </div>
                                    <span>YES DELETE IT</span>
                                </button>
                                <button type="button" class="btn btn-danger float-end btn-md mt-3 mb-0 text-white" data-bs-dismiss="modal" aria-label="Close">
                                    <span>CANCEL</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('portal/assets/js/plugins/datatables.js') }}"></script>
    <script>
        // Initialize the DataTable
        const dataTableSearch = new simpleDatatables.DataTable("#drivers-table", {
            searchable: true,
            fixedHeight: false,
            perPageSelect: false
        });

        // Search Box Functionality
        document.getElementById('dataTableSearchBox').addEventListener('input', function (e) {
            dataTableSearch.search(e.target.value); // Perform the search
        });

        /*----------- Removed Data Start -----------*/
        $(document).on('click', '.delete-info', function (e) {
            let removedClass = $(this).attr('data-removed-class');
            let actionURL = $(this).attr('data-action-url');
            //let removedName = $(this).attr('data-removed-name');

            $('.removed-data').attr('data-removed-class', removedClass);
            $('.removed-data').attr('data-action-url', actionURL);
            //$('.removed-item-name').html(removedName);
            $('#deleteInfoModal').modal('show');
        });
        $(document).on('click', '.removed-data', function (e) {
            let actionType = 'delete';
            let loaderId = 'removedData-loader';
            let closedModalId = 'deleteInfoModal';
            let removedClass = $(this).attr('data-removed-class');
            let actionURL = $(this).attr('data-action-url');
            let processData = {
                "_token": "{{ csrf_token() }}",
            };

            removeInfo(actionURL, actionType, processData, removedClass, closedModalId, loaderId);
        });
        /*----------- Removed Data End -----------*/
    </script>
@endsection
