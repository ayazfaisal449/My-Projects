@foreach ($WhogetAutoMobile as $Automobile)

<div class="row">
    <div class="col-md-12 d-flex mt-3">
        <div class=" ms-auto my-auto  me-3"  style="border: none;">
        <a href="javascript:;" class="removeWhoAutoMobileAsset btn btn-sm btn-outline-danger" >
              <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
            </a>
          </div>
        </div>
        <div class="col-md-6">
            <h6 class="my-0 text-xs">Automobile Make and Model<sup
                    class="text-danger ">*</sup></h6>
            <div class="input-group input-group-outline mb-3">
                <input type="text" class="form-control" name="automobile_asset_name[]"
                    value="{{ $Automobile->automobile_asset_name ?? '' }}"
                    placeholder="Model Year, Make, Model of vehicle " required>
            </div>
        </div>
        <div class="col-md-6">
            <h6 class="my-0 text-xs">Automobile Identification Number</h6>
            <div class="input-group input-group-outline mb-3">
                <input type="text" class="form-control whogetAutoMobilesValidation"
                    name="vehicle_identification_number[]" value="{{ $Automobile->vehicle_identification_number ?? '' }}"
                    placeholder="vehicle identification number ">
            </div>
        </div>
        <div class="col-md-6">
            <h6 class="my-0 text-xs">Location</h6>
            <div class="input-group input-group-outline mb-3">
                <input type="text" class="form-control whogetAutoMobilesValidation"
                    name="vehicle_location[]" value="{{ $Automobile->vehicle_location ?? '' }}"  placeholder="vehicle location ">
            </div>
        </div>
        <div class="col-md-6">
            <h6 class="my-0 text-xs">Original Owner</h6>
            <div class="input-group input-group-outline mb-3">
                <label class="form-label">
                </label>
                <select class="form-control whogetAutoMobilesDisable relative_settlor_select"
                    name="automobile_owner[]" required>
                    <option value="#" selected disabled>Select Owner </option>
                    <option value="1"
                        {{ $Automobile->automobile_owner == '1' ? 'selected' : '' }}>
                        {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                    </option>
                    <option value="2"
                        {{ $Automobile->automobile_owner == '2' ? 'selected' : '' }}
                        class="healthcareSattlor2">
                        {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}</option>
                    <option value="both" class="healthcareSattlor2"
                        {{ $Automobile->automobile_owner == 'both' ? 'selected' : '' }}>Both
                    </option>
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <h6 class="my-0 text-xs">Who Should Receive It
                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                    data-id="29">
                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                </button>
            </h6>
            <div class="input-group input-group-outline mb-3">
                <input type="text" class="form-control NameDataList"
                    name="automobile_asset_receiver[]"
                    value="{{ $Automobile->automobile_asset_receiver ?? '' }}"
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
                <input type="text" class="form-control NameDataList"
                    name="automobile_asset_contingent_beneficiary[]"
                    placeholder="Enter full legal name of the back-up recipient if your first choice dies first"
                    value="{{ $Automobile->automobile_asset_contingent_beneficiary ?? '' }}"
                    oninput="NameDataList()" list="NameDataList">
                <datalist id="NameDataList">

                </datalist>
            </div>
        </div>

        {{-- <div class="col-md-6">
            <h6 class="my-0 text-xs">% Gifted
                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                    data-id="10">
                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                </button>
            </h6>
            <div class="input-group input-group-outline mb-3">
                <input type="number" min="0" class="form-control"
                    name="automobile_asset_gift_percentage[]"
                    placeholder="Enter % of this asset the recipient should receive e.g. 10% or 100% etc."
                    value="{{ $Automobile->automobile_asset_gift_percentage ?? '' }}"
                    oninput="automobilesGiftValidation(this)">
            </div>
            <div class="errorMessage text-danger fw-bold"></div>
        </div> --}}
        <div class="col-md-6">
            <h6 class="my-0 text-xs">Special Gift Terms/Conditions
                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                    data-id="11">
                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                </button>
            </h6>
            <div class="input-group input-group-outline mb-3">
                <textarea class="form-control" rows="4" name="automobile_terms_conditions[]">{{ $Automobile->automobile_terms_conditions ?? '' }}</textarea>
            </div>
        </div>
    </div>
@endforeach
