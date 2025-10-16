@foreach ($WhogetHouseHold as $Household)

    <div class="row">
        <div class="col-md-12 d-flex mt-3">
            <div class=" ms-auto my-auto  me-3"  style="border: none;">
            <a href="javascript:;" class="removeWhoHouseHoldAsset btn btn-sm btn-outline-danger" id="customFieldsWhoGetRealEstate" name="customFieldName[]">
                  <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                </a>
              </div>
            </div>
        <div class="col-md-6">
            <h6 class="my-0 text-xs">Assets Description, Serial #,Location<sup
                    class="text-danger ">*</sup></h6>
            <div class="input-group input-group-outline mb-3">
                <input type="text" class="form-control whogetFurnitureValidation"
                    name="household_asset_name[]"
                    placeholder="e.g. china set located at 123 ABC Drive property"
                    value="{{ $Household->household_asset_name ?? '' }}" required>
            </div>
        </div>
        <div class="col-md-6">
            <h6 class="my-0 text-xs">Original Owner</h6>
            <div class="input-group input-group-outline mb-3">
                <label class="form-label">
                </label>
                <select class="form-control whogetFurnitureDisable relative_settlor_select"
                    name="household_owner[]" required>
                    <option value="#" disabled>Select Owner</option>
                    <option value="1"
                        {{ $Household->household_owner == '1' ? 'selected' : '' }}>
                        {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                    </option>
                    <option value="2"
                        {{ $Household->household_owner == '2' ? 'selected' : '' }}
                        class="healthcareSattlor2">
                        {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}</option>
                    <option value="both" class="healthcareSattlor2"
                        {{ $Household->household_owner == 'both' ? 'selected' : '' }}>Both
                    </option>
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
                <input type="text" class="form-control whogetFurnitureDisable NameDataList"
                    name="household_asset_receiver[]"
                    value="{{ $Household->household_asset_receiver ?? '' }}"
                    placeholder="Enter full legal name of the recipient"
                    oninput="NameDataList()" list="NameDataList">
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
                <input type="text" class="form-control whogetFurnitureDisable NameDataList"
                    name="household_asset_contigent_beneficiary[]"
                    placeholder="Enter full legal name of the back-up recipient if your first choice dies first"
                    value="{{ $Household->household_asset_contigent_beneficiary ?? '' }}"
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
                <input type="number" min="0"
                    class="form-control whogetFurnitureDisable"
                    name="household_asset_gift_percentage[]"
                    oninput="householdGiftValidation(this)"
                    placeholder="Enter % of this asset the recipient should receive e.g. 10% or 100% etc."
                    value="{{ $Household->household_asset_gift_percentage ?? '' }}">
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
                <textarea class="form-control whogetFurnitureDisable" rows="4" name="household_terms_conditions[]">{{ $Household->household_terms_conditions ?? '' }}</textarea>
            </div>
        </div>
    </div>
@endforeach
