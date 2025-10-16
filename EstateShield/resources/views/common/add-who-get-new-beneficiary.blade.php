<div class="modal-header">
    <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Add New Beneficiary</h5>
    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
    <form id="newBeneficiaryForm" >
        @csrf
        <input type="hidden"  name="type" value="1">
        <input type="hidden" id="" class="basic_id" name="basic_info_id" value="{{ $data['basic_id'] }}">
        <input type="hidden" id="" class="beneficiary_type" name="relative_to_settlor"  value="{{ $data['beneficiary_type'] }}">
        <input type="hidden" id="" class="relative_settlor" name="relative_which_settlor"  value="{{ $data['relative_settlor'] }}">
        <div class="row mb-2">
         <h6 class="my-0 text-xs">Beneficiary's Full Name</h6>
            <div class="input-group input-group-outline mb-3">
                <input type="text" class="form-control BeneficiaryName NameDataList"
                    name="beneficiary_name" oninput="NameDataList()"
                    list="NameDataList" placeholder="Enter First Middle Last name">
                    <datalist id="NameDataList"></datalist>
            </div>
        </div>
        <div class="row mb-2">
            <h6 class="my-0 text-xs">Date Of Birth</h6>
            <div class="input-group input-group-outline mb-3">
                <input type="date" class="form-control DescendantBeneficiaryDisable"
                    name="beneficiary_dob" required>
            </div>
        </div>
            <div class="row mb-2">
                <p><span><b> Special Needs?</b>
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                            id="" data-id="4">
                            <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                        </button>
                    </span>
                    <label>
                        <input type="radio" name="special_needs" value="1"
                            checked class="ms-5 me-2" />Yes
                    </label>
                    <label>
                        <input type="radio" name="special_needs" value="0"
                            class="ms-2 me-3" />No
                    </label>
                </p>
            </div>
            <div class="row mb-2">
                <p><span><b> Minor?</b>
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                            id="" data-id="5">
                            <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                        </button>
                    </span>
                    <label>
                        <input type="radio" name="minor" value="1" checked
                            class="ms-5 me-2" />Yes
                    </label>
                    <label>
                        <input type="radio" name="minor" value="0"
                            class="ms-2 me-3" />No
                    </label>
                </p>
            </div>
        <div class="modal-footer ">
            <button type="submit" style="margin-bottom:0px ; margin-top: 4px;"
                class="btn btn-sm py-2  btn_base_color text-white;submitButton">Submit</button>
        </div>
    </form>
</div>
