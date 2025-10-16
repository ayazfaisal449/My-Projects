<div class="card">
    <div class="card-body">
        <div class="multisteps-form__content">
            <form action="" id="SpacialConsiderationSubmit">
                {{-- <input type="hidden" class="form-control trustInput" value="0" name="trust_id"> --}}
                <input type="hidden" class="form-control" value="{{ $basicInfo->id }}" name="trust_id">
                <div class="row mt-3">
                    <h6 class="navycolor">Let us know if any of the following special circumstances apply to you:</h6>
                </div>
                <div class="row">
                    {{-- <div class="row">
                        <div class="col-md-9">
                            <span class="text-sm">Do you have special-needs dependents that require
                                special provisions?</span>
                        </div>
                        <div class="col-md-3">
                            <label><input type="radio" name="special_needs" value="1" class="ms-5 me-2"
                                    {{ $consideration?->special_needs == '1' ? 'checked' : '' }} />
                                Yes</label>
                            <label><input type="radio" name="special_needs" value="0" class="ms-2 me-3"
                                    {{ $consideration?->special_needs == '0' ? 'checked' : '' }} />
                                No</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-9">
                            <span class="text-sm">Do you desire certain assets that are to be
                                distributed according to special conditions/terms?</span>
                        </div>
                        <div class="col-md-3">
                            <label><input type="radio" name="certain_assets" value="1" class="ms-5 me-2"
                                    {{ $consideration?->certain_assets == '1' ? 'checked' : '' }} />
                                Yes</label>
                            <label><input type="radio" name="certain_assets" value="0" class="ms-2 me-3"
                                    {{ $consideration?->certain_assets == '0' ? 'checked' : '' }} />
                                No</label>
                        </div>
                    </div> --}}
                    <div class="row">
                        <div class="col-md-9">
                            <span class="text-sm">Do you have children from a previous marriage that
                                you would like to protect or blended family?</span>
                        </div>
                        <div class="col-md-3">
                            <label><input type="radio" name="children_from" value="1" class="ms-5 me-2"
                                    {{ $consideration?->children_from == '1' ? 'checked' : '' }} />
                                Yes</label>
                            <label><input type="radio" name="children_from" value="0" class="ms-2 me-3"
                                    {{ $consideration?->children_from == '0' ? 'checked' : '' }} />
                                No</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-9">
                            <span class="text-sm">Do you have any pets you'd like to plan for?</span>
                        </div>
                        <div class="col-md-3">
                            <label><input type="radio" name="business_owner" value="1" class="ms-5 me-2"
                                    {{ $consideration?->business_owner == '1' ? 'checked' : '' }} />
                                Yes</label>
                            <label><input type="radio" name="business_owner" value="0" class="ms-2 me-3"
                                    {{ $consideration?->business_owner == '0' ? 'checked' : '' }} />
                                No</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-9">
                            <span class="text-sm">Do you have a domestic partnership or common law
                                relationship?</span>
                        </div>
                        <div class="col-md-3">
                            <label><input type="radio" name="domestic_partnership" value="1" class="ms-5 me-2"
                                    {{ $consideration?->domestic_partnership == '1' ? 'checked' : '' }} />
                                Yes</label>
                            <label><input type="radio" name="domestic_partnership" value="0" class="ms-2 me-3"
                                    {{ $consideration?->domestic_partnership == '0' ? 'checked' : '' }} />
                                No</label>
                        </div>
                    </div>
                    {{-- <div class="col-md-12">
                        <hr class="bg-dark">
                    </div> --}}
                    <div class="row">
                        <div class="col-md-9">
                            <span class="text-sm">Are you or your spouse a foreign citizen?</span>
                        </div>
                        <div class="col-md-3">
                            <label><input type="radio" name="foreign_citizen" value="1" class="ms-5 me-2"
                                    {{ $consideration?->foreign_citizen == '1' ? 'checked' : '' }} />
                                Yes</label>
                            <label><input type="radio" name="foreign_citizen" value="0" class="ms-2 me-3"
                                    {{ $consideration?->foreign_citizen == '0' ? 'checked' : '' }} />
                                No</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-9">
                            <span class="text-sm">Do you have minors listed as beneficiaries on your
                                retirement plans, annuities or life insurance?</span>
                        </div>
                        <div class="col-md-3">
                            <label><input type="radio" name="beneficiaries" value="1" class="ms-5 me-2"
                                    {{ $consideration?->beneficiaries == '1' ? 'checked' : '' }} />
                                Yes</label>
                            <label><input type="radio" name="beneficiaries" value="0" class="ms-2 me-3"
                                    {{ $consideration?->beneficiaries == '0' ? 'checked' : '' }} />
                                No</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-9">
                            <span class="text-sm">Do you have any heirs that lack financial know-how
                                or struggle with alcohol, drug, or gambling dependencies?</span>
                        </div>
                        <div class="col-md-3">
                            <label><input type="radio" name="lack_financial" value="1" class="ms-5 me-2"
                                    {{ $consideration?->lack_financial == '1' ? 'checked' : '' }} />
                                Yes</label>
                            <label><input type="radio" name="lack_financial" value="0" class="ms-2 me-3"
                                    {{ $consideration?->lack_financial == '0' ? 'checked' : '' }} />
                                No</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-9">
                            <span class="text-sm">Do you have any charitable or philanthropic objectives?</span>
                        </div>
                        <div class="col-md-3">
                            <label><input type="radio" name="charitable" value="1" class="ms-5 me-2"
                                    {{ $consideration?->charitable == '0' ? 'checked' : '' }} />
                                Yes</label>
                            <label><input type="radio" name="charitable" value="0" class="ms-2 me-3"
                                    {{ $consideration?->charitable == '0' ? 'checked' : '' }} />
                                No</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-9">
                            <span class="text-sm">Are you particularly concerned about
                                litigation?</span>
                        </div>
                        <div class="col-md-3">
                            <label><input type="radio" name="particularly_concerned" value="1"
                                    class="ms-5 me-2"
                                    {{ $consideration?->particularly_concerned == '1' ? 'checked' : '' }} />
                                Yes</label>
                            <label><input type="radio" name="particularly_concerned" value="0"
                                    class="ms-2 me-3"
                                    {{ $consideration?->particularly_concerned == '0' ? 'checked' : '' }} />
                                No</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-9">
                            <span class="text-sm">Is the value of your estate in excess of the estate tax exemption threshold?
                                <a class="btn btn-link btn-sm mb-0" target="_blank"
                                    href="https://www.irs.gov/businesses/small-businesses-self-employed/estate-tax">Click
                                    here to learn more</a>
                            </span>
                        </div>
                        <div class="col-md-3">
                            <label><input type="radio" name="significant_assets" value="1"
                                    class="ms-5 me-2" {{ $consideration?->significant_assets == '1' ? 'checked' : '' }} />
                                Yes</label><label><input type="radio"

                                    name="significant_assets" value="0" class="ms-2 me-3"
                                    {{ $consideration?->significant_assets == '0' ? 'checked' : '' }} />
                                No</label>
                        </div>
                    </div>
                          <!---new --->
                          <div class="row">
                            <div class="col-md-9">
                                <span class="text-sm">Do you want to make special arrangements for loved ones with special needs, elderly or disabled family members?</span>
                            </div>
                            <div class="col-md-3">
                                <label><input type="radio" name="special_love_arrangement"
                                        value="1" class="ms-5 me-2" {{ $consideration?->special_love_arrangement == '1' ? 'checked' : '' }} />
                                    Yes</label>
                                <label><input type="radio" name="special_love_arrangement"
                                        value="0" class="ms-2 me-3" {{ $consideration?->special_love_arrangement == '0' ? 'checked' : '' }} />
                                    No</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-9">
                                <span class="text-sm">Do you own a business or real estate jointly with other people?</span>
                            </div>
                            <div class="col-md-3">
                                <label><input type="radio" name="joint_business"
                                        value="1" class="ms-5 me-2"  {{ $consideration?->joint_business == '1' ? 'checked' : '' }}/>
                                    Yes</label>
                                <label><input type="radio" name="joint_business"
                                        value="0" class="ms-2 me-3" {{ $consideration?->joint_business == '0' ? 'checked' : '' }}/>
                                    No</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-9">
                                <span class="text-sm">Do you own assets outside of this state, territory or country?</span>
                            </div>
                            <div class="col-md-3">
                                <label><input type="radio" name="assets_outside"
                                        value="1" class="ms-5 me-2" {{ $consideration?->assets_outside == '1' ? 'checked' : '' }}/>
                                    Yes</label>
                                <label><input type="radio" name="assets_outside"
                                        value="0" class="ms-2 me-3" {{ $consideration?->assets_outside == '0' ? 'checked' : '' }}/>
                                    No</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-10">
                                <span class="text-sm">If yes, which ones:</span>
                                <input type="text" name="outside_asset_name" value="{{ $consideration->outside_asset_name??''}}"  style="border: none;border-bottom:1px solid;width:84%;">
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-9">
                                <span class="text-sm">Are you particularly interested in passing inheritances to grandchildren and even later generations?</span>
                            </div>
                            <div class="col-md-3">
                                <label><input type="radio" name="grandchildren_inheritance"
                                        value="1" class="ms-5 me-2" {{ $consideration?->grandchildren_inheritance == '1' ? 'checked' : '' }}/>
                                    Yes</label>
                                <label><input type="radio" name="grandchildren_inheritance"
                                        value="0" class="ms-2 me-3" {{ $consideration?->grandchildren_inheritance == '0' ? 'checked' : '' }}/>
                                    No</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-9">
                                <span class="text-sm">Do you require any special considerations for same-sex marriages?</span>
                            </div>
                            <div class="col-md-3">
                                <label><input type="radio" name="same_sex"
                                        value="1" class="ms-5 me-2" {{ $consideration?->same_sex == '1' ? 'checked' : '' }}/>
                                    Yes</label>
                                <label><input type="radio" name="same_sex"
                                        value="0" class="ms-2 me-3" {{ $consideration?->same_sex == '0' ? 'checked' : '' }}/>
                                    No</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-9">
                                <span class="text-sm">Do you require any special considerations for children obtained through foster care, surrogacy or adoption?</span>
                            </div>
                            <div class="col-md-3">
                                <label><input type="radio" name="surrogacy_adoption"
                                        value="1" class="ms-5 me-2" {{ $consideration?->surrogacy_adoption == '1' ? 'checked' : '' }}/>
                                    Yes</label>
                                <label><input type="radio" name="surrogacy_adoption"
                                        value="0" class="ms-2 me-3" {{ $consideration?->surrogacy_adoption == '0' ? 'checked' : '' }}/>
                                    No</label>
                            </div>
                        </div>
                        {{-- <div class="row">
                            <div class="col-md-9">
                                <span class="text-sm">Do you want to make special arrangements for pets?</span>
                            </div>
                            <div class="col-md-3">
                                <label><input type="radio" name="arrangements_for_pets"
                                        value="1" class="ms-5 me-2" {{ $consideration?->arrangements_for_pets == '1' ? 'checked' : '' }}/>
                                    Yes</label>
                                <label><input type="radio" name="arrangements_for_pets"
                                        value="0" class="ms-2 me-3" {{ $consideration?->arrangements_for_pets == '0' ? 'checked' : '' }}/>
                                    No</label>
                            </div>
                        </div> --}}
                        <div class="row">
                            <div class="col-md-9">
                                <span class="text-sm">Are you in a polyamorous  family structure?</span>
                            </div>
                            <div class="col-md-3">
                                <label><input type="radio" name="polyamorous_family"
                                        value="1" class="ms-5 me-2" {{ $consideration?->polyamorous_family == '1' ? 'checked' : '' }}/>
                                    Yes</label>
                                <label><input type="radio" name="polyamorous_family"
                                        value="0" class="ms-2 me-3" {{ $consideration?->polyamorous_family == '0' ? 'checked' : '' }}/>
                                    No</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-9">
                                <span class="text-sm">Do you have strained relationships with certain family members?</span>
                            </div>
                            <div class="col-md-3">
                                <label><input type="radio" name="relationships_certain_family"
                                        value="1" class="ms-5 me-2" {{ $consideration?->relationships_certain_family == '1' ? 'checked' : '' }}/>
                                    Yes</label>
                                <label><input type="radio" name="relationships_certain_family"
                                        value="0" class="ms-2 me-3" {{ $consideration?->relationships_certain_family == '0' ? 'checked' : '' }}/>
                                    No</label>
                            </div>
                        </div>
                        <!-----End ---------->
                    <div class="row">
                        <div class="col-md-9">
                            <span class="text-sm">Any other special circumstances you would like to
                                address in your estate documents? Please Explain</span>
                        </div>
                        <div class="col-md-9">
                            <div class="input-group input-group-outline mb-3">
                                <textarea name="special_circumstances_explain" id="" cols="4" rows="3" class="form-control">{{ $consideration?->special_circumstances_explain ?? '' }}</textarea>

                            </div>
                        </div>
                    </div>

                    {{-- <div class="col-12 d-flex pe-4">

                <a href="javascript:;" class="addCF ms-auto my-auto  me-3 rounded-circle px-1 bg-secondary "><i
                        class="fa fa-plus"></i></a>
            </div> --}}

                    <div class="12" id="customFields">
                    </div>

                    <div class="button-row d-flex mt-0 mt-md-4">
                        <button class="btn bg-gradient-light mb-0 js-btn-prev" type="button"
                            title="Prev">Prev</button>
                        <button class="btn btn-primary btn-3d  ms-auto btn-sm mb-0" type="submit"
                            title="Send">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!--Add Dynamic questions-->
<script>
    $(document).ready(function() {
        let spacialcount = 0;
        $(".addCF").click(function() {

            $("#customFields").prepend('<div class="row">\
              <div class="col-md-9">\
              <span class="text-sm">\
                  <div class="input-group input-group-outline mb-3">\
                      <input type="text" class="form-control" name="consderation_question[' + spacialcount + ']" >\
                        </div>\
                      </span>\
                  </div>\
                  <div class="col-md-3 d-flex  mt-3">\
                      <label>\
                          <input type="radio" name="consderation_option[' + spacialcount + ']" checked value="1" class="ms-4 me-1" />\
                          Yes</label>\
                          <label class="pe-2">\
                      <input type="radio" name="consderation_option[' + spacialcount + ']" value="0" class="ms-3 me-3" />\
                      No</label>\
                      <div class="align-items-center justify-content-center"  style="    border: none;">\
    <a onClick="$(this).parent().parent().parent().remove();" href="javascript:;" class="remCF" id="customFields" name="customFieldName[]">\
                            <i class="material-icons text-danger position-relative text-lg" >delete</i>\
                          </a>\
                        </div>\
                      </div>\
                  </div>')
            spacialcount++;
        });
        //   $("#customFields").on('click', '.remCF', function () {
        //     $(this).parent().parent().parent().remove();
        //   });
    });
</script>
