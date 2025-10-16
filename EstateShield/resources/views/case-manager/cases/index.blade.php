@extends('case-manager.layouts.master')
@section('style')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

<style>
    .choices__inner {
        border: 1px solid #d2d6da;
    }

    .choices__input {
        background-image: none !important;
    }

    .nav-link {
        color: inherit;
    }

    .nav-tabs .nav-link.active {
        border-bottom: 4px solid #26B86E;
        background: inherit;
    }

    .nav-tabs .nav-link {
        border: none;
    }

    #myKanban .kanban-container {
        width: 2350px !important;
    }
    .kanban-board-header button{
                display: none;
        }
</style>
@endsection
@section('content')

<div class="container-fluid py-2" style="overflow: hidden;">
    <div class="">
        <div class="d-flex justify-content-between">
            <div class="col-lg-8">
                <h6 class="mb-0">Cases</h6>
                <div class="d-flex">
                    <p class="font-weight-bolder text-xs">Cases</p>
                    <ul>
                        <li class="text-xs tabs_text">Board</li>
                    </ul>
                </div>
            </div>
            <div class="ms-auto my-auto mt-lg-0 mt-4">
                <div class="ms-auto my-auto">
                    <button type="button" style="background: #01de98;text-transform:" class="btn bg-gradient-primary btn-sm mb-0" data-bs-toggle="modal" data-bs-target="#caseModal">
                        Add New Case</button>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="row  ">
                    <div class="col-lg-12">
                        <div>
                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs bg-light">
                                <li class="nav-item">
                                    <a class="nav-link active" data-text="Board" data-bs-toggle="tab" href="#Board">Board</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-text="List" data-bs-toggle="tab" href="#list">List</a>
                                </li>
                            </ul>

                            <!-- Tab panes -->
                            <div class="tab-content">
                                <!-- Board -->
                                <div class="tab-pane px-3 active" id="Board">
                                     <p class="mt-2 fw-bold">Below is the list of cases continuing with Gavel. To view the list of manual client cases <a href="{{route('switch.manual.gavel.cases')  }}" target="_blank" class="text-primary text-decoration-underline">click here</a> </p>
                                    <div class="mt-3 kanban-container">
                                        <div class="py-2 min-vh-100 d-inline-flex" style="overflow-x: auto">
                                            <div id="myKanban"></div>
                                        </div>
                                    </div>
                                </div>
                                <!-- List -->
                                <div class="tab-pane fade" id="list">
                                    <div class="row mt-3">
                                        <div class="col-lg-12">
                                            <div class="card">
                                                <div class="row ">
                                                    <div class="col-lg-12">

                                                        <div class="table-responsive">
                                                            <table class="table align-items-center mb-0" id="products-list">
                                                                <thead style="background-color: #F4F6F8;">
                                                                    <tr>
                                                                        <th class="text-xs font-weight-bolder  " style="text-transform: none;">
                                                                            <div>
                                                                                <div class="d-flex px-3 mb-0  ">
                                                                                    <div class="form-check my-auto">
                                                                                        <input class="form-check-input customCheckhead" type="checkbox">
                                                                                    </div>
                                                                                    Case Title
                                                                                </div>
                                                                            </div>
                                                                        </th>
                                                                            <th class=" text-xs font-weight-bolder  ps-2">Added By</th>
                                                                        <th class=" text-xs font-weight-bolder  ps-2">Date</th>
                                                                        <th class=" text-xs font-weight-bolder  ps-2">Case Stage</th>
                                                                        <th class="text-center  text-xs font-weight-bolder ">Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($casesList as $case)
                                                                    <tr>
                                                                        <td>
                                                                            <div>
                                                                                <div class="d-flex px-3 mb-0  ">
                                                                                    <div class="form-check my-auto">
                                                                                        <input class="form-check-input" type="checkbox" id="customCheck1">
                                                                                    </div>
                                                                                    <a href="{{ route('casemanager.ckanban.case', [$case->id,1]) }}">
                                                                                        <p class="mb-0 py-1 mx-2 font-weight-normal text-xs">{{$case->case_name??''}}</p>
                                                                                    </a>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                         <td class="text-left  font-weight-normal text-xs" >
                                                                            {{$case->user->full_name??''}}
                                                                            </td>
                                                                         <td class="text-left  font-weight-normal text-xs">
                                                                            {{$case->created_at->format('d-m-Y')}}
                                                                        </td>
                                                                        <td class="text-left font-weight-normal text-xs">
                                                                            {{ $case->case_stage == 1 ? 'Data Gathering' : ($case->case_stage == 2 ? 'Financial Review' : ($case->case_stage == 3 ? 'Legal Review' : ($case->case_stage == 4 ? 'Pending Client Action(s)' :
                                                        ($case->case_stage == 5 ? 'Documents Drafted' : ($case->case_stage == 6 ? 'Sent For Approval' : ($case->case_stage == 7 ? 'Approved'  :
                                                        ($case->case_stage == 8 ? 'Documents Signed' :($case->case_stage == 9 ? 'Completed': 'NA')))))))) }}
                                                                        </td>
                                                                        <td class="align-middle text-center">
                                                                            <p class="text-xs font-weight-normal mb-0">
                                                                                <div class="dropstart">
                                                                                    <a href="javascript:;" class="text-secondary" id="dropdownMarketingCard" data-bs-toggle="dropdown" aria-expanded="false">
                                                                                        <i class="material-icons text-xl">more_vert</i>
                                                                                    </a>
                                                                                    <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3" aria-labelledby="dropdownMarketingCard">
                                                                                        <li class="d-flex">
                                                                                            <div class="d-flex align-items-center py-1" onclick="editCase({{ $case->id }})">
                                                                                                <div class="ms-2">
                                                                                                    <h6 class="text-xs font-weight-normal my-auto" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                                                                                        Edit
                                                                                                    </h6>
                                                                                                </div>
                                                                                            </div>
                                                                                        </li>

                                                                                        <li>
                                                                                            <div class="d-flex align-items-center py-1">
                                                                                                <div class="ms-2">
                                                                                                    <h6 class="text-xs font-weight-normal my-auto">
                                                                                                        <a href="{{ route('casemanager.ckanban.case', [$case->id,1]) }}"> View</a>
                                                                                                    </h6>
                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                        {{-- <li>
                                                                                            <div
                                                                                                class="d-flex align-items-center py-1">
                                                                                                <div class="ms-2">
                                                                                                    <h6 class="text-xs font-weight-normal my-auto">
                                                                                                        <form   class="d-inline-block" action="{{route('mcases.destroy',$case->id) }}" method="POST">
                                                                                                            @csrf
                                                                                                            @method('DELETE')
                                                                                                            <button type="submit" class=" dropdown-item  show-alert-delete-box px-0 text-bold" id="delete" >
                                                                                                        Delete
                                                                                                    </button>
                                                                                                    </form>
                                                                                                      </h6>
                                                                                                </div>
                                                                                            </div>
                                                                                        </li> --}}
                                                                                    </ul>
                                                                                </div>
                                                                            </p>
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
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ------------------------------------------------------------------Assign Model 1--------------------------------------------------------------------- -->
<div class="modal fade" id="assignModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Assign Case</h5>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="POST">
                    @csrf
                    <div class="row mb-2">
                        <h6 class="my-0 text-sm">Select Client<sup class="text-danger ">*</sup></h6>
                        <div class="input-group input-group-outline">
                            <select class="form-control" name="case_id" required>
                                <option value="" disabled>Select Client</option>
                                <option value="">Jhon Deo</option>
                                <option value="">Trump </option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer ">
                        <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;" data-bs-dismiss="modal" aria-label="Close" class="btn btn-sm py-2  btn_base_color text-white">Assign</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Kanban task modal!-->
<div class="modal fade" id="jkanban-info-modal" style="display: none" tabindex="-1" role="dialog">
    <div class="modal-dialog ">

    </div>

</div>

<!-- ------------------------------------------------------------------Create Case --------------------------------------------------------------------- -->
<div class="modal fade" id="caseModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Add New Case</h5>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
              <form action="{{route('mcases.store')}}" method="POST" >
                  @csrf
                  <div class="row mb-2">
                    <h6 class="my-0 text-xs">Select Client<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline">
                        <select class="form-control" name="client_id" required>
                         <option value="" selected disabled>Select Client</option>
                         @foreach ($clients as $client)
                         <option value="{{$client->id}}">{{$client->first_name}} {{$client->last_name}}</option>
                         @endforeach
                       </select>
                    </div>
              </div>
                  <div class="row mb-2">
                      <h6 class="my-0 text-sm">Case #<sup class="text-danger ">*</sup></h6>
                      <div class="input-group input-group-outline">
                          {{-- <input type="text" class="form-control" name="case_id" value="Cas12344" readonly > --}}
                          <input type="text" class="form-control" name="case_number" value="{{ \Illuminate\Support\Str::random(3) . rand(10000, 99999) }}" readonly >
                      </div>
                </div>
                <div class="row mb-2">
                  <h6 class="my-0 text-xs">Case Name<sup class="text-danger ">*</sup></h6>
                  <div class="input-group input-group-outline">
                      <input type="text" class="form-control" name="case_name" required autocomplete="off" >
                  </div>
            </div>
            {{-- <div class="row mb-2">
              <h6 class="my-0 text-xs">Case Type<sup class="text-danger ">*</sup></h6>
              <div class="input-group input-group-outline">
                  <select class="form-control" name="case_type_id" required>
                      <option value="" selected disabled>Select Case Type</option>
                       <option value="{{ basicPlan()->id }}">{{ basicPlan()->name }}</option>
                        <option value="{{ premiumPlan()->id }}">{{ premiumPlan()->name }}</option>
                  </select>
              </div>
            </div>
            <div class="row mb-2">
            <h6 class="my-0 text-xs">Case Template<sup class="text-danger ">*</sup></h6>
            <div class="input-group input-group-outline">
                <select class="form-control" name="template_id[]" id="choices-tags" multiple required>
                    @foreach ($templates as $template)
                        <option value="{{$template->id}}">{{$template->title}}</option>
                    @endforeach
                </select>
            </div>
           </div> --}}
    <div class="row mb-2">
      <h6 class="my-0 text-sm">Case Manager<sup class="text-danger ">*</sup></h6>
      <div class="input-group input-group-outline">
          <select class="form-control" name="manager_id" required>
              <option value="{{Auth::id()}}" selected >{{Auth::user()->full_name??''}}</option>
              {{-- @foreach ($managers as $manager)
              <option value="{{$manager->id}}">{{$manager->full_name}}</option>
              @endforeach --}}
          </select>
      </div>
  </div>
  <div class="row mb-2">
      <h6 class="my-0 text-xs">Financial Advisor<sup class="text-danger ">*</sup></h6>
      <div class="input-group input-group-outline">
          <select class="form-control" name="advisor_id" required>
              <option value=""selected disabled>Select Financial Advisor</option>
              @foreach ($advisors as $advisor)
              <option value="{{$advisor->id}}">{{$advisor->full_name}}</option>
              @endforeach
          </select>
      </div>
  </div>
  <div class="row mb-2">
      <h6 class="my-0 text-xs">Attorney<sup class="text-danger ">*</sup></h6>
      <div class="input-group input-group-outline">
          <select class="form-control" name="attorney_id" required>
              <option value=""selected disabled>Select Attorney</option>
              @foreach ($attorney as $attorney)
              <option value="{{$attorney->id}}">{{$attorney->full_name}}</option>
              @endforeach
          </select>
      </div>
  </div>
  <div class="row mb-2">
    <h6 class="my-0 text-xs">Case Close Date<sup class="text-danger ">*</sup></h6>
    <div class="input-group input-group-outline">
        <input type="date" class="form-control" name="close_date" required autocomplete="off" >
    </div>
</div>
 <div class="modal-footer ">
  <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"  data-bs-dismiss="modal" aria-label="Close"
    class="btn btn-sm py-2  btn_base_color text-white" >Add</button>
   </div>
  </form>
            </div>
        </div>
    </div>
</div>

 <!-- ------------------------------------------------------------------edit Case --------------------------------------------------------------------- -->
 <div class="modal fade" id="editCaseModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
 aria-hidden="true">
 <div class="modal-dialog modal-dialog-centered" role="document" id="getmodalbody">
 </div>
</div>
@endsection
@section('script')
<!--Multiple Select!-->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>

<script>
    function editCase(id) {

        var url = "{{ route('mcases.edit', ':id') }}";
        url = url.replace(':id', id);
        $.ajax({
            type: 'get',
            url: url,
            success: function(result) {
                console.log(result);
                $('#editCaseModal').modal('show');
                $("#getmodalbody").html(result);
            },
            error: function(error) {
                //   console.log('asd');
                // console.log(error);
            }
        });
    };


</script>
<script>
    if (document.getElementById('products-list')) {
        const dataTableSearch = new simpleDatatables.DataTable("#products-list", {
            searchable: true
            , fixedHeight: false
            , perPage: 5
        });

        document.querySelectorAll(".export").forEach(function(el) {
            el.addEventListener("click", function(e) {
                var type = el.dataset.type;

                var data = {
                    type: type
                    , filename: "material-" + type
                , };

                if (type === "csv") {
                    data.columnDelimiter = "|";
                }

                dataTableSearch.export(data);
            });
        });
    };
    $(".nav-tabs .nav-link").on('click', function() {
        let dataText = $(this).attr('data-text');
        $('.tabs_text').text(dataText);
    })

</script>


<!--Multiple Select!-->


<script>
    //        $(document).ready(function() {

    // $("#Calendar").removeClass("show");
    // $("#Calendar").removeClass("active");

    // });
    if (document.getElementById('choices-tags')) {
        var tags = document.getElementById('choices-tags');
        const examples = new Choices(tags, {
            removeItemButton: true
        });
    }

</script>


<!--*********************Kanban******-----!-->
<!--*********************Kanban******-----!-->
<script>
        // jkanban init

        (function() {
            const itempppppppp = [];
            for (let i = 0; i < 4; i++) {
                const newItem = {
                    id: `_task_do_something_id_${i + 1}`,
                    title: '<p class="text mb-0"><div class="form-check  mt-2"><div class="d-flex "><div class="d-flex w-75"><input class="form-check-input chk"type="checkbox" name="chk[]" style="margin-left: 15px !important;border-radius: 2.35rem !important;"><p class="mb-0" style="padding-left: 10px"><strong>Case abc</strong></p></div><div class="w-25"><p class="ml-auto mb-0">12/07</p></div></div><div class="px-3 py-2"><img src="{{ asset('backend/assets/img/default_icon.png') }}" class="borad_icon_img " ></div></div></p>',
                    class: ["border-radius-xl"]
                };
                itempppppppp.push(newItem);
            }
            if (document.getElementById("myKanban")) {
                var KanbanTest = new jKanban({
                    element: "#myKanban",
                    gutter: "10px",
                    widthBoard: "270px",
                    click: el => {
                      var caseId = el.getAttribute("data-eid");
                       const caseStage =1;
                        var route = '{{ route('casemanager.ckanban.case', [ ':id ',':caseStage']) }}'
                        const url = route.replace(':id', caseId).replace(':caseStage', caseStage);
                        window.location.href = url;



                    },
                    dragEl: function(el, source) {
                        console.log(source);

                    },
                    //drag and drop function
                    dropEl: function(el, target, source, sibling) {


                        var targetBoard = target.closest(".kanban-board");
                        var targetBoardId = targetBoard.getAttribute("data-id");
                        var taskId = el.dataset.eid;
                        $.ajax({
                            type: "POST",
                            url: "{{ route('case.stage.update') }}", // Replace with your Laravel route
                            data: {
                                _token: "{{ csrf_token() }}",
                                taskId: taskId,
                                newStage: targetBoardId
                            },
                            success: function(response) {
                                //update counter of items in board
                                var main = source.closest(".kanban-board");
                                var counter = main.querySelector(
                                    ".kanban-board-header .kanban-title-board .caseCount");
                                var count = counter.textContent.trim();
                                counter.textContent = parseInt(count) - 1;
                                var main = target.closest(".kanban-board");
                                var counter = main.querySelector(
                                    ".kanban-board-header .kanban-title-board .caseCount");
                                var count = counter.textContent.trim();
                                counter.textContent = parseInt(count) + 1;

                                toastr.info('Case Stage updated successfully');
                            },
                            error: function(error) {
                                // Handle error, if needed
                                toastr.error('Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
                            }
                        });
                    },
                    buttonClick: function(el, boardId) {

                        if (
                            document.querySelector("[data-id='" + boardId + "'] .itemform") ===
                            null
                        ) {
                            // create a form to enter element
                            var formItem = document.createElement("form");
                            formItem.setAttribute("class", "itemform");
                            formItem.innerHTML = `<div class="input-group">
          <textarea class="form-control" rows="2" autofocus></textarea>
          </div>
          <div class="form-group">
            <button type="submit" class="btn bg-gradient-success btn-sm pull-end">Add</button>
            <button type="button" id="kanban-cancel-item" class="btn bg-gradient-light btn-sm pull-end me-2">Cancel</button>
          </div>`;

                            KanbanTest.addForm(boardId, formItem);
                            formItem.addEventListener("submit", function(e) {
                                e.preventDefault();
                                var text = e.target[0].value;
                                let newTaskId =
                                    "_" + text.toLowerCase().replace(/ /g, "_") + boardId;
                                KanbanTest.addElement(boardId, {
                                    id: newTaskId,
                                    title: text,
                                    class: ["border-radius-xl"]
                                });
                                formItem.parentNode.removeChild(formItem);
                            });
                            document.getElementById("kanban-cancel-item").onclick = function() {
                                formItem.parentNode.removeChild(formItem);
                            };
                        }
                    },
                    addItemButton: true,

                    boards: @php echo json_encode($boards);@endphp
                });

                var addBoardDefault = document.getElementById("jkanban-add-new-board");
                addBoardDefault.addEventListener("click", function() {
                    let newBoardName = document.getElementById("jkanban-new-board-name")
                        .value;
                    let newBoardId = "_" + newBoardName.toLowerCase().replace(/ /g, "_");
                    KanbanTest.addBoards([{
                        id: newBoardId,
                        title: newBoardName,
                        item: []
                    }]);
                    document.querySelector('#new-board-modal').classList.remove('show');
                    document.querySelector('body').classList.remove('modal-open');

                    document.querySelector('.modal-backdrop').remove();
                });

                var updateTask = document.getElementById("jkanban-update-task");
                updateTask.addEventListener("click", function() {
                    let jkanbanInfoModalTaskId = document.querySelector(
                        "#jkanban-info-modal #jkanban-task-id"
                    );
                    let jkanbanInfoModalTaskTitle = document.querySelector(
                        "#jkanban-info-modal #jkanban-task-title"
                    );
                    let jkanbanInfoModalTaskAssignee = document.querySelector(
                        "#jkanban-info-modal #jkanban-task-assignee"
                    );
                    let jkanbanInfoModalTaskDescription = document.querySelector(
                        "#jkanban-info-modal #jkanban-task-description"
                    );
                    KanbanTest.replaceElement(jkanbanInfoModalTaskId.value, {
                        title: jkanbanInfoModalTaskTitle.value,
                        assignee: jkanbanInfoModalTaskAssignee.value,
                        description: jkanbanInfoModalTaskDescription.value
                    });
                    jkanbanInfoModalTaskId.value = jkanbanInfoModalTaskId.value;
                    jkanbanInfoModalTaskTitle.value = jkanbanInfoModalTaskTitle.value;
                    jkanbanInfoModalTaskAssignee.value = jkanbanInfoModalTaskAssignee.value;
                    jkanbanInfoModalTaskDescription.value = jkanbanInfoModalTaskDescription.value;
                    document.querySelector('#jkanban-info-modal').classList.remove('show');
                    document.querySelector('body').classList.remove('modal-open');
                    document.querySelector('.modal-backdrop').remove();


                });
            }
        })();
    </script>
@endsection
