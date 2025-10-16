@extends('admin.layouts.app-auth') @section('content')
<main class="main-content mt-0 px-5">
    <h3 class="text-center text-success">Payroll Setup Guide</h3>
    <form id="payrollSetupForm" action="{{ route('payschedule.store',['company_id' => request()->company_id]) }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $paySchedule != null ? $paySchedule->id : 0 }}">
        <div class="min-vh-60 m-3 border-radius-xl bg-lightgreen shadow">
            <div class="row">
                <div class="col-md-8 col-sm-12 p-6">
                    <h3 class="mb-3">
                        Have you Paid Employees In {{date('Y')}}?
                    </h3>
                    <small>Answer yes if you, any of your accountants or a previous owner of bussiness has paid employees.</small>
                    <div class="row my-4">
                        <div class="col-md-3 col-sm-12 p-2">
                            <input type="radio" @if($paySchedule != null && $paySchedule->have_paid == '1') checked @elseif($paySchedule == null) checked @else  @endif name="have_paid" class="d-none radio-container" id="yes_option" value="1" />
                            <label class="btn text-center text-success px-5 py-1 vh-90 bg-white custom-button border @if($paySchedule != null && $paySchedule->have_paid == '1') border-success @elseif($paySchedule == null) border-success @else  @endif" for="yes_option">
                                <svg xmlns="http://www.w3.org/2000/svg" width="30.488" height="23.368" viewBox="0 0 30.488 23.368" class="mt-5">
                                    <path
                                        id="Yes"
                                        d="M31.488,6.965A1.821,1.821,0,0,1,30.938,8.3L16.7,22.543l-2.675,2.675a1.9,1.9,0,0,1-2.675,0L8.671,22.543,1.551,15.423a1.9,1.9,0,0,1,0-2.675l2.675-2.675a1.821,1.821,0,0,1,1.338-.551,1.821,1.821,0,0,1,1.338.551l5.783,5.8,12.9-12.923a1.9,1.9,0,0,1,2.675,0l2.675,2.675A1.82,1.82,0,0,1,31.488,6.965Z"
                                        transform="translate(-1 -2.401)"
                                        fill="green"
                                    />
                                </svg>
                                <br />
                                <p class="mt-4 mx-4 mb-1 fw-bold">Yes</p>
                            </label>
                        </div>
                        <div class="col-md-3 col-sm-12 p-2 mx-3">
                            <input type="radio" @if($paySchedule != null && $paySchedule->have_paid == '0') checked  @endif name="have_paid" class="d-none radio-container" id="no_option" value="0" />
                            <label class="btn text-center text-danger px-5 py-1 vh-90 bg-white custom-button @if($paySchedule != null && $paySchedule->have_paid == '0') border border-success  @endif" for="no_option">
                                <svg xmlns="http://www.w3.org/2000/svg" width="21.555" height="21.675" viewBox="0 0 21.555 21.675" class="mt-5">
                                    <path
                                        id="No"
                                        d="M21.209,17.838l6.623-6.623a2.328,2.328,0,0,0,0-3.372h0A2.058,2.058,0,0,0,26.267,7a2.377,2.377,0,0,0-1.686.723l-6.743,6.743L11.215,7.843a2.327,2.327,0,0,0-3.372,0A2.107,2.107,0,0,0,7,9.529a2.186,2.186,0,0,0,.723,1.686l6.623,6.623L7.723,24.461A3.046,3.046,0,0,0,7,26.267a2.384,2.384,0,0,0,4.094,1.686l6.623-6.623,6.623,6.623a2.384,2.384,0,0,0,3.372-3.372Z"
                                        transform="translate(-7 -7)"
                                        fill="#e54848"
                                    />
                                </svg>
                                <br />
                                <p class="mt-4 mx-4 mb-1 fw-bold">No</p>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="min-vh-60 m-3 border-radius-xl bg-lightgreen shadow">
            <div class="row">
                <div class="col-md-8 col-sm-12 p-6">
                    <h3 class="mb-3">
                        What Frequency Do you want to set?
                    </h3>
                    <small class="my-3">Select the payroll Frequency.</small>
                    <div class="row">
                        <div class="col-md-3 col-sm-6 p-3">
                            <input type="radio" @if($paySchedule != null && $paySchedule->payroll_frequency == 'weekly') checked @elseif($paySchedule == null) checked @else  @endif name="payroll_frequency" class="d-none" id="weekly" value="weekly" />
                            <label class="card text-center text-success px-4 py-1 vh-90 bg-white border custom-radio-button border @if($paySchedule != null && $paySchedule->payroll_frequency == 'weekly') border-success @elseif($paySchedule == null) border-success @else  @endif" for="weekly">
                                <div class="d-flex justify-content-center align-items-center flex-column mt-3 mb-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="35%" height="35%" viewBox="0 0 79.873 76.898" class="mt-3 d-none">
                                        <g id="calendar-grey" transform="translate(-65.1 -98.2)">
                                            <path
                                                id="Path_45964"
                                                data-name="Path 45964"
                                                d="M134.06,171h-9.639a2.789,2.789,0,0,0,0,5.577h9.639a5.171,5.171,0,0,1,5.335,4.964v3.932H70.686v-3.932a5.159,5.159,0,0,1,5.335-4.964H86.284a2.789,2.789,0,1,0,0-5.577H76.012A10.747,10.747,0,0,0,65.1,181.541v49.05a10.747,10.747,0,0,0,10.912,10.541H134.06a10.747,10.747,0,0,0,10.912-10.541V181.55A10.749,10.749,0,0,0,134.06,171Zm0,64.564H76.012a5.171,5.171,0,0,1-5.335-4.964V191.059h68.709V230.6A5.151,5.151,0,0,1,134.06,235.564Z"
                                                transform="translate(0 -66.033)"
                                                fill="#d6d6d6"
                                            />
                                            <path
                                                id="Path_45965"
                                                data-name="Path 45965"
                                                d="M357.258,109.252a2.787,2.787,0,0,0-3.318.66,8.487,8.487,0,0,1-.372-2.612,8.378,8.378,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.454,9.109,5.856,9.109c1.915,0,3.625-1.246,4.685-3.411A2.794,2.794,0,0,0,357.258,109.252Zm17.5.13a2.787,2.787,0,0,0-3.318.66,8.488,8.488,0,0,1-.372-2.612,8.377,8.377,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.463,9.091,5.865,9.091c1.915,0,3.625-1.246,4.685-3.411A2.806,2.806,0,0,0,374.761,109.382Z"
                                                transform="translate(-256.604)"
                                                fill="#d6d6d6"
                                            />
                                            <path
                                                id="Path_45966"
                                                data-name="Path 45966"
                                                d="M219.736,514.5H173.289a2.789,2.789,0,1,0,0,5.577h46.448a2.789,2.789,0,1,0,0-5.577Zm-2.956,16.294H209.9a2.789,2.789,0,0,0,0,5.577h6.878a2.789,2.789,0,0,0,0-5.577Zm-17.577,0H173.289a2.789,2.789,0,0,0,0,5.577H199.2a2.789,2.789,0,0,0,0-5.577Z"
                                                transform="translate(-95.603 -377.604)"
                                                fill="#d6d6d6"
                                            />
                                        </g>
                                    </svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="35%" height="35%" viewBox="0 0 79.873 76.898" class="mt-3">
                                        <g id="calendar-svgrepo-com" transform="translate(-65.1 -98.2)">
                                            <path
                                                id="Path_45964"
                                                data-name="Path 45964"
                                                d="M134.06,171h-9.639a2.789,2.789,0,0,0,0,5.577h9.639a5.171,5.171,0,0,1,5.335,4.964v3.932H70.686v-3.932a5.159,5.159,0,0,1,5.335-4.964H86.284a2.789,2.789,0,1,0,0-5.577H76.012A10.747,10.747,0,0,0,65.1,181.541v49.05a10.747,10.747,0,0,0,10.912,10.541H134.06a10.747,10.747,0,0,0,10.912-10.541V181.55A10.749,10.749,0,0,0,134.06,171Zm0,64.564H76.012a5.171,5.171,0,0,1-5.335-4.964V191.059h68.709V230.6A5.151,5.151,0,0,1,134.06,235.564Z"
                                                transform="translate(0 -66.033)"
                                                fill="#45484c"
                                            />
                                            <path
                                                id="Path_45965"
                                                data-name="Path 45965"
                                                d="M357.258,109.252a2.787,2.787,0,0,0-3.318.66,8.487,8.487,0,0,1-.372-2.612,8.378,8.378,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.454,9.109,5.856,9.109c1.915,0,3.625-1.246,4.685-3.411A2.794,2.794,0,0,0,357.258,109.252Zm17.5.13a2.787,2.787,0,0,0-3.318.66,8.488,8.488,0,0,1-.372-2.612,8.377,8.377,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.463,9.091,5.865,9.091c1.915,0,3.625-1.246,4.685-3.411A2.806,2.806,0,0,0,374.761,109.382Z"
                                                transform="translate(-256.604)"
                                                fill="#45484c"
                                            />
                                            <path
                                                id="Path_45966"
                                                data-name="Path 45966"
                                                d="M219.736,514.5H173.289a2.789,2.789,0,1,0,0,5.577h46.448a2.789,2.789,0,1,0,0-5.577Zm-2.956,16.294H209.9a2.789,2.789,0,0,0,0,5.577h6.878a2.789,2.789,0,0,0,0-5.577Zm-17.577,0H173.289a2.789,2.789,0,0,0,0,5.577H199.2a2.789,2.789,0,0,0,0-5.577Z"
                                                transform="translate(-95.603 -377.604)"
                                                fill="#3c9"
                                            />
                                        </g>
                                    </svg>
                                    <p class="mt-3 mx-4 mb-1 fw-bold fs-Small">Weekly</p>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-3 col-sm-6 p-3">
                            <input type="radio" @if($paySchedule != null && $paySchedule->payroll_frequency == 'bi-weekly') checked @endif name="payroll_frequency" class="d-none" id="bi-weekly" value="bi-weekly" />
                            <label class="card text-center text-success px-4 py-1 vh-90 bg-white custom-radio-button @if($paySchedule != null && $paySchedule->payroll_frequency == 'bi-weekly') border border-success @endif" for="bi-weekly">
                                <div class="d-flex justify-content-center align-items-center flex-column mt-3 mb-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="35%" height="35%" viewBox="0 0 79.873 76.898" class="mt-3">
                                        <g id="calendar-grey" transform="translate(-65.1 -98.2)">
                                            <path
                                                id="Path_45964"
                                                data-name="Path 45964"
                                                d="M134.06,171h-9.639a2.789,2.789,0,0,0,0,5.577h9.639a5.171,5.171,0,0,1,5.335,4.964v3.932H70.686v-3.932a5.159,5.159,0,0,1,5.335-4.964H86.284a2.789,2.789,0,1,0,0-5.577H76.012A10.747,10.747,0,0,0,65.1,181.541v49.05a10.747,10.747,0,0,0,10.912,10.541H134.06a10.747,10.747,0,0,0,10.912-10.541V181.55A10.749,10.749,0,0,0,134.06,171Zm0,64.564H76.012a5.171,5.171,0,0,1-5.335-4.964V191.059h68.709V230.6A5.151,5.151,0,0,1,134.06,235.564Z"
                                                transform="translate(0 -66.033)"
                                                fill="#d6d6d6"
                                            />
                                            <path
                                                id="Path_45965"
                                                data-name="Path 45965"
                                                d="M357.258,109.252a2.787,2.787,0,0,0-3.318.66,8.487,8.487,0,0,1-.372-2.612,8.378,8.378,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.454,9.109,5.856,9.109c1.915,0,3.625-1.246,4.685-3.411A2.794,2.794,0,0,0,357.258,109.252Zm17.5.13a2.787,2.787,0,0,0-3.318.66,8.488,8.488,0,0,1-.372-2.612,8.377,8.377,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.463,9.091,5.865,9.091c1.915,0,3.625-1.246,4.685-3.411A2.806,2.806,0,0,0,374.761,109.382Z"
                                                transform="translate(-256.604)"
                                                fill="#d6d6d6"
                                            />
                                            <path
                                                id="Path_45966"
                                                data-name="Path 45966"
                                                d="M219.736,514.5H173.289a2.789,2.789,0,1,0,0,5.577h46.448a2.789,2.789,0,1,0,0-5.577Zm-2.956,16.294H209.9a2.789,2.789,0,0,0,0,5.577h6.878a2.789,2.789,0,0,0,0-5.577Zm-17.577,0H173.289a2.789,2.789,0,0,0,0,5.577H199.2a2.789,2.789,0,0,0,0-5.577Z"
                                                transform="translate(-95.603 -377.604)"
                                                fill="#d6d6d6"
                                            />
                                        </g>
                                    </svg>
                                    <p class="mt-3 mx-4 mb-1 fw-bold fs-Small">Bi-weekly</p>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-3 col-sm-6 p-3">
                            <input type="radio" name="payroll_frequency" @if($paySchedule != null && $paySchedule->payroll_frequency == 'semi-monthly') checked @endif class="d-none" id="semi_monthly" value="semi-monthly" />
                            <label class="card text-center text-success px-4 py-1 vh-90 bg-white custom-radio-button @if($paySchedule != null && $paySchedule->payroll_frequency == 'semi-monthly') border border-success @endif" for="semi_monthly">
                                <div class="d-flex justify-content-center align-items-center flex-column mt-3 mb-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="35%" height="35%" viewBox="0 0 79.873 76.898" class="mt-3">
                                        <g id="calendar-grey" transform="translate(-65.1 -98.2)">
                                            <path
                                                id="Path_45964"
                                                data-name="Path 45964"
                                                d="M134.06,171h-9.639a2.789,2.789,0,0,0,0,5.577h9.639a5.171,5.171,0,0,1,5.335,4.964v3.932H70.686v-3.932a5.159,5.159,0,0,1,5.335-4.964H86.284a2.789,2.789,0,1,0,0-5.577H76.012A10.747,10.747,0,0,0,65.1,181.541v49.05a10.747,10.747,0,0,0,10.912,10.541H134.06a10.747,10.747,0,0,0,10.912-10.541V181.55A10.749,10.749,0,0,0,134.06,171Zm0,64.564H76.012a5.171,5.171,0,0,1-5.335-4.964V191.059h68.709V230.6A5.151,5.151,0,0,1,134.06,235.564Z"
                                                transform="translate(0 -66.033)"
                                                fill="#d6d6d6"
                                            />
                                            <path
                                                id="Path_45965"
                                                data-name="Path 45965"
                                                d="M357.258,109.252a2.787,2.787,0,0,0-3.318.66,8.487,8.487,0,0,1-.372-2.612,8.378,8.378,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.454,9.109,5.856,9.109c1.915,0,3.625-1.246,4.685-3.411A2.794,2.794,0,0,0,357.258,109.252Zm17.5.13a2.787,2.787,0,0,0-3.318.66,8.488,8.488,0,0,1-.372-2.612,8.377,8.377,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.463,9.091,5.865,9.091c1.915,0,3.625-1.246,4.685-3.411A2.806,2.806,0,0,0,374.761,109.382Z"
                                                transform="translate(-256.604)"
                                                fill="#d6d6d6"
                                            />
                                            <path
                                                id="Path_45966"
                                                data-name="Path 45966"
                                                d="M219.736,514.5H173.289a2.789,2.789,0,1,0,0,5.577h46.448a2.789,2.789,0,1,0,0-5.577Zm-2.956,16.294H209.9a2.789,2.789,0,0,0,0,5.577h6.878a2.789,2.789,0,0,0,0-5.577Zm-17.577,0H173.289a2.789,2.789,0,0,0,0,5.577H199.2a2.789,2.789,0,0,0,0-5.577Z"
                                                transform="translate(-95.603 -377.604)"
                                                fill="#d6d6d6"
                                            />
                                        </g>
                                    </svg>
                                    <p class="mt-3 mx-2 mb-1 fw-bold fs-Small">Semi-Monthly</p>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-3 col-sm-6 p-3">
                            <input type="radio" name="payroll_frequency" @if($paySchedule != null && $paySchedule->payroll_frequency == 'monthly') checked @endif class="d-none" id="monthly" value="monthly" />
                            <label class="card text-center text-success px-4 py-1 vh-90 bg-white custom-radio-button @if($paySchedule != null && $paySchedule->payroll_frequency == 'monthly') border border-success @endif" for="monthly">
                                <div class="d-flex justify-content-center align-items-center flex-column mt-3 mb-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="35%" height="35%" viewBox="0 0 79.873 76.898" class="mt-3">
                                        <g id="calendar-grey" transform="translate(-65.1 -98.2)">
                                            <path
                                                id="Path_45964"
                                                data-name="Path 45964"
                                                d="M134.06,171h-9.639a2.789,2.789,0,0,0,0,5.577h9.639a5.171,5.171,0,0,1,5.335,4.964v3.932H70.686v-3.932a5.159,5.159,0,0,1,5.335-4.964H86.284a2.789,2.789,0,1,0,0-5.577H76.012A10.747,10.747,0,0,0,65.1,181.541v49.05a10.747,10.747,0,0,0,10.912,10.541H134.06a10.747,10.747,0,0,0,10.912-10.541V181.55A10.749,10.749,0,0,0,134.06,171Zm0,64.564H76.012a5.171,5.171,0,0,1-5.335-4.964V191.059h68.709V230.6A5.151,5.151,0,0,1,134.06,235.564Z"
                                                transform="translate(0 -66.033)"
                                                fill="#d6d6d6"
                                            />
                                            <path
                                                id="Path_45965"
                                                data-name="Path 45965"
                                                d="M357.258,109.252a2.787,2.787,0,0,0-3.318.66,8.487,8.487,0,0,1-.372-2.612,8.378,8.378,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.454,9.109,5.856,9.109c1.915,0,3.625-1.246,4.685-3.411A2.794,2.794,0,0,0,357.258,109.252Zm17.5.13a2.787,2.787,0,0,0-3.318.66,8.488,8.488,0,0,1-.372-2.612,8.377,8.377,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.463,9.091,5.865,9.091c1.915,0,3.625-1.246,4.685-3.411A2.806,2.806,0,0,0,374.761,109.382Z"
                                                transform="translate(-256.604)"
                                                fill="#d6d6d6"
                                            />
                                            <path
                                                id="Path_45966"
                                                data-name="Path 45966"
                                                d="M219.736,514.5H173.289a2.789,2.789,0,1,0,0,5.577h46.448a2.789,2.789,0,1,0,0-5.577Zm-2.956,16.294H209.9a2.789,2.789,0,0,0,0,5.577h6.878a2.789,2.789,0,0,0,0-5.577Zm-17.577,0H173.289a2.789,2.789,0,0,0,0,5.577H199.2a2.789,2.789,0,0,0,0-5.577Z"
                                                transform="translate(-95.603 -377.604)"
                                                fill="#d6d6d6"
                                            />
                                        </g>
                                    </svg>
                                    <p class="mt-3 mx-4 mb-1 fw-bold fs-Small">Monthly</p>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-3 col-sm-6 p-3">
                            <input type="radio" name="payroll_frequency" @if($paySchedule != null && $paySchedule->payroll_frequency == 'quaterly') checked @endif class="d-none" id="quaterly" value="quaterly" />
                            <label class="card text-center text-success px-4 py-1 vh-90 bg-white custom-radio-button @if($paySchedule != null && $paySchedule->payroll_frequency == 'quaterly') border border-success @endif" for="quaterly">
                                <div class="d-flex justify-content-center align-items-center flex-column mt-3 mb-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="35%" height="35%" viewBox="0 0 79.873 76.898" class="mt-3">
                                        <g id="calendar-grey" transform="translate(-65.1 -98.2)">
                                            <path
                                                id="Path_45964"
                                                data-name="Path 45964"
                                                d="M134.06,171h-9.639a2.789,2.789,0,0,0,0,5.577h9.639a5.171,5.171,0,0,1,5.335,4.964v3.932H70.686v-3.932a5.159,5.159,0,0,1,5.335-4.964H86.284a2.789,2.789,0,1,0,0-5.577H76.012A10.747,10.747,0,0,0,65.1,181.541v49.05a10.747,10.747,0,0,0,10.912,10.541H134.06a10.747,10.747,0,0,0,10.912-10.541V181.55A10.749,10.749,0,0,0,134.06,171Zm0,64.564H76.012a5.171,5.171,0,0,1-5.335-4.964V191.059h68.709V230.6A5.151,5.151,0,0,1,134.06,235.564Z"
                                                transform="translate(0 -66.033)"
                                                fill="#d6d6d6"
                                            />
                                            <path
                                                id="Path_45965"
                                                data-name="Path 45965"
                                                d="M357.258,109.252a2.787,2.787,0,0,0-3.318.66,8.487,8.487,0,0,1-.372-2.612,8.378,8.378,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.454,9.109,5.856,9.109c1.915,0,3.625-1.246,4.685-3.411A2.794,2.794,0,0,0,357.258,109.252Zm17.5.13a2.787,2.787,0,0,0-3.318.66,8.488,8.488,0,0,1-.372-2.612,8.377,8.377,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.463,9.091,5.865,9.091c1.915,0,3.625-1.246,4.685-3.411A2.806,2.806,0,0,0,374.761,109.382Z"
                                                transform="translate(-256.604)"
                                                fill="#d6d6d6"
                                            />
                                            <path
                                                id="Path_45966"
                                                data-name="Path 45966"
                                                d="M219.736,514.5H173.289a2.789,2.789,0,1,0,0,5.577h46.448a2.789,2.789,0,1,0,0-5.577Zm-2.956,16.294H209.9a2.789,2.789,0,0,0,0,5.577h6.878a2.789,2.789,0,0,0,0-5.577Zm-17.577,0H173.289a2.789,2.789,0,0,0,0,5.577H199.2a2.789,2.789,0,0,0,0-5.577Z"
                                                transform="translate(-95.603 -377.604)"
                                                fill="#d6d6d6"
                                            />
                                        </g>
                                    </svg>
                                    <p class="mt-3 mx-4 mb-1 fw-bold fs-Small">Quaterly</p>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-3 col-sm-6 p-3">
                            <input type="radio" name="payroll_frequency" @if($paySchedule != null && $paySchedule->payroll_frequency == 'semi-annually') checked @endif class="d-none" id="semi-annually" value="semi-annually" />
                            <label class="card text-center text-success px-4 py-1 vh-90 bg-white custom-radio-button @if($paySchedule != null && $paySchedule->payroll_frequency == 'semi-annually') border border-success @endif" for="semi-annually">
                                <div class="d-flex justify-content-center align-items-center flex-column mt-3 mb-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="35%" height="35%" viewBox="0 0 79.873 76.898" class="mt-3">
                                        <g id="calendar-grey" transform="translate(-65.1 -98.2)">
                                            <path
                                                id="Path_45964"
                                                data-name="Path 45964"
                                                d="M134.06,171h-9.639a2.789,2.789,0,0,0,0,5.577h9.639a5.171,5.171,0,0,1,5.335,4.964v3.932H70.686v-3.932a5.159,5.159,0,0,1,5.335-4.964H86.284a2.789,2.789,0,1,0,0-5.577H76.012A10.747,10.747,0,0,0,65.1,181.541v49.05a10.747,10.747,0,0,0,10.912,10.541H134.06a10.747,10.747,0,0,0,10.912-10.541V181.55A10.749,10.749,0,0,0,134.06,171Zm0,64.564H76.012a5.171,5.171,0,0,1-5.335-4.964V191.059h68.709V230.6A5.151,5.151,0,0,1,134.06,235.564Z"
                                                transform="translate(0 -66.033)"
                                                fill="#d6d6d6"
                                            />
                                            <path
                                                id="Path_45965"
                                                data-name="Path 45965"
                                                d="M357.258,109.252a2.787,2.787,0,0,0-3.318.66,8.487,8.487,0,0,1-.372-2.612,8.378,8.378,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.454,9.109,5.856,9.109c1.915,0,3.625-1.246,4.685-3.411A2.794,2.794,0,0,0,357.258,109.252Zm17.5.13a2.787,2.787,0,0,0-3.318.66,8.488,8.488,0,0,1-.372-2.612,8.377,8.377,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.463,9.091,5.865,9.091c1.915,0,3.625-1.246,4.685-3.411A2.806,2.806,0,0,0,374.761,109.382Z"
                                                transform="translate(-256.604)"
                                                fill="#d6d6d6"
                                            />
                                            <path
                                                id="Path_45966"
                                                data-name="Path 45966"
                                                d="M219.736,514.5H173.289a2.789,2.789,0,1,0,0,5.577h46.448a2.789,2.789,0,1,0,0-5.577Zm-2.956,16.294H209.9a2.789,2.789,0,0,0,0,5.577h6.878a2.789,2.789,0,0,0,0-5.577Zm-17.577,0H173.289a2.789,2.789,0,0,0,0,5.577H199.2a2.789,2.789,0,0,0,0-5.577Z"
                                                transform="translate(-95.603 -377.604)"
                                                fill="#d6d6d6"
                                            />
                                        </g>
                                    </svg>
                                    <p class="mt-3 mx-2 mb-1 fw-bold fs-Small">Semi-Annually</p>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-3 col-sm-6 p-3">
                            <input type="radio" name="payroll_frequency" @if($paySchedule != null && $paySchedule->payroll_frequency == 'anually') checked @endif class="d-none" id="Anually" value="anually" />
                            <label class="card text-center text-success px-4 py-1 vh-90 bg-white custom-radio-button @if($paySchedule != null && $paySchedule->payroll_frequency == 'anually') border border-success @endif" for="Anually">
                                <div class="d-flex justify-content-center align-items-center flex-column mt-3 mb-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="35%" height="35%" viewBox="0 0 79.873 76.898" class="mt-3">
                                        <g id="calendar-grey" transform="translate(-65.1 -98.2)">
                                            <path
                                                id="Path_45964"
                                                data-name="Path 45964"
                                                d="M134.06,171h-9.639a2.789,2.789,0,0,0,0,5.577h9.639a5.171,5.171,0,0,1,5.335,4.964v3.932H70.686v-3.932a5.159,5.159,0,0,1,5.335-4.964H86.284a2.789,2.789,0,1,0,0-5.577H76.012A10.747,10.747,0,0,0,65.1,181.541v49.05a10.747,10.747,0,0,0,10.912,10.541H134.06a10.747,10.747,0,0,0,10.912-10.541V181.55A10.749,10.749,0,0,0,134.06,171Zm0,64.564H76.012a5.171,5.171,0,0,1-5.335-4.964V191.059h68.709V230.6A5.151,5.151,0,0,1,134.06,235.564Z"
                                                transform="translate(0 -66.033)"
                                                fill="#d6d6d6"
                                            />
                                            <path
                                                id="Path_45965"
                                                data-name="Path 45965"
                                                d="M357.258,109.252a2.787,2.787,0,0,0-3.318.66,8.487,8.487,0,0,1-.372-2.612,8.378,8.378,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.454,9.109,5.856,9.109c1.915,0,3.625-1.246,4.685-3.411A2.794,2.794,0,0,0,357.258,109.252Zm17.5.13a2.787,2.787,0,0,0-3.318.66,8.488,8.488,0,0,1-.372-2.612,8.377,8.377,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.463,9.091,5.865,9.091c1.915,0,3.625-1.246,4.685-3.411A2.806,2.806,0,0,0,374.761,109.382Z"
                                                transform="translate(-256.604)"
                                                fill="#d6d6d6"
                                            />
                                            <path
                                                id="Path_45966"
                                                data-name="Path 45966"
                                                d="M219.736,514.5H173.289a2.789,2.789,0,1,0,0,5.577h46.448a2.789,2.789,0,1,0,0-5.577Zm-2.956,16.294H209.9a2.789,2.789,0,0,0,0,5.577h6.878a2.789,2.789,0,0,0,0-5.577Zm-17.577,0H173.289a2.789,2.789,0,0,0,0,5.577H199.2a2.789,2.789,0,0,0,0-5.577Z"
                                                transform="translate(-95.603 -377.604)"
                                                fill="#d6d6d6"
                                            />
                                        </g>
                                    </svg>
                                    <p class="mt-3 mx-4 mb-1 fw-bold fs-Small">Annually</p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="min-vh-60 m-3 border-radius-xl bg-lightgreen shadow">
            <div class="row">
                <div class="col-md-6 col-sm-12 p-6">
                    <h3 class="mb-3">
                        What is Your next check date?
                    </h3>
                    <small class="mb-3">Select your next paycheck date.</small>

                    <div class="mt-4">
                        <label class="form-label text-dark fw-bold">Enter Date</label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="date" name="paycheck_date" value="{{ $paySchedule != null ? \Carbon\Carbon::parse($paySchedule->paycheck_date)->format('Y-m-d') : old('paycheck_date') }}" placeholder="{{date('d-M-Y')}}" class="form-control w-100 rounded" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="min-vh-60 m-3 border-radius-xl bg-lightgreen shadow">
            <div class="row">
                <div class="col-md-10 col-sm-12 p-6">
                    <h3 class="mb-3">
                        What is Your pay period associated with this check date?
                    </h3>
                    <small class="mb-3">Select the date then we get things started for you.</small>

                    <div class="row mt-4">
                        <div class="col-md-6 col-sm-12">
                            <label class="form-label text-dark fw-bold">Start Date</label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="date" name="pay_start_date" value="{{ $paySchedule != null ? \Carbon\Carbon::parse($paySchedule->pay_start_date)->format('Y-m-d') : old('pay_start_date') }}" class="form-control w-100 rounded" />
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <label class="form-label text-dark fw-bold">End Date</label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="date" name="pay_end_date" value="{{ $paySchedule != null ? \Carbon\Carbon::parse($paySchedule->pay_end_date)->format('Y-m-d') : old('pay_end_date') }}" placeholder="{{date('d-M-Y')}}" class="form-control w-100 rounded" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="min-vh-60 m-3 border-radius-xl bg-lightgreen shadow">
            <div class="row">
                <div class="col-md-8 col-sm-12 p-6">
                    <h3 class="mb-3">
                        When do you want to be notified for the Upcoming Payroll?
                    </h3>
                    <small class="my-3">Select the option and get notified.</small>
                    <div class="row">
                        <div class="col-md-3 col-sm-6 p-4">
                            <input type="radio" @if($paySchedule != null && $paySchedule->upcoming_payroll == '3_days') checked @elseif($paySchedule == null) checked @else  @endif name="upcoming_payroll" class="d-none" id="3_days" value="3_days" />
                            <label class="card text-center text-success px-4 py-1 vh-90 bg-white border frequcy_type @if($paySchedule != null && $paySchedule->upcoming_payroll == '3_days') border-success @elseif($paySchedule == null) border-success @else  @endif" for="3_days">
                                <div class="d-flex justify-content-center align-items-center flex-column mt-3 mb-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="35%" height="35%" viewBox="0 0 79.873 76.898" class="mt-3 d-none">
                                        <g id="calendar-grey" transform="translate(-65.1 -98.2)">
                                            <path
                                                id="Path_45964"
                                                data-name="Path 45964"
                                                d="M134.06,171h-9.639a2.789,2.789,0,0,0,0,5.577h9.639a5.171,5.171,0,0,1,5.335,4.964v3.932H70.686v-3.932a5.159,5.159,0,0,1,5.335-4.964H86.284a2.789,2.789,0,1,0,0-5.577H76.012A10.747,10.747,0,0,0,65.1,181.541v49.05a10.747,10.747,0,0,0,10.912,10.541H134.06a10.747,10.747,0,0,0,10.912-10.541V181.55A10.749,10.749,0,0,0,134.06,171Zm0,64.564H76.012a5.171,5.171,0,0,1-5.335-4.964V191.059h68.709V230.6A5.151,5.151,0,0,1,134.06,235.564Z"
                                                transform="translate(0 -66.033)"
                                                fill="#d6d6d6"
                                            />
                                            <path
                                                id="Path_45965"
                                                data-name="Path 45965"
                                                d="M357.258,109.252a2.787,2.787,0,0,0-3.318.66,8.487,8.487,0,0,1-.372-2.612,8.378,8.378,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.454,9.109,5.856,9.109c1.915,0,3.625-1.246,4.685-3.411A2.794,2.794,0,0,0,357.258,109.252Zm17.5.13a2.787,2.787,0,0,0-3.318.66,8.488,8.488,0,0,1-.372-2.612,8.377,8.377,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.463,9.091,5.865,9.091c1.915,0,3.625-1.246,4.685-3.411A2.806,2.806,0,0,0,374.761,109.382Z"
                                                transform="translate(-256.604)"
                                                fill="#d6d6d6"
                                            />
                                            <path
                                                id="Path_45966"
                                                data-name="Path 45966"
                                                d="M219.736,514.5H173.289a2.789,2.789,0,1,0,0,5.577h46.448a2.789,2.789,0,1,0,0-5.577Zm-2.956,16.294H209.9a2.789,2.789,0,0,0,0,5.577h6.878a2.789,2.789,0,0,0,0-5.577Zm-17.577,0H173.289a2.789,2.789,0,0,0,0,5.577H199.2a2.789,2.789,0,0,0,0-5.577Z"
                                                transform="translate(-95.603 -377.604)"
                                                fill="#d6d6d6"
                                            />
                                        </g>
                                    </svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="35%" height="35%" viewBox="0 0 67.131 67.131" class="mt-3">
                                        <g id="notification-unread-lines-svgrepo-com" transform="translate(1 1)">
                                            <path
                                                id="Path_46117"
                                                data-name="Path 46117"
                                                d="M63.131,27.981v4.585c0,14.409,0,21.613-4.476,26.089s-11.681,4.476-26.089,4.476-21.613,0-26.089-4.476S2,46.974,2,32.565,2,10.952,6.476,6.476,18.157,2,32.565,2H37.15"
                                                fill="none"
                                                stroke="#1c274c"
                                                stroke-linecap="round"
                                                stroke-width="6"
                                            />
                                            <circle id="Ellipse_308" data-name="Ellipse 308" cx="9.183" cy="9.183" r="9.183" transform="translate(44.765 2)" fill="none" stroke="#1c274c" stroke-width="6" />
                                            <path id="Path_46118" data-name="Path 46118" d="M7,14H34.509" transform="translate(10.283 24.679)" fill="none" stroke="#3c9" stroke-linecap="round" stroke-width="6" />
                                            <path id="Path_46119" data-name="Path 46119" d="M7,17.5H25.339" transform="translate(10.283 31.876)" fill="none" stroke="#3c9" stroke-linecap="round" stroke-width="6" />
                                        </g>
                                    </svg>
                                    <p class="mt-3 mb-1 fw-bold fs-Small">3 days before</p>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-3 col-sm-6 p-4">
                            <input type="radio" name="upcoming_payroll" @if($paySchedule != null && $paySchedule->upcoming_payroll == '4_days') checked  @endif class="d-none" id="4_days" value="4_days" />
                            <label class="card text-center text-success px-4 py-1 vh-90 bg-white frequcy_type @if($paySchedule != null && $paySchedule->upcoming_payroll == '4_days') border border-success  @endif" for="4_days">
                                <div class="d-flex justify-content-center align-items-center flex-column mt-3 mb-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="35%" height="35%" viewBox="0 0 67.131 67.131" class="mt-3">
                                        <g id="notification-unread-grey" transform="translate(1 1)">
                                            <path
                                                id="Path_46117"
                                                data-name="Path 46117"
                                                d="M63.131,27.981v4.585c0,14.409,0,21.613-4.476,26.089s-11.681,4.476-26.089,4.476-21.613,0-26.089-4.476S2,46.974,2,32.565,2,10.952,6.476,6.476,18.157,2,32.565,2H37.15"
                                                fill="none"
                                                stroke="#d6d6d6"
                                                stroke-linecap="round"
                                                stroke-width="6"
                                            />
                                            <circle id="Ellipse_308" data-name="Ellipse 308" cx="9.183" cy="9.183" r="9.183" transform="translate(44.765 2)" fill="none" stroke="#d6d6d6" stroke-width="6" />
                                            <path id="Path_46118" data-name="Path 46118" d="M7,14H34.509" transform="translate(10.283 24.679)" fill="none" stroke="#d6d6d6" stroke-linecap="round" stroke-width="6" />
                                            <path id="Path_46119" data-name="Path 46119" d="M7,17.5H25.339" transform="translate(10.283 31.876)" fill="none" stroke="#d6d6d6" stroke-linecap="round" stroke-width="6" />
                                        </g>
                                    </svg>
                                    <p class="mt-3 mb-1 fw-bold fs-Small">4 days before</p>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-3 col-sm-6 p-4">
                            <input type="radio" name="upcoming_payroll" @if($paySchedule != null && $paySchedule->upcoming_payroll == '5_days') checked  @endif class="d-none" id="5_days" value="5_days" />
                            <label class="card text-center text-success px-4 py-1 vh-90 bg-white frequcy_type @if($paySchedule != null && $paySchedule->upcoming_payroll == '5_days') border border-success  @endif" for="5_days">
                                <div class="d-flex justify-content-center align-items-center flex-column mt-3 mb-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="35%" height="35%" viewBox="0 0 67.131 67.131" class="mt-3">
                                        <g id="notification-unread-grey" transform="translate(1 1)">
                                            <path
                                                id="Path_46117"
                                                data-name="Path 46117"
                                                d="M63.131,27.981v4.585c0,14.409,0,21.613-4.476,26.089s-11.681,4.476-26.089,4.476-21.613,0-26.089-4.476S2,46.974,2,32.565,2,10.952,6.476,6.476,18.157,2,32.565,2H37.15"
                                                fill="none"
                                                stroke="#d6d6d6"
                                                stroke-linecap="round"
                                                stroke-width="6"
                                            />
                                            <circle id="Ellipse_308" data-name="Ellipse 308" cx="9.183" cy="9.183" r="9.183" transform="translate(44.765 2)" fill="none" stroke="#d6d6d6" stroke-width="6" />
                                            <path id="Path_46118" data-name="Path 46118" d="M7,14H34.509" transform="translate(10.283 24.679)" fill="none" stroke="#d6d6d6" stroke-linecap="round" stroke-width="6" />
                                            <path id="Path_46119" data-name="Path 46119" d="M7,17.5H25.339" transform="translate(10.283 31.876)" fill="none" stroke="#d6d6d6" stroke-linecap="round" stroke-width="6" />
                                        </g>
                                    </svg>
                                    <p class="mt-3 mb-1 fw-bold fs-Small">5 days before</p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="m-3 border-radius-xl d-flex justify-content-end px-5">
            <button class="btn btn-success green-gradient border-radius-md px-5" type="submit">Next</button>
            {{-- <a class="btn btn-success green-gradient border-radius-md px-5" href="">Next</a> --}}
        </div>
    </form>
</main>
@endsection 
@push('custom-css')
<style>
    body {
        overflow-x: hidden !important;
    }
    .radio-container:checked + label .custom-radio {
        background-color: #007bff;
        color: #fff;
    }
    .fs-Small {
        font-size: small !important;
    }
    .row {
        display: flex;
        flex-wrap: wrap;
    }

    .col-md-3 {
        display: flex;
        flex-direction: column;
    }

    .custom-radio-button {
        flex: 1; /* Make sure it takes full height of the column */
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
</style>
@endpush
@section('scripts')
<script>
    $(document).ready(function () {

        $(".custom-button").on("click", function () {
            $(".custom-button").removeClass("selected-option border border-success");
            $(this).addClass("selected-option border border-success");
        });

        $(".frequcy_type").click(function () {
            $(".frequcy_type").removeClass("border border-success");
            $(this).addClass("border border-success");
        });

        $(".custom-radio-button").click(function () {
            $(".custom-radio-button").removeClass("border");
            $(this).addClass("border border-success");
        });
    });
    $(document).ready(function () {
        jQuery.validator.addMethod("afterDate", function (value, element, params) {
            const startVal = $(params).val();
            return value > startVal;
        }, "End date must be after start date");

        $('#payrollSetupForm').validate({
            rules: {
                have_paid:{
                    required: true,
                },
                paycheck_date: {
                    required: true,
                },
                pay_start_date: {
                    required: true,
                },
                pay_end_date: {
                    required: true,
                    afterDate: '[name="pay_start_date"]'
                }
            },
            messages: {
                have_paid: {
                    required: "Please select an option.",
                },
                paycheck_date: {
                    required: "Please select a date.",
                },
                pay_start_date: {
                    required: "Please select a start date.",
                },
                pay_end_date: {
                    required: "Please select an end date.",
                }
            }
        });
    });
</script>
@endsection
