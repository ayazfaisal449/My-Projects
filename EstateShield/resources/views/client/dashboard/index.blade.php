@extends('client.layouts.master')
@section('style')

@endsection
@section('content')
<div class="container-fluid ">
    <div class="row">
    <div class="">
        <div class="d-flex justify-content-between">
          <div class="col-lg-2 mb-0">
            <h6 class="mb-0">Cases</h6>
            <div class="d-flex">
              <p class="font-weight-bolder text-xs">Cases</p>
              <ul>
                <li class="text-xs">List</li>
              </ul>
            </div>
          </div>
           </div>
        </div>
    </div>
    <div class=col-lg-12>
      <div class="card p-3 mb-2">
      <div class="container-fluid py-2">
      <div class="row mt-3 mb-2">
        @if (sizeof($clientCase) > 0)
        @foreach ($clientCase as $index => $case)
        @php
            $color = $caseColor[$index % count($caseColor)];
        @endphp
        <div class="col-lg-3 mb-3">

            <a href="{{ route('client.cases.show',[encrypt($case->id),1] )}}">
                <div class="card" style="background-color: {{ $color['card_bg_color'] }} ;">
                    <div class="p-2 pb-0 d-flex justify-content-between">
                        <div>
                            <p class="text-xs font-weight-normal mb-0"
                                style="color:{{ $color['text_color'] }};">
                                {{ $case->created_at->format('d-m-Y') }}</p>
                            <p class="text-xs font-weight-normal  mb-0 "
                                style="color:{{ $color['text_color'] }};"><span
                                    class="material-symbols-outlined "
                                    style="color:{{ $color['text_color'] }};font-size:15px">task_alt</span> {{ $case->status == 0 ? 'Pending' : ($case->status == 1 ? 'Active' : ($case->case_stage == 2 ? 'Completed' :'NA')) }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs font-weight-normal mb-0"
                                style="color:{{ $color['text_color'] }};"><span
                                    class="material-symbols-outlined">
                                    inventory_2
                                </span></p>
                        </div>
                    </div>
                    <div class="text-center px-5 pb-2">
                        <span
                            class="material-symbols-outlined rounded-circle font-weight-bolder mb-2 p-3"
                            style="background-color: {{ $color['circle_bg_color'] }};color: {{ $color['text_color'] }}!important;">
                            {{ $color['google_icon'] }}
                        </span>
                        <p class="font-weight-bold text-xs mt-4"
                            style="color:{{ $color['text_color'] }};">{{ $case->case_name ?? '' }}
                            <br />{{ $case->case_number ?? '' }}</p>
                    </div>
                </div>
            </a>

        </div>
    @endforeach
    @else
   <h2 class="text-center">No case Added </h2>
    @endif
      </div>
     </div>
      </div>
    </div>
     </div>
  </div>
@endsection
@section('script')
@endsection
