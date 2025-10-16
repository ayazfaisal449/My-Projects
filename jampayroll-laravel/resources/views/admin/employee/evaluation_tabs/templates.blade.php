<div class="row mt-2">
    <div class="col-12">
        <div class="card">
            <!-- Card header -->
            <div class="card-header pb-0">
                <div class="row">
                    <div class="col-md-8">
                        <h5 class="mb-0">Evaluation Templates</h5>
                    </div>

                    <div class="col-md-2 align-content-end px-1">
                        <form id="submitFilter" action="" method="get">
                            <div class="input-group input-group-outline mb-3">
                                <span class="right-input-group-text px-3"><i class="fas fa fa-filter"></i></span>
                                <select name="evaluation_type" class="form-control right-group handleFilterChagne" id="">
                                    <option value="all">All</option>
                                    @foreach (evaluationTypes() as $key => $value)
                                        <option @selected($key == request()->query('evaluation_type')) value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-2 px-0">
                        <a href="{{route('emp.performance-evaluations.lists','new_template')}}" class="btn btn-success green-gradient text-xxs px-2">Create New Template</a>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-flush" id="datatable-search">
                    <thead class="thead-light bg-lightgreen">
                        <tr>
                            <th>ID</th>
                            <th>Evaluation Type</th>
                            <th>Title</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($templates as $template)
                        <tr>
                            <td class="text-sm font-weight-normal">{{ $loop->iteration ?? '' }}</td>
                            <td class="text-sm font-weight-normal">
                                {{ evaluationTypes()[$template->evaluation_type] ?? '' }}
                            </td>
                            <td class="text-sm font-weight-normal">{{ $template->title ?? '' }}</td>
                            <td class="text-sm font-weight-normal">
                                <a href="{{route('emp.performance-evaluations.lists',['view'=>'template_detail','id'=>encrypt_id($template->id)])}}" data-bs-toggle="tooltip" data-bs-original-title="view">
                                    <i class="fa fa-eye text-info"></i>
                                </a>
                                <a href="{{route('emp.performance-evaluations.lists',['view'=>'edit_template','id'=>encrypt_id($template->id)])}}">
                                    <i class="text-success fa fa-edit"></i>
                                </a>
                                <a href="javascript:void(0)" class="btn_template_detete" data-id="{{ $template->id }}">
                                    <i class="fa fa-trash text-danger"></i>
                                </a>
                                <form id="template_delete_form_{{ $template->id }}" action="{{ route('emp.performance-evaluations.delete.template',['id'=>$template->id]) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">No Data Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        $(document).on('click', '.btn_template_detete', function() {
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
                    $('#template_delete_form_' + id).submit();
                }
            });
        });

        $('.handleFilterChagne').on('change', function() {
            var filterValue = $(this).val();
            $('#submitFilter').submit();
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
</script>
