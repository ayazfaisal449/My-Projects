<form id="bankDetailForm" action="{{ route('emp.update.bank.details',['id'=>encrypt_id($employee->id)]) }}" method="post">
    @csrf
    @php
        $bank = $employee->bank ?? null;
    @endphp
    <input type="hidden" name="id" value="{{ $employee->bank ? encrypt_id($employee->bank->id) : encrypt_id(0) }}" />
    <input type="hidden" name="employee_id" value="{{ encrypt_id($employee->id) }}" />
    <div class="row mb-3 mt-2 px-0">
        <div class="col-9 mb-3 mt-0">Bank Information</div>
        <div class="col-md-6 col-sm-12">
            <div class="input-group input-group-outline mb-3 focused is-focused">
                <label class="form-label">Account Holder Name</label>
                <input placeholder="Adam Powell" value="{{ old('account_holder_name',$bank->account_holder_name ?? '') }}" name="account_holder_name" type="text" class="form-control w-100 rounded" />
            </div>
        </div>
        <div class="col-md-6 col-sm-12">
            <div class="input-group input-group-outline mb-3 focused is-focused">
                <label class="form-label">Account #</label>
                <input placeholder="A/C|" name="account_number" type="text" value="{{ old('account_number',$bank->account_number ?? '') }}" class="form-control w-100 rounded" />
            </div>
        </div>
        <div class="col-md-6 col-sm-12">
            <div class="input-group input-group-outline mb-3 focused is-focused">
                <label class="form-label">Bank Name</label>
                <input placeholder="Bank Name" name="bank_name" type="text" value="{{ old('bank_name',$bank->bank_name ?? '') }}" class="form-control w-100 rounded" />
            </div>
        </div>
        <div class="col-md-6 col-sm-12">
            <div class="input-group input-group-outline mb-3 focused is-focused">
                <label class="form-label">Branch</label>
                <input placeholder="BR|" name="branch" value="{{ old('bank_name',$bank->branch ?? '') }}" type="text" class="form-control w-100 rounded" />
            </div>
        </div>
        <div class="col-md-6 col-sm-12">
            <div class="input-group input-group-outline mb-3 focused is-focused">
                <label class="form-label">Bank Code</label>
                <input placeholder="BC|" name="bank_code" value="{{ old('bank_name',$bank->bank_code ?? '') }}" type="text" class="form-control w-100 rounded" />
            </div>
        </div>
        <div class="col-md-6 col-sm-12">
            <div class="input-group input-group-outline mb-3 focused is-focused">
                <label class="form-label">Account Type</label>
                @php
                    $accounts = ['savings', 'checking'];
                @endphp
                <select class="form-control w-100 rounded pb-4" name="account_type">
                    @foreach ($accounts as $account)
                        <option @selected(isset($bank->account_type) && $account == $bank->account_type) value="{{ $account }}">{{ ucfirst($account) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-12">
            <div class="align-content-end text-end my-4">
                <button class="btn btn-success green-gradient border-radius-md px-5" type="submit">Update</button>
            </div>
        </div>
    </div>
</form>
