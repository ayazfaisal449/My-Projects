@php
   $currencies = ['$', '%'];
   $ferquencies = ['monthly'=>'Monthly', 'per_period'=>'Per Pay Period'];
   $deductionTypes = ['Pre-Tax', 'Post-Tax'];
@endphp
<div class="row my-3 px-0">
    <div class="col-9 my-3 d-flex">
        <span class="py-2 text-bold">Compensation Details</span>
        {{-- <a href="javascript:void(0)" onclick="editInfo()">
            <div class="avatar avatar-sm shadow text-success mx-2">
                <a href="{{ route('emp.edit',$employee) }}">
                    <i class="fa fa-edit text-success"></i>
                </a>
            </div>
        </a> --}}
    </div>
    <div class="editInfo d-none row">
        <div class="col-md-6 col-sm-12 ">
            <div class="input-group input-group-outline mb-3 focused is-focused">
                <label class="form-label">Pay Type</label>
                <select class="form-control pb-4" id="loction">
                    <option>Regular</option>
                    <option>Credit</option>
                </select>
            </div>

        </div>
        <div class="col-12">
            <h6>Regular</h6>
        </div>
        <div class="col-md-6 col-sm-12">
            <div class="input-group input-group-outline mb-3 focused is-focused">
                <label class="form-label">Regular Type</label>
                <select class="form-control pb-4" id="loction">
                    <option>Salary</option>
                    <option>Credit</option>
                </select>
            </div>
        </div>
        <div class="col-md-6 col-sm-12">
            <div class="input-group input-group-outline mb-3 focused is-focused">
                <label class="form-label">Compensation Rate</label>
                <input placeholder="4.00" type="number" step="any" name="nationality" class="form-control">
            </div>
        </div>
        <div class="col-md-12 col-sm-12">
            <div>
                <a href="" class="text-info fw-bold"> <u>+Add additional pay types</u></a>
            </div>
            <div>
                <div class="form-check ps-0">
                    <input class="form-check-input" type="checkbox" value="" id="fcustomCheck1" checked="">
                    <label class="custom-control-label" for="customCheck1">Overtime</label>
                </div>
                <div class="form-check ps-0">
                    <input class="form-check-input" type="checkbox" value="" id="fcustomCheck1" checked>
                    <label class="custom-control-label" for="customCheck1">Holiday</label>
                </div>
                <div class="form-check ps-0">
                    <input class="form-check-input" type="checkbox" value="" id="fcustomCheck1">
                    <label class="custom-control-label" for="customCheck1">Bonus</label>
                </div>
                <div class="form-check ps-0">
                    <input class="form-check-input" type="checkbox" value="" id="fcustomCheck1">
                    <label class="custom-control-label" for="customCheck1">Commission</label>
                </div>
                <div class="form-check ps-0">
                    <input class="form-check-input" type="checkbox" value="" id="fcustomCheck1" checked>
                    <label class="custom-control-label" for="customCheck1">Allowance</label>
                </div>
            </div>
        </div>
        <div class="col-6">
            <h6>Overtime</h6>
            <div class="input-group input-group-outline mb-3 focused is-focused">
                <label class="form-label">Compensation Rate (per hour)</label>
                <input placeholder="4.00" type="number" step="any" name="nationality" class="form-control">
            </div>
        </div>
        <div class="col-6">
            <h6>Holiday</h6>
            <div class="input-group input-group-outline mb-3 focused is-focused">
                <label class="form-label">Compensation Rate (per hour)</label>
                <input placeholder="4.00" type="number" step="any" name="nationality" class="form-control">
            </div>
        </div>
        <div class="col-6">
            <h6>Allowance</h6>
            <div class="input-group input-group-outline mb-3 focused is-focused">
                <label class="form-label">Compensation Rate (per hour)</label>
                <input placeholder="4.00" type="number" step="any" name="nationality" class="form-control">
            </div>
        </div>
    </div>
    <div class="co-12">
        <div class="card">
            <div class="card-header pb-1">
                <div class="row">
                    <div class="col-8">
                        <h6 class="card-title">Deductions</h6>
                    </div>
                    <div class="col-4 text-end mb-3">
                        <button type="submit" data-bs-toggle="modal" data-bs-target="#payroll-modal" class="btn btn-success text-xxs green-gradient border-radius-md mb-0">
                            Add Deductions
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="card">
                    <div class="table table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead class="bg-lightgreen">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Deduction Name</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Amount/Month</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Threshold</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Tax Type</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Status</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Action</th>
                                </tr>
                            </thead>
                            <tbody>
                        @forelse ($employee->deductions as $deduction)
                        <tr>
                           <td class="px-4 py-1">
                              {{ $deduction->deducation_name }}
                           </td>
                           <td class="px-4 py-1">
                                @if ($deduction->amount_currency == '%')
                                    {{ $deduction->amount }} %
                                @else
                                    {{ $deduction->amount_currency }} {{ $deduction->amount }}
                                @endif
                           </td>
                           <td class="px-4 py-1">
                               @if ($deduction->threshold_currency == '%')
                                    {{ $deduction->threshold }} %
                                @else 
                                    {{ $deduction->threshold_currency }} {{ $deduction->threshold }}
                               @endif 
                           </td>
                           <td class="px-4 py-1">
                                @if ($deduction->frequency == 'per_period')
                                    {{ __('Per Period') }}
                                @else
                                    {{ ucfirst($deduction->frequency ?? '') }}
                                @endif
                           </td>
                           <td class="d-flex align-items-center">
                              <span id="status_deduction_{{ $deduction->id ?? '' }}" class="status-label badge {{ $deduction->status ? 'badge-success' : 'badge-danger' }}">
                              {{ $deduction->status ? 'Active' : 'Inactive' }}
                              </span>
                              <div class="mx-2 form-check form-switch my-auto is-filled">
                                 <input class="form-check-input deduction-status" type="checkbox" data-id="{{ $deduction->id }}" {{ $deduction->status ? 'checked' : '' }}>
                              </div>
                           </td>
                           <td class="px-2 py-1">
                              <a href="" data-bs-toggle="modal" data-bs-target="#payroll-modal-{{ $deduction->id }}" class="btn btn-sm rounded-circle shadow text-success p-2 py-1">
                              <i class="fa fa-edit fa-sm"></i>
                              </a>
                              <a href="javascript:void(0)" class="btn btn-sm rounded-circle shadow text-danger p-2 py-1 delete-deduction" data-id="{{ $deduction->id }}">
                              <i class="fa fa-trash fa-sm"></i>
                              </a>
                              <!-- Edit Deduction Modal-->
                              <div class="modal fade" id="payroll-modal-{{ $deduction->id }}" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
                                 <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
                                    <div class="modal-content" style="background: white;">
                                       <div class="modal-header">
                                          <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Deduction</h6>
                                          <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                                          <span aria-hidden="true">×</span>
                                          </button>
                                       </div>
                                       <form id="deductionEditForm_{{ $deduction->id ?? '' }}" action="{{ route('emp.emp.edit-attach-deduction', $deduction->id) }}" method="POST">
                                          @csrf
                                          @method('PUT')
                                          <div class="modal-body">
                                             <div class="py-1 d-flex row-bg-green border-radius-lg">
                                                @for ($ded=0; $ded < count($deductionTypes); $ded++)
                                                    <div class="form-check mt-2 ps-2 text-dark">
                                                        <input class="form-check-input" @checked($deductionTypes[$ded] == $deduction->deduction_type) value="{{ $deductionTypes[$ded] ?? '' }}" type="radio" name="deduction_type" />
                                                        <label class="custom-control-label">{{ $deductionTypes[$ded] ?? '' }}</label>
                                                    </div>
                                                @endfor
                                             </div>
                                             <div class="py-1">
                                                <label class="form-label text-bold mb-0">Add Deduction</label>
                                                <div class="input-group input-group-outline my-1">
                                                   <input type="text" class="form-control w-100 rounded" name="deduction_name" value="{{ old('deducation_name', $deduction->deducation_name ?? '') }}" placeholder="Deduction Name" required />
                                                </div>
                                                <label class="form-label text-bold mb-0 mt-1">Amount</label>
                                                <div class="row">
                                                   <div class="col-8">
                                                      <div class="input-group input-group-outline">
                                                         <input type="number" class="form-control w-100 rounded" name="amount" value="{{ old('amount', $deduction->amount ?? '') }}" placeholder="Amount" required />
                                                      </div>
                                                   </div>
                                                   <div class="col-4">
                                                      <select name="amount_currency" class="form-select px-2 border rounded w-100" required>
                                                      @foreach ($currencies as $currency)
                                                      <option @selected($currency == $deduction->amount_currency) value="{{ $currency }}">
                                                      {{ $currency }}
                                                      </option>
                                                      @endforeach
                                                      </select>
                                                   </div>
                                                </div>
                                                <label class="form-label text-bold mb-0 mt-1">Threshold</label>
                                                <div class="row">
                                                   <div class="col-8">
                                                      <div class="input-group input-group-outline">
                                                         <input type="number" class="form-control w-100 rounded" name="threshold" value="{{ old('threshold', $deduction->threshold ?? '') }}" placeholder="0" required />
                                                      </div>
                                                   </div>
                                                   <div class="col-4">
                                                      <select name="threshold_currency" class="form-select px-2 border rounded w-100" required>
                                                      @foreach ($currencies as $currency)
                                                        <option @selected($currency == $deduction->threshold_currency) value="{{ $currency }}">
                                                            {{ $currency }}
                                                        </option>
                                                      @endforeach
                                                      </select>
                                                   </div>
                                                </div>
                                                <label class="form-label text-bold mb-0 mt-1">Frequency</label>
                                                <div class="row">
                                                   <div class="col-12">
                                                      <div class="input-group input-group-outline">
                                                         <select name="frequency" class="form-select border px-2 w-100 rounded" required>
                                                            <option value="">Select Frequency</option>
                                                            @foreach ($ferquencies as $key => $ferquency)
                                                            <option @selected($key == $deduction->frequency) value="{{ $key }}">{{ $ferquency }}</option>
                                                            @endforeach
                                                         </select>
                                                      </div>
                                                   </div>
                                                   <div class="col-6 my-1 mt-3">
                                                      <div class="input-group input-group-outline">
                                                         <input type="date" class="form-control w-100 rounded" name="start_date" value="{{ old('start_date', $deduction->start_date ?? '') }}" placeholder="0" />
                                                      </div>
                                                   </div>
                                                   <div class="col-6 my-1 mt-3">
                                                      <div class="input-group input-group-outline">
                                                         <input type="date" class="form-control w-100 rounded" name="end_date" value="{{ old('end_date', $deduction->end_date ?? '') }}" placeholder="0" />
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="py-1 my-3 px-2 text-end">
                                             <button class="btn btn-sm btn-success border-radius-md green-gradient px-5 btn_edit_deduction" id="{{ $deduction->id ?? '' }}" type="submit">Update</button>
                                          </div>
                                       </form>
                                    </div>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        @empty
                        <tr>
                           <td colspan="10" class="text-center">
                              {{ __('No Deductions Found !!') }}
                           </td>
                        </tr>
                        @endforelse 
                     </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card-header pb-1">
                <div class="row">
                    <div class="col-8">
                        <h6 class="card-title">Taxes</h6>
                    </div>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="card">
                    <div class="table-responsive ">
                        <table class="table align-items-center mb-0 table-borderless ">
                                      <thead class="bg-lightgreen">
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Tax Name
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Amount/Month
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Percentage/Month
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Status
                                                </th>
                                            </tr>
                                        </thead>
                            <tbody>
                                            @forelse ($taxes as $tax)
                                            <tr>
                                                <td class="px-4 py-1">
                                                    {{ $tax->tax_name ?? '' }}
                                                </td>
                                                <td class="px-4 py-1">
                                                    @if ($tax->amount_currency == '%')
                                                        {{ $tax->tax_amount }} %
                                                    @else
                                                        {{ $tax->amount_currency }} {{ $tax->tax_amount }}
                                                    @endif
                                                </td>
                                                <td class="px-4 py-1">
                                                    @if ($tax->threshold_currency == '%')
                                                            {{ $tax->tax_threshold }} %
                                                        @else 
                                                            {{ $tax->threshold_currency }} {{ $tax->tax_threshold }}
                                                    @endif 
                                                </td> 
                                                <td class="d-flex align-items-center">
                                                    <span id="status_tax_{{ $tax->id ?? '' }}" class="status-label badge {{ $tax->status ? 'badge-success' : 'badge-danger' }}">
                                                        {{ $tax->status ? 'Active' : 'Inactive' }}
                                                    </span>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="10" class="text-center">
                                                    {{ __('No Tax Found !!') }}
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- Add Deduction Modal-->
<div class="modal fade" id="payroll-modal" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
    <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Deduction</h6>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <form id="addDeductionForm" action="{{ route('emp.emp.attach-deduction',['emp_id'=>$employee->id]) }}" method="POST">
                @csrf

                <div class="modal-body">
                    <div class="py-1 d-flex row-bg-green border-radius-lg">
                        @for ($ded=0; $ded < count($deductionTypes); $ded++)
                            <div class="form-check mt-2 ps-2 text-dark">
                                <input class="form-check-input" @checked($ded == 0) value="{{ $deductionTypes[$ded] ?? '' }}" type="radio" name="deduction_type" />
                                <label class="custom-control-label">{{ $deductionTypes[$ded] ?? '' }}</label>
                            </div>
                        @endfor
                    </div>
                    <div class="py-1">
                        <label class="form-label text-bold mb-0">Deduction Name</label>
                        <div class="input-group input-group-outline my-1">
                            <input type="text" class="form-control w-100 rounded" name="deduction_name" placeholder="Deduction Name" required />
                        </div>
                        <label class="form-label text-bold mb-0 mt-1">Amount</label>
                        <div class="row">
                            <div class="col-8">
                                <div class="input-group input-group-outline">
                                    <input type="number" class="form-control w-100 rounded" name="amount" placeholder="Amount" required />
                                </div>
                            </div>
                            <div class="col-4">
                                <select name="amount_currency" class="form-select px-2 border rounded w-100" required>
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency }}">
                                            {{ $currency }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <label class="form-label text-bold mb-0 mt-1">Threshold</label>
                        <div class="row">
                            <div class="col-8">
                                <div class="input-group input-group-outline">
                                    <input type="number" class="form-control w-100 rounded" name="threshold" placeholder="0" required />
                                </div>
                            </div>
                            <div class="col-4">
                                <select name="threshold_currency" class="form-select px-2 border rounded w-100" required>
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency }}">
                                            {{ $currency }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <label class="form-label text-bold mb-0 mt-1">Frequency</label>
                        <div class="row">
                            <div class="col-12">
                                <div class="input-group input-group-outline">
                                    <select name="frequency" class="form-select border px-2 w-100 rounded" required>
                                        <option value="">Select Frequency</option>
                                        @foreach ($ferquencies as $key => $ferquency)
                                            <option value="{{ $key }}">{{ $ferquency }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-6 my-1 mt-3">
                                <div class="input-group input-group-outline">
                                    <input type="date" class="form-control w-100 rounded" name="start_date" required />
                                </div>
                            </div>
                            <div class="col-6 my-1 mt-3">
                                <div class="input-group input-group-outline">
                                    <input type="date" class="form-control w-100 rounded" name="end_date" required />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="py-1 my-3 px-2 text-end">
                    <button class="btn btn-sm btn-success border-radius-md green-gradient px-5" type="submit">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>