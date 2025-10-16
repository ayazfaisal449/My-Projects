{{-- @forelse ($WhogetLifeInsurances as $WhogetInsurances)
<div class="row">
    <div class="col-md-12 d-flex mt-3">
        <div class=" ms-auto my-auto  me-3" style="border: none;">
            <a href="javascript:;"
                class="removeWhoInsuranceAsset btn btn-sm btn-outline-danger"
                id="customFieldsWhoGetLifeInsurance" name="customFieldName[]">
                <i class="material-icons text-danger position-relative text-lg">delete</i>
                Delete
            </a>
        </div>
    </div>
    <div class="col-md-6">
        <h6 class="my-0 text-xs">Select Insurance Company</h6>
        <div class="input-group input-group-outline mb-3">
            <label class="form-label">
            </label>
            <select id="step2_insurance_company"
                class="form-control selectpicker insuranceAssetPicker whogetInsuranceValidation"
                name="insurance_company_id[]" data-id="{{ $WhogetInsurances->id }}">>
                <option value="" disabled selected> Select Life Insurance assets </option>
                @foreach ($lifeInsurance as $estate)
                    <option value="{{ $estate->id }}"
                        {{ $WhogetInsurances->insurance_company_id == $estate->id ? 'selected' : '' }}>
                        {{ $estate->insurance_company_name }} </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <h6 class="my-0 text-xs">Allocation method </h6>
        <div class="input-group input-group-outline mb-3">
            <label class="form-label"></label>
            <select class="form-control lifeInsuranceUpdate whogetInsuranceValidation"
                name="insurance_allocation_method[]" data-id="{{ $WhogetInsurances->id }}" data-field-name="insurance_allocation_method"
                onchange="insuranceAllocationMethod(this)">
                <option value="" disabled selected>Select allocation method</option>
                <option value="percentage_allocation" {{ $WhogetInsurances->insurance_allocation_method == 'percentage_allocation' ? 'selected' : '' }}>Percentage Allocation</option>
                <option value="specific_dollar_allocation" {{ $WhogetInsurances->insurance_allocation_method == 'specific_dollar_allocation' ? 'selected' : '' }}>Specific Dollar Allocation</option>
                <option value="trustee_discretion" {{ $WhogetInsurances->insurance_allocation_method == 'trustee_discretion' ? 'selected' : '' }}>Trustee's Discretion</option>
            </select>
        </div>
    </div>
    <div class="insuranceAllocationDate"></div>
    <div class="col-md-6">
        <h6 class="my-0 text-xs">Special Gift Terms/Conditions
            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                data-id="11">
                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
            </button>
        </h6>
        <div class="input-group input-group-outline mb-3">
            <textarea class="form-control whogetInsuranceDisable lifeInsuranceUpdate" rows="4" name="insurance_terms_conditions[]" data-id="{{ $WhogetInsurances->id }}" data-field-name="insurance_terms_conditions">{{ $WhogetInsurances->insurance_terms_conditions ?? '' }}</textarea>
        </div>
    </div>
</div>
@empty
@endforelse --}}
@forelse ($WhogetLifeInsurances as $WhogetInsurances)
<div class="row">
    <div class="col-md-12 d-flex mt-3">
        <div class=" ms-auto my-auto  me-3" style="border: none;">
            <a href="javascript:;"
                class="removeWhoInsuranceAsset btn btn-sm btn-outline-danger"
                id="customFieldsWhoGetLifeInsurance" name="customFieldName[]">
                <i class="material-icons text-danger position-relative text-lg">delete</i>
                Delete
            </a>
        </div>
    </div>
    <div class="col-md-6">
        <h6 class="my-0 text-xs">Select Insurance Company</h6>
        <div class="input-group input-group-outline mb-3">
            <label class="form-label">
            </label>
            <select id="step2_insurance_company"
                class="form-control selectpicker insuranceAssetPicker whogetInsuranceValidation"
                name="insurance_company_id[]" data-id="{{ $WhogetInsurances->id }}">>
                <option value="" disabled selected> Select Life Insurance assets </option>
                @foreach ($lifeInsurance as $estate)
                    <option value="{{ $estate->id }}"
                        {{ $WhogetInsurances->insurance_company_id == $estate->id ? 'selected' : '' }}>
                        {{ $estate->insurance_company_name }} </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <h6 class="my-0 text-xs">Allocation method </h6>
        <div class="input-group input-group-outline mb-3">
            <label class="form-label"></label>
            <select class="form-control lifeInsuranceUpdate whogetInsuranceValidation"
                name="insurance_allocation_method[]" data-id="{{ $WhogetInsurances->id }}" data-field-name="insurance_allocation_method"
                onchange="insuranceAllocationMethod(this)">
                <option value="" disabled selected>Select allocation method</option>
                <option value="percentage_allocation" {{ $WhogetInsurances->insurance_allocation_method == 'percentage_allocation' ? 'selected' : '' }}>Percentage Allocation</option>
                <option value="specific_dollar_allocation" {{ $WhogetInsurances->insurance_allocation_method == 'specific_dollar_allocation' ? 'selected' : '' }}>Specific Dollar Allocation</option>
                {{-- <option value="trustee_discretion" {{ $WhogetInsurances->insurance_allocation_method == 'trustee_discretion' ? 'selected' : '' }}>Trustee's Discretion</option> --}}
            </select>
        </div>
    </div>
    <div class="insuranceAllocationDate"></div>
    <div class="col-md-6">
        <h6 class="my-0 text-xs">Special Gift Terms/Conditions
            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                data-id="11">
                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
            </button>
        </h6>
        <div class="input-group input-group-outline mb-3">
            <textarea class="form-control whogetInsuranceDisable lifeInsuranceUpdate" rows="4" name="insurance_terms_conditions[]" data-id="{{ $WhogetInsurances->id }}" data-field-name="insurance_terms_conditions">{{ $WhogetInsurances->insurance_terms_conditions ?? '' }}</textarea>
        </div>
    </div>
</div>
@empty
@endforelse
<script>
    $(document).ready(function() {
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
    });
           $(document).on('click', ".removeWhoInsuranceAsset", function() {

            //open swal model
            // let name = $(this).parent().parent().parent().parent().find('#getWhoInsuranceName').val();
            let name = 'life insurance asset';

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
                    whoInsurancesValidateDropdowns();
                }
            })

            //end swal
        })

</script>
<script>
    function insuranceAllocationMethod(event) {
    let allocationMethod = event.value;
    let trustId = null;
    const trustElements = document.getElementsByName('trust_id');

    // Loop through the elements
    for (const element of trustElements) {
        const value = element.value.trim(); // Get the value and remove extra spaces
        if (!isNaN(value) && Number.isInteger(Number(value))) { // Check if it's an integer
            trustId = Number(value); // Assign the value to trustId
            break; // Exit the loop
        }
    }

    // Find the closest `.insuranceAllocationDate` relative to the triggering select element
    const container = $(event).closest('.col-md-6').next('.insuranceAllocationDate');

    var url = "{{ route('common.insurance.allocation.data') }}";
    $.ajax({
        type: 'get',
        url: url,
        data: {
            id: trustId,
            method: allocationMethod,
        },
        success: function (result) {
            // Update only the relevant container
            container.html(result);
        },
        error: function (error) {
            console.error(error);
        },
    });
}

</script>

