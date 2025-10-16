@extends('advisor.layouts.master')
@section('style')

@endsection
@section('content')
<div class="container-fluid ">
    <div class="row">
    <div class="">
        <div class="d-flex justify-content-between">
          <div class="col-lg-2 mb-0">
            <h6 class="mb-0">Dashboard</h6>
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
      <div class="card p-3">
      <div class="container-fluid py-2">
      <div class="row mt-3 mb-2">
        @forelse ($clientCase as $index => $case)
        @php
            $color = $caseColor[$index % count($caseColor)];
        @endphp
        <div class="col-lg-3 mb-3">
            <a href="{{ route('adcases.show', encrypt($case->id)) }}">
                <div class="card " style="background-color: {{ $color['card_bg_color'] }} ;">
                    <div class="p-2 pb-0 d-flex justify-content-between">
                        <div>
                            <p class="text-xs   font-weight-normal mb-0"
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
                    <div class="text-center  px-5 pb-2">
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
        @empty
        <h2>Case not yet assigned!!. </h2>
        @endforelse
      </div>
     </div>
      </div>
    </div>
     </div>
  </div>
@endsection

@section('script')
<script>
    // Line chart
    var ctx1 = document.getElementById("line-chart").getContext("2d");

    new Chart(ctx1, {
      type: "line",
      data: {
        labels: ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
        datasets: [
          {
            label: "Referral",
            tension: 0.4,
            borderWidth: 0,
            pointRadius: 2,
            pointBackgroundColor: "#3A416F",
            borderColor: "#3A416F",
            borderWidth: 3,
            backgroundColor: "transparent",
            data: [30, 90, 40, 140, 290, 290, 340, 230, 400],
            maxBarThickness: 6
          },
          {
            label: "Direct",
            tension: 0.4,
            borderWidth: 0,
            pointRadius: 2,
            pointBackgroundColor: "#03A9F4",
            borderColor: "#03A9F4",
            borderWidth: 3,
            backgroundColor: "transparent",
            data: [40, 80, 70, 90, 30, 90, 140, 130, 200],
            maxBarThickness: 6
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false,
          }
        },
        interaction: {
          intersect: false,
          mode: 'index',
        },
        scales: {
          y: {
            grid: {
              drawBorder: false,
              display: true,
              drawOnChartArea: true,
              drawTicks: false,
              borderDash: [5, 5],
              color: '#c1c4ce5c'
            },
            ticks: {
              display: true,
              padding: 10,
              color: '#b2b9bf',
              font: {
                size: 14,
                weight: 300,
                family: "Roboto",
                style: 'normal',
                lineHeight: 2
              },
            }
          },
          x: {
            grid: {
              drawBorder: false,
              display: true,
              drawOnChartArea: true,
              drawTicks: true,
              borderDash: [5, 5],
              color: '#c1c4ce5c'
            },
            ticks: {
              display: true,
              color: '#b2b9bf',
              padding: 10,
              font: {
                size: 14,
                weight: 300,
                family: "Roboto",
                style: 'normal',
                lineHeight: 2
              },
            }
          },
        },
      },
    });
  </script>
@endsection
