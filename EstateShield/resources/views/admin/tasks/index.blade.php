@extends('admin.layouts.master')
@section('style')

@endsection
@section('content')
    <div class="container-fluid py-2" style="overflow: hidden;">
    <div class="12">
      <div class="d-lg-flex">
        <div class="row">
            <div class="col-lg-12 mb-0">
                <h6 class="mb-0">All Tasks</h6>
                <div class="d-flex">
                  <p class="font-weight-bolder text-xs">All Tasks</p>
                  <ul>
                    <li class="text-xs">List</li>
                  </ul>
                </div>
              </div>
        </div>
        <div class="ms-auto my-auto mt-lg-0 mt-4">
          <div class="ms-auto my-auto">
            {{-- <button type="button" style="background: #01de98;text-transform:" class="btn bg-gradient-primary btn-sm mb-0"
            data-bs-toggle="modal"data-bs-target="#exampleModal" > Add New Client</button> --}}
          </div>
        </div>
      </div>
  </div>
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <!-- </div> -->
          <div class="row  ">
            <div class="col-lg-12">
              <div class="table-responsive">
                 <table class="table align-items-center mb-0" id="products-list">
                                    <thead style="background-color: #F4F6F8;">
                                        <tr>
                                            <th class="text-xs font-weight-bolder  " style="text-transform: none;">
                                                <div>
                                                    <div class="d-flex  mb-0  ">
                                                        <div class="form-check my-auto">
                                                            <input class="form-check-input customCheckhead"
                                                                type="checkbox">
                                                        </div>
                                                        Task Title
                                                    </div>
                                                </div>
                                            </th>
                                            <th class=" text-xs font-weight-bolder ps-2 ">Task Stage</th>
                                            <th class=" text-xs font-weight-bolder  ps-2  ">Due Date</th>
                                            <th class=" text-xs font-weight-bolder   ps-2 ">Status</th>
                                            <th class=" text-xs font-weight-bolder  ps-2  ">Assign By</th>
                                            <th class=" text-xs font-weight-bolder  ps-2  ">Assign To</th>
                                            {{-- <th class="text-center  text-xs font-weight-bolder ">Action</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($tasks as $task)
                                            @if ($task->task_stage == 1)
                                                <tr>
                                                    <td >
                                                        <div>
                                                            <div class="d-flex px-3 mb-0  ">
                                                                <div class="form-check my-auto">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        id="customCheck1">
                                                                </div>
                                                                <a href="javascript:void(0);"class="showTaskAjax"
                                                                data-id="{{ $task->id }}">
                                                                    <p
                                                                        class="mb-0 py-1 mx-2 font-weight-normal text-xs">
                                                                        {{ $task->title }}</p>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-left  font-weight-normal text-xs ">
                                                        {{ $task->task_stage == 1? 'Data Gathering' :
                                                         ($task->task_stage == 2 ? 'Financial Review':
                                                         ($task->task_stage == 3 ? 'Legal Review': 'NA')) }}

                                                    </td>
                                                    <td class="text-left  font-weight-normal text-xs">
                                                        {{ $task->due_date }}
                                                    </td>
                                                    <td class="text-left font-weight-normal text-xs">
                                                        {{ $task->status ?? '' }}
                                                    </td>
                                                    <td class="text-left font-weight-normal text-xs">
                                                        {{ $task->assignBy->full_name ?? '' }}
                                                    </td>
                                                    <td class="text-left font-weight-normal text-xs">
                                                        {{ $task->assignTo->full_name ?? '' }}
                                                    </td>

                                                    {{-- <td class="align-middle text-center">
                                                        <p class="text-xs font-weight-normal mb-0">
                                                        <div class="dropstart">
                                                            <a href="javascript:;" class="text-secondary"
                                                                id="dropdownMarketingCard" data-bs-toggle="dropdown"
                                                                aria-expanded="false">
                                                                <i class="material-icons text-xl">more_vert</i>
                                                            </a>
                                                            <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                            aria-labelledby="dropdownMarketingCard">

                                                             <li>
                                                                <div class="d-flex align-items-center py-1">
                                                                    <div class="ms-2">
                                                                        @if ($task->status != 'completed')
                                                                            <a
                                                                                href="{{ route('case.task.complete', $task->id) }}">
                                                                                <h6
                                                                                    class="text-xs font-weight-normal my-auto">
                                                                                    Mark as Complete
                                                                                </h6>
                                                                            </a>
                                                                        @else
                                                                            <a href="javascript:;">
                                                                                <h6 class="text-xs font-weight-normal my-auto "
                                                                                    onclick="completeAlert(this)">
                                                                                    Completed
                                                                                </h6>
                                                                            </a>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </li>
                                                            @if ($task->status == 'completed')
                                                            <li>
                                                                <div class="d-flex align-items-center py-1">
                                                                    <div class="ms-2">
                                                                            <a
                                                                                href="{{ route('case.task.complete', $task->id) }}">
                                                                                <h6
                                                                                    class="text-xs font-weight-normal my-auto">
                                                                                    Mark as InComplete
                                                                                </h6>
                                                                            </a>

                                                                    </div>
                                                                </div>
                                                            </li>
                                                            @endif
                                                            <li>
                                                                <div class="d-flex align-items-center py-1">
                                                                    <div class="ms-2">

                                                                                <h6 class="text-xs font-weight-normal my-auto">
                                                                                    <form   class="d-inline-block" action="{{ route('common.task.delete',$task->id) }}" method="POST">
                                                                                        @csrf
                                                                                        @method('DELETE')
                                                                                        <button type="submit" class=" dropdown-item  show-alert-delete-box px-0 text-bold" id="delete" >
                                                                                    Delete
                                                                                </button>
                                                                                </form>
                                                                                </h6>

                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                        </div>
                                                        </p>
                                                    </td> --}}
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
    <!-- Kanban task modal!-->

<div class="modal fade" id="jkanban-info-modal" style="display: none" tabindex="-1" role="dialog">
    <div class="modal-dialog" id="getmodalbody">

    </div>

</div>
@endsection
@section('script')
<script>
    if (document.getElementById('products-list')) {
      const dataTableSearch = new simpleDatatables.DataTable("#products-list", {
        searchable: true,
        fixedHeight: false,
        perPage: 10
      });

      document.querySelectorAll(".export").forEach(function(el) {
        el.addEventListener("click", function(e) {
          var type = el.dataset.type;

          var data = {
            type: type,
            filename: "material-" + type,
          };

          if (type === "csv") {
            data.columnDelimiter = "|";
          }

          dataTableSearch.export(data);
        });
      });
    };
  </script>
     <script>
    function completeAlert(val) {
        toastr.warning('The task is already completed!');
    }
</script>
<script>
    $(document).on('click', '.showTaskAjax', function() {
        var id = $(this).data('id');
        var url = "{{ route('admin.task.edit', ':id') }}";
        url = url.replace(':id', id);
        $.ajax({
            type: 'get',
            url: url,
            success: function(result) {
                console.log(result);
                $('#jkanban-info-modal').modal('show');
                $("#getmodalbody").html(result);
            },
            error: function(error) {
                //   console.log('asd');
                console.log(error);
            }
        });
    });

    $('#jkanban-info-modal').on('hidden.bs.modal', function() {
        console.log('asd')
        $(this).removeData('bs.modal');
    });

    $(document).on("submit", "#chat_form", function(e) {
        e.preventDefault();
        let message = $("#chat_message").val();

        // var today = new Date();
        // var date = today.getFullYear()+'-'+(today.getMonth()+1)+'-'+today.getDate();
        // var time = today.getHours() + ":" + today.getMinutes() + ":" + today.getSeconds();
        var dt = new Date();
        var h = dt.getHours(),
            m = dt.getMinutes();
        var _time = (h > 12) ? (h - 12 + ':' + m + ' PM') : (h + ':' + m + ' AM');
        var date = (dt.getMonth() + 1) + '/' + dt.getDate() + '/' + dt.getFullYear();
        var fullDateTime = date + ' ' + _time;

        // if (chat_type != 1) {
        //     fullDateTime = _time
        // }

        console.log("Message >>>>>>>>>>>", message)

        let messageAppend = '';
        messageAppend += '<div class= "row mb-2 binnacleAddAppned">';
        messageAppend += '<div class= "col-2 mt-2 p-1 order-10" >';
        messageAppend +=
            '<span class="p-2 rounded-circle bg-primary text-white" > {{ ucfirst(Auth::user()->full_name[0] ? Auth::user()->full_name[0] : '') }} </span></div> ';
        messageAppend +=
            '<div class= "col-10 order-2" style = "background: #eeeeee;border-radius: 10px; " > ';
        messageAppend += '<class= "mb-0 pb-0" >';
        messageAppend += '<span style="font-size: 14px;"><b>';
        messageAppend += '{{ ucfirst(Auth::user()->full_name) }}';
        messageAppend += '</b></span>';
        messageAppend += '<span class= "text-lowercase" style="float:right;font-size: 14px;"><b>';
        messageAppend += fullDateTime;
        messageAppend += '</b></span> </p>';
        messageAppend +=
            '<p class="mb-0 pb-0 mt-0 pt-0" style="line-height: 20px;margin-top:5px;font-size: 12px;">';

        if (message != null) {
            messageAppend += message;

        }
        // messageAppend += '</p>';

        messageAppend += '</p></div></div>';


        console.log(messageAppend);
        $(".getMessage").append(messageAppend);
        // url = APP_URL + "/casemanager/task-comment-store";
        var url = "{{ route('admin.task.comment.store') }}";
        $('#chat_btn').attr('disabled', true);
        $.ajax({
            url: url,
            type: "post",
            data: new FormData(this),
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(result) {
                $('#chat_btn').prop('disabled', false);
                $("#chat_message").val("");
                // $(".binnacleAddAppned").remove();

                $('#chat_file').val('').closest('label').attr('data-original-title',
                        'Attach file')
                    .attr('title', 'Attach file');
                // $(".getMessage").empty();

            },
            error: function(result) {
                $('#chat_btn').prop('disabled', false);
                if (result.status ==
                    422) { // when status code is 422, it's a validation issue
                    $.each(result.responseJSON.errors, function(i, error) {
                        toastr.error(error);
                    });
                } else
                    toastr.error(result.error);
                // toastr.error('{{ __('header.something_went_wrong') }}');
            }
        });
    });
    $('#chat_file').on('change', function(e) {
        var filename = e.target.files[0].name;
        $(this).closest('label').attr('data-original-title', filename).attr('title', filename);
    });


    function getTime(date_time) {
        date_time = new Date(date_time);
        return date_time.toLocaleString('en-US', {
            hour: 'numeric',
            minute: 'numeric',
            hour12: true,
            timeZone: 'America/New_York',
        })
    }

    function getDateTime(date_time) {
        date_time = new Date(date_time);
        return date_time.toLocaleString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric',
            hour: 'numeric',
            minute: 'numeric',
            hour12: true,
            timeZone: 'America/New_York',
        });
    }
</script>
@endsection
