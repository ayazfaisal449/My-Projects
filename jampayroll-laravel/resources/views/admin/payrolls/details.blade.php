@extends('admin.layouts.app-auth')
@section('content')

<main class="main-content  mt-0 px-5">
    <h4 class="m-3">
        <a href="javascript:history.back()"><i class="fa fa-arrow-left"></i></a> 
        Payroll Details 
        <a href="{{ route('paytypes',['company_id'=>encrypt_id($company->id)]) }}" class="avatar avatar-xs shadow">
            <i class="fa fa-edit text-success"></i>
        </a>
    </h4>

    <div class="row min-vh-60 m-3 border-radius-xl bg-lightgreen shadow justify-content-center">
        <div class="row bg-white my-4  border-radius-md shadow p-2 w-95">
            <div class="col-4"></div>
            <div class="col-4 d-flex justify-content-center">
                <img src="{{asset('assets\img\small-logos\logo.png')}}" style="width: 40%; height:100% " alt="">
            </div>
            <div class="col-4"></div>

        </div>


        <div class="row bg-white  mb-4  border-radius-md shadow w-95 py-4">
            <div class="row">
                <div class="col-12">
                    <h5>Pay Types</h5>
                </div>

                <div class="col-md-12">
                    @if ($company->paytypes->isNotEmpty())
                    <div class="row px-5">
                        @forelse ($company->paytypes as $paytype)
                            <div class="col-md-4 col-sm-12">
                                {{ $loop->iteration }}. {{ $paytype->pay_type }}
                            </div>
                        @empty
                           <div class="col-md-12">
                            <p> No Paytype available</p>
                           </div>
                        @endforelse
                    </div>
                    @endif
                </div>
            </div>
            <hr class="horizontal dark my-3">
            <div class="row my-3">

                <div class="col-12">
                    <h5>Shifts</h5>
                </div>
                <div class="row mb-4 px-5">
                   @if ($company->shifts->isNotEmpty())
                        @forelse ($company->shifts as $shift)
                            @php
                                $shiftStart = \Carbon\Carbon::parse($shift->shift_start);
                                $shiftEnd = \Carbon\Carbon::parse($shift->shift_end);
                                $breakStart = \Carbon\Carbon::parse($shift->break_start);
                                $breakEnd = \Carbon\Carbon::parse($shift->break_end);

                                $totalShiftMinutes = $shiftEnd->diffInMinutes($shiftStart);
                                $totalBreakMinutes = $breakEnd->diffInMinutes($breakStart);

                                $workingMinutes = $totalShiftMinutes - $totalBreakMinutes;

                                $hours = floor($workingMinutes / 60);
                                $minutes = $workingMinutes % 60;
                            @endphp

                            <div class="col-md-6">
                                <h6 class="mb-2">Title</h6>
                                <p class="mb-1">{{ ucfirst($shift->title ?? '') }}</p>
                                <p class="mb-1"><strong>Shift Hours:</strong> {{ \Carbon\Carbon::parse($shift->shift_start)->format('h:i A') }} - {{ \Carbon\Carbon::parse($shift->shift_end)->format('h:i A') }}</p>
                                <p class="mb-1"><strong>Break Hours:</strong> {{ \Carbon\Carbon::parse($shift->break_start)->format('h:i A') }} - {{ \Carbon\Carbon::parse($shift->break_end)->format('h:i A') }}</p>
                            </div>
                            <div class="col-md-6 text-end">
                                <p class="mt-4"><em><strong>Working Hours:</strong></em> 
                                    {{ @abs($hours) }} hour{{ @abs($hours) != 1 ? 's' : '' }} 
                                    {{-- {{ $minutes }} minute{{ $minutes != 1 ? 's' : '' }} --}}
                                </p>
                            </div>
                        @empty
                        @endforelse
                    @endif
                  </div>
            </div>

        </div>
    </div>
</main>
@endsection
@push('custom-css')
<style>
    body {
        overflow-x: hidden !important;
    }

    .radio-container:checked+label .custom-radio {
        background-color: #007bff;
        color: #fff;
    }

    .fs-Small {
        font-size: small !important;
    }
</style>
@endpush
@section('scripts')
<script>
    $(document).ready(function() {
        $('label').click(function() {
            $('.custom-radio').removeClass('btn-outline-success');
            $(this).addClass('btn-outline-success');
        });
    });
</script>
@endsection
