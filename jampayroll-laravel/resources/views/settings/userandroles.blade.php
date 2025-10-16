@extends('admin.layouts.app')
@section('page_heading', 'Settings')
@section('content')
    <style>
        .small-icon {
            font-size: 20px;
            /* Adjust the size as needed */
        }

        .nav-pills .nav-link {
            color: #333;
            /* Default color for non-active tabs */
            background-color: transparent;
            /* Ensure no background color */
            border-bottom: 2px solid transparent;
            /* Invisible underline for non-active tabs */
        }

        .nav-pills .nav-link.active {
            color: #09C063;
            /* Active tab color */
            background-color: transparent;
            box-shadow: none;
            /* Remove background color */
            border-bottom: 3px solid #09C063;
            border-radius: 0%;
            /* Green underline for active tab */
        }

        .form-switch .form-check-input:checked {
            border-color: #09C063;
            background-color: #09C063;
        }

        .bg-greengradient {
            background: #8AC267;
        }
    </style>
    <main class="main-content  mt-0 px-2">
        <div class="container-fluid  py-1">

            <div class="row mb-5">
                <div class="col-lg-3">
                    @include('settings.tabs')
                </div>
                <div class="col-lg-9 mt-lg-0 mt-4">
                    <div class="card card-body px-0" id="basic-info">
                        <div class="card-header ">
                            <div class="row">
                                <div class="col-6">
                                    <h5 class="">Users & Roles</h5>
                                </div>
                                <div class="col-6 text-end">

                                </div>
                                <div class="col-6 align-items-center">
                                    <div class="col-lg-12 col-sm-8">
                                        <div class="nav-wrapper position-relative end-0">
                                            <ul class="nav nav-pills nav-fill p-1" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link mb-0 px-0 py-1  active " data-bs-toggle="tab"
                                                        href="#payroll_frequency" role="tab" aria-selected="true">
                                                        Users
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link mb-0 px-0 py-1 " data-bs-toggle="tab" href="#shifts"
                                                        role="tab" aria-selected="false">
                                                        Roles
                                                    </a>
                                                </li>

                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-0 px-0">
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="payroll_frequency" role="tabpanel"
                                    aria-labelledby="home-tab">
                                    <div class="text-end my-2">
                                        <button data-bs-toggle="modal" data-bs-target="#payroll-modal"
                                            class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0 mx-3"
                                            type="submit">Invite User</button>
                                    </div>
                                    <div class="table table-responsive">
                                        <table class="table align-items-center mb-0">
                                            <thead class="bg-lightgreen">
                                                <tr>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                        User Name</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                        Email</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                        Role</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                        Status</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                        Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="px-4 py-1">
                                                        Adam Barnett
                                                    </td>
                                                    <td>
                                                        Adam@gmail.com
                                                    </td>
                                                    <td>
                                                        Admin
                                                    </td>
                                                    <td class="text-success d-flex">
                                                        Active
                                                        <div
                                                            class=" mx-2 form-check form-switch my-auto is-filled text-success">
                                                            <input class="form-check-input" checked="" type="checkbox"
                                                                id="flexSwitchCheckDefault2">
                                                        </div>

                                                    </td>
                                                    <td class="px-2 py-1">
                                                        <a href=""> <i class="fa fa-edit text-success"></i></a>
                                                        <a href=""> <i class="fa fa-trash text-danger"></i></a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="px-4 py-1">
                                                        Keanu Ortiz
                                                    </td>
                                                    <td>
                                                        Keanu@gmail.com
                                                    </td>
                                                    <td>
                                                        Manager
                                                    </td>
                                                    <td class="text-success d-flex">
                                                        Active
                                                        <div
                                                            class=" mx-2 form-check form-switch my-auto is-filled text-success">
                                                            <input class="form-check-input" checked="" type="checkbox"
                                                                id="flexSwitchCheckDefault2">
                                                        </div>

                                                    </td>
                                                    <td class="px-2 py-1">
                                                        <a href=""> <i class="fa fa-edit text-success"></i></a>
                                                        <a href=""> <i class="fa fa-trash text-danger"></i></a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="px-4 py-1">
                                                        Philip Grand
                                                    </td>
                                                    <td>
                                                        Philip@gmail.com
                                                    </td>
                                                    <td>
                                                        Finance Manager
                                                    </td>
                                                    <td class="text-success d-flex">
                                                        Active
                                                        <div
                                                            class=" mx-2 form-check form-switch my-auto is-filled text-success">
                                                            <input class="form-check-input" checked="" type="checkbox"
                                                                id="flexSwitchCheckDefault2">
                                                        </div>

                                                    </td>
                                                    <td class="px-2 py-1">
                                                        <a href=""> <i class="fa fa-edit text-success"></i></a>
                                                        <a href=""> <i class="fa fa-trash text-danger"></i></a>
                                                    </td>
                                                </tr>
                                                

                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="tab-pane fade show Shifts" id="shifts" role="tabpanel"
                                    aria-labelledby="home-tab">
                                    <div class="text-end my-2">
                                        <a href="{{route('settings.view','newrole')}}"
                                            class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0 mx-3"
                                            >New Role</a>
                                    </div>
                                    <div class="table table-responsive">
                                        <table class="table align-items-center mb-0">
                                            <thead class="bg-lightgreen">
                                                <tr>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                        Role Name</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                        Description</th>
                                                   
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                        Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="px-4 py-1">
                                                        Admin
                                                    </td>
                                                    <td>
                                                        Unrestricted access to all modules.
                                                    </td>
                                                    
                                                    <td class="px-2 py-1">
                                                        <a href=""> <i class="fa fa-edit text-success"></i></a>
                                                        <a href=""> <i class="fa fa-trash text-danger"></i></a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="px-4 py-1">
                                                        User
                                                    </td>
                                                    <td>
                                                        Restricted User
                                                    </td>
                                                    
                                                    <td class="px-2 py-1">
                                                        <a href=""> <i class="fa fa-edit text-success"></i></a>
                                                        <a href=""> <i class="fa fa-trash text-danger"></i></a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="px-4 py-1">
                                                        Manager
                                                    </td>
                                                    <td>
                                                        Restricted User
                                                    </td>
                                                    
                                                    <td class="px-2 py-1">
                                                        <a href=""> <i class="fa fa-edit text-success"></i></a>
                                                        <a href=""> <i class="fa fa-trash text-danger"></i></a>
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
        <div class="modal fade" id="payroll-modal" tabindex="-1" role="dialog" aria-labelledby="modal-notification"
            aria-hidden="true">
            <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Invite User</h6>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                       
                        <div class="py-1 ">
                            <label class="form-label text-bold mb-0">Name</label>
                            <div class="input-group input-group-outline my-1">
                                <input type="text" class="form-control" placeholder="Adam Barnett">
                            </div>
                            <label class="form-label text-bold mb-0">Email</label>
                            <div class="input-group input-group-outline my-1">
                                <input type="text" class="form-control" placeholder="Adam@gmail.com">
                            </div>
                            <label class="form-label text-bold mb-0">Role</label>
                            <div class="input-group input-group-outline my-1">
                                <select class="form-select px-2 my-1" aria-label="Default select example">
                                        
                                    <option value="1">Manager</option>
                                    <option value="2">User</option>
                                </select>
                            </div>
                           
                             
                           
                        </div>
                    </div>

                    <div class="py-1 my-3 px-2 text-end">
                        <a href="" class="btn btn-sm btn-success  border-radius-md green-gradient px-5">
                            Save
                        </a>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <div class="modal fade" id="add-paytypes" tabindex="-1" role="dialog" aria-labelledby="modal-notification"
            aria-hidden="true">
            <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Taxes</h6>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="py-1 ">
                            <label class="form-label text-bold mb-0">Add Tax </label>
                            <div class="input-group input-group-outline my-1">
                                <input type="text" class="form-control" placeholder="Tax Name">
                            </div>
                            <label class="form-label text-bold mb-0 mt-3">Amount</label>
                            <div class="row my-2">
                                <div class="col-8">
                                    <div class="input-group input-group-outline my-1">
                                        <input type="number" class="form-control" placeholder="0">
                                    </div>
                                </div>
                                <div class="col-4">
                                    
                                        <select class="form-select px-2 my-1" aria-label="Default select example">
                                            <option selected>$ Amount</option>
                                            <option value="1">% of Gross Pay</option>
                                            <option value="2">% of Net Pay</option>
                                        </select>
                                    
                                </div>
                            </div>
                                <label class="form-label text-bold mb-0 mt-3">Threshold</label>
                                <div class="row my-2">
                                    <div class="col-8">
                                        <div class="input-group input-group-outline my-1">
                                            <input type="number" class="form-control" placeholder="0">
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        
                                            <select class="form-select px-2 my-1" aria-label="Default select example">
                                                <option selected>$</option>
                                                <option value="1">% </option>
                                            </select>
                                        
                                    </div>
                                </div>
                           
                        </div>
                    </div>
                    <div class="py-1 my-3 px-2 text-end">
                        <a href="" class="btn btn-sm btn-success  border-radius-md green-gradient px-5">
                            Save
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
    </main>



@endsection
@section('scripts')

@endsection
