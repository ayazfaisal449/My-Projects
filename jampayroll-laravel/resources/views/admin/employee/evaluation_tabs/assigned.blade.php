<div class="row mt-2">
    <div class="col-12">
        <div class="card">
            <!-- Card header -->
            <div class="card-header pb-0">
                <div class="row">
                    <div class="col-md-8">
                        <h5 class="mb-0">Assigned Evaluations</h5>
                    </div>

                    <div class="col-md-2 align-content-end px-1">
                        <div class="input-group input-group-outline mb-1">
                            <span class="right-input-group-text px-3"><i class="fas fa fa-filter"></i></span>
                            <select name="" class="form-control right-group" id="">
                                <option value="">Filter By</option>
                                <option value="">Employee ID</option>
                                <option value="">Status</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 px-0">
                        <a href="{{route('emp.performance-evaluations.lists','assign')}}" class="btn btn-success green-gradient text-xxs mb-1">Assign Evaluation</a>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-flush" id="datatable-search">
                    <thead class="thead-light bg-lightgreen">
                        <tr>
                            <th>ID</th>
                            <th>Evaluation Type</th>
                            <th>Evaluation Title</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody> 
                        @foreach ($companyEvaluations as $evaluation)
                        <tr>
                            <td class="text-sm font-weight-normal">{{ $loop->iteration ?? '' }}</td>
                            <td class="text-sm font-weight-normal">
                                @if ($evaluation->evaluation_type == 'self_evaluation')
                                    {{ __('Self Evaluation') }}
                                @elseif($evaluation->evaluation_type == 'peer_evaluation')
                                    {{ __('Peer Evaluation') }}
                                @elseif($evaluation->evaluation_type == 'manager_evaluation')
                                    {{ __('Manager Evaluation') }}
                                @endif
                            </td>
                            <td class="text-sm font-weight-normal">
                                {{ $evaluation->evaluationTemplate->title ?? '' }}
                            </td>
                            <td class="text-sm font-weight-normal">
                                <a href="{{route('emp.performance-evaluations.lists',['view'=>'assigned_detail','evaluation_view_id'=>encrypt_id($evaluation->id)])}}" data-bs-toggle="tooltip" data-bs-original-title="view">
                                    <i class="fa fa-eye text-info"></i>
                                </a>
                                <a href="{{ route('emp.performance-evaluations.lists',['view'=>'assign','evaluation_id'=>$evaluation->id,'edit' => 'yes']) }}" data-bs-toggle="tooltip" data-bs-original-title="edit">
                                    <i class="text-success fa fa-edit"></i>
                                </a>
                                <a href="javascript:void(0)" class="btn_assignTemp_detete" data-id="{{ $evaluation->id }}"> 
                                    <i class="fa fa-trash text-danger"></i>
                                </a>
                                <form id="assign_ev_delete_form_{{ $evaluation->id }}" action="{{ route('emp.performance-evaluations.delete.assign_template',['id'=>$evaluation->id]) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="schedule_modal" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
    <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Evaluation Schedule</h6>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <label class="form-label text-bold text-dark">Schedule Date</label>
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <input type="date" class="form-control" placeholder="reason" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="text-end">
                    <a href="" class="btn btn-sm btn-success border-radius-md green-gradient px-3 mb-2">
                        Save
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        $(document).on('click', '.btn_assignTemp_detete', function() {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    var id = $(this).data('id');
                    $('#assign_ev_delete_form_' + id).submit();
                }
            });
        });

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
    });
</script>