@if ($allocationMethod == 'trustee_discretion')
    <div class="row">
        <div class="col-md-12">
            <h6 class="my-0 text-xs">Trustee's Discretion</h6>
            <div class="input-group input-group-outline mb-3">
                <textarea class="form-control" rows="5" name="financial_trustee_discretion">In connection with this distribution, the Trustee shall have sole and absolute discretion in determining the appropriate allocation of the remaining proceeds between 1) the Surviving Spouse Fund and 2) the Children's Fund and or 3) other beneficiaries, taking into consideration the quantification of their respective needs, circumstances, and other available resources and income as quantified by a qualified financial advisor. In exercising this discretion, the Trustee shall consider factors including, but not limited to, professional financial guidance, health conditions, living expenses, educational requirements, the financial ability and acumen of the recipient and any other relevant circumstances of the beneficiaries.</textarea>
            </div>
        </div>
    </div>
@else
    <!--Spouses--->
    {{-- @if ($spouses)
        @foreach ($spouses as $spouse)
            <div class="row">
                <input type="hidden" name="account_beneficiary_id[]">
                <input type="hidden" name="account_spouse_settlor_id[]" value="{{ $spouse->id }}">
                <input type="hidden" name="account_relationship_type[]" value="spouse">
                <input type="hidden" name="account_relative_settlor[]">
                <div class="row childData">
                    <div class="col-md-12 d-flex mt-3">
                        <div class=" ms-auto my-auto  me-3" style="border: none;">
                            <a href="javascript:;" class="removeInsuranceChild btn btn-sm btn-outline-danger">
                                <i class="material-icons text-danger position-relative text-lg">delete</i> Delete
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="my-0 text-xs">Spouse Name</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control " name="account_beneficiary_name[]"
                                value="{{ $spouse->spouse_name ?? '' }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="my-0 text-xs">
                            {{ $allocationMethod == 'percentage_allocation' ? '% Gift' : 'Gift Amount' }}</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="number" class="form-control whogetAutoMobilesValidation"
                                name="account_gift_amount[]"
                                placeholder="Enter {{ $allocationMethod == 'percentage_allocation' ? '% Gift' : 'Gift Amount' }}  ">
                        </div>
                    </div>
                    <input type="hidden" class="form-control"
                    name="contingent_beneficiary_name[]">
                    <input type="hidden" class="form-control"
                        name="contingent_beneficiary_dob[]">
                </div>
            </div>
        @endforeach
    @endif --}}
    <!--Other Children--->

        <div class="row">
            <div class="col-12 d-flex">
                <p class="navycolor fw-bold">Child(ren)</p>
                <a href="javascript:;" class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm"
                    onclick="addNewBeneficiaryAccount(this,1, 'both')">
                    <i class="material-icons t position-relative text-lg">add</i> Add More</a>
            </div>
             @if (count($children) > 0)
            @foreach ($children as $child)
                <input type="hidden" name="account_spouse_settlor_id[]">
                <input type="hidden" name="account_beneficiary_id[]" value="{{ $child->id }}">
                <input type="hidden" name="account_relationship_type[]" value="child">
                <input type="hidden" name="account_relative_settlor[]" value="{{ $child->relative_which_settlor }}">
                <div class="row childData">
                    {{-- <div class="col-md-12 d-flex mt-3">
                        <div class=" ms-auto my-auto  me-3" style="border: none;">
                            <a href="javascript:;" class="removeInsuranceChild btn btn-sm btn-outline-danger">
                                <i class="material-icons text-danger position-relative text-lg">delete</i> Delete
                            </a>
                        </div>
                    </div> --}}
                    <div class="col-md-6">
                        <h6 class="my-0 text-xs">Name</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control " name="account_beneficiary_name[]"
                                value="{{ $child->beneficiary_name ?? '' }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <h6 class="my-0 text-xs">
                            {{ $allocationMethod == 'percentage_allocation' ? '% Gift' : 'Gift Amount' }}</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="number" class="form-control whogetAutoMobilesValidation"
                                name="account_gift_amount[]"
                                placeholder="Enter {{ $allocationMethod == 'percentage_allocation' ? '% Gift' : 'Gift Amount' }}  ">
                        </div>
                    </div>
                    <div class="col-md-2 d-flex">
                        <div class=" ms-auto my-auto  me-3" style="border: none;">
                            <a href="javascript:;" class="removeInsuranceChild btn btn-sm btn-outline-danger">
                                <i class="material-icons text-danger position-relative text-lg">delete</i> Delete
                            </a>
                        </div>
                    </div>
                    <input type="hidden" class="form-control"
                    name="contingent_beneficiary_name[]">
                    <input type="hidden" class="form-control"
                        name="contingent_beneficiary_dob[]">

                </div>
            @endforeach
             @endif

            <div id="newChildAccount"></div>
            {{-- <div id="newChild2"></div> --}}

        </div>

    <!--Other Beneficiaries--->

        <div class="row">
            <div class="col-12 d-flex">
                <p class="navycolor"><b>Other Beneficiaries</b></p>
                <a href="javascript:;" class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm"
                    onclick="addNewBeneficiaryAccount(this,4, 'both')">
                    <i class="material-icons t position-relative text-lg">add</i> Add More</a>
            </div>
            {{-- <div id="customFieldsOtherBeneficiaries"></div> --}}
            @if (count($other_beneficiaries) > 0)
            @foreach ($other_beneficiaries as $beneficiaries)
                <input type="hidden" name="account_spouse_settlor_id[]">
                <input type="hidden" name="account_beneficiary_id[]" value="{{ $beneficiaries->id }}">
                <input type="hidden" name="account_relationship_type[]" value="other_beneficiary">
                <input type="hidden" name="account_relative_settlor[]"
                    value="{{ $beneficiaries->relative_which_settlor }}">
                <div class="row childData">
                    {{-- <div class="col-md-12 d-flex mt-3">
                        <div class=" ms-auto my-auto  me-3" style="border: none;">
                            <a href="javascript:;" class="removeInsuranceChild btn btn-sm btn-outline-danger">
                                <i class="material-icons text-danger position-relative text-lg">delete</i> Delete
                            </a>
                        </div>
                    </div> --}}
                    <div class="col-md-6">
                        <h6 class="my-0 text-xs">Name</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control " name="account_beneficiary_name[]"
                                value="{{ $beneficiaries->beneficiary_name ?? '' }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <h6 class="my-0 text-xs">
                            {{ $allocationMethod == 'percentage_allocation' ? '% Gift' : 'Gift Amount' }}</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="number" class="form-control whogetAutoMobilesValidation"
                                name="account_gift_amount[]"
                                placeholder="Enter {{ $allocationMethod == 'percentage_allocation' ? '% Gift' : 'Gift Amount' }}">
                        </div>
                    </div>
                    <div class="col-md-2 d-flex">
                        <div class=" ms-auto my-auto  me-3" style="border: none;">
                            <a href="javascript:;" class="removeInsuranceChild btn btn-sm btn-outline-danger">
                                <i class="material-icons text-danger position-relative text-lg">delete</i> Delete
                            </a>
                        </div>
                    </div>

                    <!------Contingent----------->
                    <div class="col-md-6">
                        <h6 class="my-0 text-xs">Contingent Beneficiary</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" name="account_contingent_beneficiary_name[]"
                                placeholder="Name " required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="my-0 text-xs">DOB</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="date" class="form-control" name="account_contingent_beneficiary_dob[]"
                                placeholder="Name " required>
                        </div>
                    </div>
                </div>
            @endforeach
               @endif
            <div id="newOtherBeneficiaryAccount"></div>
            {{-- <div id="newOtherBeneficiary2"></div> --}}
        </div>

@endif
<div class="modal fade" id="newBeneficiaryAccount" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Add New Beneficiary</h5>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="newBeneficiaryFormAccount">
                    @csrf
                    <input type="hidden" name="type" value="1">
                    <input type="hidden" id="" class="basic_id" name="basic_info_id">
                    <input type="hidden" id="" class="beneficiary_type" name="relative_to_settlor">
                    <input type="hidden" id="" class="relative_settlor" name="relative_which_settlor" value="both">
                    <div class="row mb-2">
                        <h6 class="my-0 text-xs">Beneficiary's Full Name</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control BeneficiaryName NameDataList"
                                name="beneficiary_name" oninput="NameDataList()" list="NameDataList"
                                placeholder="Enter First Middle Last name">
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
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="4">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                </button>
                            </span>
                            <label>
                                <input type="radio" name="special_needs" value="1" checked
                                    class="ms-5 me-2" />Yes
                            </label>
                            <label>
                                <input type="radio" name="special_needs" value="0" class="ms-2 me-3" />No
                            </label>
                        </p>
                    </div>
                    <div class="row mb-2">
                        <p><span><b> Minor?</b>
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="5">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                </button>
                            </span>
                            <label>
                                <input type="radio" name="minor" value="1" checked class="ms-5 me-2" />Yes
                            </label>
                            <label>
                                <input type="radio" name="minor" value="0" class="ms-2 me-3" />No
                            </label>
                        </p>
                    </div>
                    <div class="modal-footer ">
                        <button type="submit"  style="margin-bottom:0px ; margin-top: 4px;"
                            class="btn btn-sm py-2  btn_base_color text-white;submitButton">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        let allocationMethodText =
            "{{ $allocationMethod == 'percentage_allocation' ? '% Gift' : 'Gift Amount' }}";
        $(".addOtherBeneficiaries").click(function() {
            $("#customFieldsOtherContingentBeneficiaries").prepend(`<div class="row otherData">
                <div class="col-md-12 d-flex mt-3">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                      <a href="javascript:;" class="removeInsuranceOtherBeneficiaries btn btn-sm btn-outline-danger" >
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
                        </div>
                      </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Beneficiary Name</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control"
                            name="other_beneficiary_name[]" placeholder="Name " required>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">${allocationMethodText}</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="number" min="0" class="form-control" name="other_beneficiary_gift[]"
                            placeholder="Enter ${allocationMethodText} " required>
                    </div>
                </div>
                  </div>`);

        });

        //remove other beneficiaries
        $(document).on('click', ".removeInsuranceOtherBeneficiaries", function() {
            let name = 'Beneficiary';
            let clickedElement = $(this);
            Swal.fire({
                title: 'Are you sure',
                text: "You want to delete this " + name,
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: 'cancel',
                confirmButtonText: 'yes',
                customClass: {
                    confirmButton: 'btn btn-primary', // Define your custom class for the confirm button
                    cancelButton: 'btn btn-outline-danger ms-3' // Define your custom class for the cancel button
                },
                buttonsStyling: false
            }).then((result) => {
                console.log(result);
                if (result.isConfirmed) {
                    clickedElement.closest('.otherData').remove();
                }
            });

            //end swal
        })

        //remove children
        $(document).on('click', ".removeInsuranceChild", function() {
            let name = 'Child';
            let clickedElement = $(this);
            Swal.fire({
                title: 'Are you sure',
                text: "You want to delete this " + name,
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: 'cancel',
                confirmButtonText: 'yes',
                customClass: {
                    confirmButton: 'btn btn-primary', // Define your custom class for the confirm button
                    cancelButton: 'btn btn-outline-danger ms-3' // Define your custom class for the cancel button
                },
                buttonsStyling: false
            }).then((result) => {
                console.log(result);
                if (result.isConfirmed) {
                    clickedElement.closest('.childData').remove();
                }
            });

            //end swal
        })
    });
</script>
<script>
    function addNewBeneficiaryAccount(event, beneficiary_type, relative_which_settlor) {
        const trustIdValue = document.querySelector('input[name="trust_id"]').value;
        $('.basic_id').val(trustIdValue);
        $('.beneficiary_type').val(beneficiary_type);
        $('.relative_settlor').val(relative_which_settlor);
        $('#newBeneficiaryAccount').modal('show');
    };
    $(document).ready(function() {
        $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
        $('#newBeneficiaryFormAccount').on('submit', function(e) {
            var $button = $('.submitButton');


            e.preventDefault(); // prevent form from submitting the traditional way

            $button.html($button.data('loading-text')).prop('disabled', true);
            // Clear previous errors
            $('input, select').removeClass('is-invalid');
            $('.invalid-feedback').remove();

            let formData = $(this).serialize(); // serialize the form data

            $.ajax({
                url: "{{ route('whoget.add.new.beneficiary') }}", // your route here
                type: "POST",
                data: formData,
                success: function(response) {


                    $button.prop('disabled', false);

                    if (response.status === 'success') {
                        toastr.info(
                        'beneficiary added successfully!'); // show success message
                        $('#newBeneficiaryAccount').modal('hide');
                        $('#newBeneficiaryAccount').find('input, select, textarea').val('');
                        console.log(response.data);

                        const beneficiaryName = response.data.beneficiary_name;
                        const beneficiaryId = response.data.id;
                        const beneficiary = response.data.relative_to_settlor;
                        let beneficiaryType = null;

                        if (beneficiary === '1') {

                            beneficiaryType = 'child';
                        } else {

                            beneficiaryType = 'other_beneficiary';
                        }

                        const beneficiaryRelativeSettlor = response.data
                            .relative_which_settlor;
                        const allocationMethod =
                        '{{ $allocationMethod }}'; // Ensure this is passed correctly

                        const newHtml = `
                            <input type="hidden" name="account_spouse_settlor_id[]">
                            <input type="hidden" name="account_beneficiary_id[]" value="${beneficiaryId}">
                            <input type="hidden" name="account_relationship_type[]" value="${beneficiaryType}">
                            <input type="hidden" name="account_relative_settlor[]" value="${beneficiaryRelativeSettlor}">
                            <div class="row childData">

                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">Name</h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" class="form-control" name="account_beneficiary_name[]" value="${beneficiaryName}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <h6 class="my-0 text-xs">
                                        ${allocationMethod === 'percentage_allocation' ? '% Gift' : 'Gift Amount'}
                                    </h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="number" class="form-control whogetAutoMobilesValidation"
                                            name="account_gift_amount[]"
                                            placeholder="Enter ${allocationMethod === 'percentage_allocation' ? '% Gift' : 'Gift Amount'}">
                                    </div>
                                </div>
                                 <div class="col-md-2 d-flex ">
                                    <div class="ms-auto my-auto me-3" style="border: none;">
                                        <a href="javascript:;" class="removeInsuranceChild btn btn-sm btn-outline-danger">
                                            <i class="material-icons text-danger position-relative text-lg">delete</i> Delete
                                        </a>
                                    </div>
                                </div>
                                 ${
                                beneficiaryType === 'other_beneficiary'
                                    ? `
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Contingent Beneficiary</h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control"
                                                name="account_contingent_beneficiary_name[]" placeholder="Name " required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">DOB</h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="date" class="form-control"
                                                name="account_contingent_beneficiary_dob[]" placeholder="DOB " required>
                                        </div>
                                    </div>`
                                    : `
                                    <input type="hidden" class="form-control"
                                        name="account_contingent_beneficiary_name[]">
                                    <input type="hidden" class="form-control"
                                        name="account_contingent_beneficiary_dob[]">
                                    `
                            }
                            </div>
                        `;

                        // Append the new HTML to the #newChild div
                        if (beneficiary === '1') {
                            console.log('hy');

                            $('#newChildAccount').append(newHtml);
                        }
                        // else if (beneficiary === '1' && beneficiaryRelativeSettlor ==='2') {

                        // $('#newChild2').append(newHtml);

                        // }
                        else if (beneficiary === '4') {

                            $('#newOtherBeneficiaryAccount').append(newHtml);
                        }
                        // else if(beneficiary === '4' && beneficiaryRelativeSettlor ==='2'){

                        //  $('#newOtherBeneficiary2').append(newHtml);
                        // }
                    } else if (response.status === 'error') {

                        toastr.error(response.message)
                    }
                },
                error: function(response) {
                    if (response.status == 422) {

                        const message = response.responseJSON?.message ||
                            'An error occurred.';
                        $('.exist-name-error').text(message);
                    }
                    $button.prop('disabled', false);
                    let errors = response.responseJSON.errors;
                    $.each(errors, function(field, messages) {
                        let input = $('[name="' + field + '"]');
                        input.addClass('is-invalid');
                        $.each(messages, function(index, message) {
                            input.after('<div class="invalid-feedback">' +
                                message + '</div>');
                        });
                    });
                }
            });
        });
    });
</script>
