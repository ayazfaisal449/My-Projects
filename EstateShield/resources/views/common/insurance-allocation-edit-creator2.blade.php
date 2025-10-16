@if ($whoGetInsuranceSettlor2?->insurance_allocation_method == 'trustee_discretion')
    <div class="row">
        <div class="col-md-12">
            <h6 class="my-0 text-xs">Trustee's Discretion</h6>
            <div class="input-group input-group-outline mb-3">
                <textarea class="form-control" rows="5" name="insurance_trustee_discretion[]">In connection with this distribution, the Trustee shall have sole and absolute discretion in determining the appropriate allocation of the remaining proceeds between 1) the Surviving Spouse Fund and 2) the Children's Fund and or 3) other beneficiaries, taking into consideration the quantification of their respective needs, circumstances, and other available resources and income as quantified by a qualified financial advisor. In exercising this discretion, the Trustee shall consider factors including, but not limited to, professional financial guidance, health conditions, living expenses, educational requirements, the financial ability and acumen of the recipient and any other relevant circumstances of the beneficiaries.</textarea>
            </div>
        </div>
    </div>
@else
    <!--Spouses--->
    @if ($InsuranceSpouseGiftSettlor2?->spouse_settlor_id)
        <div class="row">
            <input type="hidden" name="beneficiary_id_2[]">
            <input type="hidden" name="spouse_settlor_id_2[]"
                value="{{ $InsuranceSpouseGiftSettlor2->spouse_settlor_id }}">
            <input type="hidden" name="relationship_type_2[]" value="spouse">
            <input type="hidden" name="relative_settlor_2[]">
            <div class="row childData">
                {{-- <div class="col-md-12 d-flex mt-3">
              <div class=" ms-auto my-auto  me-3" style="border: none;">
                <a href="javascript:;" class="removeInsuranceChild btn btn-sm btn-outline-danger">
                    <i class="material-icons text-danger position-relative text-lg">delete</i> Delete
                </a>
              </div>
            </div> --}}
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Spouse Name</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control " name="beneficiary_name_2[]"
                            value="{{ $basicInfo?->creators[1]->spouse_name ?? '' }}" readonly>
                    </div>
                </div>
                <div class="col-md-4">
                    <h6 class="my-0 text-xs">
                        {{ $whoGetInsuranceSettlor2->insurance_allocation_method == 'percentage_allocation' ? '% Gift' : 'Gift Amount' }}
                    </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="number" class="form-control whogetAutoMobilesValidation" name="gift_amount_2[]"
                            value="{{ $InsuranceSpouseGiftSettlor2->gift_amount ?? '' }}"
                            placeholder="Enter {{ $whoGetInsuranceSettlor2->insurance_allocation_method == 'percentage_allocation' ? '% Gift' : 'Gift Amount' }}  ">
                    </div>
                </div>
                <div class="col-md-2 d-flex">
                    <div class=" ms-auto my-auto  me-3" style="border: none;">
                        <a href="javascript:;" class="removeInsuranceChild btn btn-sm btn-outline-danger">
                            <i class="material-icons text-danger position-relative text-lg">delete</i> Delete
                        </a>
                    </div>
                </div>
                <input type="hidden" class="form-control" name="contingent_beneficiary_name_2[]">
                <input type="hidden" class="form-control" name="contingent_beneficiary_dob_2[]">
            </div>
        </div>
    @elseif ($checksettlor2 > 0 && $basicInfo?->creators[1]->settlor_maritalStatus =='Married')
        <div class="row">
            <input type="hidden" name="beneficiary_id_2[]">
            <input type="hidden" name="spouse_settlor_id_2[]" value="{{ $basicInfo?->creators[1]->id ?? '' }}">
            <input type="hidden" name="relationship_type_2[]" value="spouse">
            <input type="hidden" name="relative_settlor_2[]">
            <div class="row childData">
                {{-- <div class="col-md-12 d-flex mt-3">
              <div class=" ms-auto my-auto  me-3" style="border: none;">
                <a href="javascript:;" class="removeInsuranceChild btn btn-sm btn-outline-danger">
                    <i class="material-icons text-danger position-relative text-lg">delete</i> Delete
                </a>
              </div>
            </div> --}}
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Spouse Name</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control " name="beneficiary_name_2[]"
                            value="{{ $basicInfo?->creators[1]->spouse_name ?? '' }}" readonly>
                    </div>
                </div>
                <div class="col-md-4">
                    <h6 class="my-0 text-xs">
                        {{ $whoGetInsuranceSettlor2->insurance_allocation_method == 'percentage_allocation' ? '% Gift' : 'Gift Amount' }}</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="number" class="form-control whogetAutoMobilesValidation" name="gift_amount_2[]"
                            value="{{ $InsuranceSpouseGiftSettlor2->gift_amount ?? '' }}"
                            placeholder="Enter {{ $whoGetInsuranceSettlor2->insurance_allocation_method == 'percentage_allocation' ? '% Gift' : 'Gift Amount' }}  ">
                    </div>
                </div>
                <div class="col-md-2 d-flex">
                    <div class=" ms-auto my-auto  me-3" style="border: none;">
                        <a href="javascript:;" class="removeInsuranceChild btn btn-sm btn-outline-danger">
                            <i class="material-icons text-danger position-relative text-lg">delete</i> Delete
                        </a>
                    </div>
                </div>
                <input type="hidden" class="form-control" name="contingent_beneficiary_name_2[]">
                <input type="hidden" class="form-control" name="contingent_beneficiary_dob_2[]">
            </div>
        </div>
    @endif
    <!--Other Children--->

    <div class="row">
        <div class="col-12 d-flex">
            <p class="navycolor fw-bold">Child(ren)</p>
            <a href="javascript:;" class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm"
                onclick="addNewBeneficiary(this,1, 2)">
                <i class="material-icons t position-relative text-lg">add</i> Add More</a>
        </div>
        @if (count($InsuranceChildGiftSettlor1) > 0)
            @foreach ($InsuranceChildGiftSettlor1 as $child)
                <input type="hidden" name="spouse_settlor_id_2[]">
                <input type="hidden" name="beneficiary_id_2[]" value="{{ $child?->whoGetBeneficiary->id ?? '' }}">
                <input type="hidden" name="relationship_type_2[]" value="child">
                <input type="hidden" name="relative_settlor_2[]"
                    value="{{ $child?->whoGetBeneficiary->relative_which_settlor }}">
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
                            <input type="text" class="form-control " name="beneficiary_name_2[]"
                                value="{{ $child?->whoGetBeneficiary->beneficiary_name ?? '' }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <h6 class="my-0 text-xs">
                            {{ $whoGetInsuranceSettlor2->insurance_allocation_method == 'percentage_allocation' ? '% Gift' : 'Gift Amount' }}
                        </h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="number" class="form-control whogetAutoMobilesValidation"
                                name="gift_amount_2[]" value="{{ $child->gift_amount ?? '' }}"
                                placeholder="Enter {{ $whoGetInsuranceSettlor2->insurance_allocation_method == 'percentage_allocation' ? '% Gift' : 'Gift Amount' }}  ">
                        </div>
                    </div>
                    <div class="col-md-2 d-flex">
                        <div class=" ms-auto my-auto  me-3" style="border: none;">
                            <a href="javascript:;" class="removeInsuranceChild btn btn-sm btn-outline-danger">
                                <i class="material-icons text-danger position-relative text-lg">delete</i> Delete
                            </a>
                        </div>
                    </div>
                    <input type="hidden" class="form-control" name="contingent_beneficiary_name_2[]">
                    <input type="hidden" class="form-control" name="contingent_beneficiary_dob_2[]">

                </div>
            @endforeach
        @endif

        <div id="newChild"></div>
        <div id="newChild2"></div>

    </div>

    <!--Other Beneficiaries--->

    <div class="row">
        <div class="col-12 d-flex">
            <p class="navycolor"><b>Other Beneficiaries</b></p>
            <a href="javascript:;" class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm"
                onclick="addNewBeneficiary(this,4, 2)">
                <i class="material-icons t position-relative text-lg">add</i> Add More</a>
        </div>
        @if (count($InsuranceBeneficiaryGiftSettlor2) > 0)
            @foreach ($InsuranceBeneficiaryGiftSettlor2 as $beneficiaries)
                <input type="hidden" name="spouse_settlor_id_2[]">
                <input type="hidden" name="beneficiary_id_2[]"
                    value="{{ $beneficiaries?->whoGetBeneficiary->id ?? '' }}">
                <input type="hidden" name="relationship_type_2[]" value="other_beneficiary">
                <input type="hidden" name="relative_settlor_2[]"
                    value="{{ $beneficiaries?->whoGetBeneficiary->relative_which_settlor ?? '' }}">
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
                            <input type="text" class="form-control " name="beneficiary_name_2[]"
                                value="{{ $beneficiaries?->whoGetBeneficiary->beneficiary_name ?? '' }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <h6 class="my-0 text-xs">
                            {{ $whoGetInsuranceSettlor2->insurance_allocation_method == 'percentage_allocation' ? '% Gift' : 'Gift Amount' }}
                        </h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="number" class="form-control whogetAutoMobilesValidation"
                                name="gift_amount_2[]" value="{{ $beneficiaries->gift_amount }}"
                                placeholder="Enter {{ $whoGetInsuranceSettlor2->insurance_allocation_method == 'percentage_allocation' ? '% Gift' : 'Gift Amount' }}">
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
                            <input type="text" class="form-control" name="contingent_beneficiary_name_2[]"
                                value="{{ $beneficiaries->contingent_beneficiary ?? '' }}" placeholder="Name "
                                required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="my-0 text-xs">DOB</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="date" class="form-control" name="contingent_beneficiary_dob_2[]"
                                value="{{ $beneficiaries->contingent_beneficiary_dob ?? '' }}" placeholder="Name "
                                required>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
        <div id="newOtherBeneficiary"></div>
        <div id="newOtherBeneficiary2"></div>
    </div>

@endif
{{-- <div class="modal fade" id="newBeneficiary" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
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
            <form id="newBeneficiaryForm" >
                @csrf
                <input type="hidden"  name="type" value="1">
                <input type="hidden" id="basic_id" name="basic_info_id">
                <input type="hidden" id="beneficiary_type" name="relative_to_settlor">
                <input type="hidden" id="relative_settlor" name="relative_which_settlor">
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
    </div>
 </div>
</div>
<script>
    $(document).ready(function() {
        let allocationMethodText =
            "{{ $whoGetInsuranceSettlor2->insurance_allocation_method == 'percentage_allocation' ? '% Gift' : 'Gift Amount' }}";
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

    function addNewBeneficiary(event, beneficiary_type, relative_which_settlor) {
        const trustIdValue = document.querySelector('input[name="trust_id"]').value;
        $('#basic_id').val(trustIdValue);
        $('#beneficiary_type').val(beneficiary_type);
        $('#relative_settlor').val(relative_which_settlor);
        $('#newBeneficiary').modal('show');
    };
    $(document).ready(function() {
        $('#newBeneficiaryForm').on('submit', function(e) {
            var $button = $('button[type="submit"]');
            e.preventDefault(); // prevent form from submitting the traditional way

            $button.html($button.data('loading-text')).prop('disabled', true);
            // Clear previous errors
            $('input, select').removeClass('is-invalid');
            $('.invalid-feedback').remove();

            let formData = $(this).serialize(); // serialize the form data

            $.ajax({
                url: "{{ route('whoget.add.new.beneficiary')}}", // your route here
                type: "POST",
                data: formData,
                success: function(response) {

                    $button.html('Submit').prop('disabled', false);

                    if (response.status === 'success') {
                        toastr.info('beneficiary added successfully!'); // show success message
                        $('#newBeneficiary').modal('hide');
                        $('#newBeneficiary').find('input, select, textarea').val('');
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

                        const beneficiaryRelativeSettlor = response.data.relative_which_settlor;
                        const allocationMethod = '{{ $whoGetInsuranceSettlor2->insurance_allocation_method }}'; // Ensure this is passed correctly

                        const newHtml = `
                        <input type="hidden" name="spouse_settlor_id_${beneficiaryRelativeSettlor}[]">
                        <input type="hidden" name="beneficiary_id_${beneficiaryRelativeSettlor}[]" value="${beneficiaryId}">
                        <input type="hidden" name="relationship_type_${beneficiaryRelativeSettlor}[]" value="${beneficiaryType}">
                        <input type="hidden" name="relative_settlor_${beneficiaryRelativeSettlor}[]" value="${beneficiaryRelativeSettlor}">
                        <div class="row childData">
                            <div class="col-md-12 d-flex mt-3">
                                <div class="ms-auto my-auto me-3" style="border: none;">
                                    <a href="javascript:;" class="removeInsuranceChild btn btn-sm btn-outline-danger">
                                        <i class="material-icons text-danger position-relative text-lg">delete</i> Delete
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Name</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control" name="beneficiary_name_${beneficiaryRelativeSettlor}[]" value="${beneficiaryName}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">
                                    ${allocationMethod === 'percentage_allocation' ? '% Gift' : 'Gift Amount'}
                                </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="number" class="form-control whogetAutoMobilesValidation"
                                        name="gift_amount_${beneficiaryRelativeSettlor}[]"
                                        placeholder="Enter ${allocationMethod === 'percentage_allocation' ? '% Gift' : 'Gift Amount'}">
                                </div>
                            </div>
                            ${
                                beneficiaryType === 'other_beneficiary'
                                    ? `
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Contingent Beneficiary</h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control"
                                                name="contingent_beneficiary_name_${beneficiaryRelativeSettlor}[]" placeholder="Name " required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">DOB</h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="date" class="form-control"
                                                name="contingent_beneficiary_dob_${beneficiaryRelativeSettlor}[]" placeholder="DOB " required>
                                        </div>
                                    </div>`
                                    : `
                                    <input type="hidden" class="form-control"
                                        name="contingent_beneficiary_name_${beneficiaryRelativeSettlor}[]">
                                    <input type="hidden" class="form-control"
                                        name="contingent_beneficiary_dob_${beneficiaryRelativeSettlor}[]">
                                    `
                            }
                        </div>
                    `;


                        // Append the new HTML to the #newChild div
                        if (beneficiary === '1' && beneficiaryRelativeSettlor ==='1') {
                        $('#newChild').append(newHtml);
                        }
                        else if (beneficiary === '1' && beneficiaryRelativeSettlor ==='2') {

                        $('#newChild2').append(newHtml);

                        }
                        else if(beneficiary === '4' && beneficiaryRelativeSettlor ==='1'){

                        $('#newOtherBeneficiary').append(newHtml);
                        }
                        else if(beneficiary === '4' && beneficiaryRelativeSettlor ==='2'){

                         $('#newOtherBeneficiary2').append(newHtml);
                        }
                        } else if (response.status === 'error') {

                        toastr.error(response.message)
                    }
                },
                error: function(response) {
                    if (response.status == 422) {

                        const message = response.responseJSON?.message || 'An error occurred.';
                        $('.exist-name-error').text(message);
                            }
                    $button.html('Submit').prop('disabled', false);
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
</script> --}}
