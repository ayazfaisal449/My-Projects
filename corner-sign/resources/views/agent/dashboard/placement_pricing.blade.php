@extends('agent.layout.master')
@section('title')
    Placement Pricing
@endsection
@section('type')
    Agent
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm text-dark font-weight-bold" aria-current="page">Placement Pricing</li>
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

        .tabbable-line>.nav-tabs {
            border: none;
            margin: 0;
        }

        .tabbable-line>.nav-tabs>li {
            margin: 13px;
        }

        .tabbable-line>.nav-tabs>li>a {
            border: 0;
            margin-right: 0;
            color: #737373;
        }

        .tabbable-line>.nav-tabs>li>a>i {
            color: #a6a6a6;
        }

        .tabbable-line>.nav-tabs>li.open>a,
        .tabbable-line>.nav-tabs>li:hover>a {
            border: 0;
            background: none !important;
            color: #2E5069;
        }

        .tabbable-line>.nav-tabs>li.open>a>i,
        .tabbable-line>.nav-tabs>li:hover>a>i {
            color: #a6a6a6;
        }

        .tabbable-line>.nav-tabs>li.open .dropdown-menu,
        .tabbable-line>.nav-tabs>li:hover .dropdown-menu {
            margin-top: 0;
        }

        .tabbable-line>.nav-tabs>li.active {
            border-bottom: 4px solid #2E5069;
            position: relative;
        }

        .tabbable-line>.nav-tabs>li.active>a {
            border: 0;
            color: #2E5069;
            font-weight: bolder !important;

        }

        .tabbable-line>.nav-tabs>li.active>a>i {
            color: #404040;
        }

        .tabbable-line>.tab-content {
            margin-top: -3px;
            background-color: #fff;
            border: 0;
            border-top: 1px solid #eee;
        }

        .portlet .tabbable-line>.tab-content {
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
                <h5>Placement Pricing</h5>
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
                        <div class="table-responsive mt-0 mb-3">
                            <table class="table table-flush" id="drivers-table">
                                <thead style="background-color: #E9EDF0;">
                                    <tr>
                                        <th class="text-dark opacity-9 w-5">ID</th>
                                        <th class="text-dark opacity-9 w-10">No of Signs</th>
                                        <th class="text-dark opacity-9 w-10">Placement Pricing</th>
                                        {{-- update --}}
                                        {{-- <th class="text-dark opacity-9 w-7">Driver's Pay / Full Service</th>
                                        <th class="text-dark opacity-9 w-7">Pickup Only Pay</th>
                                        <th class="text-dark opacity-9 w-7">Dropoff Only Pay</th>
                                        <th class="text-dark opacity-9 w-7">All Asset Gross</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($placementPricings as $key => $placementPricing)
                                        <tr>
                                            <td class="text-xs text-secondary">
                                                ID-{{ str_pad($key + 1, 3, '0', STR_PAD_LEFT) }}</td>
                                            <td class="text-xs text-secondary">
                                                {{ $placementPricing->no_of_signs_start ?? 0 }}-{{ $placementPricing->no_of_signs_end ?? 0 }}
                                            </td>
                                            <td class="text-xs text-secondary">${{ $placementPricing->total_cost ?? 0 }}
                                            </td>
                                            {{-- Update --}}
                                            {{-- <td class="text-xs">
                                                ${{ $placementPricing->drivers_pay ?? 0.0 }}
                                            </td>
                                            <td class="text-xs">
                                                @php($pickupOnlyPay = $placementPricing->drivers_pay > 0 ? $placementPricing->drivers_pay / 2 : 0.0)
                                                ${{ number_format($pickupOnlyPay, 2) ?? 0.0 }}
                                            </td>
                                            <td class="text-xs">
                                                @php($dropoffOnlyPay = $placementPricing->drivers_pay > 0 ? $placementPricing->drivers_pay / 2 : 0.0)
                                                ${{ number_format($dropoffOnlyPay, 2) ?? 0.0 }}
                                            </td>
                                            <td class="text-xs">
                                                @php($allAssetGross = $placementPricing->total_cost - ($pickupOnlyPay + $dropoffOnlyPay))
                                                ${{ number_format($allAssetGross, 2) ?? 0.0 }}
                                            </td> --}}
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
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
        /*----------- DataTable Start -----------*/

        // Initialize the DataTable
        const dataTableSearch = new simpleDatatables.DataTable("#drivers-table", {
            searchable: true,
            fixedHeight: false,
            perPage: 10,
            labels: {
                placeholder: "Search...", // Default search placeholder text
                perPage: "{select} entries per page", // Entries per page dropdown text
                noRows: `<div style="text-align: center;">
                            <img src="{{ asset('portal/assets/img/no-data-found.png') }}" alt="No Data Available" style="width: 200px; height: auto; margin: 20px 0;" />
                            <br />
                            <p class="font-weight-bold">No entries found</p>
                        </div> `, // Shown when there are no rows
                info: "Showing {start} to {end} of {rows} entries" // Table info text
            }
        });

        // Search Box Functionality
        document.getElementById('dataTableSearchBox').addEventListener('input', function(e) {
            dataTableSearch.search(e.target.value); // Perform the search
        });
        /*----------- DataTable End -----------*/

        /*----------- Removed Data Start -----------*/
        $(document).on('click', '.delete-info', function(e) {
            let removedClass = $(this).attr('data-removed-class');
            let actionURL = $(this).attr('data-action-url');
            //let removedName = $(this).attr('data-removed-name');

            $('.removed-data').attr('data-removed-class', removedClass);
            $('.removed-data').attr('data-action-url', actionURL);
            //$('.removed-item-name').html(removedName);
            $('#deleteInfoModal').modal('show');
        });
        $(document).on('click', '.removed-data', function(e) {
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
