@extends('admin.layouts.master')
@section('style')
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

<style>
.choices__inner{
    border: 1px solid #d2d6da;
}
.choices__input{
    background-image: none !important;
}

.nav-link{
color: inherit;
}
.nav-tabs .nav-link.active {
    border-bottom: 4px solid #26B86E;
    background: inherit;
  }
  .nav-tabs .nav-link{
    border: none;
  }
</style>
@endsection
@section('content')

<div class="container-fluid py-2" style="overflow: hidden;">
    <div class="">
      <div class="d-flex justify-content-between">
        <div class="col-lg-5 mb-0">
          <h6 class="mb-0">{{$data->full_name??''}}</h6>
          <div class="d-flex">
            <p class="font-weight-bolder text-xs">{{$data->full_name??''}}</p>
            {{-- <ul class="d-flex justify-content-between"><li class="mx-1 text-xs">Profile</li> <li class=" mx-4 text-xs">General Information</li></ul> --}}
            <ul class="d-flex justify-content-between">
              <li class="mx-0 text-xs">List</li>
              <li class="mx-3 text-xs">{{$data->full_name??''}}</li>
              <li class="mx-2 text-xs tabs_text">Profile</li>
            </ul>

          </div>
        </div>
        {{-- <div class="col-lg-2" style="display: contents;">
            <a >
                <button type="button" class="btn btn-ls  mb-0 text-white btn_base_color"
                data-bs-toggle="modal"
                data-bs-target="#assignModal"
                  style="background: #00659b;text-transform: none;margin-left: -10px; ">Assign Case</button>
              </a>

        </div> --}}

      </div>
  </div>
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="row  ">
            <div class="col-lg-12">
                <div >
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs bg-light">
                      <li class="nav-item">
                        <a class="nav-link active" data-text="profile"  data-bs-toggle="tab" href="#profilesummary">Profile</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" data-text="Cases"  data-bs-toggle="tab" href="#cases">Cases</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" data-text="Account"  data-bs-toggle="tab" href="#account">Account</a>
                      </li>
                    </ul>

                    <!-- Tab panes -->
                    <div class="tab-content">
                           <!-- profile summary -->
                      <div class="tab-pane container active" id="profilesummary">
                            <div class="row mt-3 mb-3">
                        <div class="col-md-3 col-sm-12">
                            <div class="card">
                                {{-- <div class="card-header casemanager_profile"></div> --}}
                                <div class="card-header "></div>
                                <div class="card-body profilebody">
                                     <div class="text-center pt-4">{{$data->full_name??''}}</div>
                                     <div class="text-center pt-1 text-info">{{$data->email??''}}</div>
                                </div>
                                <div class="card-footer">
                                 <div class="row">
                                      <p class="text-sm col-5" ><strong>Contact#:</strong></p>
                                      <p class="text-sm col-7">{{$data->contact??''}}</p>
                                  </div>
                                  <div class="row ">
                                        <p class="text-sm col-5" ><strong>DOB:</strong></p>
                                        <p class="text-sm col-7">{{$data->dob??'NA'}}</p>
                                      </div>
                                      <div class="row ">
                                        <p class="text-sm col-5" ><strong>Location:</strong></p>
                                        <p class="text-sm col-7"> {{$data->address??''}}</p>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                      <a href="javascript:;" class="">
                                          <i class="material-icons text-secondary position-relative text-lg pe-3" onclick="editManager(this)" data-edit="{{ $data }}">edit</i>
                                        </a>
                                  </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    <!-- cases -->
                      <div class="tab-pane fade" id="cases">
                            <div class="row  mt-3">
                                <div class="col-lg-12">

                                    <div class="table-responsive">
                                      <table class="table align-items-center mb-0" id="products-list">
                                        <thead style="background-color: #F4F6F8;border-radius: 10px !important;">
                                          <tr>
                                            <th class="text-xs font-weight-bolder  " style="text-transform: none;">
                                                <div>
                                                <div class="d-flex px-3 mb-0  ">
                                                    <div class="form-check my-auto">
                                                        <input class="form-check-input customCheckhead" type="checkbox">
                                                    </div>
                                                    Case ID
                                                </div>
                                                </div>
                                            </th>
                                            <th class="text-center  text-xs font-weight-bolder " style="text-transform: none;">Case Name</th>
                                            <th class="text-xs font-weight-bolder " style="text-transform: none;">Client Name</th>
                                            <th class="text-xs font-weight-bolder " style="text-transform: none;">Case Type</th>
                                            <th class="text-xs font-weight-bolder " style="text-transform: none;">Add on</th>
                                            <th class="text-xs font-weight-bolder  ps-2" style="text-transform: none;"> Status</th>
                                            <th class="text-xs font-weight-bolder  ps-2" style="text-transform: none;"> Action</th>
                                          </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($cases as $case)
                                          <tr>
                                            <td>
                                              <div>
                                                <div class="d-flex px-3 mb-0  ">
                                                  <div class="form-check my-auto">
                                                    <input class="form-check-input" type="checkbox" id="customCheck1">
                                                  </div>
                                                   <a href="{{ url('admin/kanban-details/'.$case->id.'/1') }}">
                                                    <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">{{$case->case_number??''}}</p>
                                                  </a>
                                                </div>
                                              </div>
                                            </td>
                                            <td class="text-center  text-xs">{{$case->case_name}}</td>
                                            <td class="text-xs text-dark">{{$case->client->first_name??''}} {{$case->client->last_name??''}}</td>
                                            <td class="text-xs text-dark">{{$case->caseType->name??''}}</td>
                                            <td class="text-xs text-dark">{{$case->created_at->format('d-m-Y')}}</td>
                                            <td class=" text-dark">
                                                @if ($case->status == 1)
                                                <button class="badge border-none badge-success  px-2 py-2"
                                                    style="border:none;min-width:69px">
                                                  Approved
                                               </button>
                                                @else
                                                <button class="badge border-none badge-danger  px-2 py-2"
                                                    style="border:none;min-width:69px">
                                                  Pending
                                               </button>
                                                @endif
                                            </td>
                                            <td class="align-middle text-center">
                                              <p class="text-xs font-weight-normal mb-0">
                                              <div class="dropstart">
                                                <a href="javascript:;" class="text-secondary" id="dropdownMarketingCard"
                                                  data-bs-toggle="dropdown" aria-expanded="false">
                                                  <i class="material-icons text-xl">more_vert</i>
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                  aria-labelledby="dropdownMarketingCard">

                                                  <li>
                                                    <div class="d-flex align-items-center py-1">
                                                      <div class="ms-2">
                                                        <h6 class="text-xs font-weight-normal my-auto">
                                                      <a href="{{ url('admin/kanban-details/'.$case->id.'/1') }}"> View</a>
                                                        </h6>
                                                      </div>
                                                    </div>
                                                  </li>
                                                  {{-- <li>
                                                    <div class="d-flex align-items-center py-1">
                                                      <div class="ms-2">
                                                        <h6 class="text-xs font-weight-normal my-auto">
                                                          Delete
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
                      <div class="tab-pane container fade" id="account">
                         <!-- Card Delete Account -->
                    <div class="card mt-4 mb-4" id="delete">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-sm-0 mb-4">
                        <div class="w-50">
                            <h5>Deactivate Account</h5>
                            <p class="text-sm mb-0">Once you Deactivate a Case Manager account, the Case Manager can no longer perform any actions. Please be certain.</p>
                        </div>
                        <div class="w-50 text-end">
                         @if ($data->status == 1)
                         <a href="{{route('update.casemanager.status', $data->id)}}">
                            <button class="btn btn-outline-secondary mb-3 mb-md-0 ms-auto" type="button" name="button">Deactivate</button>
                         </a>
                            @else
                            <a href="{{route('update.casemanager.status', $data->id)}}">
                            <button class="btn btn-outline-secondary mb-3 mb-md-0 ms-auto" type="button" name="button">Activate</button>
                            </a>
                            @endif
                            {{-- <button class="btn bg-gradient-danger mb-0 ms-2" type="button" name="button">Delete Account</button> --}}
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
<div class="modal fade" id="assignModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
aria-hidden="true">
<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Assign Case</h5>
            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="" method="POST" >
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
            <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"  data-bs-dismiss="modal" aria-label="Close"
                    class="btn btn-sm py-2  btn_base_color text-white" >Assign</button>
            </div>
       </form>
    </div>
</div>
</div>
</div>
<!-- ------------------------------------------------------------------ Edit Modal 1--------------------------------------------------------------------- -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
aria-hidden="true">
<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Edit Manager</h5>
            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="{{route('admin.manager.update')}}" method="POST" >
                @csrf
               <input type="hidden" class="form-control" id="edit_id" name="id" >
                <div class="row mb-2">
                    <h6 class="my-0 text-xs">Full Name<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline">
                        <input type="text" class="form-control" id="edit_name" name="full_name" required autocomplete="off" >
                    </div>
              </div>
              <div class="row mb-2">
                <h6 class="my-0 text-xs">Email<sup class="text-danger ">*</sup></h6>
                <div class="input-group input-group-outline">
                    <input type="email" class="form-control" id="edit_email" name="email" require >
                </div>
             </div>
          <div class="row mb-2">
            <h6 class="my-0 text-xs">Telephone<sup class="text-danger ">*</sup></h6>
            <div class="input-group input-group-outline">
                <input type="text" class="form-control" id="edit_contact" name="contact" required autocomplete="off" >
            </div>
      </div>
        <div class="row mb-2">
            <h6 class="my-0 text-xs">DOB<sup class="text-danger ">*</sup></h6>
            <div class="input-group input-group-outline">
                <input type="text" class="form-control" id="edit_dob" name="dob" required autocomplete="off" >
            </div>
      </div>
        <div class="row mb-2">
            <h6 class="my-0 text-xs">Location<sup class="text-danger ">*</sup></h6>
            <div class="input-group input-group-outline">
                <input type="text" class="form-control" id="edit_address" name="address" required autocomplete="off" >
            </div>
      </div>
            <div class="modal-footer ">
            <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"  data-bs-dismiss="modal" aria-label="Close"
                    class="btn btn-sm py-2  btn_base_color text-white" >Update</button>
            </div>
       </form>
    </div>
</div>
</div>
</div>
  @endsection
@section('script')
<script src="{{asset('backend/assets/js/plugins/datatables.js')}}"></script>
<script>
  function editManager(val) {
      data = $(val).attr('data-edit');
      data = JSON.parse(data);

      $('#edit_id').val(data.id);
      $('#edit_name').val(data.full_name);
      $('#edit_email').val(data.email);
      $('#edit_contact').val(data.contact);
       // Format the date before assigning it to the input field
    if (data.dob) {
        let dob = new Date(data.dob);
        let formattedDOB = dob.toISOString().split('T')[0]; // Format: YYYY-MM-DD
        $('#edit_dob').val(formattedDOB);
    } else {
        $('#edit_dob').val('');
    }

       $('#edit_address').val(data.address);
      $('#editModal').modal('show');
  };
</script>
<script>
    if (document.getElementById('products-list')) {
      const dataTableSearch = new simpleDatatables.DataTable("#products-list", {
        searchable: true,
        fixedHeight: false,
        perPage: 5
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
<!--Multiple Select!-->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script>
        if (document.getElementById('choices-tags')) {
      var tags = document.getElementById('choices-tags');
      const examples = new Choices(tags, {
        removeItemButton: true
      });
    }
</script>
<!--Upload Image!-->
<script>
    $("#profileImage").click(function (e) {
      $("#imageUpload").click();
    });

    function fasterPreview(uploader) {
      if (uploader.files && uploader.files[0]) {
        $('#profileImage').attr('src',
          window.URL.createObjectURL(uploader.files[0]));
      }
    }

    $("#imageUpload").change(function () {
      fasterPreview(this);
    });
    $(".nav-tabs .nav-link").on('click',function(){
        let dataText=$(this).attr('data-text');
       $('.tabs_text').text(dataText);
    })
  </script>
@endsection
