<style>
    .swal2-container:not(.in) {
        pointer-events: fill !important;
    }
</style>
<div class="card">
    <div class="card-body">
        <div class="multisteps-form__content">
            <form action="" id="BasicInfoSubmit">
                <input type="hidden" class="form-control trustInput" value="0" name="trust_id">
                <input type="hidden" name="user_id" id="" value="{{ $client->id }}">
                <div class="row mt-3">
                    <input type="hidden" name="adding" value="1">
                    <div class="col-12">
                        <p class="navycolor"><b>What would you like to name your trust?</b></p>
                    </div>
                    <div class="col-12">
                        <h6 class="my-0 text-xs">Trust Name<sup class="text-danger ">*</sup>
                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                data-id="1">
                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                            </button>
                        </h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" name="trust_name"  id="trust_name" placeholder="e.g. John & Mary Smith Trust, Smith Family Trust or ABC Trust" >
                        </div>
                        <span class="fs-6 fw-bold  invalid-feedback" id="trust_name_error" style="display:none;"></span>
                    </div>
                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>About the Creator(s) of this Will or Trust
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="2">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                </button>
                            </b>
                        </p>
                        <a href="javascript:;" class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm addCreator">
                            <i class="material-icons t position-relative text-lg">add</i> Is there a Co-Creator of this Trust?</a>
                    </div>
                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Creator's Full Name<sup class="text-danger ">*</sup></h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control settlorDynamicNames NameDataList" name="settlor_name[]" placeholder="Enter First Middle Last name"
                                         oninput="NameDataList()" list="NameDataList">
                                         <span class="fs-6 fw-bold  invalid-feedback settlor_name_error" style="display:none;"></span>
                                        <datalist id="NameDataList">

                                        </datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Date Of Birth</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="date" class="form-control" name="settlor_dob[]">
                                </div>
                            </div>
                            {{-- <div class="col-md-6">
                                <h6 class="my-0 text-xs">SS / Tax ID</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control" name="settlor_taxID[]" placeholder="XXX-XX-XXXX" >
                                </div>
                            </div> --}}
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Mailing Address</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control usersAddressList" name="settlor_email[]" placeholder="Street Address, City, State, Zip Code"
                                    oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                    <datalist id="backupUsersAddressList">

                                    </datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Monthly Income <small>(Optional)</small></h6>
                                 <div class="input-group input-group-outline mb-3">
                                  <input type="text" class="form-control" placeholder="4000" name="monthly_income[]">
                                </div>
                            </div>
                             <div class="col-md-6">
                                 <h6 class="my-0 text-xs">Monthly Savings For Retirement <small>(Optional)</small></h6>
                                 <div class="input-group input-group-outline mb-3">
                                     <input type="text" class="form-control" placeholder="1000" name="monthly_retirement_saving[]">
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <h6 class="my-0 text-xs">Monthly Savings For Purposes Other Than Retirement <small>(Optional)</small></h6>
                                 <div class="input-group input-group-outline mb-3">
                                     <input type="text" class="form-control" placeholder="400" name="monthly_other_saving[]">
                                 </div>
                             </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Marital Status</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <select class="form-control" name="settlor_maritalStatus[]"
                                        onchange="marriedStatus(this,1)">
                                        {{-- <option value="" disabled selected>Marital Status</option> --}}
                                        <option value="Single" selected>Single</option>
                                        <option value="Married">Married</option>
                                        <option value="Divorced">Divorced</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6  spouse1 d-none">
                                <h6 class="my-0 text-xs">Spouse Name</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control NameDataList" name="spouse_name[]" placeholder="Enter First Middle Last name" oninput="NameDataList()" list="NameDataList">
                                    <datalist id="NameDataList">

                                    </datalist>
                                </div>
                            </div>
                            <div class="col-md-6  spouse1 d-none">
                                <h6 class="my-0 text-xs">Spouse DOB</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="date" class="form-control " name="spouse_dob[]" placeholder="Enter DOB" >
                                </div>
                            </div>


                        </div>
                    </div>
                    <div class="col-12" id="customFieldsCreator">
                        {{-- <div class="col-md-6 d-flex">
                            <div class="   me-3" style="border: none;">
                                <a href="javascript:;" class="d-none btn btn-sm btn-outline-info addCreator"
                                    id="customFieldsCreator" name="customFieldName[]">
                                    Is there a Co-Creator of this Trust?
                                    <i class="material-icons text-info position-relative text-lg">add</i>
                                </a>
                            </div>
                        </div> --}}
                    </div>
                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>List Your Residuary Beneficiaries</b>
                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                data-id="3">
                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                            </button>
                        </p>
                        <a href="javascript:;"
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm addBeneficiaries">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</a>
                    </div>
                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Beneficiary's Full Name</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control BeneficiaryName NameDataList"
                                        name="beneficiary_name[]" placeholder="Enter First Middle Last name"
                                        oninput="NameDataList()" list="NameDataList">
                                        <datalist id="NameDataList">

                                        </datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Date Of Birth</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="date" class="form-control BeneficiaryDisable"
                                        name="beneficiary_dob[]">
                                </div>
                                <p class="text-danger errorMessage d-none text-bolder">Please enter Beneficiary Name
                                    first</p>
                            </div>
                            {{-- <div class="col-md-6">
                                <h6 class="my-0 text-xs">SS / Tax ID</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control BeneficiaryDisable"
                                        name="beneficiary_taxID[]" placeholder="XXX-XX-XXXX" >
                                </div>
                            </div> --}}
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs"> Beneficiary's Relationship To The Creator(s)</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <select class="form-control BeneficiaryDisable" name="relative_to_settlor[] ">
                                        <option value="#" disabled selected>Beneficiary's Relationship To The
                                            Creator(s)</option>
                                        <option value="1">Child</option>
                                        <option value="2">Relative</option>
                                        <option value="3">Organization</option>
                                        <option value="4">Other Beneficiary</option>
                                        <option value="5">Spouse</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Which Creator Is This Beneficiary Related To?</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <select class="form-control BeneficiaryDisable relative_settlor_select"
                                        name="relative_which_settlor[]">

                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <p><span><b> Special Needs?</b>
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="4">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </span>
                                        <label>
                                            <input type="radio" name="special_needs[]" value="1" checked
                                                class="ms-5 me-2" />Yes
                                        </label>
                                        <label>
                                            <input type="radio" name="special_needs[]" value="0"
                                                class="ms-2 me-3" />No
                                        </label>
                                    </p>
                                </div>
                                <div class="col-md-12">
                                    <p><span><b> Minor?</b>
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="5">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </span>
                                        <label>
                                            <input type="radio" name="minor[]" value="1" checked
                                                class="ms-5 me-2" />Yes
                                        </label>
                                        <label>
                                            <input type="radio" name="minor[]" value="0"
                                                class="ms-2 me-3" />No
                                        </label>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12" id="customFieldsBeneficiaries">
                    </div>

                    <!--List Beneficiaries If Your Descendants Fail To Survive-->
                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>List Beneficiaries If Your Descendants Fail To Survive</b>
                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                data-id="17">
                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                            </button>
                        </p>
                        <a href="javascript:;"
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm addDescendantBeneficiaries">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</a>
                    </div>
                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Beneficiary's Full Name</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control DescendantBeneficiaryName NameDataList"
                                        name="descendant_beneficiary_name[]" placeholder="Enter First Middle Last name"
                                        oninput="NameDataList()" list="NameDataList">
                                        <datalist id="NameDataList">

                                        </datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Date Of Birth</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="date" class="form-control DescendantBeneficiaryDisable"
                                        name="descendant_beneficiary_dob[]">
                                </div>
                                <p class="text-danger errorMessage d-none text-bolder">Please enter Beneficiary Name
                                    first</p>
                            </div>
                            {{-- <div class="col-md-6">
                                <h6 class="my-0 text-xs">SS / Tax ID</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control DescendantBeneficiaryDisable"
                                        name="descendant_beneficiary_taxID[]" placeholder="XXX-XX-XXXX" >
                                </div>
                            </div> --}}
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs"> Beneficiary's Relationship To The Creator(s)</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <select class="form-control DescendantBeneficiaryDisable"
                                        name="descendant_relative_to_settlor[] ">
                                        <option value="#" disabled selected>Beneficiary's Relationship To The
                                            Creator(s)</option>
                                        <option value="1">Child</option>
                                        <option value="2">Relative</option>
                                        <option value="3">Organization</option>
                                        <option value="4">Other Beneficiary</option>
                                        <option value="5">Spouse</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Which Creator Is This Beneficiary Related To?</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <select class="form-control DescendantBeneficiaryDisable relative_settlor_select"
                                        name="descendant_relative_which_settlor[]">

                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <p><span><b> Special Needs?</b>
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="4">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </span>
                                        <label>
                                            <input type="radio" name="descendant_special_needs[]" value="1"
                                                checked class="ms-5 me-2" />Yes
                                        </label>
                                        <label>
                                            <input type="radio" name="descendant_special_needs[]" value="0"
                                                class="ms-2 me-3" />No
                                        </label>
                                    </p>
                                </div>
                                <div class="col-md-12">
                                    <p><span><b> Minor?</b>
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="5">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </span>
                                        <label>
                                            <input type="radio" name="descendant_minor[]" value="1" checked
                                                class="ms-5 me-2" />Yes
                                        </label>
                                        <label>
                                            <input type="radio" name="descendant_minor[]" value="0"
                                                class="ms-2 me-3" />No
                                        </label>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12" id="customFieldsDescendantBeneficiaries">
                    </div>

                </div>
                <div class="button-row d-flex justify-content-end mt-4">
                    <div>
                        <button class="btn  btn-primary btn-3d ms-auto  mb-0 me-3  btn-sm  save-only" type="submit"
                        title="Save Only" data-type="2">Save</button>
                    </div>
                    <div>
                        <button class="btn bg-gradient-warning btn-sm mb-0 me-3 save-exist " type="submit"
                            title="Dashboard" data-type="0">Save & Exit</button>
                    </div>
                    <div>
                        <button class="btn  btn-primary btn-3d ms-auto ps-3 mb-0  btn-sm  save-next" type="submit"
                            title="Save & Next" data-type="1">Save & Next</button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!------------Step 1----------------->
<!--Add  Creators-->
<script>
    //Real Assets  probate auto select
    function marriedStatus(val, type) {

        var data = $(val).val().trim(); // Get trimmed value
        console.log($(val).parent().parent().closest('.spouse'))
        if (type == 1) { //for creator 1
            if (data === 'Married') {
                $('.spouse1').removeClass('d-none');
            } else {
                $('.spouse1').addClass('d-none'); // Corrected method name to addClass
            }
        } else { // for creator 2
            if (data === 'Married') {
                $('.spouse2').removeClass('d-none');
            } else {
                $('.spouse2').addClass('d-none'); // Corrected method name to addClass
            }
        }
    }
</script>
<script>
    $(document).ready(function() {
        let settlorCount = 1;
        $(".addCreator").click(function() {
            // if (settlorCount <= 1) {
            $("#customFieldsCreator").append(`<div class="row">
                    <div class="col-md-6">
                    <h6 class="my-0 text-xs">Co-Creator Full Name (if applicable)<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control settlorDynamicNames NameDataList" id="getSettlorName" name="settlor_name[]" placeholder="Enter First Middle Last name"
                        oninput="NameDataList()" list="NameDataList">
                           <span class="fs-6 fw-bold  invalid-feedback settlor_name_error" style="display:none;"></span>
                        <datalist id="NameDataList">

</datalist>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Date Of Birth</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="date" class="form-control" name="settlor_dob[]" >
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Mailing Address</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control usersAddressList"
                            name="settlor_email[]" placeholder="Street Address, City, State, Zip Code"
                            oninput="backupUsersAddressList()" list="backupUsersAddressList">
                            <datalist id="backupUsersAddressList">

</datalist>
                    </div>
                </div>
                <div class="col-md-6">
                   <h6 class="my-0 text-xs">Monthly Income <small>(Optional)</small></h6>
                    <div class="input-group input-group-outline mb-3">
                     <input type="text" class="form-control" placeholder="4000" name="monthly_income[]">
                   </div>
               </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Monthly Savings For Retirement <small>(Optional)</small></h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control" placeholder="1000" name="monthly_retirement_saving[]">
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Monthly Savings For Purposes Other Than Retirement <small>(Optional)</small></h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control" placeholder="400" name="monthly_other_saving[]">
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Marital Status</h6>
                    <div class="input-group input-group-outline mb-3">
                        <select class="form-control" name="settlor_maritalStatus[]" onchange="marriedStatus(this,2)">
                            <option value="Single" selected>Single</option>
                            <option value="Married">Married</option>
                            <option value="Divorced">Divorced</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6  spouse2 d-none">
                        <h6 class="my-0 text-xs">Spouse Name</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control NameDataList" name="spouse_name[]" placeholder="Enter First Middle Last name" oninput="NameDataList()" list="NameDataList">
                            <datalist id="NameDataList">

                       </datalist>
                        </div>
                    </div>
                <div class="col-md-6  spouse2 d-none">
                        <h6 class="my-0 text-xs">Spouse DOB</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="date" class="form-control" name="spouse_dob[]" placeholder="Enter DOB" >
                        </div>
                    </div>
                  <div class="col-md-6 d-flex">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                     <a  href="javascript:;" class="remCF btn btn-sm btn-outline-danger" id="customFieldsCreator" name="customFieldName[]">

                            <i class="material-icons text-danger position-relative text-lg" >delete</i>  Don't Have A Co-Creator
                          </a>
                        </div>
                      </div>
                  </div>`);
            settlorCount++;
             $('.addCreator').addClass('d-none');
             $('.settlor2data').removeClass('d-none')
            // Add event listeners to settlor name inputs to update options whenever the value changes
            var settlorInputs = document.querySelectorAll('.settlorDynamicNames');
            settlorInputs.forEach(function(input) {
                input.addEventListener('input', populateSettlorNames);
            });

            // } else {

            //     toastr.warning('You can Select only ' + settlorCount + ' Creators', 'Warning');
            // }




        });

        $(document).on('click', ".remCF", function() {

            //open swal model
            let name = $(this).parent().parent().parent().parent().find('#getSettlorName').val();

            let clickedElement = $(this); // Store reference to the clicked element
            Swal.fire({
                title: 'Are you sure',
                text: "You want to delete this " + name,
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: 'cancel',
                confirmButtonText: 'yes',
                customClass: {
                        confirmButton: 'btn btn-primary', // Define your custom class for the confirm button
                        cancelButton: 'btn btn-outline-danger ms-3'    // Define your custom class for the cancel button
                    },
                    buttonsStyling: false,
            }).then((result) => {
                console.log(result);
                if (result.value) {

                    $(this).parent().parent().parent().remove();
                     $('.addCreator').removeClass('d-none')
                     $('.settlor2data').addClass('d-none')
                    populateSettlorNames();
                }
            })

            //end swal


            //  settlorCount--;
        })


    });
</script>
<!--Add Beneficiaries-->
<script>
    $(document).ready(function() {
        var key = 1;
        $(".addBeneficiaries").click(function() {
            $("#customFieldsBeneficiaries").append(`<div class="row">
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Beneficiary's Full Name<sup class="text-danger ">*</sup></h6>
                <div class="input-group input-group-outline mb-3">
                    <input type="text" class="form-control NameDataList" id="getBeneficiary" name="beneficiary_name[]" placeholder="Enter First Middle Last name" required
                    oninput="NameDataList()" list="NameDataList">
                    <datalist id="NameDataList">

</datalist>
                </div>
            </div>
            <div class="col-md-6">
                <h6 class="my-0 text-xs">Date Of Birth</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="date" class="form-control" name="beneficiary_dob[]">
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Beneficiary's Relationship To The Creator(s)</h6>
                <div class="input-group input-group-outline mb-3">
                    <select class="form-control" name="relative_to_settlor[]">
                        <option value="#" disabled selected>Beneficiary's Relationship To The Creator(s)</option>
                        <option value="1">Child</option>
                        <option value="2">Relative</option>
                        <option value="3">Organization</option>
                        <option value="4">Other Beneficiary</option>
                        <option value="5">Spouse</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <h6 class="my-0 text-xs">Which Creator Is This Beneficiary Related To?</h6>
                <div class="input-group input-group-outline mb-3">
                    <select class="form-control relative_settlor_select" name="relative_which_settlor[]">

                    </select>
                </div>
            </div>
            <div class="row">
                        <div class="col-md-12">
                            <p><span><b> Special Needs?</b>
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="4">
                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                    </button>
                                </span>
                                <label>
                                    <input type="radio" name="special_needs[${key}]" value="1" checked
                                        class="ms-5 me-2" />Yes
                                </label>
                                <label>
                                    <input type="radio" name="special_needs[${key}]" value="0" class="ms-2 me-3" />No
                                </label>
                            </p>
                        </div>
                        <div class="col-md-12">
                            <p><span><b> Minor?</b>
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="5">
                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                    </button>
                                </span>
                                <label>
                                    <input type="radio" name="minor[${key}]" value="1" checked class="ms-5 me-2" />Yes
                                </label>
                                <label>
                                    <input type="radio" name="minor[${key}]" value="0" class="ms-2 me-3" />No
                                </label>
                            </p>
                        </div>
                    </div>
                  <div class="col-md-6 d-flex">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
    <a  class="removeBeneficiary btn btn-sm btn-outline-danger" id="customFieldsBeneficiaries" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
                        </div>
                      </div>
                  </div>`)
            key++;
            $('.hoverButton').on('click', function() {
                var id = $(this).data('id');

                var url = "{{ route('common.tooltip.view', ':id') }}";
                url = url.replace(':id', id);
                $.ajax({
                    type: 'get',
                    url: url,
                    success: function(result) {
                        console.log(result);
                        $('#tooltipModal').modal('show');
                        $("#tooltipmodalbody").html(result);
                    },
                    error: function(error) {
                        //   console.log('asd');
                        // console.log(error);
                    }
                });

            });
            onAppendPopulateSettlorNames();
        });

        $(document).on('click', ".removeBeneficiary", function() {

            //open swal model
            let name = $(this).parent().parent().parent().parent().find('#getBeneficiary').val();

            let clickedElement = $(this); // Store reference to the clicked element
            Swal.fire({
                title: 'Are you sure',
                text: "You want to delete this " + name,
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: 'cancel',
                confirmButtonText: 'yes',
                customClass: {
                        confirmButton: 'btn btn-primary', // Define your custom class for the confirm button
                        cancelButton: 'btn btn-outline-danger ms-3'    // Define your custom class for the cancel button
                    },
                    buttonsStyling: false,
            }).then((result) => {
                console.log(result);
                if (result.value) {

                    $(this).parent().parent().parent().remove();
                }
            })

            //end swal
        })
    });
</script>

<!--Add Descendant Beneficiaries-->
<script>
    $(document).ready(function() {
        var key = 1;
        $(".addDescendantBeneficiaries").click(function() {
            $("#customFieldsDescendantBeneficiaries").append(`<div class="row">
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Beneficiary's Full Name<sup class="text-danger ">*</sup></h6>
                <div class="input-group input-group-outline mb-3">
                    <input type="text" class="form-control NameDataList" id="getDescendantBeneficiary" name="descendant_beneficiary_name[]" placeholder="Enter First Middle Last name" required
                    oninput="NameDataList()" list="NameDataList">
                    <datalist id="NameDataList">

</datalist>
                </div>
            </div>
            <div class="col-md-6">
                <h6 class="my-0 text-xs">Date Of Birth</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="date" class="form-control" name="descendant_beneficiary_dob[]">
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Beneficiary's Relationship To The Creator(s)</h6>
                <div class="input-group input-group-outline mb-3">
                    <select class="form-control" name="descendant_relative_to_settlor[]">
                        <option value="#" disabled selected>Beneficiary's Relationship To The Creator(s)</option>
                        <option value="1">Child</option>
                        <option value="2">Relative</option>
                        <option value="3">Organization</option>
                        <option value="4">Other Beneficiary</option>
                        <option value="5">Spouse</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <h6 class="my-0 text-xs">Which Creator Is This Beneficiary Related To?</h6>
                <div class="input-group input-group-outline mb-3">
                    <select class="form-control relative_settlor_select" name="descendant_relative_which_settlor[]">

                    </select>
                </div>
            </div>
            <div class="row">
                        <div class="col-md-12">
                            <p><span><b> Special Needs?</b>
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="4">
                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                    </button>
                                </span>
                                <label>
                                    <input type="radio" name="descendant_special_needs[${key}]" value="1" checked
                                        class="ms-5 me-2" />Yes
                                </label>
                                <label>
                                    <input type="radio" name="descendant_special_needs[${key}]" value="0" class="ms-2 me-3" />No
                                </label>
                            </p>
                        </div>
                        <div class="col-md-12">
                            <p><span><b> Minor?</b>
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="5">
                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                    </button>
                                </span>
                                <label>
                                    <input type="radio" name="descendant_minor[${key}]" value="1" checked class="ms-5 me-2" />Yes
                                </label>
                                <label>
                                    <input type="radio" name="descendant_minor[${key}]" value="0" class="ms-2 me-3" />No
                                </label>
                            </p>
                        </div>
                    </div>
                  <div class="col-md-6 d-flex">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                     <a  href="javascript:;" class="remDescendantBeneficiary btn btn-sm btn-outline-danger" id="customFieldsDescendantBeneficiaries" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
                        </div>
                      </div>
                  </div>`)
            key++;
            $('.hoverButton').on('click', function() {
                var id = $(this).data('id');

                var url = "{{ route('common.tooltip.view', ':id') }}";
                url = url.replace(':id', id);
                $.ajax({
                    type: 'get',
                    url: url,
                    success: function(result) {
                        console.log(result);
                        $('#tooltipModal').modal('show');
                        $("#tooltipmodalbody").html(result);
                    },
                    error: function(error) {
                        //   console.log('asd');
                        // console.log(error);
                    }
                });

            });
            onAppendPopulateSettlorNames();
        });
        $(document).on('click', ".remDescendantBeneficiary", function() {

            //open swal model
            let name = $(this).parent().parent().parent().parent().find('#getDescendantBeneficiary')
                .val();
            let clickedElement = $(this); // Store reference to the clicked element
            Swal.fire({
                title: 'Are you sure',
                text: "You want to delete this " + name,
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: 'cancel',
                confirmButtonText: 'yes',
                customClass: {
                        confirmButton: 'btn btn-primary', // Define your custom class for the confirm button
                        cancelButton: 'btn btn-outline-danger ms-3'    // Define your custom class for the cancel button
                    },
                    buttonsStyling: false
            }).then((result) => {
                console.log(result);
                if (result.value) {

                    $(this).parent().parent().parent().remove();
                }
            })

            //end swal


            //  settlorCount--;
        })
    });
</script>

<script>
    //****----BasicInfoSubmit----****

    $(document).ready(function() {
        let clickedButtonType = ""; // Variable to store the clicked button's data-type

        // Click event handler for the buttons to store the data-type value
        $('.save-exist, .save-next').click(function() {
            clickedButtonType = $(this).attr('data-type');
        });
        $('#BasicInfoSubmit').submit(function(e) {

            $("html, body").animate({
                scrollTop: 0
            }, "slow");

            e.preventDefault(); // Prevent the default form submission

                       // Clear any previous error messages
                       $('.invalid-feedback').html('').hide();

// Get the values of trust_name and settlor_name[]
var trustName = $('#trust_name').val().trim();

var settlorNames = $("input[name='settlor_name[]']");
var isValid = true;

// Validate trust_name
if (trustName === "") {
    $('#trust_name_error').html('Please enter the trust name.').show();
    isValid = false;
}

// Validate each settlor_name
settlorNames.each(function() {
    if ($(this).val().trim() === "") {
        $(this).next('.settlor_name_error').html('Please enter settlor name.')
        .show();
        isValid = false;
    }
});

// If the form is not valid, stop the submission
if (!isValid) {
    return;
}

            var formData = $('#BasicInfoSubmit').serialize(); // Serialize the form data

            var url =
                "{{ route('onboarding.basic.information.store') }}"; // Replace '/your-route' with the actual route URL

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        if (clickedButtonType == 0) {
                            var route = "{{ route('admin.dashboard') }}";

                            window.location.href = route;
                        } else {

                            // toastr.success(response.success);
                            $('.basicinformation-tab').removeClass('active');
                            $('#basicinformation').removeClass('active');
                            $('.trustassets-tab').addClass('active');
                            $('#estateassets').addClass('active');
                            $('.trustInput').val(response.basic_info_id);
                            if (response.checksattlor >= 2) {

                                $('.healthcareSattlor2').removeClass('d-none');

                                $('.healthcareSattlor2 input, .healthcareSattlor2 select, .healthcareSattlor2 textarea, .healthcareSattlor2 input[type="radio"], .healthcareSattlor2 input[type="checkbox"]')
                                    .prop('disabled', false);

                            } else {

                                $('.healthcareSattlor2').addClass('d-none');
                                // Disable input fields in all divs with the 'd-none' class
                                $('.healthcareSattlor2 input, .healthcareSattlor2 select, .healthcareSattlor2 textarea, .healthcareSattlor2 :radio, .healthcareSattlor2 :checkbox')
                                    .prop('disabled', true);
                            }
                        }
                    } else {
                        toastr.error(response.error);
                    }

                },
                error: function(response) {
                        let errors = response.responseJSON.errors;
                        $.each(errors, function(field, messages) {
                            let input = $('[name="' + field + '"]');
                            input.addClass('is-invalid');
                            $.each(messages, function(index, message) {
                                input.after(
                                    '<div class="invalid-feedback">Enter data in required field you can changed later if  needed</div>'
                                    );
                            });
                        });
                    }
            });
        });
    });
</script>

<script>
    function populateSettlorNames() {
        const settlorInputs = document.getElementsByClassName('settlorDynamicNames');
        const relativeSelects = document.getElementsByClassName('relative_settlor_select');

        // Iterate over each select element with the class 'relative_settlor_select'
        for (let j = 0; j < relativeSelects.length; j++) {
            const relativeSelect = relativeSelects[j];
            // Clear existing options
            relativeSelect.innerHTML = '<option value="#" disabled selected>Select Settlor</option>';

            // Populate options with settlor names
            for (let i = 0; i < settlorInputs.length; i++) {
                const settlor = settlorInputs[i];
                const option = document.createElement('option');
                option.value = i + 1;
                if (i === 0) {

                settlor1Name = settlor.value;
                $('.dynamicSettlor1Name').text(settlor1Name)

                } else if (i === 1) {
                settlor2Name = settlor.value;
                $('.dynamicSettlor2Name').text(settlor2Name)

                }
                if (i == 0) {
            option.textContent =  settlor.value;
            relativeSelect.appendChild(option);
                }

            else if (i > 0) {
                option.textContent =  settlor.value;
             relativeSelect.appendChild(option);
                    const option1 = document.createElement('option');
                    option1.value = 'both';
                    option1.textContent = 'both';
                    relativeSelect.appendChild(option1);
                }
            }
        }
    }

    // Call the function initially
    document.addEventListener('DOMContentLoaded', populateSettlorNames);

    // Add event listeners to settlor name inputs to update options whenever the value changes
    var settlorInputs = document.querySelectorAll('.settlorDynamicNames');
    settlorInputs.forEach(function(input) {
        input.addEventListener('input', populateSettlorNames);
    });
</script>
<script>
    function onAppendPopulateSettlorNames() {
        const settlorInputs = document.getElementsByClassName('settlorDynamicNames');
        const relativeSelects = document.getElementsByClassName('relative_settlor_select');

        // Iterate over each select element with the class 'relative_settlor_select'
        for (let j = 0; j < relativeSelects.length; j++) {
            const relativeSelect = relativeSelects[j];
            // Check if "Select Owner" option is already present
            let selectCreatorOptionExists = false;
            for (let k = 0; k < relativeSelect.options.length; k++) {
                if (relativeSelect.options[k].value === "#") {
                    selectCreatorOptionExists = true;
                    break;
                }
            }
            // If "Select Owner" option is not present, add it
            if (!selectCreatorOptionExists) {
                const defaultOption = document.createElement('option');
                defaultOption.value = "#";
                defaultOption.disabled = true;
                defaultOption.selected = true;
                defaultOption.textContent = "Select Owner";
                relativeSelect.appendChild(defaultOption);
            }

            // Populate options with settlor names
            for (let i = 0; i < settlorInputs.length; i++) {
                const settlor = settlorInputs[i];
                const option = document.createElement('option');
                option.value = i + 1;
                // Assign settlor value to settlor1Name or settlor2Name based on the value of i
                if (i === 0) {
                    settlor1Name = settlor.value;
                    $('.dynamicSettlor1Name').text(settlor1Name);
                } else if (i === 1) {
                    settlor2Name = settlor.value;
                    $('.dynamicSettlor2Name').text(settlor2Name);
                }
                if (i == 0) {
                    option.textContent =  settlor.value;
                } else if (i > 0) {
                    option.textContent =  settlor.value;
                }
                // Check if the option is already present
                let optionExists = false;
                for (let k = 0; k < relativeSelect.options.length; k++) {
                    if (relativeSelect.options[k].value == option.value) {
                        optionExists = true;
                        break;
                    }
                }
                if (!optionExists) {
                    relativeSelect.appendChild(option);
                }
            }
  //check settlor lenght
  if(settlorInputs.length > 1)
            {
            // Check if the "both" option is already present
            let bothOptionExists = false;
            for (let k = 0; k < relativeSelect.options.length; k++) {
                if (relativeSelect.options[k].value === "both") {
                    bothOptionExists = true;
                    break;
                }
            }
            // If the "both" option is not present, add it
            if (!bothOptionExists) {
                const optionBoth = document.createElement('option');
                optionBoth.value = 'both';
                optionBoth.textContent = 'both';
                relativeSelect.appendChild(optionBoth);
            }
        }
        }
    }
</script>

<!-------------Data List ------------------>
<script>
    // whatEntityOwn ?
    function NameDataList() {
        // Get all input values
        let enteredValues = $('.NameDataList').map(function() {
            return $(this).val();
        }).get();

        // Remove duplicates and empty values
        enteredValues = [...new Set(enteredValues)].filter(value => value);

        // Clear the current options
        $('#NameDataList').empty();

        // Add new options from the enteredValues array
        enteredValues.forEach(function(value) {
            $('#NameDataList').append('<option value="' + value + '"></option>');
        });
    }

    // user address list
    function backupUsersAddressList() {
        // Get all input values
        let enteredValues = $('.usersAddressList').map(function() {
            return $(this).val();
        }).get();

        // Remove duplicates and empty values
        enteredValues = [...new Set(enteredValues)].filter(value => value);

        // Clear the current options
        $('#backupUsersAddressList').empty();

        // Add new options from the enteredValues array
        enteredValues.forEach(function(value) {
            $('#backupUsersAddressList').append('<option value="' + value + '"></option>');
        });
    }
     // user telephone number list
     function backupUsersTelephoneList() {
        // Get all input values
        let enteredValues = $('.usersTelephoneList').map(function() {
            return $(this).val();
        }).get();

        // Remove duplicates and empty values
        enteredValues = [...new Set(enteredValues)].filter(value => value);

        // Clear the current options
        $('#backupUsersTelephoneList').empty();

        // Add new options from the enteredValues array
        enteredValues.forEach(function(value) {
            $('#backupUsersTelephoneList').append('<option value="' + value + '"></option>');
        });
    }
     // user Mobile number list
     function backupUsersMobileList() {
        // Get all input values
        let enteredValues = $('.usersMobileList').map(function() {
            return $(this).val();
        }).get();

        // Remove duplicates and empty values
        enteredValues = [...new Set(enteredValues)].filter(value => value);

        // Clear the current options
        $('#backupUsersMobileList').empty();

        // Add new options from the enteredValues array
        enteredValues.forEach(function(value) {
            $('#backupUsersMobileList').append('<option value="' + value + '"></option>');
        });
    }

 //Business Data List ?
 function BusinessDataList() {
        // Get all input values
        let enteredValues = $('.BusinessDataList').map(function() {
            return $(this).val();
        }).get();

        // Remove duplicates and empty values
        enteredValues = [...new Set(enteredValues)].filter(value => value);

        // Clear the current options
        $('#BusinessDataList').empty();

        // Add new options from the enteredValues array
        enteredValues.forEach(function(value) {
            $('#BusinessDataList').append('<option value="' + value + '"></option>');
        });
    }
     //Insurance Company Data List ?
  function InsuranceCompanyDataList() {
        // Get all input values
        let enteredValues = $('.InsuranceCompanyDataList').map(function() {
            return $(this).val();
        }).get();

        // Remove duplicates and empty values
        enteredValues = [...new Set(enteredValues)].filter(value => value);

        // Clear the current options
        $('#InsuranceCompanyDataList').empty();

        // Add new options from the enteredValues array
        enteredValues.forEach(function(value) {
            $('#InsuranceCompanyDataList').append('<option value="' + value + '"></option>');
        });
    }
//Bank Datalist
 function bankNameDataList() {
        // Get all input values
        let enteredValues = $('.bankNameDataList').map(function() {
            return $(this).val();
        }).get();

        // Remove duplicates and empty values
        enteredValues = [...new Set(enteredValues)].filter(value => value);

        // Clear the current options
        $('#bankNameDataList').empty();

        // Add new options from the enteredValues array
        enteredValues.forEach(function(value) {
            $('#bankNameDataList').append('<option value="' + value + '"></option>');
        });
    }

</script>

