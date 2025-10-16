
<div class="tab-pane fade show  my-3" id="bank_tab" role="tabpanel" aria-labelledby="home-tab">
    <div class="row">
        <div class="col-10">
            <h5>Bank Account Details</h5>
        </div>
        <div class="col-2 text-end">
            <a href="javascript:void" id="edit-bankInfo">
                <span class="avatar avatar-xs text-success bg-light"> <i class="fa fa-edit"></i></span>
            </a>
        </div>
        
    </div>
    <form action="{{ route('employee.settings.bank_details') }}" method="post">
        @csrf
        @method('PUT')
            <input type="hidden" name="id" value="{{ $employee->bank ? $employee->bank->id : 0 }}" />
            <input type="hidden" name="employee_id" value="{{ $employee->id }}" />
        <div class="row px-1">
            <div class="col-md-4 col-sm-12 px-4">
                <div class="">
                    <label class="form-label mt-2 text-bold">Account Holder Name</label>
                    <div class="input-group input-group-outline edit-bank mx-1 d-none">
                        <input type="text" class="form-control custom-padding" placeholder="N/A" name="account_holder_name" value="{{ $employee->bank->account_holder_name ?? '' }}" />
                    </div>
                    <div class="bank_Info">
                        <label class="form-label mt-2 ">{{ $employee->bank->account_holder_name ?? 'N/A' }}</label>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-12 px-4">
                <div class="">
                    <label class="form-label mt-2 text-bold">Account #</label>
                    <div class="input-group input-group-outline edit-bank mx-1 d-none">
                        <input type="text" class="form-control custom-padding" name="account_number" placeholder="121212121121" value="{{ $employee->bank->account_number ?? '' }}" />
                    </div>
                    <div class="bank_Info">
                        <label class="form-label mt-2 ">{{ $employee->bank->account_number ?? 'N/A' }}</label>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-12 px-4">
                <div class="">
                    <label class="form-label mt-2 text-bold">Cheque</label>
                    <div class="form-check form-switch ms-1 mt-2 is-filled edit-bank d-none">
                        <input class="form-check-input" @checked(isset($employee->bank->cheque) && $employee->bank->cheque == 'yes') name="cheque" value="yes" type="checkbox"  />
                    </div>
                    <div class="bank_Info">
                        <label class="form-label mt-2">{{ ucfirst($employee->bank->cheque ?? 'N/A') }}</label>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-12 px-4">
                <div class="">
                    <label class="form-label mt-2 text-bold">Bank Name</label>
                    <div class="input-group input-group-outline edit-bank mx-1 d-none">
                        <input type="text" class="form-control custom-padding" placeholder="N/A" name="bank_name" value="{{ $employee->bank->bank_name ?? '' }}" />
                    </div>
                    <div class="bank_Info">
                        <label class="form-label mt-2 ">{{ $employee->bank->bank_name ?? 'N/A' }}</label>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 col-sm-12 px-4">
                <div class="">
                    <label class="form-label mt-2 text-bold">Branch</label>
                    <div class="input-group input-group-outline edit-bank mx-1 d-none">
                        <input type="text" class="form-control custom-padding" placeholder="Branch Number" name="branch" value="{{ $employee->bank->branch ?? '' }}" />
                    </div>
                    <div class="bank_Info">
                        <label class="form-label mt-2 ">{{ $employee->bank->branch ?? 'N/A' }}</label>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-12 px-4">
                <div class="">
                    <label class="form-label mt-2 text-bold">Bank Code</label>
                    <div class="input-group input-group-outline edit-bank mx-1 d-none">
                        <input type="text" class="form-control custom-padding" placeholder="Branch Location" name="bank_code" value="{{ $employee->bank->bank_code ?? '' }}" />
                    </div>
                    <div class="bank_Info">
                        <label class="form-label mt-2 ">{{ $employee->bank->bank_code ?? 'N/A' }}</label>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-12 px-4">
                <div class="">
                    <label class="form-label mt-2 text-bold">Account Type</label>
                    <div class="input-group input-group-outline edit-bank mx-1 d-none">
                        @php
                            $accounts = ['savings', 'checking'];
                        @endphp
                        <select class="form-control w-100 rounded pb-4" name="account_type">
                            @foreach ($accounts as $account)
                                <option @selected(isset($employee->bank->account_type) && $account == $employee->bank->account_type) value="{{ $account }}">{{ ucfirst($account) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="bank_Info">
                        <label class="form-label mt-2 ">{{ ucfirst($employee->bank->account_type ?? 'N/A') }}</label>
                    </div>
                </div>
            </div>

        </div>
        <div class="row my-4">
            <div class="py-0 my-1 px-3 text-end  edit-bank  d-none">
                <button type="submit" class="btn btn-sm btn-success  border-radius-md green-gradient p-2 px-4">
                    Save
                </button>
                <a href="javascript:void(0)" id="cancel-bankedit"
                    class="btn btn-sm btn-outline-success  border-radius-md p-2 px-4">
                    Cancel
                </a>
            </div>
        </div>
    </form>
</div>
