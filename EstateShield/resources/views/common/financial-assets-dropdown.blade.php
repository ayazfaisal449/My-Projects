@forelse ($whogetFinancialAssets as $whogetFinancial)
<div class="row">
    <div class="col-md-12 d-flex mt-3">
        <div class=" ms-auto my-auto  me-3" style="border: none;">
            <a href="javascript:;"
                class="removeWhoFinancialAsset btn btn-sm btn-outline-danger"
                id="customFieldsWhoGetFinancialAssets" name="customFieldName[]">
                <i class="material-icons text-danger position-relative text-lg">delete</i>
                Delete
            </a>
        </div>
    </div>
    <div class="col-md-6">
        <h6 class="my-0 text-xs">Select Financial Institution</h6>
        <div class="input-group input-group-outline mb-3">
            <select id="step2_financial_institute"
                class="form-control whogetFinancialInstitute financialAssetPicker selectpicker"
                name="financial_institute_id[]" data-id="{{ $whogetFinancial->id }}">
                <option value="" disabled selected> Select Financial Asset </option>
                @foreach ($financialAssets as $estate)
                    <option value="{{ $estate->id }}"
                        {{ $whogetFinancial->financial_institute_id == $estate->id ? 'selected' : '' }}>
                        {{ $estate->financial_institute_name }} </option>
                @endforeach
                {{-- <option value="all" >Select All</option> --}}
            </select>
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
            <input type="text" class="form-control whogetFinancialDisable NameDataList financialAssetUpdate"
                name="financial_assets_receiver[]" value="{{ $whogetFinancial->financial_assets_receiver ?? '' }}" data-id="{{ $whogetFinancial->id }}" data-field-name="financial_assets_receiver"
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
            <input type="text" class="form-control whogetFinancialDisable NameDataList financialAssetUpdate"
                name="financial_contigent_beneficiary[]"  value="{{ $whogetFinancial->financial_contigent_beneficiary ?? '' }}" data-id="{{ $whogetFinancial->id }}" data-field-name="financial_contigent_beneficiary"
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
            <input type="number" min="0" class="form-control whogetFinancialDisable financialAssetUpdate"
                name="financial_gift_percentage[]"  value="{{ $whogetFinancial->financial_gift_percentage ?? '' }}" data-id="{{ $whogetFinancial->id }}" data-field-name="financial_gift_percentage"
                oninput="financialAssetGiftValidation(this)"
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
            <textarea class="form-control whogetFinancialDisable financialAssetUpdate" rows="4" name="financial_terms_conditions[]"   data-id="{{ $whogetFinancial->id }}" data-field-name="financial_terms_conditions">{{ $whogetFinancial->financial_terms_conditions ?? '' }}</textarea>
        </div>
    </div>
</div>

@empty
{{-- @if (isset($whogetFinancial))
<div class="row">
    <div class="col-md-12 d-flex mt-3">
        <div class=" ms-auto my-auto  me-3" style="border: none;">
            <a href="javascript:;"
                class="removeWhoFinancialAsset btn btn-sm btn-outline-danger"
                id="customFieldsWhoGetFinancialAssets" name="customFieldName[]">
                <i class="material-icons text-danger position-relative text-lg">delete</i>
                Delete
            </a>
        </div>
    </div>
    <div class="col-md-6">
        <h6 class="my-0 text-xs">Select Financial Institution</h6>
        <div class="input-group input-group-outline mb-3">
            <select id="step2_financial_institute"
                class="form-control whogetFinancialInstitute financialAssetPicker selectpicker"
                name="financial_institute_id[]" data-id="{{ $whogetFinancial->id }}">
                <option value="" disabled selected> Select Real estate assets </option>
                @foreach ($financialAssets as $estate)
                    <option value="{{ $estate->id }}"
                        {{ $whogetFinancial->financial_institute_id == $estate->id ? 'selected' : '' }}>
                        {{ $estate->financial_institute_name }} </option>
                @endforeach
            </select>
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
            <input type="text" class="form-control whogetFinancialDisable NameDataList financialAssetUpdate"
                name="financial_assets_receiver[]" value="{{ $whogetFinancial->financial_assets_receiver ?? '' }}" data-id="{{ $whogetFinancial->id }}" data-field-name="financial_assets_receiver"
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
            <input type="text" class="form-control whogetFinancialDisable NameDataList financialAssetUpdate"
                name="financial_contigent_beneficiary[]"  value="{{ $whogetFinancial->financial_contigent_beneficiary ?? '' }}" data-id="{{ $whogetFinancial->id }}" data-field-name="financial_contigent_beneficiary"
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
            <input type="number" min="0" class="form-control whogetFinancialDisable financialAssetUpdate"
                name="financial_gift_percentage[]"  value="{{ $whogetFinancial->financial_gift_percentage ?? '' }}" data-id="{{ $whogetFinancial->id }}" data-field-name="financial_gift_percentage"
                oninput="financialAssetGiftValidation(this)"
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
            <textarea class="form-control whogetFinancialDisable financialAssetUpdate" rows="4" name="financial_terms_conditions[]"   data-id="{{ $whogetFinancial->id }}" data-field-name="financial_terms_conditions">{{ $whogetFinancial->financial_terms_conditions ?? '' }}</textarea>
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
        $(document).on('click', ".removeWhoFinancialAsset", function() {

            //open swal model
            // let name = $(this).parent().parent().parent().parent().find('#getWhoFinancialName').val();
            let name = 'financial asset';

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
                    whoFinancialsValidateDropdowns();
                }
            })

            //end swal
        })
</script>
