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

</style>
@endsection
@section('content')

<div class="container-fluid py-2" style="overflow: hidden;">
    <div class="">
      <div class="d-flex justify-content-between">
        <div class="col-lg-5 mb-0">
          <h6 class="mb-0">Username</h6>
          <div class="d-flex">
            {{-- <ul class="d-flex justify-content-between"><li class="mx-1 text-xs">Profile</li> <li class=" mx-4 text-xs">General Information</li></ul> --}}
            <ul class="d-flex justify-content-between">
                <li class="font-weight-bolder mx-1 text-xs">Case Manager</li>
              <li class="mx-4 text-xs">List</li>
              <li class="mx-4 text-xs">Username</li>
              <li class="mx-4 text-xs">Portfolio</li>
            </ul>

          </div>
        </div>

      </div>
  </div>
    <div class="row">
        <div class="card">
          <div class="row  ">
            <div class="col-lg-12">
                <div class="container"  style="padding: 0px;">

                            <div class="row mt-3 mb-3">
                        <div class="col-md-5 col-sm-12">
                            <div class="card">
                                {{-- <div class="card-header casemanager_profile"></div> --}}
                                <div class="row">
                                    <div class="col-5">
                                        <div class="avatar avatar-xl position-relative mt-2 ml-3">
                                            <img src="{{asset('backend/assets/img/default_icon.png')}}" alt="bruce"
                                                class="w-100 rounded shadow-sm" style="border-radius: 50% !important;margin-left:20px">
                                        </div>
                                    </div>
                                <div class="col-7">
                                    <div class=" pt-4">Kristein Hanbay</div>
                                    <div class=" pt-1 text-info">kristein@gmail.com</div>
                                </div>
                                </div>
                                <div class="card-footer pb-0" >
                                    <div class="row ">
                                        <p class="text-sm col-5" ><strong>Date of Birth:</strong></p>
                                        <p class="text-sm col-7">12-02-1998</p>
                                        </div>
                                 <div class="row">
                                      <p class="text-sm col-5" ><strong>Contact#:</strong></p>
                                      <p class="text-sm col-7">654687465414</p>
                                  </div>

                                    <div class="row ">
                                    <p class="text-sm col-5" ><strong>Location:</strong></p>
                                    <p class="text-sm col-7">123 hawkin street, Califonia</p>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class=" row">
                        <div class="d-lg-flex">
                         <h5>Cases</h5>
                         <div class="ms-auto my-auto mt-lg-0 mt-4">
                            <div class="ms-auto my-auto">
                              <div class="dropdown d-inline">
                                  <a href="javascript:;" style="padding-bottom: 5px; padding-top: 5px;" class="btn btn-outline-dark dropdown-toggle mb-0 " data-bs-toggle="dropdown" id="navbarDropdownMenuLink2">
                                    ALl
                                  </a>
                                  <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3" aria-labelledby="navbarDropdownMenuLink2" data-popper-placement="left-start">
                                    <li><a class="dropdown-item border-radius-md" href="javascript:;">Complete</a></li>
                                    <li><a class="dropdown-item border-radius-md" href="javascript:;">In Progress</a></li>
                                  </ul>
                                </div>
                            </div>
                          </div>
                        </div>
                         <div class="row mt-4  ">
                            <div class="col-lg-12">

                              <div class="table-responsive">
                                <table class="table align-items-center mb-0">
                                  <thead style="background-color: #F4F6F8;border-radius: 10px !important;">
                                    <tr>
                                      <th class="text-xs font-weight-bolder " style="text-transform: none;">Case ID</th>
                                      <th class="text-center  text-xs font-weight-bolder " style="text-transform: none;">Case Name</th>
                                      <th class="text-xs font-weight-bolder " style="text-transform: none;">Case Manager</th>
                                      <th class="text-xs font-weight-bolder " style="text-transform: none;">Case Type</th>
                                      <th class="text-xs font-weight-bolder " style="text-transform: none;">Add on</th>
                                      <th class="text-xs font-weight-bolder  ps-2" style="text-transform: none;"> Status</th>
                                      <th class="text-xs font-weight-bolder  ps-2" style="text-transform: none;"> Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div>
                                          <div class="d-flex px-3 mb-0  ">
                                            <div class="form-check my-auto">
                                              <input class="form-check-input" type="checkbox" id="customCheck1">
                                            </div>
                                            <a href="#">
                                              <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">RB12345</p>
                                            </a>
                                          </div>
                                        </div>
                                      </td>
                                      <td class="text-center  text-xs">Civil Case</td>
                                      <td class="text-xs text-dark">Alyse Brooklyn</td>
                                      <td class="text-xs text-dark">Lorem ipsum</td>
                                      <td class="text-xs text-dark">02/23/2023</td>
                                       <td class=" text-dark">
                                        <button class="badge border-none badge-success  px-3 py-2" style="border:none">Complete</button>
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
                                                <a href="#"> View</a>
                                                  </h6>
                                                </div>
                                              </div>
                                            </li>
                                            <li>
                                              <div class="d-flex align-items-center py-1">
                                                <div class="ms-2">
                                                  <h6 class="text-xs font-weight-normal my-auto">
                                                    Delete
                                                  </h6>
                                                </div>
                                              </div>
                                            </li>
                                          </ul>
                                        </div>
                                        </p>
                                      </td>

                                    </tr>
                                    <tr>
                                        <td>
                                          <div>
                                            <div class="d-flex px-3 mb-0  ">
                                              <div class="form-check my-auto">
                                                <input class="form-check-input" type="checkbox" id="customCheck1">
                                              </div>
                                              <a href="#">
                                                <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">RB12345</p>
                                              </a>
                                            </div>
                                          </div>
                                        </td>
                                        <td class="text-center  text-xs">Civil Case</td>
                                        <td class="text-xs text-dark">Alyse Brooklyn</td>
                                        <td class="text-xs text-dark">Lorem ipsum</td>
                                        <td class="text-xs text-dark">02/23/2023</td>
                                         <td class=" text-dark">
                                          <button class="badge border-none badge-success  px-3 py-2" style="border:none">Complete</button>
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
                                                  <a href="#"> View</a>
                                                    </h6>
                                                  </div>
                                                </div>
                                              </li>
                                              <li>
                                                <div class="d-flex align-items-center py-1">
                                                  <div class="ms-2">
                                                    <h6 class="text-xs font-weight-normal my-auto">
                                                      Delete
                                                    </h6>
                                                  </div>
                                                </div>
                                              </li>
                                            </ul>
                                          </div>
                                          </p>
                                        </td>

                                      </tr>
                                      <tr>
                                        <td>
                                          <div>
                                            <div class="d-flex px-3 mb-0  ">
                                              <div class="form-check my-auto">
                                                <input class="form-check-input" type="checkbox" id="customCheck1">
                                              </div>
                                              <a href="#">
                                                <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">RB12345</p>
                                              </a>
                                            </div>
                                          </div>
                                        </td>
                                        <td class="text-center  text-xs">Civil Case</td>
                                        <td class="text-xs text-dark">Alyse Brooklyn</td>
                                        <td class="text-xs text-dark">Lorem ipsum</td>
                                        <td class="text-xs text-dark">02/23/2023</td>
                                         <td class=" text-dark">
                                            <button class="badge border-none badge-danger px-3 py-2" style="border:none">In Progress</button>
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
                                                  <a href="#"> View</a>
                                                    </h6>
                                                  </div>
                                                </div>
                                              </li>
                                              <li>
                                                <div class="d-flex align-items-center py-1">
                                                  <div class="ms-2">
                                                    <h6 class="text-xs font-weight-normal my-auto">
                                                      Delete
                                                    </h6>
                                                  </div>
                                                </div>
                                              </li>
                                            </ul>
                                          </div>
                                          </p>
                                        </td>

                                      </tr>
                                      <tr>
                                        <td>
                                          <div>
                                            <div class="d-flex px-3 mb-0  ">
                                              <div class="form-check my-auto">
                                                <input class="form-check-input" type="checkbox" id="customCheck1">
                                              </div>
                                              <a href="#">
                                                <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">RB12345</p>
                                              </a>
                                            </div>
                                          </div>
                                        </td>
                                        <td class="text-center  text-xs">Civil Case</td>
                                        <td class="text-xs text-dark">Alyse Brooklyn</td>
                                        <td class="text-xs text-dark">Lorem ipsum</td>
                                        <td class="text-xs text-dark">02/23/2023</td>
                                         <td class=" text-dark">
                                          <button class="badge border-none badge-success  px-3 py-2" style="border:none">Complete</button>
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
                                                  <a href="#"> View</a>
                                                    </h6>
                                                  </div>
                                                </div>
                                              </li>
                                              <li>
                                                <div class="d-flex align-items-center py-1">
                                                  <div class="ms-2">
                                                    <h6 class="text-xs font-weight-normal my-auto">
                                                      Delete
                                                    </h6>
                                                  </div>
                                                </div>
                                              </li>
                                            </ul>
                                          </div>
                                          </p>
                                        </td>

                                      </tr>
                                      <tr>
                                        <td>
                                          <div>
                                            <div class="d-flex px-3 mb-0  ">
                                              <div class="form-check my-auto">
                                                <input class="form-check-input" type="checkbox" id="customCheck1">
                                              </div>
                                              <a href="#">
                                                <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">RB12345</p>
                                              </a>
                                            </div>
                                          </div>
                                        </td>
                                        <td class="text-center  text-xs">Civil Case</td>
                                        <td class="text-xs text-dark">Alyse Brooklyn</td>
                                        <td class="text-xs text-dark">Lorem ipsum</td>
                                        <td class="text-xs text-dark">02/23/2023</td>
                                         <td class=" text-dark">
                                            <button class="badge border-none badge-danger px-3 py-2" style="border:none">In Progress</button>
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
                                                  <a href="#"> View</a>
                                                    </h6>
                                                  </div>
                                                </div>
                                              </li>
                                              <li>
                                                <div class="d-flex align-items-center py-1">
                                                  <div class="ms-2">
                                                    <h6 class="text-xs font-weight-normal my-auto">
                                                      Delete
                                                    </h6>
                                                  </div>
                                                </div>
                                              </li>
                                            </ul>
                                          </div>
                                          </p>
                                        </td>

                                      </tr>
                                      <tr>
                                        <td>
                                          <div>
                                            <div class="d-flex px-3 mb-0  ">
                                              <div class="form-check my-auto">
                                                <input class="form-check-input" type="checkbox" id="customCheck1">
                                              </div>
                                              <a href="#">
                                                <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">RB12345</p>
                                              </a>
                                            </div>
                                          </div>
                                        </td>
                                        <td class="text-center  text-xs">Civil Case</td>
                                        <td class="text-xs text-dark">Alyse Brooklyn</td>
                                        <td class="text-xs text-dark">Lorem ipsum</td>
                                        <td class="text-xs text-dark">02/23/2023</td>
                                         <td class=" text-dark">
                                          <button class="badge border-none badge-success  px-3 py-2" style="border:none">Complete</button>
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
                                                  <a href="#"> View</a>
                                                    </h6>
                                                  </div>
                                                </div>
                                              </li>
                                              <li>
                                                <div class="d-flex align-items-center py-1">
                                                  <div class="ms-2">
                                                    <h6 class="text-xs font-weight-normal my-auto">
                                                      Delete
                                                    </h6>
                                                  </div>
                                                </div>
                                              </li>
                                            </ul>
                                          </div>
                                          </p>
                                        </td>

                                      </tr>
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
  @endsection
@section('script')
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

  </script>
@endsection
