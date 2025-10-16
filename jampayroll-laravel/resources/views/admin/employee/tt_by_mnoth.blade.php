@extends('admin.layouts.app')
@section('page_heading','Employee Management')
@section('content')
@include('admin.employee.cards') 

    <div class="container-fluid py-1">
    
        <div class="row mt-2">
            <div class="col-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header pb-0 ">
                        <div class="row">
                            <div class="col-md-1">
                                <h5 class="mb-0">Time Tracking</h5>
                              
                            </div>
                            <div class="col-md-1 align-content-end px-0">
                                <div class="input-group input-group-outline mb-3">
                                    
                                    
                                </div>
                            </div>
                            <div class="col-md-1 align-content-end px-0">
                                <div class="input-group input-group-outline mb-3">
                                    
                                    <input placeholder="Search" type="date" name="" class="form-control ">
                                </div>
                            </div>
                            
                            <div class="col-md-2 align-content-end">
                                <div class="input-group input-group-outline mb-3">
                                    <span class="right-input-group-text px-3"><i class="fas fa fa-filter"></i></span>
                                    <select name="" class="form-control right-group" id="">
                                        <option value="">Filter By</option>
                                        <option value="">Employee ID</option>
                                        <option value="">Status</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 align-content-end">
                                <div class="input-group input-group-outline mb-3">
                                    <span class="right-input-group-text px-3"><i class="fas fa fa-search"></i></span>
                                    <input placeholder="Search" type="text" name="city" class="form-control right-group">
                                </div>
                            </div>
                            <div class="col-md-2 px-0">
                                <button class="btn btn-success green-gradient mx-2"> <i class="fa fa-upload"></i> Export into PDF</button>
                            </div>
                            <div class="col-12">
                                <div>
                                    <a href="" class="text-decoration-underline text-info">
                                        View Current Month
                                    </a>
                                </div>
                                <div class="text-bold text-success">
                                    
                                        Today (1-March-2024 Wednesday)
                                
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    <div class="table-responsive">
                        <table class="table table-flush" id="datatable-search">
                            <thead class="thead-light bg-lightgreen">
                                <tr>
                                    <th>Employee Name</th>
                                    <th>Date</th>
                                    <th>Day</th>
                                    <th>Time In</th>
                                    <th>Time Out</th>
                                    <th>Total Hours</th>
                                    <th>Payable Hours</th>
                                    <th>Overtime Hours</th>
                                    <th>Status</th>
                                    <th >Modification Request</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-sm font-weight-normal">Christine Bradley</td>
                                    <td class="text-sm font-weight-normal">1-03-2024</td>
                                    <td class="text-sm font-weight-normal">Wed</td>
                                    <td class="text-sm font-weight-normal">9:30 AM</td>
                                    <td class="text-sm font-weight-normal">5:30 PM</td>
                                    <td class="text-sm font-weight-normal">08:06:00</td>
                                    <td class="text-sm font-weight-normal">00:00</td>
                                    <td class="text-sm font-weight-normal">4</td>
                                    <td class="text-sm font-weight-normal"> <span class="text-success">Present</span></td>
                                    <td class="text-sm font-weight-normal"> <span class="text-small mw-30"  style="color:#AB46D6">
                                        My system wasn't 
                                        <br> 
                                        working I clocked in 
                                        <br>
                                        at 8:55 am.
                                        <br> 
                                        Please adjust.
                                    </span></td>
                                    <td class="text-sm font-weight-normal">                                       
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#next-step">
                                        <i class="text-success fa fa-edit"></i>
                                        </a>
                                    </td>

                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">Alan Smith</td>
                                    <td class="text-sm font-weight-normal">3-03-2024</td>
                                    <td class="text-sm font-weight-normal">Mon</td>
                                    <td class="text-sm font-weight-normal">9:30 AM</td>
                                    <td class="text-sm font-weight-normal">5:30 PM</td>
                                    <td class="text-sm font-weight-normal">08:06:00</td>
                                    <td class="text-sm font-weight-normal">00:00</td>
                                    <td class="text-sm font-weight-normal">-</td>
                                    <td class="text-sm font-weight-normal"> <span class="text-info">Weekend</span></td>
                                    <td class="text-sm font-weight-normal"> <span class="text-small mw-30 text-info" >Request</span></td>
                                    <td class="text-sm font-weight-normal">                                       
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#next-step">
                                        <i class="text-success fa fa-edit"></i>
                                        </a>
                                    </td>

                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">Mary McDonald</td>
                                    <td class="text-sm font-weight-normal">4-03-2024</td>
                                    <td class="text-sm font-weight-normal">Tue</td>
                                    <td class="text-sm font-weight-normal">9:30 AM</td>
                                    <td class="text-sm font-weight-normal">5:30 PM</td>
                                    <td class="text-sm font-weight-normal">08:06:00</td>
                                    <td class="text-sm font-weight-normal">00:00</td>
                                    <td class="text-sm font-weight-normal">4</td>
                                    <td class="text-sm font-weight-normal"> <span class="text-danger">Absent</span></td>
                                    <td class="text-sm font-weight-normal"> <span class="text-small mw-30 text-info" >Request</span></td>
                                    <td class="text-sm font-weight-normal">                                       
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#next-step">
                                        <i class="text-success fa fa-edit"></i>
                                        </a>
                                    </td>

                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">Aaron Gomez</td>
                                    <td class="text-sm font-weight-normal">5-03-2024</td>
                                    <td class="text-sm font-weight-normal">Wed</td>
                                    <td class="text-sm font-weight-normal">9:30 AM</td>
                                    <td class="text-sm font-weight-normal">5:30 PM</td>
                                    <td class="text-sm font-weight-normal">08:06:00</td>
                                    <td class="text-sm font-weight-normal">00:00</td>
                                    <td class="text-sm font-weight-normal">4</td>
                                    <td class="text-sm font-weight-normal"> <span class="text-warning">Sick Leave</span></td>
                                    <td class="text-sm font-weight-normal"> <span class="text-small mw-30 text-info" >Request</span></td>
                                    <td class="text-sm font-weight-normal">                                       
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#next-step">
                                        <i class="text-success fa fa-edit"></i>
                                        </a>
                                    </td>

                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">George Brewer</td>
                                    <td class="text-sm font-weight-normal">5-03-2024</td>
                                    <td class="text-sm font-weight-normal">Wed</td>
                                    <td class="text-sm font-weight-normal">9:30 AM</td>
                                    <td class="text-sm font-weight-normal">5:30 PM</td>
                                    <td class="text-sm font-weight-normal">08:06:00</td>
                                    <td class="text-sm font-weight-normal">00:00</td>
                                    <td class="text-sm font-weight-normal">4</td>
                                    <td class="text-sm font-weight-normal"> <span class="text-dark">Holiday</span></td>
                                    <td class="text-sm font-weight-normal"> <span class="text-small mw-30 text-info" >Request</span></td>
                                    <td class="text-sm font-weight-normal">                                       
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#next-step">
                                        <i class="text-success fa fa-edit"></i>
                                        </a>
                                    </td>

                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">Diana Andrews</td>
                                    <td class="text-sm font-weight-normal">5-03-2024</td>
                                    <td class="text-sm font-weight-normal">Wed</td>
                                    <td class="text-sm font-weight-normal">9:30 AM</td>
                                    <td class="text-sm font-weight-normal">5:30 PM</td>
                                    <td class="text-sm font-weight-normal">08:06:00</td>
                                    <td class="text-sm font-weight-normal">00:00</td>
                                    <td class="text-sm font-weight-normal">4</td>
                                    <td class="text-sm font-weight-normal"> <span class="text-warning">Leave Vacation</span></td>
                                    <td class="text-sm font-weight-normal"> <span class="text-small mw-30 text-info" >Request</span></td>
                                    <td class="text-sm font-weight-normal">                                       
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#next-step">
                                        <i class="text-success fa fa-edit"></i>
                                        </a>
                                    </td>

                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">Ethan Ford</td>
                                    <td class="text-sm font-weight-normal">5-03-2024</td>
                                    <td class="text-sm font-weight-normal">Wed</td>
                                    <td class="text-sm font-weight-normal">9:30 AM</td>
                                    <td class="text-sm font-weight-normal">5:30 PM</td>
                                    <td class="text-sm font-weight-normal">08:06:00</td>
                                    <td class="text-sm font-weight-normal">00:00</td>
                                    <td class="text-sm font-weight-normal">4</td>
                                    <td class="text-sm font-weight-normal"> <span class="text-warning">Unpaid Leave</span></td>
                                    <td class="text-sm font-weight-normal"> <span class="text-small mw-30 text-info" >Request</span></td>
                                    <td class="text-sm font-weight-normal">                                       
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#next-step">
                                        <i class="text-success fa fa-edit"></i>
                                        </a>
                                    </td>

                                </tr>
                              
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="modal fade" id="next-step" tabindex="-1" role="dialog" aria-labelledby="modal-notification"
    aria-hidden="true">
    <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Edit Attendance</h6>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-6">
                        Date: {{date('Y-m-d')}}
                    </div>
                    <div class="col-6 text-end">
                        Day: {{date('D')}}
                    </div>
                    
                </div>
                <div class="py-1 ">
                    <label class="form-label text-bold mb-0">Time in</label>
                    <div class="input-group input-group-outline my-1">
                        <input type="time" class="form-control" placeholder="" value="{{ date('H:i:s') }}">
                    </div>

                </div>
                <div class="py-1 ">
                    <label class="form-label text-bold mb-0">Time Out</label>
                    <div class="input-group input-group-outline my-1">
                        <input type="time" class="form-control" placeholder="" value="{{ date('H:i:s') }}">
                    </div>

                </div>
                <div class="py-1 my-3 text-end">
                    <a href="" class="btn btn-sm btn-success  border-radius-md green-gradient px-5">
                        Save
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')

<script>
   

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
