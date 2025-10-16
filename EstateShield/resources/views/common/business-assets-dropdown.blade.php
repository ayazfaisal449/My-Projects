
@forelse ($whogetBusinessAssets as $whogetBusiness)
<div class="row">
    <div class="col-md-12 d-flex mt-3">
        <div class=" ms-auto my-auto  me-3" style="border: none;">
            <a href="javascript:;" class="removeWhoBusinessAsset btn btn-sm btn-outline-danger"
                id="customFieldsWhoGetBusiness" name="customFieldName[]">
                <i class="material-icons text-danger position-relative text-lg">delete</i>
                Delete
            </a>
        </div>
    </div>
    <div class="col-md-6">
        <h6 class="my-0 text-xs">Select Business</h6>
        <div class="input-group input-group-outline mb-3">
            <select id="step2_business_name"
                class="form-control selectpicker businessAssetPicker whogetBusinessValidation"
                name="business_intrest_id[]" data-id="{{ $whogetBusiness->id }}" required>
                <option value="" disabled selected> Select Business assets </option>
                @foreach ($businessAssets as $estate)
                    <option value="{{ $estate->id }}"
                        {{ $whogetBusiness->business_intrest_id == $estate->id ? 'selected' : '' }}>
                        {{ $estate->asset_business_name }} </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <h6 class="my-0 text-xs">% Gifted
            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                data-id="10">
                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
            </button>
        </h6>
        <div class="input-group input-group-outline mb-3">
            <input type="number" min="0" class="form-control whogetBusinessDisable businessAssetUpdate"
                name="business_gift_percentage[]" value="{{$whogetBusiness->business_gift_percentage??''  }}" oninput="businessGiftValidation(this)" data-id="{{ $whogetBusiness->id }}" data-field-name="business_gift_percentage"
                placeholder="Enter % of this asset the recipient should receive e.g. 10% or 100% etc.">
        </div>
        <div class="errorMessage text-danger fw-bold"></div>
    </div>
    <div class="col-md-6">
        <h6 class="my-0 text-xs">Who Should Receive it?
            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                data-id="29">
                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
            </button>
        </h6>
        <div class="input-group input-group-outline mb-3">
            <input type="text" class="form-control whogetBusinessDisable NameDataList businessAssetUpdate"
                name="business_receiver_name[]" value="{{$whogetBusiness->business_receiver_name??''  }}" data-id="{{ $whogetBusiness->id }}" data-field-name="business_receiver_name"
                placeholder="Enter full legal name of the recipient" oninput="NameDataList()"
                list="NameDataList">
            <datalist id="NameDataList">

            </datalist>
        </div>
    </div>
    <div class="col-md-6">
            <h6 class="my-0 text-xs">Receiver DOB </h6>
            <div class="input-group input-group-outline mb-3">
                <input type="date" class="form-control whogetRealEstateDisable  businessAssetUpdate"
                    data-id="{{ $whogetBusiness->id }}" data-field-name="business_receiver_dob"
                    name="business_receiver_dob[]" value="{{ $whogetBusiness->business_receiver_dob ?? '' }}">
            </div>
        </div>
    <div class="col-md-6">
        <h6 class="my-0 text-xs">Contingent Beneficiary
            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                data-id="9">
                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
            </button>
        </h6>
        <div class="input-group input-group-outline mb-3">
            <input type="text" class="form-control whogetBusinessDisable NameDataList businessAssetUpdate"
                name="business_contingent_beneficiary[]" value="{{$whogetBusiness->business_contingent_beneficiary??''  }}" data-id="{{ $whogetBusiness->id }}" data-field-name="business_contingent_beneficiary"
                placeholder="Enter full legal name of the back-up recipient if your first choice dies first"
                oninput="NameDataList()" list="NameDataList">
            <datalist id="NameDataList">

            </datalist>
        </div>
    </div>
    <div class="col-md-6">
        <h6 class="my-0 text-xs">Contingent Beneficiary DOB </h6>
        <div class="input-group input-group-outline mb-3">
            <input type="date" class="form-control whogetRealEstateDisable  businessAssetUpdate"
                data-id="{{ $whogetBusiness->id }}" data-field-name="business_contingent_beneficiary_dob"
                name="business_contingent_beneficiary_dob[]" value="{{ $whogetBusiness->business_contingent_beneficiary_dob ?? '' }}">
        </div>
    </div>

    <div class="col-md-6">
        <h6 class="my-0 text-xs">Special Gift Terms/Conditions
            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                data-id="11">
                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
            </button>
        </h6>
        <div class="input-group input-group-outline mb-3">
            <textarea class="form-control whogetBusinessDisable businessAssetUpdate" rows="4" name="business_terms_conditions[]" data-id="{{ $whogetBusiness->id }}" data-field-name="business_terms_conditions">{{$whogetBusiness->business_terms_conditions??''  }}</textarea>
        </div>
    </div>
</div>

@empty
{{-- @if (isset($whogetBusiness))
<div class="row">
    <div class="col-md-12 d-flex mt-3">
        <div class=" ms-auto my-auto  me-3" style="border: none;">
            <a href="javascript:;" class="removeWhoBusinessAsset btn btn-sm btn-outline-danger"
                id="customFieldsWhoGetBusiness" name="customFieldName[]">
                <i class="material-icons text-danger position-relative text-lg">delete</i>
                Delete
            </a>
        </div>
    </div>
    <div class="col-md-6">
        <h6 class="my-0 text-xs">Select Business</h6>
        <div class="input-group input-group-outline mb-3">
            <select id="step2_business_name"
                class="form-control selectpicker businessAssetPicker whogetBusinessValidation"
                name="business_intrest_id[]" data-id="{{ $whogetBusiness->id }}" required>
                <option value="" disabled selected> Select Business assets </option>
                @foreach ($businessAssets as $estate)
                    <option value="{{ $estate->id }}"
                        {{ $whogetBusiness->business_intrest_id == $estate->id ? 'selected' : '' }}>
                        {{ $estate->asset_business_name }} </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <h6 class="my-0 text-xs">Who Should Receive it?
            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                data-id="29">
                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
            </button>
        </h6>
        <div class="input-group input-group-outline mb-3">
            <input type="text" class="form-control whogetBusinessDisable NameDataList businessAssetUpdate"
                name="business_receiver_name[]" value="{{$whogetBusiness->business_receiver_name??''  }}" data-id="{{ $whogetBusiness->id }}" data-field-name="business_receiver_name"
                placeholder="Enter full legal name of the recipient" oninput="NameDataList()"
                list="NameDataList">
            <datalist id="NameDataList">

            </datalist>
        </div>
    </div>
    <div class="col-md-6">
        <h6 class="my-0 text-xs">Contingent Beneficiary
            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                data-id="9">
                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
            </button>
        </h6>
        <div class="input-group input-group-outline mb-3">
            <input type="text" class="form-control whogetBusinessDisable NameDataList businessAssetUpdate"
                name="business_contingent_beneficiary[]" value="{{$whogetBusiness->business_contingent_beneficiary??''  }}" data-id="{{ $whogetBusiness->id }}" data-field-name="business_contingent_beneficiary"
                placeholder="Enter full legal name of the back-up recipient if your first choice dies first"
                oninput="NameDataList()" list="NameDataList">
            <datalist id="NameDataList">

            </datalist>
        </div>
    </div>
    <div class="col-md-6">
        <h6 class="my-0 text-xs">% Gifted
            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                data-id="10">
                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
            </button>
        </h6>
        <div class="input-group input-group-outline mb-3">
            <input type="number" min="0" class="form-control whogetBusinessDisable businessAssetUpdate"
                name="business_gift_percentage[]" value="{{$whogetBusiness->business_gift_percentage??''  }}" oninput="businessGiftValidation(this)" data-id="{{ $whogetBusiness->id }}" data-field-name="business_gift_percentage"
                placeholder="Enter % of this asset the recipient should receive e.g. 10% or 100% etc.">
        </div>
        <div class="errorMessage text-danger fw-bold"></div>
    </div>

    <div class="col-md-6">
        <h6 class="my-0 text-xs">Special Gift Terms/Conditions
            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                data-id="11">
                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
            </button>
        </h6>
        <div class="input-group input-group-outline mb-3">
            <textarea class="form-control whogetBusinessDisable businessAssetUpdate" rows="4" name="business_terms_conditions[]" data-id="{{ $whogetBusiness->id }}" data-field-name="business_terms_conditions">{{$whogetBusiness->business_terms_conditions??''  }}</textarea>
        </div>
    </div>
</div>
@endif --}}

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
    $(document).on('click', ".removeWhoBusinessAsset", function() {

//open swal model
// let name = $(this).parent().parent().parent().parent().find('#getWhoBusinessName').val();
let name = 'business';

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
        whoBusinessValidateDropdowns();
    }
});
});
</script>
