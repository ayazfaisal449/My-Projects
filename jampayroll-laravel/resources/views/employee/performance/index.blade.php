@extends('employee.layouts.app')
@section('page_heading','Performance')
@section('add_on_crumbs')
<div class="row justify-content-end mt-n4">
    <div class="col-6">
        <div class="input-group input-group-outline mb-3">
            <span class="right-input-group-text px-3 bg-transparent"><i class="fas fa fa-search"></i></span>
            <input placeholder="Search" id="mysearch" type="text" name="city" class="form-control right-group">
        </div>
    </div>
</div>
@endsection
@section('content')
@include('employee.performance.cards')   
    <div class="container-fluid py-1">
        <div class="row mt-1">
            <div class="col-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header pb-0 ">
                        <div class="row">
                            <div class="col-md-5">
                                <h5 class="mb-0">Self Evaluation</h5>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-flush" id="datatable-search">
                            <thead class="thead-light bg-lightgreen">
                                <tr>
                                    <th>Title</th>
                                    <th>Score</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($evaluations as $evaluation)
                                    @php
                                        $data=$evaluation->selfEvaluationResponses ? $evaluation->selfEvaluationResponses()->where('assign_self_evaluation_id', $evaluation->pivot->id)->first() : null;
                                        $score = $data ? $data->score : 'N/A';
                                    @endphp
                                    <tr>
                                        <td class="text-sm font-weight-normal">
                                            @if ($evaluation->evaluation_type == 'self_evaluation')
                                                Self Evaluation
                                            @elseif ($evaluation->evaluation_type == 'manager_evaluation')
                                                Manager Evaluation
                                            @elseif($evaluation->evaluation_type == 'peer_evaluation')
                                                Peer Evaluation
                                            @endif
                                        </td>
                                        <td class="text-sm font-weight-normal">{{ $score ?? '' }}</td>
                                        <td class="text-sm font-weight-normal">
                                            {{ isset($evaluation->pivot->due_date) ? \Carbon\Carbon::parse($evaluation->pivot->due_date)->format('d-M-Y') : 'N/A' }}
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            @if ($evaluation->pivot->status == 'completed')
                                                <span class="badge badge-success text-success">Completed</span>
                                            @elseif ($evaluation->pivot->status == 'pending')
                                                <span class="badge badge-info">Pending</span>
                                            @endif
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            @if ($evaluation->pivot->status == 'completed')
                                                <a href="{{ route('employee.performance.self_evaluation.view', ['id'=>encrypt_id($evaluation->id),'self_evaluation_id'=>encrypt_id($evaluation->pivot->id)]) }}">
                                                    <i class="text-info fa fa-eye"></i>
                                                </a>
                                            @elseif ($evaluation->pivot->status == 'pending')
                                                <a href="{{ route('employee.performance.process.self_evaluation',['id'=>encrypt_id($evaluation->id),'self_evaluation_id'=>encrypt_id($evaluation->pivot->id)]) }}" class="btn btn-sm btn-success border-radius-md green-gradient p-1 px-3">
                                                    Start Now
                                                </a>
                                            @endif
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
@endsection
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({
            title: "Success!",
            text: @json(session('success')),
            icon: "success",
            confirmButtonText: "OK"
        });
    @endif
    @if(session('error'))
        Swal.fire({
            title: "Error!",
            text: @json(session('error')),
            icon: "error",
            confirmButtonText: "OK"
        });
    @endif
    const dataTableSearch = new simpleDatatables.DataTable("#datatable-search", {
      searchable: false,
      fixedHeight: true,
      perPageSelect: false

    });
    $('#mysearch').on('keyup', function() {
        dataTableSearch.search(this.value).draw();
    });
  </script>
  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      var options = {
        damping: '0.5'
      }
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
  </script>
@endsection
