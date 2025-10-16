@extends('admin.layouts.app')
@section('page_heading', 'Payroll Management')
@section('content')
    @include('admin.payrolls.tabs')

    <div class="container-fluid py-1">
        <div class="row mt-2">
            <div class="col-12">
                <div class="card">
                    <form action="{{ route('payroll-processor.payroll.save') }}" method="post" id="payrollForm">
                        @csrf
                        <input type="hidden" name="payroll_id" value="{{ $payroll->id }}">
                        
                        <!-- Card header -->
                        <div class="card-header pb-0">
                            <div class="row align-items-stretch">
                                <div class="col-md-5">
                                    <h5 class="mb-0 text-success">Payroll Process</h5>
                                </div>
                                <div class="col-md-7 text-end">
                                    @if ($payroll->status != 'close')
                                        @if ($payroll->payrollItems()->count() > 0 && !request()->has('offcycle'))
                                            <button type="button" id="apply_adjustment" class="btn btn-sm btn-success border-radius-md green-gradient px-4">
                                                Apply Adjustments to All
                                            </button>
                                        @endif 
                                        <button type="submit" class="btn btn-sm btn-success border-radius-md green-gradient px-4">
                                            <i class="fas fa-save"></i> Save Changes
                                        </button>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Payroll summary -->
                            <div class="co-12 my-3">
                                <div class="card green-background p-2">
                                    <div class="row text-dark">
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
                            
                            <!-- Stats cards -->
                            <div class="col-12">
                                <div class="row align-items-stretch {{ $payroll->status == 'close' ? 'align-item-center justify-content-center' : '' }}">
                                    <div class="col-md-3 col-sm-12">
                                        <div class="card bg-lightgreen text-center border-radius-2xl p-3 h-75 mb-4">
                                            <h4 class="text-success text-center"> Pay Period</h4>
                                            <span class="d-block text-center" style="font-size: 13px;">
                                                {{ \Carbon\Carbon::parse($payroll->start_date)->format('d M, Y') }} - {{ \Carbon\Carbon::parse($payroll->end_date)->format('d M, Y') }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-12">
                                        <div class="card bg-lightgreen text-center border-radius-2xl p-3 h-75">
                                            <h4 class="text-success text-center"> Payroll Cost</h4>
                                            <span class="d-block text-center" style="font-size: 13px;">
                                                ${{ number_format($payrollCost, 2) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-12">
                                        <div class="card bg-lightgreen text-center border-radius-2xl p-3 h-75">
                                            <h4 class="text-success text-center"> Check Date</h4>
                                            <span class="d-block text-center" style="font-size: 13px;">{{ \Carbon\Carbon::parse($payroll->check_date)->format('d M, Y') }}</span>
                                        </div>
                                    </div>
                                    @if ($payroll->status != 'close')
                                    <div class="col-md-3 col-sm-12">
                                        <button type="submit" @disabled($payroll->status == 'close') class="card bg-success green-gradient text-center border-radius-2xl h-75 w-100 d-flex align-items-center justify-content-center border-0">
                                            <h3 class="text-white text-center m-0">Submit</h3>
                                        </button>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Payroll table -->
                        <div class="table-responsive">
                            <table class="table table-flush" id="datatable-search">
                                <thead class="thead-light bg-lightgreen">
                                    <tr>
                                        <th>Employee Name</th>
                                        <th>Base Salary</th>
                                        <th>Total Hours</th>
                                        <th>Overtime Hours</th>
                                        <th>Gross Salary</th>
                                        <th>Deductions</th>
                                        <th>Taxes</th>
                                        <th>Net Salary</th>
                                        @if ($payroll->status == 'close')
                                            <th>Action</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rows as $index => $row)
                                        <tr class="text-sm payroll-row"
                                            data-index="{{ $index }}" 
                                            data-startdate="{{ $row['start_date'] }}"
                                            data-enddate="{{ $row['end_date'] }}"
                                            data-checkdate="{{ $row['check_date'] }}"
                                            data-empid="{{ $row['employee_id'] }}"
                                            >
                                            <td>
                                                <!-- New hidden fields -->
                                                <input type="hidden" name="adjustments" value="{{ json_encode($adjustments) ?? ''}}">
                                                <input type="hidden" name="payroll_rows[{{ $index }}][employee_id]" value="{{ $row['employee_id'] }}">
                                                {{ $row['name'] }}
                                            </td>
                                            <td class="base_salary">
                                                <input type="hidden" name="payroll_rows[{{ $index }}][base_salary]" value="{{ $row['base_salary'] }}">
                                                ${{ number_format($row['base_salary'], 2) }}
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" 
                                                    name="payroll_rows[{{ $index }}][total_hours]"
                                                    class="form-control form-control-sm total-hours-input"
                                                    value="{{ $row['total_hours'] }}">
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" 
                                                    name="payroll_rows[{{ $index }}][overtime_hours]"
                                                    class="form-control form-control-sm overtime-hours-input"
                                                    style="background-color:white;"
                                                    value="{{ $row['overtime_hours'] }}" readonly>
                                            </td>
                                            <td class="gross_salary">
                                                <input type="hidden" id="gross_input_{{ $index }}" name="payroll_rows[{{ $index }}][gross_salary]" value="{{ $row['gross_salary'] }}">
                                                $<span id="gross_display_val_{{ $index }}">{{ number_format($row['gross_salary'], 2) }}</span>
                                            </td>
                                            <td class="deductions">
                                                <input type="hidden" id="deduction_input_{{ $index }}" name="payroll_rows[{{ $index }}][deductions]" value="{{ $row['deductions'] }}">
                                                $<span id="deduction_display_val_{{ $index }}">{{ number_format($row['deductions'], 2) }}</span>
                                            </td>
                                            <td class="taxes">
                                                <input type="hidden" id="tax_input_{{ $index }}" name="payroll_rows[{{ $index }}][taxes]" value="{{ $row['taxes'] }}">
                                                $<span id="tax_display_val_{{ $index }}">{{ number_format($row['taxes'], 2) }}</span>
                                            </td>
                                            <td class="net_salary">
                                                <input type="hidden" id="net_salary_input_{{ $index }}" name="payroll_rows[{{ $index }}][net_salary]" value="{{ $row['net_salary'] }}">
                                                $<span id="net_salary_display_val_{{ $index }}">{{ number_format($row['net_salary'], 2) }}</span>
                                            </td>
                                            @if ($payroll->status == 'close')
                                                <td class="text-sm font-weight-normal">
                                                    <a href="{{ route('payroll-processor.payroll.employee',['payroll' => isset($row['id']) ? encrypt_id($row['id']) : '']) }}">
                                                        <i class="text-info fa fa-eye"></i>
                                                    </a>
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="card-footer text-end">
                            @if ($payroll->status != 'close')
                            <button type="submit" class="btn btn-sm btn-success border-radius-md green-gradient px-4">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                            @endif
                        </div>
                    </form>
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
$(document).on('change', '.total-hours-input, .overtime-hours-input', function () {
    let $row = $(this).closest('.payroll-row');
    let $totalHoursInput = $row.find('.total-hours-input');
    let $overtimeInput = $row.find('.overtime-hours-input');
    let index = $row.data('index');
    
    // Show loading state
    $row.addClass('calculating');
    $row.find('td').css('opacity', '0.7');
    
    $.ajax({
        url: '{{ route("payroll-processor.payroll.recalculate") }}',
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        data: {
            from: $row.data('startdate'),
            to: $row.data('enddate'),
            check_date: $row.data('checkdate'),
            employee_id: $row.data('empid'),
            custom_total_hours: $totalHoursInput.val()
        },
        success: function(response) {
            if (response.success) {
                // Update all fields with the recalculated values
                $overtimeInput.val(response.overtime_hours);
                
                // Format currency values
                const formatCurrency = (value) => parseFloat(value).toFixed(2);
                
                // Update displayed values and hidden inputs
                $('#gross_display_val_'+index).text(formatCurrency(response.gross_salary));
                $('#gross_input_'+index).val(response.gross_salary);

                $('#deduction_display_val_'+index).text(formatCurrency(response.deductions));
                $('#deduction_input_'+index).val(response.deductions);

                $('#tax_display_val_'+index).text(formatCurrency(response.taxes));
                $('#tax_input_'+index).val(response.taxes);

                $('#net_salary_display_val_'+index).text(formatCurrency(response.net_salary));
                $('#net_salary_input_'+index).val(response.net_salary);
                
            } else {
                showError(response.error || 'Recalculation failed');
            }
        },
        error: function(xhr) {
            let errorMsg = 'Error recalculating payroll';
            try {
                const response = JSON.parse(xhr.responseText);
                errorMsg = response.message || response.error || errorMsg;
            } catch (e) {}
            showError(errorMsg);
        },
        complete: function() {
            $row.removeClass('calculating');
            $row.find('td').css('opacity', '1');
        }
    });
});
function showError(message) {
    // Use your preferred error notification method
    alert('Error: ' + message);
}
</script>
<script>
$(document).ready(function () {
    $('#apply_adjustment').click(function (e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('payroll-processor.adjustment.delete', ['id' => $payroll->id]) }}",
            type: 'POST',
            data: {
                _method: 'DELETE',
                _token: '{{ csrf_token() }}'
            },
            success: function (response) {
                location.reload();
            },
            error: function (xhr) {
                console.error(xhr.responseText);
            }
        });
    });
});
</script>

@endsection
