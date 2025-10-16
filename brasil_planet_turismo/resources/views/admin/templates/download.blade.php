@extends('layout.portal.master')
@section('title')
    Dashboard
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Dashboard
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/dashboard-grey-icon.png') }}" alt="Dashboard Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.dashboard') }}">Download Template</a></li>
        </ol>
        <h6 class="mt-0">Download Template</h6>
    </nav>
@endsection
@section('style')
@endsection

@section('content')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <nav class="navbar navbar-main navbar-expand-lg position-sticky shadow-none z-index-sticky" id="navbarBlur" data-scroll="true">
            <div class="container-fluid py-1 px-3 d-flex justify-content-between align-items-center gap-2 flex-wrap">
                <div class="d-flex gap-2 align-items-center">
                    <a href="{{ route('admin.template') }}" style="margin-top: 5px">
                        <i class="bi bi-arrow-left-short" style="font-size: 32px; color: #445573"></i>
                    </a>
                    <h5 class="mb-0">Templates</h5>
                </div>

                <div>
                    <button class="btn mb-0" style="background-color: #2E5492; color: white;" onclick="downloadTemplate()">
                        <i class="fas fa-solid fa-download me-1"></i>
                        Download
                    </button>
                </div>

            </div>
        </nav>

        <div class="container-fluid py-4" id="template">
            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; background-image: url('{{ asset('portal/assets/images/welcome-bg.png') }}'); background-size: cover; background-position: center; background-repeat: no-repeat; border-radius: 20px; overflow: hidden; "
                class="responsive-container mb-3">
                <div style="flex: 1 1 50%;" class="custom-welcome-content">
                    <h4 style="font-size: 1.8rem; margin-bottom: 1rem; color: white">
                        BRAZIL THE GREAT ADVENTURE
                    </h4>
                    <p style="font-size: 1rem; line-height: 1.6; margin-bottom: 0; color: white; ">
                        Standard
                    </p>
                    <p style="font-size: 1rem; line-height: 1.6; margin-bottom: 0; color: white; ">
                        Double Room
                    </p>
                </div>

                <img src="{{ asset('portal/assets/images/welcome.png') }}" alt="Welcome Image" class="responsive-image" style="flex: 1 1 40%; max-width: 300px; height: auto; object-fit: contain; position: absolute; right: 0; " />
            </div>

            <div class="row">
                <div class="card mt-3">
                    <div class="card-body pt-0">
                        <div class="table-responsive custom-table-header" style="overflow-y: hidden">
                            <table class="table table-flush" id="datatable-basic">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder w-15 opacity-7">
                                            DAYS
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder w-15 opacity-7">
                                            SERVICES & HOTELS
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder w-15 opacity-7">
                                            OUR COST PRICE
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder w-15 opacity-7">
                                            CUSTOMER PRICE
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder w-15 opacity-7">
                                            VOUCHER TEXT
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            EXTENDED TEXT DESCRIPTION
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="custom-striped-table">
                                    @php
                                        $total_price = $customer_price = 0;
                                    @endphp
                                    @foreach ($template->services as $index => $service)
                                        @php $total_price +=$service->service_price @endphp
                                        <tr>
                                            <td class="text-sm font-weight-normal">
                                                {{ Carbon\carbon::parse($service->service_date)->format('Y-m-d') }}
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                {{ $service->service->service_name }}
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                {{ number_format($service->service_price, 2) }}
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                -
                                            </td>
                                            <td class="text-sm font-weight-normal">{{ $service->service_voucher_text }}</td>
                                            <td class="text-sm font-weight-normal">
                                                @foreach ($service->descriptions as $description)
                                                    {{ $description->description }}<br>
                                                @endforeach
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tr class="custom-total-row">
                                        <td class="text-sm font-weight-normal">
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            <h4>Totals</h4>
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            {{ number_format($total_price, 2) }}
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            -
                                        </td>
                                        <td class="text-sm font-weight-normal"></td>
                                        <td class="text-sm font-weight-normal"></td>
                                    </tr>
                                    <tr class="custom-total-row">
                                        <td class="text-sm font-weight-normal">
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            Total Price in Reals
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            R$ -
                                        </td>
                                        <td class="text-sm font-weight-normal"></td>
                                        <td class="text-sm font-weight-normal"></td>
                                    </tr>
                                    <tr class="custom-total-row">
                                        <td class="text-sm font-weight-normal">
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                        </td>
                                        <td class="text-sm font-weight-normal" style="color: #D4213C;">
                                            Price Per Person in Reals
                                        </td>
                                        <td class="text-sm font-weight-normal" style="color: #2E96DA;">
                                            R$ -
                                        </td>
                                        <td class="text-sm font-weight-normal"></td>
                                        <td class="text-sm font-weight-normal"></td>
                                    </tr>
                                    <tr class="custom-total-row">
                                        <td class="text-sm font-weight-normal">
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                        </td>
                                        <td class="text-sm font-weight-normal" style="color: #D4213C;">
                                            Price Per Person in €
                                        </td>
                                        <td class="text-sm font-weight-normal" style="color: #D4213C;">
                                            € -
                                        </td>
                                        <td class="text-sm font-weight-normal"></td>
                                        <td class="text-sm font-weight-normal"></td>
                                    </tr>
                                    <tr class="custom-total-row">
                                        <td class="text-sm font-weight-normal">
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                        </td>
                                        <td class="text-sm font-weight-normal" style="color: #66C28B;">
                                            Price Per Person in $
                                        </td>
                                        <td class="text-sm font-weight-normal" style="color: #66C28B;">
                                            $ -
                                        </td>
                                        <td class="text-sm font-weight-normal"></td>
                                        <td class="text-sm font-weight-normal"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>
@endsection

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadTemplate() {
            const element = document.getElementById('template');

            const opt = {
                margin: 0.5,
                filename: 'template.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2
                },
                jsPDF: {
                    unit: 'in',
                    format: 'letter',
                    orientation: 'portrait'
                }
            };

            html2pdf().set(opt).from(element).save();
        }
    </script>
@endsection
