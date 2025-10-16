@extends('attorney.layouts.master')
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
                        @forelse($clientCase as $index => $case)
                            @php
                                $color = $caseColor[$index % count($caseColor)];
                            @endphp
                            <div class="col-lg-3 mb-3">

                                <div class="card " style="background-color: {{ $color['card_bg_color'] }} ;">
                                    <a href="{{ route('atcases.show', encrypt($case->id)) }}">
                                        <div class="p-2 pb-0 d-flex justify-content-between">
                                            <div>
                                                <p class="text-xs   font-weight-normal mb-0"
                                                    style="color:{{ $color['text_color'] }};">
                                                    {{ $case->created_at->format('d-m-Y') }}</p>
                                                <p class="text-xs font-weight-normal  mb-0 "
                                                    style="color:{{ $color['text_color'] }};"><span
                                                        class="material-symbols-outlined "
                                                        style="color:{{ $color['text_color'] }};font-size:15px">task_alt</span>
                                                    {{ $case->status == 0 ? 'Pending' : ($case->status == 1 ? 'Active' : ($case->case_stage == 2 ? 'Completed' : 'NA')) }}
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
                                        <div class="text-center  px-3 pb-2">
                                            <span
                                                class="material-symbols-outlined rounded-circle font-weight-bolder mb-2 p-3"
                                                style="background-color: {{ $color['circle_bg_color'] }};color: {{ $color['text_color'] }}!important;">
                                                {{ $color['google_icon'] }}
                                            </span>
                                            <p class="font-weight-bold text-xs mt-4"
                                                style="color:{{ $color['text_color'] }};">{{ $case->case_name ?? '' }}
                                                <br />{{ $case->case_number ?? '' }}
                                            </p>
                                        </div>
                                    </a>
                                    <div class="text-center">
                                        <button class="btn btn-info btn-sm" onclick="UpdateClientCaseType(this, '{{ $case->client->id }}', '{{ $case->client->client_case_type }}')"
                                         data-bs-placement="top" title="Case advancing flow: This case is currently set to Automation Flow. Click here to switch to Manual Flow." data-bs-toggle="tooltip">Automation Flow</button>
                                    </div>
                                </div>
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
      <!------------------case advancing type modal------->
    <div class="modal fade" id="caseAdvancingTypeModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sl" role="document">
            <div class="modal-content ">
                <div class="d-flex justify-content-end">
                </div>
                <div class="modal-body pb-0 px-0 " style="background-color: #8ed3e9">
                    <div class="row px-4">
                        <div class="d-flex justify-content-center">
                            <span class="material-symbols-outlined text-warning" style="font-size:60px;">
                                sentiment_satisfied
                            </span>
                        </div>
                        <h3 class=" text-center " style="color: #0079a0 !important">Are you sure</h3>
                         <p class="mb-3 d-none text-sm" style="color: #0079a0" id="manualNote">You want to update this case to the manual case document advancing flow .</p>
                        <div id="gavelNote" class="d-none">
                        <p class="mb-3 text-sm" style="color: #0079a0">You want to update this case to the new document automation flow .</p>
                        <p class=" pt-0 text-sm" style="color:#0079a0" >
                            VERY IMPORTANT: Please contact the client to input missing <span class="fw-bold">Onboarding</span>
                            data required in the new document automation flow. The areas that need new information are <span class="fw-bold">Who Gets What</span>
                            and <span class="fw-bold">Advanced Directives - Life Sustaining Measures</span>.
                        </p>
                        </div>
                    </div>
                    <form action="{{route('admin.client.update.case.type')  }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" class="" id="edit_client_id">
                        <input type="hidden" name="client_case_type" class="" id="edit_case_type">
                        <div class="d-flex gap-3 justify-content-end pe-3">

                            <button class="btn btn-info" aria-label="Close" data-bs-toggle="modal">Yes do it</button>
                            <button type="button" class="btn btn-warning" data-bs-dismiss="modal" aria-label="Close"
                                data-bs-toggle="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
        function UpdateClientCaseType(val, id, type) {
            $('#caseAdvancingTypeModal').modal('show');

            if (type == 'manual') {
                $('#gavelNote').removeClass('d-none');
                 $('#manualNote').addClass('d-none');
            } else {
                $('#manualNote').removeClass('d-none');
                $('#gavelNote').addClass('d-none');
            }

            $('#edit_client_id').val(id);
            $('#edit_case_type').val(type);

        }
    </script>
@endsection
