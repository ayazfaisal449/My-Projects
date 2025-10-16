@extends('admin.layouts.app')
@section('page_heading', 'Payroll Management')
@section('content')
@include('admin.payrolls.tabs')
<div class="container-fluid py-2">
   <div class="row mt-4">
      <div class="col-12">
         <div class="card">
            <!-- Card header -->
            <div class="card-header pb-0 ">
               <div class="row">
                  <div class="col-md-5">
                     <h5 class="mb-0 text-success">Payroll Process</h5>
                  </div>
                  <div class="col-md-3 align-content-end">
                     {{-- 
                     <div class="input-group input-group-outline mb-3">
                        <span class="right-input-group-text px-3"><i class="fas fa fa-search"></i></span>
                        <input placeholder="Search" id="mysearch" type="text" name="city" class="form-control right-group">
                     </div>
                     --}}
                  </div>
                  <div class="col-md-4 text-end">
                  </div>
                  <div class="co-12  my-3 ">
                     <div class="card green-background p-2">
                        <div class="row  text-dark">
                            <div class="col-md-10 px-3">
                                <div class="fw-bold">Regular Payroll</div>
                                <div>
                                    Pay Period: {{ \Carbon\Carbon::parse($payroll->start_date)->format('d/m/Y') }} - 
                                    {{ \Carbon\Carbon::parse($payroll->end_date)->format('d/m/Y') }}
                                </div>
                            </div>
                            <div class="col-md-2 text-center p-2">
                                <h5 class="mb-0 mt-1">Payroll ID: {{ $payroll->id }}</h5>
                            </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-12 my-2">
                        <div class="row justify-content-center align-items-stretch">
                            <div class="col-md-3 col-sm-12 mb-3">
                            <div class="card bg-lightgreen text-center border-radius-2xl p-4 h-100">
                                <h4 class="text-success text-center">Pay Period</h4>
                                <span class="d-block text-center" style="font-size: 13px;">
                                {{ \Carbon\Carbon::parse($payroll->start_date)->format('d M, Y') }} - 
                                {{ \Carbon\Carbon::parse($payroll->end_date)->format('d M, Y') }}
                                </span>
                            </div>
                            </div>
                            <div class="col-md-3 col-sm-12 mb-3">
                            <div class="card bg-lightgreen text-center border-radius-2xl p-4 h-100">
                                <h4 class="text-success text-center">Payroll Cost</h4>
                                <span class="d-block text-center" style="font-size: 13px;">
                                {{-- ${{ number_format($payrollCost, 2) }} --}}
                                {{ $payrollCost }}
                                </span>
                            </div>
                            </div>
                            <div class="col-md-3 col-sm-12 mb-3">
                            <div class="card bg-lightgreen text-center border-radius-2xl p-4 h-100">
                                <h4 class="text-success text-center">Check Date</h4>
                                <span class="d-block text-center" style="font-size: 13px;">{{ \Carbon\Carbon::parse($payroll->check_date)->format('d M, Y') }}</span>
                            </div>
                            </div>
                        </div>
                    </div>
               </div>
            </div>
            <div class="table-responsive">
               <table class="table table-flush" id="datatable-search">
                  <thead class="thead-light bg-lightgreen">
                     <tr>
                        <th>Employee Name</th>
                        <th>Base Salary</th>
                        <th>Total Hours</th>
                        <th>Overtime Hours</th>
                        <th>Gross Income</th>
                        <th>Deductions</th>
                        <th>Taxes</th>
                        <th>Net Income</th>
                     </tr>
                  </thead>
                  <tbody>
                    @foreach($rows as $row)
                        <tr>
                            <td class="text-sm font-weight-normal">{{ $row['name'] }}</td>
                            <td class="text-sm font-weight-normal">${{ number_format($row['base_salary'], 2) }}</td>
                            <td class="text-sm font-weight-normal">{{ $row['total_hours'] }}</td>
                            <td class="text-sm font-weight-normal">{{ $row['overtime_hours'] }}</td>
                            <td class="text-sm font-weight-normal">${{ number_format($row['gross_salary'], 2) }}</td>
                            <td class="text-sm font-weight-normal">${{ number_format($row['deductions'], 2) }}</td>
                            <td class="text-sm font-weight-normal">${{ number_format($row['taxes'], 2) }}</td>
                            <td class="text-sm font-weight-normal">${{ number_format($row['net_salary'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
               </table>
            </div>
            <div class="my-2 text-end pe-5">
               <a href="{{ route('payroll-processor.process',['from'=>$payroll->start_date,'to'=>$payroll->end_date,'check_date'=>$payroll->check_date]) }}"
                  class="btn btn-sm btn-success  border-radius-md green-gradient px-4">
               Back
               </a>
               @if ($payroll->status != 'close')
                    <a href="javascript:void(0)" id="showSwal" class="btn btn-sm  bg-gradient-danger border-radius-md  px-4">
                        Close Payroll
                </a>
               @endif
            </div>
                <form id="close_payroll_form" action="{{ route('payroll-processor.close.payroll') }}" method="post">
                    @csrf
                    <input type="hidden" name="payroll_id" value="{{ $payroll->id }}" />
               </form>
         </div>
      </div>
   </div>
</div>
@endsection
@section('scripts')
<script src="{{ asset('assets/js/plugins/sweetalert.min.js') }}"></script>
<script>
    let payroll = @json($payroll);
    console.log(payroll);
   $("#showSwal").click(function() {
       Swal.fire({
           title: "Are You Sure You Want To Close The Payroll?",
           
           icon: "warning",
           showCancelButton: true,
           confirmButtonText: "Yes",
           cancelButtonText: "No",
           reverseButtons: true,
           customClass: {
               title: 'custom-swal-title',
               confirmButton: 'custom-confirm-button px-5',
               cancelButton: 'custom-cancel-button px-5'
           }
       }).then((result) => {
           if (result.isConfirmed) {
               // Trigger new SweetAlert on confirm
               Swal.fire({
                   title: "Once You Close The Payroll, No Further Changes Can Be Made.",
                   icon: "warning",
                   showCancelButton: true,
                   reverseButtons: true,
                   confirmButtonText: "Continue",
                   cancelButtonText: "Back",
                   customClass: {
                       title: 'custom-swal-title',
                       confirmButton: 'custom-confirm-button px-5',
                       cancelButton: 'bg-white text-dark border border-success px-5'
                   }
               }).then((secondResult) => {
                   if (secondResult.isConfirmed) {
                    //    window.location.href = "{{route('payroll-processor.closed')}}"; 
                    $('#close_payroll_form').submit();
                   } else if (secondResult.dismiss === Swal.DismissReason.cancel) {
                        let baseUrl = "{{ route('payroll-processor.process') }}";
                        let from = payroll.start_date;
                        let to = payroll.end_date;
                        let check_date = payroll.check_date;
                        window.location.href = `${baseUrl}?from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}&check_date=${encodeURIComponent(check_date)}`;
                   }
               });
           }
       });
   
   });
</script>
<script>
    let totals = @json($totals);    
    const dataTableSearch = new simpleDatatables.DataTable("#datatable-search", {
        searchable: false,
        fixedHeight: true,
        perPageSelect: false
    
    });
    $('#mysearch').on('keyup', function() {
        dataTableSearch.search(this.value).draw();
    });
   
   // Ensure the footer exists or create it dynamically
   const table = document.querySelector("#datatable-search");
   let tfoot = table.querySelector("tfoot");
   
   if (!tfoot) {
       // If no footer exists, create one
       tfoot = document.createElement("tfoot");
       const footerRow = document.createElement("tr");
   
       // Define the number of footer cells to match table columns
       const footerCells = [
           "Total",      
           "$ "+totals.base_salary,  
           totals.total_hours, 
           totals.overtime_hours,
           "$ "+totals.gross_salary,
           "$ "+totals.deductions,
           "$ "+totals.taxes,
           "$ "+totals.net_salary,
       ];
   
       // Create footer cells
       footerCells.forEach((value) => {
           const cell = document.createElement("td");
           cell.textContent = value;
           cell.classList.add("text-sm", "font-weight-bold");
           footerRow.appendChild(cell);
       });
   
       // Append the footer row to the tfoot element
       tfoot.appendChild(footerRow);
   
       // Append the tfoot element to the table
       table.appendChild(tfoot);
   }
   
   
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
@push('custom-css')
    <style>
   .custom-swal-title {
   font-size: 18px;
   font-weight: bold;
   color: #000;
   }
   .dataTable-info {
   /* display: none; */
   margin-top: 50px;
   }
   #datatable-search tfoot {
   text-align: left;
   }
   #datatable-search tfoot tr td {
   padding-left: 25px !important;
   }
</style>
@endpush