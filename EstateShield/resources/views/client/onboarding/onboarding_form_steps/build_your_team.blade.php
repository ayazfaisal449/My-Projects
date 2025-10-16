<style>
    .table thead th {
        padding: 0px 3px !important;
    }

    @keyframes zoomInOut {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.1);
        }

        100% {
            transform: scale(1);
        }
    }

    .errorMsg {
        animation: zoomInOut 1.5s infinite;
    }
</style>
<div class="card">
    <div class="card-body">
        <div class="multisteps-form__content">
            <form action="" id="TeamBuildSubmit">
                <input type="hidden" name="adding" value="1">
                <input type="hidden" class="form-control trustInput" value="0" name="trust_id">
                <div class="row mt-3">
                    <div class="col-12">

                        <p class="mb-1 navycolor"><b>Purpose:</b></p>
                        <p>To help you evaluate candidates for the key roles in your estate
                            plan.</p>
                    </div>
                    <div class="col-12">
                        <p class="mb-1 navycolor"><b>Background:</b></p>
                        <p>For an estate plan to be executed properly, it relies on a carefully
                            selected team of competent individuals, professionals and or
                            institutions, working together to ensure your wishes come true as
                            you intended.</p>

                    </div>
                    <div class="col-12">
                        <p class="mb-1 navycolor"><b>Instructions:</b></p>
                        <p>For each key role below in your estate plan, name at least 3
                            candidates for consideration. Score each according to the criteria
                            for selection using a 0-5 scale, where 0 is the lowest and 5 is the
                            highest rating. Your candidates will be ranked from lowest to
                            highest for your consideration.Select a primary and a back-up for each key
                            role</p>
                    </div>

                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 ">
                        <h5 class="text-center">KEY ROLES</h5>

                        <p class="navycolor"><b>Successor Trustee(s)</b>
                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                data-id="30">
                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                            </button>
                        </p>

                    </div>
                    <div class="col-12">
                        <p class=""> A successor trustee is an individual designated to assume the
                            responsibilities of managing the trust assets if the original creators(s) of the trust die,
                            or become(s) unable or unwilling to continue serving in that role. </p>
                    </div>
                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered" id="trusrtee">
                                    <thead>
                                        <tr>
                                            <th class="text-start">Criteria For Selection</th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="trusrtee_name[]"
                                                        class="form-control trusteeName1 NameDataList"
                                                        placeholder="Enter Name Here"
                                                        oninput="NameDataList()" list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="trustee_reverse_btn_1"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                    <datalist id="NameDataList">

                                                    </datalist>
                                                </div>
                                            </th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="trusrtee_name[]"
                                                        class="form-control trusteeName2 NameDataList"
                                                        placeholder="Enter Name Here"
                                                        oninput="NameDataList()" list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="trustee_reverse_btn_2"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                    <datalist id="NameDataList">

                                                    </datalist>
                                                </div>
                                            </th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control trusteeName3 NameDataList"
                                                        placeholder="Enter Name Here" name="trusrtee_name[]"
                                                        oninput="NameDataList()" list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="trustee_reverse_btn_3"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                    <datalist id="NameDataList">

                                                    </datalist>
                                                </div>
                                            </th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline">
                                                    <input type="text" class="form-control trusteeName4 NameDataList"
                                                        placeholder="Enter Name Here" name="trusrtee_name[]"
                                                        oninput="NameDataList()" list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="trustee_reverse_btn_4"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                    <datalist id="NameDataList">

                                                    </datalist>
                                                </div>
                                            </th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-start">Successor Trustee(s) Address</td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="trusrtee_address[]"
                                                        class="form-control trusteeDisable1 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        id="trusrtee_address1" oninput="backupUsersAddressList()"
                                                        list="backupUsersAddressList">
                                                    <datalist id="backupUsersAddressList">

                                                    </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="trusrtee_address[]"
                                                        class="form-control trusteeDisable2 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        id="trusrtee_address2" oninput="backupUsersAddressList()"
                                                        list="backupUsersAddressList">
                                                    <datalist id="backupUsersAddressList">

                                                    </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control trusteeDisable3 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        name="trusrtee_address[]" id="trusrtee_address3"
                                                        oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                                    <datalist id="backupUsersAddressList">

                                                    </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control trusteeDisable4 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        name="trusrtee_address[]" id="trusrtee_address4"
                                                        oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                                    <datalist id="backupUsersAddressList">

                                                    </datalist>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Responsibility & Trustworthiness
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="44">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="trusrtee_responsibility1"
                                                    class="input-group input-group-outline  ">
                                                    <select class="tb1_col1 form-control trusteeDisable1"
                                                        onchange="tb1_col1(this)" data-type="tb1_col1"
                                                        name="trusrtee_responsibility[]" for="field"
                                                        id="trusrtee_responsibility1">
                                                        <option value="" disabled selected></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="trusrtee_responsibility2"
                                                    class="input-group input-group-outline">
                                                    <select class="tb1_col2 form-control trusteeDisable2"
                                                        onchange="tb1_col1(this)" data-type="tb1_col2"
                                                        name="trusrtee_responsibility[]" for="field"
                                                        id="trusrtee_responsibility2">
                                                        <option value="" disabled selected></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="trusrtee_responsibility3"
                                                    class="input-group input-group-outline  ">
                                                    <select class="tb1_col3 form-control trusteeDisable3"
                                                        onchange="tb1_col1(this)" data-type="tb1_col3"
                                                        name="trusrtee_responsibility[]" for="field"
                                                        id="trusrtee_responsibility3">
                                                        <option value="" disabled selected></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="trusrtee_responsibility4"
                                                    class="input-group input-group-outline  ">
                                                    <select class="tb1_col4 form-control trusteeDisable4"
                                                        onchange="tb1_col1(this)" data-type="tb1_col4"
                                                        name="trusrtee_responsibility[]" for="field"
                                                        id="trusrtee_responsibility4">
                                                        <option value="" disabled selected></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>


                                        </tr>
                                        <tr>
                                            <td>Financial Intelligence & Decision-Making
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="45">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="trusrtee_financial_intelligence1"
                                                    class="input-group input-group-outline  ">
                                                    <select class="tb1_col1 form-control trusteeDisable1"
                                                        onchange="tb1_col1(this)"
                                                        data-type="tb1_col1"name="trusrtee_financial_intelligence[]"
                                                        for="field" id="trusrtee_financial_intelligence1">
                                                        <option value="" selected disabled></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col2 form-control trusteeDisable2"
                                                        onchange="tb1_col1(this)"
                                                        data-type="tb1_col2"name="trusrtee_financial_intelligence[]"
                                                        for="field" id="trusrtee_financial_intelligence2">
                                                        <option value="" selected disabled></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col3 form-control trusteeDisable3"
                                                        onchange="tb1_col1(this)"
                                                        data-type="tb1_col3"name="trusrtee_financial_intelligence[]"
                                                        for="field" id="trusrtee_financial_intelligence3">
                                                        <option value="" selected disabled></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col4 form-control trusteeDisable4"
                                                        onchange="tb1_col1(this)" data-type="tb1_col4"
                                                        name="trusrtee_financial_intelligence[]" for="field"
                                                        id="trusrtee_financial_intelligence4">
                                                        <option value="" disabled selected></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>


                                        </tr>
                                        <tr>
                                            <td>Relevant Professional Expertise/Aptitudes
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="46">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col1 form-control trusteeDisable1"
                                                        onchange="tb1_col1(this)" data-type="tb1_col1"
                                                        name="trusrtee_professional_expertise[]" for="field"
                                                        id="trusrtee_professional_expertise1">
                                                        <option value="" disabled selected></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col2 form-control trusteeDisable2"
                                                        onchange="tb1_col1(this)" data-type="tb1_col2"
                                                        name="trusrtee_professional_expertise[]" for="field"
                                                        id="trusrtee_professional_expertise2">
                                                        <option value=""selected disabled></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col3 form-control trusteeDisable3"
                                                        onchange="tb1_col1(this)" data-type="tb1_col3"
                                                        name="trusrtee_professional_expertise[]" for="field"
                                                        id="trusrtee_professional_expertise3">
                                                        <option value=""selected disabled></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col4 form-control trusteeDisable4"
                                                        onchange="tb1_col1(this)" data-type="tb1_col4"
                                                        name="trusrtee_professional_expertise[]" for="field"
                                                        id="trusrtee_professional_expertise4">
                                                        <option value="" selected disabled></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>


                                        </tr>
                                        <tr>
                                            <td>Health, Age or Availability In the Future
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="47">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline">
                                                    <select class="tb1_col1 form-control trusteeDisable1"
                                                        onchange="tb1_col1(this)" data-type="tb1_col1"
                                                        name="trusrtee_future_availability[]" for="field"
                                                        id="trusrtee_future_availability1">
                                                        <option value="" selected disabled></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col2 form-control trusteeDisable2"
                                                        onchange="tb1_col1(this)" data-type="tb1_col2"
                                                        name="trusrtee_future_availability[]" for="field"
                                                        id="trusrtee_future_availability2">
                                                        <option value="" selected disabled></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col3 form-control trusteeDisable3"
                                                        onchange="tb1_col1(this)" data-type="tb1_col3"
                                                        name="trusrtee_future_availability[]" for="field"
                                                        id="trusrtee_future_availability3">
                                                        <option value="" selected disabled></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col4 form-control trusteeDisable4"
                                                        onchange="tb1_col1(this)" data-type="tb1_col4"
                                                        name="trusrtee_future_availability[]" for="field"
                                                        id="trusrtee_future_availability4">
                                                        <option value="" disabled selected></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>


                                        </tr>
                                        <tr>
                                            <td>Alleviation of Family Conflict
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="48">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col1 form-control trusteeDisable1"
                                                        onchange="tb1_col1(this)" data-type="tb1_col1"
                                                        name="trusrtee_family_conflict[]" for="field"
                                                        id="trusrtee_family_conflict1">
                                                        <option value="" selected disabled></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col2 form-control trusteeDisable2"
                                                        onchange="tb1_col1(this)" data-type="tb1_col2"
                                                        name="trusrtee_family_conflict[]" for="field"
                                                        id="trusrtee_family_conflict2">
                                                        <option value="" selected disabled></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col3 form-control trusteeDisable3"
                                                        onchange="tb1_col1(this)" data-type="tb1_col3"
                                                        name="trusrtee_family_conflict[]" for="field"
                                                        id="trusrtee_family_conflict3">
                                                        <option value="" selected disabled></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col4 form-control trusteeDisable4"
                                                        onchange="tb1_col1(this)" data-type="tb1_col4"
                                                        name="trusrtee_family_conflict[]" for="field"
                                                        id="trusrtee_family_conflict4">
                                                        <option value="" disabled selected></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>


                                        </tr>
                                        <tr>
                                            <td>The Cost Of Their Services

                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="36">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col1 form-control trusteeDisable1"
                                                        onchange="tb1_col1(this)" data-type="tb1_col1"
                                                        name="trusrtee_cost[]" for="field" id="trusrtee_cost1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col2 form-control trusteeDisable2"
                                                        onchange="tb1_col1(this)" data-type="tb1_col2"
                                                        name="trusrtee_cost[]" for="field" id="trusrtee_cost2">
                                                        <option value="" selected disabled></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col3 form-control trusteeDisable3"
                                                        onchange="tb1_col1(this)" data-type="tb1_col3"
                                                        name="trusrtee_cost[]" for="field" id="trusrtee_cost3">
                                                        <option value="" selected disabled></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col4 form-control trusteeDisable4"
                                                        onchange="tb1_col1(this)" data-type="tb1_col4"
                                                        name="trusrtee_cost[]" for="field" id="trusrtee_cost4">
                                                        <option value="" selected disabled></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>


                                        </tr>
                                        <tr>
                                            <td>Good Personal Financial Standing
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="49">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col1 form-control trusteeDisable1"
                                                        onchange="tb1_col1(this)" data-type="tb1_col1"
                                                        name="financial_standing[]" for="field"
                                                        id="financial_standing1">
                                                        <option value="" disabled selected></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col2 form-control trusteeDisable2"
                                                        onchange="tb1_col1(this)" data-type="tb1_col2"
                                                        name="financial_standing[]" for="field"
                                                        id="financial_standing2">
                                                        <option value="" disabled selected></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col3 form-control trusteeDisable3"
                                                        onchange="tb1_col1(this)" data-type="tb1_col3"
                                                        name="financial_standing[]" for="field"
                                                        id="financial_standing3">
                                                        <option value="" disabled selected></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb1_col4 form-control trusteeDisable4"
                                                        onchange="tb1_col1(this)" data-type="tb1_col4"
                                                        name="financial_standing[]" for="field"
                                                        id="financial_standing4">
                                                        <option value="" disabled selected></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>


                                        </tr>
                                        <tr>
                                            <td><span><b>Average Score:</b></span></td>
                                            <td class="text-end"><input id="tb1_col1_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="trusrtee_avg[]" placeholder="00"></td>
                                            <td class="text-end"><input id="tb1_col2_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="trusrtee_avg[]" placeholder="00"></td>
                                            <td class="text-end"><input id="tb1_col3_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="trusrtee_avg[]" placeholder="00"></td>
                                            <td class="text-end"><input id="tb1_col4_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="trusrtee_avg[]" placeholder="00"></td>

                                        </tr>
                                        <tr>
                                            <td><span><b>Candidate Rank:</b></span></td>
                                            <td class="text-end "><input
                                                    class="tb1_rank text-end form-control bg-white" readonly
                                                    type="text" name="trusrtee_rank[]" placeholder="00"
                                                    id="trusrtee_rank1"></td>
                                            <td class="text-end "><input
                                                    class="tb1_rank text-end form-control bg-white" readonly
                                                    type="text" name="trusrtee_rank[]" placeholder="00"
                                                    id="trusrtee_rank2"></td>
                                            <td class="text-end "><input
                                                    class="tb1_rank text-end form-control bg-white" readonly
                                                    type="text" name="trusrtee_rank[]" placeholder="00"
                                                    id="trusrtee_rank3"></td>
                                            <td class="text-end "><input
                                                    class="tb1_rank text-end form-control bg-white" readonly
                                                    type="text" name="trusrtee_rank[]" placeholder="00"
                                                    id="trusrtee_rank4"></td>

                                        </tr>
                                        <tr>
                                            <td>select a candidate as the Primary or Back-up #1 or
                                                Back-up #2...</td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="form-control trusteeDisable1" for="field"
                                                        id="trusrtee_backup1" name="trusrtee_backup[]"
                                                        onchange="trusteeValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary" >Primary</option>
                                                        <option value="backup1">Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="form-control trusteeDisable2" for="field"
                                                        id="trusrtee_backup_2" name="trusrtee_backup[]"
                                                        onchange="trusteeValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary">Primary</option>
                                                        <option value="backup1" >Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="form-control trusteeDisable3" for="field"
                                                        id="trusrtee_backup_3" name="trusrtee_backup[]"
                                                        onchange="trusteeValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary">Primary</option>
                                                        <option value="backup1">Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="form-control trusteeDisable4" for="field"
                                                        id="trusrtee_backup_4" name="trusrtee_backup[]"
                                                        onchange="trusteeValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary">Primary</option>
                                                        <option value="backup1">Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-start">Special Terms/Conditions/Instructions </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control trusteeDisable1" rows="4" name="trusrtee_terms_conditions[]"
                                                        id="trusrtee_terms_conditions1"></textarea>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control trusteeDisable2" rows="4" name="trusrtee_terms_conditions[]"
                                                        id="trusrtee_terms_conditions2"></textarea>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control trusteeDisable3" rows="4" name="trusrtee_terms_conditions[]"
                                                        id="trusrtee_terms_conditions3"></textarea>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control trusteeDisable4" rows="4" name="trusrtee_terms_conditions[]"
                                                        id="trusrtee_terms_conditions4"></textarea>
                                                </div>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                                <div class="text-danger bolder text-center fw-bold fs-4 errorMsg"
                                    id="validationMessage"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 ">
                        <p class="navycolor"><b>EXECUTOR(s) - Creator:</b><b class="dynamicSettlor1Name"></b>
                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                data-id="32">
                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                            </button>
                        </p>

                    </div>
                    <div class="col-12">
                        <p class=""> EXECUTOR(S)
                            A person(s) or third-party institution appointed to carry out the
                            terms of your will.</p>
                    </div>
                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-start">Criteria For Selection</th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="executor_name[]"
                                                        class="form-control executorName1 NameDataList"
                                                        placeholder="Enter Name Here"
                                                        oninput="NameDataList()" list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="executor_name_reverse_btn_1"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                    <datalist id="NameDataList">

                                                    </datalist>
                                                </div>
                                            </th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline">
                                                    <input type="text" name="executor_name[]"
                                                        class="form-control executorName2 NameDataList"
                                                        placeholder="Enter Name Here"
                                                        oninput="NameDataList()" list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="executor_name_reverse_btn_2"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                    <datalist id="NameDataList">

                                                    </datalist>
                                                </div>
                                            </th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control executorName3 NameDataList"
                                                        name="executor_name[]" placeholder="Enter Name Here"
                                                        oninput="NameDataList()" list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="executor_name_reverse_btn_3"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                    <datalist id="NameDataList">

                                                    </datalist>
                                                </div>
                                            </th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control executorName4 NameDataList"
                                                        name="executor_name[]" placeholder="Enter Name Here"
                                                        oninput="NameDataList()" list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="executor_name_reverse_btn_4"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                    <datalist id="NameDataList">

                                                    </datalist>
                                                </div>
                                            </th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-start">Executor(s) Address</td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="executor_address[]"
                                                        class="form-control executorDisable1 usersAddressList usersAddressList"
                                                        placeholder="Mailing Address"
                                                        id="executor_address1" oninput="backupUsersAddressList()"
                                                        list="backupUsersAddressList">
                                                    <datalist id="backupUsersAddressList">

                                                    </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="executor_address[]"
                                                        class="form-control executorDisable2 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        id="executor_address2" oninput="backupUsersAddressList()"
                                                        list="backupUsersAddressList">
                                                    <datalist id="backupUsersAddressList">

                                                    </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control executorDisable3 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        name="executor_address[]" id="executor_address3"
                                                        oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                                    <datalist id="backupUsersAddressList">

                                                    </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control executorDisable4 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        name="executor_address[]" id="executor_address4"
                                                        oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                                    <datalist id="backupUsersAddressList">

                                                    </datalist>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Health, Age or Availability In the Future
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="50">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col1 form-control executorDisable1"
                                                        onchange="tb2_col(this)" data-type="tb2_col1"
                                                        name="executor_health_availability[]" for="field"
                                                        id="executor_health_availability1">
                                                        <option value="" disabled selected></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col2 form-control executorDisable2"
                                                        onchange="tb2_col(this)" data-type="tb2_col2"
                                                        name="executor_health_availability[]" for="field"
                                                        id="executor_health_availability2">
                                                        <option value="" disabled selected></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col3 form-control executorDisable3"
                                                        onchange="tb2_col(this)" data-type="tb2_col3"
                                                        name="executor_health_availability[]" for="field"
                                                        id="executor_health_availability3">
                                                        <option value="" disabled selected></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col4 form-control executorDisable4"
                                                        onchange="tb2_col(this)" data-type="tb2_col4"
                                                        name="executor_health_availability[]" for="field"
                                                        id="executor_health_availability4">
                                                        <option value="" disabled selected></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>


                                        </tr>
                                        <tr>
                                            <td>Flexible Schedule
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="51">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col1 form-control executorDisable1"
                                                        onchange="tb2_col(this)" data-type="tb2_col1"
                                                        name="executor_schedule[]" for="field"
                                                        id="executor_schedule1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col2 form-control executorDisable2"
                                                        onchange="tb2_col(this)" data-type="tb2_col2"
                                                        name="executor_schedule[]" for="field"
                                                        id="executor_schedule2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col3 form-control executorDisable3"
                                                        onchange="tb2_col(this)" data-type="tb2_col3"
                                                        name="executor_schedule[]" for="field"
                                                        id="executor_schedule3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col4 form-control executorDisable4"
                                                        onchange="tb2_col(this)" data-type="tb2_col4"
                                                        name="executor_schedule[]" for="field"
                                                        id="executor_schedule4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Location
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="52">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col1 form-control executorDisable1"
                                                        onchange="tb2_col(this)" data-type="tb2_col1"
                                                        name="executor_location[]" for="field"
                                                        id="executor_location1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col2 form-control executorDisable2"
                                                        onchange="tb2_col(this)" data-type="tb2_col2"
                                                        name="executor_location[]" for="field"
                                                        id="executor_location2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col3 form-control executorDisable3"
                                                        onchange="tb2_col(this)" data-type="tb2_col3"
                                                        name="executor_location[]" for="field"
                                                        id="executor_location3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col4 form-control executorDisable4"
                                                        onchange="tb2_col(this)" data-type="tb2_col4"
                                                        name="executor_location[]" for="field"
                                                        id="executor_location4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Objectivity
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="31">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col1 form-control executorDisable1"
                                                        onchange="tb2_col(this)" data-type="tb2_col1"
                                                        name="executor_objectivity[]" for="field"
                                                        id="executor_objectivity1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col2 form-control executorDisable2"
                                                        onchange="tb2_col(this)" data-type="tb2_col2"
                                                        name="executor_objectivity[]" for="field"
                                                        id="executor_objectivity2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col3 form-control executorDisable3"
                                                        onchange="tb2_col(this)" data-type="tb2_col3"
                                                        name="executor_objectivity[]" for="field"
                                                        id="executor_objectivity3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col4 form-control executorDisable4"
                                                        onchange="tb2_col(this)" data-type="tb2_col4"
                                                        name="executor_objectivity[]" for="field"
                                                        id="executor_objectivity4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Understands My Heart
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="53">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col1 form-control executorDisable1"
                                                        onchange="tb2_col(this)" data-type="tb2_col1"
                                                        name="executor_my_heart[]" for="field"
                                                        id="executor_my_heart1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col2 form-control executorDisable2"
                                                        onchange="tb2_col(this)" data-type="tb2_col2"
                                                        name="executor_my_heart[]" for="field"
                                                        id="executor_my_heart2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col3 form-control executorDisable3"
                                                        onchange="tb2_col(this)" data-type="tb2_col3"
                                                        name="executor_my_heart[]" for="field"
                                                        id="executor_my_heart3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col4 form-control executorDisable4"
                                                        onchange="tb2_col(this)" data-type="tb2_col4"
                                                        name="executor_my_heart[]" for="field"
                                                        id="executor_my_heart4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Relevant Professional Expertise/Aptitudes
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="54">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col1 form-control executorDisable1"
                                                        onchange="tb2_col(this)" data-type="tb2_col1"
                                                        name="executor_experties[]" for="field"
                                                        id="executor_experties1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col2 form-control executorDisable2"
                                                        onchange="tb2_col(this)" data-type="tb2_col2"
                                                        name="executor_experties[]" for="field"
                                                        id="executor_experties2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col3 form-control executorDisable3"
                                                        onchange="tb2_col(this)" data-type="tb2_col3"
                                                        name="executor_experties[]" for="field"
                                                        id="executor_experties3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col4 form-control executorDisable4"
                                                        onchange="tb2_col(this)" data-type="tb2_col4"
                                                        name="executor_experties[]" for="field"
                                                        id="executor_experties4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Financial Intelligence & Decision-Making
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="55">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col1 form-control executorDisable1"
                                                        onchange="tb2_col(this)" data-type="tb2_col1"
                                                        name="executor_decision_making[]" for="field"
                                                        id="executor_decision_making1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col2 form-control executorDisable2"
                                                        onchange="tb2_col(this)" data-type="tb2_col2"
                                                        name="executor_decision_making[]" for="field"
                                                        id="executor_decision_making2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col3 form-control executorDisable3"
                                                        onchange="tb2_col(this)" data-type="tb2_col3"
                                                        name="executor_decision_making[]" for="field"
                                                        id="executor_decision_making3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb2_col4 form-control executorDisable4"
                                                        onchange="tb2_col(this)" data-type="tb2_col4"
                                                        name="executor_decision_making[]" for="field"
                                                        id="executor_decision_making4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td><span><b>Average Score:</b></span></td>
                                            <td class="text-end"><input id="tb2_col1_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="executor_avg[]" placeholder="00"></td>
                                            <td class="text-end"><input id="tb2_col2_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="executor_avg[]" placeholder="00"></td>
                                            <td class="text-end"><input id="tb2_col3_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="executor_avg[]" placeholder="00"></td>
                                            <td class="text-end"><input id="tb2_col4_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="executor_avg[]" placeholder="00"></td>

                                        </tr>
                                        <tr>
                                            <td><span><b>Candidate Rank:</b></span></td>
                                            <td class="text-end "><input
                                                    class="tb2_rank text-end form-control bg-white" readonly
                                                    type="text" name="executor_rank[]" placeholder="00"
                                                    id="executor_rank_1"></td>
                                            <td class="text-end "><input
                                                    class="tb2_rank text-end form-control bg-white" readonly
                                                    type="text" name="executor_rank[]" placeholder="00"
                                                    id="executor_rank_2"></td>
                                            <td class="text-end "><input
                                                    class="tb2_rank text-end form-control bg-white" readonly
                                                    type="text" name="executor_rank[]" placeholder="00"
                                                    id="executor_rank_3"></td>
                                            <td class="text-end "><input
                                                    class="tb2_rank text-end form-control bg-white" readonly
                                                    type="text" name="executor_rank[]" placeholder="00"
                                                    id="executor_rank_4"></td>

                                        </tr>
                                        <tr>
                                            <td>select a candidate as the Primary or Back-up #1 or
                                                Back-up #2...</td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="form-control executorDisable1" for="field"
                                                        id="executor_backup1" name="executor_backup[]"
                                                        onchange="executorValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary" >Primary</option>
                                                        <option value="backup1">Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="form-control executorDisable2" for="field"
                                                        id="executor_backup2" name="executor_backup[]"
                                                        onchange="executorValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary">Primary</option>
                                                        <option value="backup1" >Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="form-control executorDisable3" for="field"
                                                        id="executor_backup3" name="executor_backup[]"
                                                        onchange="executorValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary">Primary</option>
                                                        <option value="backup1">Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline">
                                                    <select class="form-control executorDisable4" for="field"
                                                        id="executor_backup4" name="executor_backup[]"
                                                        onchange="executorValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary">Primary</option>
                                                        <option value="backup1">Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-start">Special Terms/Conditions/Instructions </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control executorDisable1" rows="4" name="executor_terms_conditions[]"
                                                        id="executor_terms_conditions1"></textarea>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control executorDisable2" rows="4" name="executor_terms_conditions[]"
                                                        id="executor_terms_conditions2"></textarea>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control executorDisable3" rows="4" name="executor_terms_conditions[]"
                                                        id="executor_terms_conditions3"></textarea>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control executorDisable4" rows="4" name="executor_terms_conditions[]"
                                                        id="executor_terms_conditions4"></textarea>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="text-danger bolder text-center fw-bold fs-4 errorMsg"
                                    id="validationMessage1"></div>
                            </div>
                        </div>
                    </div>
                    <!--Executer  for sattler 2-->
                    <div class="healthcareSattlor2">
                        <div class="col-12 ">
                            <p class="navycolor"><b>EXECUTOR(s) - Co-Creator: </b><b
                                    class="dynamicSettlor2Name"></b>
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="32">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                </button>
                            </p>

                        </div>
                        <div class="col-12">
                            <p class=""> EXECUTOR(S)
                                A person(s) or third-party institution appointed to carry out the
                                terms of your will.</p>
                        </div>
                        <div class="col-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="text-start">Criteria For Selection</th>
                                                <th>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" name="executor2_name[]"
                                                            class="form-control executor2Name1 NameDataList"
                                                            placeholder="Enter Name Here"
                                                            oninput="NameDataList()"
                                                            list="NameDataList">
                                                        &nbsp;
                                                        <a class="mt-2" id="executor2_name_reverse_btn_1"><i
                                                                class="fa fa-repeat text-white"></i></a>
                                                        <datalist id="NameDataList">

                                                        </datalist>
                                                    </div>
                                                </th>
                                                <th>
                                                    <div for="field" class="input-group input-group-outline">
                                                        <input type="text" name="executor2_name[]"
                                                            class="form-control executor2Name2 NameDataList"
                                                            placeholder="Enter Name Here"
                                                            oninput="NameDataList()"
                                                            list="NameDataList">
                                                        &nbsp;
                                                        <a class="mt-2" id="executor2_name_reverse_btn_2"><i
                                                                class="fa fa-repeat text-white"></i></a>
                                                        <datalist id="NameDataList">

                                                        </datalist>
                                                    </div>
                                                </th>
                                                <th>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" class="form-control executor2Name3 NameDataList"
                                                            name="executor2_name[]"
                                                            placeholder="Enter Name Here"
                                                            oninput="NameDataList()"
                                                            list="NameDataList">
                                                        &nbsp;
                                                        <a class="mt-2" id="executor2_name_reverse_btn_3"><i
                                                                class="fa fa-repeat text-white"></i></a>
                                                        <datalist id="NameDataList">

                                                        </datalist>
                                                    </div>
                                                </th>
                                                <th>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" class="form-control executor2Name4 NameDataList"
                                                            name="executor2_name[]"
                                                            placeholder="Enter Name Here"
                                                            oninput="NameDataList()"
                                                            list="NameDataList">
                                                        &nbsp;
                                                        <a class="mt-2" id="executor2_name_reverse_btn_4"><i
                                                                class="fa fa-repeat text-white"></i></a>
                                                        <datalist id="NameDataList">

                                                        </datalist>
                                                    </div>
                                                </th>
                                            </tr>

                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-start">Executor(s) Address</td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" name="executor2_address[]"
                                                            class="form-control executor2Disable1 usersAddressList"
                                                            placeholder="Mailing Address"
                                                            id="executor2_address1"
                                                            oninput="backupUsersAddressList()"
                                                            list="backupUsersAddressList">
                                                        <datalist id="backupUsersAddressList">

                                                        </datalist>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" name="executor2_address[]"
                                                            class="form-control executor2Disable2 usersAddressList"
                                                            placeholder="Mailing Address"
                                                            id="executor2_address2"
                                                            oninput="backupUsersAddressList()"
                                                            list="backupUsersAddressList">
                                                        <datalist id="backupUsersAddressList">

                                                        </datalist>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" class="form-control executor2Disable3 usersAddressList"
                                                            placeholder="Mailing Address"
                                                            name="executor2_address[]" id="executor2_address3"
                                                            oninput="backupUsersAddressList()"
                                                            list="backupUsersAddressList">
                                                        <datalist id="backupUsersAddressList">

                                                        </datalist>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" class="form-control executor2Disable4 usersAddressList"
                                                            placeholder="Mailing Address"
                                                            name="executor2_address[]" id="executor2_address4"
                                                            oninput="backupUsersAddressList()"
                                                            list="backupUsersAddressList">
                                                        <datalist id="backupUsersAddressList">

                                                        </datalist>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Health, Age or Availability In the Future
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="50">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col1 form-control executor2Disable1"
                                                            onchange="tb8_col(this)" data-type="tb8_col1"
                                                            name="executor2_health_availability[]" for="field"
                                                            id="executor2_health_availability1">
                                                            <option value="" disabled selected></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col2 form-control executor2Disable2"
                                                            onchange="tb8_col(this)" data-type="tb8_col2"
                                                            name="executor2_health_availability[]" for="field"
                                                            id="executor2_health_availability2">
                                                            <option value="" disabled selected></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col3 form-control executor2Disable3"
                                                            onchange="tb8_col(this)" data-type="tb8_col3"
                                                            name="executor2_health_availability[]" for="field"
                                                            id="executor2_health_availability3">
                                                            <option value="" disabled selected></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col4 form-control executor2Disable4"
                                                            onchange="tb8_col(this)" data-type="tb8_col4"
                                                            name="executor2_health_availability[]" for="field"
                                                            id="executor2_health_availability4">
                                                            <option value="" disabled selected></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>


                                            </tr>
                                            <tr>
                                                <td>Flexible Schedule
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="51">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col1 form-control executor2Disable1"
                                                            onchange="tb8_col(this)" data-type="tb8_col1"
                                                            name="executor2_schedule[]" for="field"
                                                            id="executor2_schedule1">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col2 form-control executor2Disable2"
                                                            onchange="tb8_col(this)" data-type="tb8_col2"
                                                            name="executor2_schedule[]" for="field"
                                                            id="executor2_schedule2">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col3 form-control executor2Disable3"
                                                            onchange="tb8_col(this)" data-type="tb8_col3"
                                                            name="executor2_schedule[]" for="field"
                                                            id="executor2_schedule3">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col4 form-control executor2Disable4"
                                                            onchange="tb8_col(this)" data-type="tb8_col4"
                                                            name="executor2_schedule[]" for="field"
                                                            id="executor2_schedule4">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Location
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="52">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col1 form-control executor2Disable1"
                                                            onchange="tb8_col(this)" data-type="tb8_col1"
                                                            name="executor2_location[]" for="field"
                                                            id="executor2_location1">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col2 form-control executor2Disable2"
                                                            onchange="tb8_col(this)" data-type="tb8_col2"
                                                            name="executor2_location[]" for="field"
                                                            id="executor2_location2">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col3 form-control executor2Disable3"
                                                            onchange="tb8_col(this)" data-type="tb8_col3"
                                                            name="executor2_location[]" for="field"
                                                            id="executor2_location3">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col4 form-control executor2Disable4"
                                                            onchange="tb8_col(this)" data-type="tb8_col4"
                                                            name="executor2_location[]" for="field"
                                                            id="executor2_location4">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Objectivity
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                        id="" data-id="31">
                                                        <i class="fa fa-question-circle fs-5"
                                                            aria-hidden="true"></i>
                                                    </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col1 form-control executor2Disable1"
                                                            onchange="tb8_col(this)" data-type="tb8_col1"
                                                            name="executor2_objectivity[]" for="field"
                                                            id="executor2_objectivity1">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col2 form-control executor2Disable2"
                                                            onchange="tb8_col(this)" data-type="tb8_col2"
                                                            name="executor2_objectivity[]" for="field"
                                                            id="executor2_objectivity2">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col3 form-control executor2Disable3"
                                                            onchange="tb8_col(this)" data-type="tb8_col3"
                                                            name="executor2_objectivity[]" for="field"
                                                            id="executor2_objectivity3">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col4 form-control executor2Disable4"
                                                            onchange="tb8_col(this)" data-type="tb8_col4"
                                                            name="executor2_objectivity[]" for="field"
                                                            id="executor2_objectivity4">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Understands My Heart
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="53">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col1 form-control executor2Disable1"
                                                            onchange="tb8_col(this)" data-type="tb8_col1"
                                                            name="executor2_my_heart[]" for="field"
                                                            id="executor2_my_heart1">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col2 form-control executor2Disable2"
                                                            onchange="tb8_col(this)" data-type="tb8_col2"
                                                            name="executor2_my_heart[]" for="field"
                                                            id="executor2_my_heart2">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col3 form-control executor2Disable3"
                                                            onchange="tb8_col(this)" data-type="tb8_col3"
                                                            name="executor2_my_heart[]" for="field"
                                                            id="executor2_my_heart3">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col4 form-control executor2Disable4"
                                                            onchange="tb8_col(this)" data-type="tb8_col4"
                                                            name="executor2_my_heart[]" for="field"
                                                            id="executor2_my_heart4">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Relevant Professional Expertise/Aptitudes
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="54">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col1 form-control executor2Disable1"
                                                            onchange="tb8_col(this)" data-type="tb8_col1"
                                                            name="executor2_experties[]" for="field"
                                                            id="executor2_experties1">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col2 form-control executor2Disable2"
                                                            onchange="tb8_col(this)" data-type="tb8_col2"
                                                            name="executor2_experties[]" for="field"
                                                            id="executor2_experties2">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col3 form-control executor2Disable3"
                                                            onchange="tb8_col(this)" data-type="tb8_col3"
                                                            name="executor2_experties[]" for="field"
                                                            id="executor2_experties3">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col4 form-control executor2Disable4"
                                                            onchange="tb8_col(this)" data-type="tb8_col4"
                                                            name="executor2_experties[]" for="field"
                                                            id="executor2_experties4">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Financial Intelligence & Decision-Making
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="55">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col1 form-control executor2Disable1"
                                                            onchange="tb8_col(this)" data-type="tb8_col1"
                                                            name="executor2_decision_making[]" for="field"
                                                            id="executor2_decision_making1">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col2 form-control executor2Disable2"
                                                            onchange="tb8_col(this)" data-type="tb8_col2"
                                                            name="executor2_decision_making[]" for="field"
                                                            id="executor2_decision_making2">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col3 form-control executor2Disable3"
                                                            onchange="tb8_col(this)" data-type="tb8_col3"
                                                            name="executor2_decision_making[]" for="field"
                                                            id="executor2_decision_making3">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb8_col4 form-control executor2Disable4"
                                                            onchange="tb8_col(this)" data-type="tb8_col4"
                                                            name="executor2_decision_making[]" for="field"
                                                            id="executor2_decision_making4">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                            </tr>
                                            <tr>
                                                <td><span><b>Average Score:</b></span></td>
                                                <td class="text-end"><input id="tb8_col1_avg"
                                                        class="text-end  form-control bg-white" readonly
                                                        type="text" name="executor2_avg[]" placeholder="00">
                                                </td>
                                                <td class="text-end"><input id="tb8_col2_avg"
                                                        class="text-end  form-control bg-white" readonly
                                                        type="text" name="executor2_avg[]" placeholder="00">
                                                </td>
                                                <td class="text-end"><input id="tb8_col3_avg"
                                                        class="text-end  form-control bg-white" readonly
                                                        type="text" name="executor2_avg[]" placeholder="00">
                                                </td>
                                                <td class="text-end"><input id="tb8_col4_avg"
                                                        class="text-end  form-control bg-white" readonly
                                                        type="text" name="executor2_avg[]" placeholder="00">
                                                </td>

                                            </tr>
                                            <tr>
                                                <td><span><b>Candidate Rank:</b></span></td>
                                                <td class="text-end "><input
                                                        class="tb8_rank text-end form-control bg-white" readonly
                                                        type="text" name="executor2_rank[]" placeholder="00"
                                                        id="executor2_rank_1"></td>
                                                <td class="text-end "><input
                                                        class="tb8_rank text-end form-control bg-white" readonly
                                                        type="text" name="executor2_rank[]" placeholder="00"
                                                        id="executor2_rank_2"></td>
                                                <td class="text-end "><input
                                                        class="tb8_rank text-end form-control bg-white" readonly
                                                        type="text" name="executor2_rank[]" placeholder="00"
                                                        id="executor2_rank_3"></td>
                                                <td class="text-end "><input
                                                        class="tb8_rank text-end form-control bg-white" readonly
                                                        type="text" name="executor2_rank[]" placeholder="00"
                                                        id="executor2_rank_4"></td>

                                            </tr>
                                            <tr>
                                                <td>select a candidate as the Primary or Back-up #1 or
                                                    Back-up #2...</td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="form-control executor2Disable1"
                                                            for="field" id="executor2_backup1"
                                                            name="executor2_backup[]"
                                                            onchange="executor2ValidateDropdowns()">
                                                            <option value="" disabled selected>
                                                            </option>
                                                            <option value="primary" >Primary</option>
                                                            <option value="backup1">Back-up #1
                                                            </option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="form-control executor2Disable2"
                                                            for="field" id="executor2_backup2"
                                                            name="executor2_backup[]"
                                                            onchange="executor2ValidateDropdowns()">
                                                            <option value="" disabled selected>
                                                            </option>
                                                            <option value="primary">Primary</option>
                                                            <option value="backup1" >Back-up #1
                                                            </option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="form-control executor2Disable3"
                                                            for="field" id="executor2_backup3"
                                                            name="executor2_backup[]"
                                                            onchange="executor2ValidateDropdowns()">
                                                            <option value="" disabled selected>
                                                            </option>
                                                            <option value="primary">Primary</option>
                                                            <option value="backup1">Back-up #1
                                                            </option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline">
                                                        <select class="form-control executor2Disable4"
                                                            for="field" id="executor2_backup4"
                                                            name="executor2_backup[]"
                                                            onchange="executor2ValidateDropdowns()">
                                                            <option value="" disabled selected>
                                                            </option>
                                                            <option value="primary">Primary</option>
                                                            <option value="backup1">Back-up #1
                                                            </option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-start">Special Terms/Conditions/Instructions </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <textarea class="form-control executor2Disable1" rows="4" name="executor2_terms_conditions[]"
                                                            id="executor2_terms_conditions1"></textarea>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <textarea class="form-control executor2Disable2" rows="4" name="executor2_terms_conditions[]"
                                                            id="executor2_terms_conditions2"></textarea>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <textarea class="form-control executor2Disable3" rows="4" name="executor2_terms_conditions[]"
                                                            id="executor2_terms_conditions3"></textarea>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <textarea class="form-control executor2Disable4" rows="4" name="executor2_terms_conditions[]"
                                                            id="executor2_terms_conditions4"></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="text-danger bolder text-center fw-bold fs-4 errorMsg"
                                        id="validationMessage2"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <p class="text-center  px-5">
                                <hr style="border-top: dotted 2px;" />
                            </p>
                        </div>
                    </div>
                    <div class="col-12 ">
                        <p class="navycolor"><b>GUARDIAN(S)</b>
                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                data-id="33">
                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                            </button>
                        </p>

                    </div>
                    <div class="col-12">
                        <p class="">
                            GUARDIAN(S)
                            An person(s) you trust to care for your minor child(ren) in the
                            event both parents die before the child(ren) reach(es) the age of
                            majority. </p>
                        </p>
                    </div>
                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-start">Criteria For Selection</th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="guardian_name[]"
                                                        class="form-control guardianName1 NameDataList"
                                                        placeholder="Enter Name Here"
                                                        oninput="NameDataList()"
                                                        list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="guardian_name_reverse_btn_1"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                    <datalist id="NameDataList">

                                                    </datalist>
                                                </div>
                                            </th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="guardian_name[]"
                                                        class="form-control guardianName2 NameDataList"
                                                        placeholder="Enter Name Here"
                                                        oninput="NameDataList()"
                                                        list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="guardian_name_reverse_btn_2"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                    <datalist id="NameDataList">

                                                    </datalist>
                                                </div>
                                            </th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control guardianName3 NameDataList"
                                                        name="guardian_name[]" placeholder="Enter Name Here"
                                                        oninput="NameDataList()"
                                                        list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="guardian_name_reverse_btn_3"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                    <datalist id="NameDataList">

                                                    </datalist>
                                                </div>
                                            </th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control guardianName4 NameDataList"
                                                        name="guardian_name[]" placeholder="Enter Name Here"
                                                        oninput="NameDataList()"
                                                        list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="guardian_name_reverse_btn_4"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                    <datalist id="NameDataList">

                                                    </datalist>
                                                </div>
                                            </th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-start">Guardian(s) Address</td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="guardian_address[]"
                                                        class="form-control guardianDisable1 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        id="guardian_address1"  oninput="backupUsersAddressList()"
                                                        list="backupUsersAddressList">
                                                    <datalist id="backupUsersAddressList">

                                                    </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="guardian_address[]"
                                                        class="form-control guardianDisable2 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        id="guardian_address2"  oninput="backupUsersAddressList()"
                                                        list="backupUsersAddressList">
                                                    <datalist id="backupUsersAddressList">

                                                    </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control guardianDisable3 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        name="guardian_address[]" id="guardian_address3"
                                                         oninput="backupUsersAddressList()"
                                                        list="backupUsersAddressList">
                                                    <datalist id="backupUsersAddressList">

                                                    </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control guardianDisable4 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        name="guardian_address[]" id="guardian_address4"
                                                         oninput="backupUsersAddressList()"
                                                        list="backupUsersAddressList">
                                                    <datalist id="backupUsersAddressList">

                                                    </datalist>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Love for the child(ren) as their own
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="56">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col1 form-control guardianDisable1"
                                                        onchange="tb3_col(this)" data-type="tb3_col1"
                                                        name="guardian_child_love[]" for="field"
                                                        id="guardian_child_love1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col2 form-control guardianDisable2"
                                                        onchange="tb3_col(this)" data-type="tb3_col2"
                                                        name="guardian_child_love[]" for="field"
                                                        id="guardian_child_love2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col3 form-control guardianDisable3"
                                                        onchange="tb3_col(this)" data-type="tb3_col3"
                                                        name="guardian_child_love[]" for="field"
                                                        id="guardian_child_love3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col4 form-control guardianDisable4"
                                                        onchange="tb3_col(this)" data-type="tb3_col4"
                                                        name="guardian_child_love[]" for="field"
                                                        id="guardian_child_love4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Shared Values, Lifestyle and Parenting
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="57">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col1 form-control guardianDisable1"
                                                        onchange="tb3_col(this)" data-type="tb3_col1"
                                                        name="guardian_lifestyle[]" for="field"
                                                        id="guardian_lifestyle1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col2 form-control guardianDisable2"
                                                        onchange="tb3_col(this)" data-type="tb3_col2"
                                                        name="guardian_lifestyle[]" for="field"
                                                        id="guardian_lifestyle2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col3 form-control guardianDisable3"
                                                        onchange="tb3_col(this)" data-type="tb3_col3"
                                                        name="guardian_lifestyle[]" for="field"
                                                        id="guardian_lifestyle3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col4 form-control guardianDisable4"
                                                        onchange="tb3_col(this)" data-type="tb3_col4"
                                                        name="guardian_lifestyle[]" for="field"
                                                        id="guardian_lifestyle4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Age & Health
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="58">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col1 form-control guardianDisable1"
                                                        onchange="tb3_col(this)" data-type="tb3_col1"
                                                        name="guardian_health[]" for="field"
                                                        id="guardian_health1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col2 form-control guardianDisable2"
                                                        onchange="tb3_col(this)" data-type="tb3_col2"
                                                        name="guardian_health[]" for="field"
                                                        id="guardian_health2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col3 form-control guardianDisable3"
                                                        onchange="tb3_col(this)" data-type="tb3_col3"
                                                        name="guardian_health[]" for="field"
                                                        id="guardian_health3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col4 form-control guardianDisable4"
                                                        onchange="tb3_col(this)" data-type="tb3_col4"
                                                        name="guardian_health[]" for="field"
                                                        id="guardian_health4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Stable, Protective Environment
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="59">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col1 form-control guardianDisable1"
                                                        onchange="tb3_col(this)" data-type="tb3_col1"
                                                        name="guardian_environment[]" for="field"
                                                        id="guardian_environment1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col2 form-control guardianDisable2"
                                                        onchange="tb3_col(this)" data-type="tb3_col2"
                                                        name="guardian_environment[]" for="field"
                                                        id="guardian_environment2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col3 form-control guardianDisable3"
                                                        onchange="tb3_col(this)" data-type="tb3_col3"
                                                        name="guardian_environment[]" for="field"
                                                        id="guardian_environment3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col4 form-control guardianDisable4"
                                                        onchange="tb3_col(this)" data-type="tb3_col4"
                                                        name="guardian_environment[]" for="field"
                                                        id="guardian_environment4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Financial Responsibility & Trustworthiness
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="60">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col1 form-control guardianDisable1"
                                                        onchange="tb3_col(this)" data-type="tb3_col1"
                                                        name="guardian_trustworthiness[]" for="field"
                                                        id="guardian_trustworthiness1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col2 form-control guardianDisable2"
                                                        onchange="tb3_col(this)"
                                                        data-type="tb3_col2"name="guardian_trustworthiness[]"
                                                        for="field" id="guardian_trustworthiness2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col3 form-control guardianDisable3"
                                                        onchange="tb3_col(this)"
                                                        data-type="tb3_col3"name="guardian_trustworthiness[]"
                                                        for="field" id="guardian_trustworthiness3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col4 form-control guardianDisable4"
                                                        onchange="tb3_col(this)"
                                                        data-type="tb3_col4"name="guardian_trustworthiness[]"
                                                        for="field" id="guardian_trustworthiness4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Location
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="61">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col1 form-control guardianDisable1"
                                                        onchange="tb3_col(this)" data-type="tb3_col1"
                                                        name="guardian_location[]" for="field"
                                                        id="guardian_location1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col2 form-control guardianDisable2"
                                                        onchange="tb3_col(this)" data-type="tb3_col2"
                                                        name="guardian_location[]" for="field"
                                                        id="guardian_location2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col3 form-control guardianDisable3"
                                                        onchange="tb3_col(this)" data-type="tb3_col3"
                                                        name="guardian_location[]" for="field"
                                                        id="guardian_location3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col4 form-control guardianDisable4"
                                                        onchange="tb3_col(this)" data-type="tb3_col4"
                                                        name="guardian_location[]" for="field"
                                                        id="guardian_location4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Ability to provide time and attention
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="62">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col1 form-control guardianDisable1"
                                                        onchange="tb3_col(this)" data-type="tb3_col1"
                                                        name="guardian_attention[]" for="field"
                                                        id="guardian_attention1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col2 form-control guardianDisable2"
                                                        onchange="tb3_col(this)" data-type="tb3_col2"
                                                        name="guardian_attention[]" for="field"
                                                        id="guardian_attention2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col3 form-control guardianDisable3"
                                                        onchange="tb3_col(this)" data-type="tb3_col3"
                                                        name="guardian_attention[]" for="field"
                                                        id="guardian_attention3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col4 form-control guardianDisable4"
                                                        onchange="tb3_col(this)" data-type="tb3_col4"
                                                        name="guardian_attention[]" for="field"
                                                        id="guardian_attention4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Household/Family Dynamic
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="63">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col1 form-control guardianDisable1"
                                                        onchange="tb3_col(this)" data-type="tb3_col1"
                                                        name="guardian_love[]" for="field"
                                                        id="guardian_rolemodel1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col2 form-control guardianDisable2"
                                                        onchange="tb3_col(this)" data-type="tb3_col2"
                                                        name="guardian_love[]" for="field"
                                                        id="guardian_rolemodel2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col3 form-control guardianDisable3"
                                                        onchange="tb3_col(this)" data-type="tb3_col3"
                                                        name="guardian_love[]" for="field"
                                                        id="guardian_rolemodel3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb3_col4 form-control guardianDisable4"
                                                        onchange="tb3_col(this)" data-type="tb3_col4"
                                                        name="guardian_love[]" for="field"
                                                        id="guardian_rolemodel4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><span><b>Average Score:</b></span></td>
                                            <td class="text-end"><input id="tb3_col1_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="guardian_avg[]" placeholder="00"></td>
                                            <td class="text-end"><input id="tb3_col2_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="guardian_avg[]" placeholder="00"></td>
                                            <td class="text-end"><input id="tb3_col3_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="guardian_avg[]" placeholder="00"></td>
                                            <td class="text-end"><input id="tb3_col4_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="guardian_avg[]" placeholder="00"></td>
                                        </tr>
                                        <tr>
                                            <td><span><b>Candidate Rank:</b></span></td>
                                            <td class="text-end "><input
                                                    class="tb3_rank text-end form-control bg-white" readonly
                                                    type="text" name="guardian_rank[]" placeholder="00"
                                                    id="guardian_rank1"></td>
                                            <td class="text-end "><input
                                                    class="tb3_rank text-end form-control bg-white" readonly
                                                    type="text" name="guardian_rank[]" placeholder="00"
                                                    id="guardian_rank2"></td>
                                            <td class="text-end "><input
                                                    class="tb3_rank text-end form-control bg-white" readonly
                                                    type="text" name="guardian_rank[]" placeholder="00"
                                                    id="guardian_rank3"></td>
                                            <td class="text-end "><input
                                                    class="tb3_rank text-end form-control bg-white" readonly
                                                    type="text" name="guardian_rank[]" placeholder="00"
                                                    id="guardian_rank4"></td>
                                        </tr>
                                        <tr>
                                            <td>select a candidate as the Primary or Back-up #1 or
                                                Back-up #2...</td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="form-control guardianDisable1" for="field"
                                                        id="guardian_backup1" name="guardian_backup[]"
                                                        onchange="guardianValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary" >Primary</option>
                                                        <option value="backup1">Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="form-control guardianDisable2" for="field"
                                                            id="guardian_backup2" name="guardian_backup[]"
                                                            onchange="guardianValidateDropdowns()">
                                                            <option value="" disabled selected>
                                                            </option>
                                                            <option value="primary">Primary</option>
                                                            <option value="backup1" >Back-up #1
                                                            </option>

                                                        </select>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="form-control guardianDisable3" for="field"
                                                        id="guardian_backup3" name="guardian_backup[]"
                                                        onchange="guardianValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary">Primary</option>
                                                        <option value="backup1">Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="form-control guardianDisable4" for="field"
                                                        id="guardian_backup4" name="guardian_backup[]"
                                                        onchange="guardianValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary">Primary</option>
                                                        <option value="backup1">Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-start">Special Terms/Conditions/Instructions </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control guardianDisable1" rows="4" name="guardian_terms_conditions[]"
                                                        id="guardian_terms_conditions1"></textarea>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control guardianDisable2" rows="4" name="guardian_terms_conditions[]"
                                                        id="guardian_terms_conditions2"></textarea>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control guardianDisable3" rows="4" name="guardian_terms_conditions[]"
                                                        id="guardian_terms_conditions3"></textarea>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control guardianDisable4" rows="4" name="guardian_terms_conditions[]"
                                                        id="guardian_terms_conditions4"></textarea>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>

                                </table>
                                <div class="text-danger bolder text-center fw-bold fs-4 errorMsg"
                                    id="validationMessage3"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 ">
                        <p class="navycolor"><b>Agent(s) for Healthcare Decisions - Creator : </b><b
                                class="dynamicSettlor1Name"></b>
                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                data-id="34">
                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                            </button>
                        </p>

                    </div>
                    <div class="col-12">
                        <p class=""> Agent(s) for Healthcare Decisions -
                            A person(s) you trust to make decisions regarding your healthcare
                            for you if you are no longer capable of making those decisions for
                            yourself.
                        </p>
                    </div>
                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-start">Criteria For Selection</th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="healthcare_agent_name[]"
                                                        class="form-control healthcareName1 NameDataList"
                                                        placeholder="Enter Name Here"
                                                        oninput="NameDataList()"
                                                        list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="healthcare_agent_name_reverse_btn_1"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                    <datalist id="NameDataList">
                                                    </datalist>
                                                </div>
                                            </th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="healthcare_agent_name[]"
                                                        class="form-control healthcareName2 NameDataList"
                                                        placeholder="Enter Name Here"
                                                        oninput="NameDataList()"
                                                        list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="healthcare_agent_name_reverse_btn_2"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                    <datalist id="NameDataList">
                                                    </datalist>
                                                </div>
                                            </th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control healthcareName3 NameDataList"
                                                        name="healthcare_agent_name[]"
                                                        placeholder="Enter Name Here"
                                                        oninput="NameDataList()"
                                                        list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="healthcare_agent_name_reverse_btn_3"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                    <datalist id="NameDataList">
                                                    </datalist>
                                                </div>
                                            </th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control healthcareName4 NameDataList"
                                                        name="healthcare_agent_name[]"
                                                        placeholder="Enter Name Here"
                                                        oninput="NameDataList()"
                                                        list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="healthcare_agent_name_reverse_btn_4"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                    <datalist id="NameDataList">
                                                    </datalist>
                                                </div>
                                            </th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-start">Healthcare Agent(S) Address</td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="healthcare_agent_address[]"
                                                        class="form-control healthcareDisable1 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        id="healthcare_agent_address1"
                                                         oninput="backupUsersAddressList()"
                                                        list="backupUsersAddressList">
                                                    <datalist id="backupUsersAddressList">
                                                    </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="healthcare_agent_address[]"
                                                        class="form-control healthcareDisable2 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        id="healthcare_agent_address2"
                                                         oninput="backupUsersAddressList()"
                                                        list="backupUsersAddressList">
                                                    <datalist id="backupUsersAddressList">
                                                    </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control healthcareDisable3 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        name="healthcare_agent_address[]"
                                                        id="healthcare_agent_address3"
                                                         oninput="backupUsersAddressList()"
                                                        list="backupUsersAddressList">
                                                    <datalist id="backupUsersAddressList">
                                                    </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control healthcareDisable4 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        name="healthcare_agent_address[]"
                                                        id="healthcare_agent_address4"
                                                         oninput="backupUsersAddressList()"
                                                        list="backupUsersAddressList">
                                                    <datalist id="backupUsersAddressList">
                                                    </datalist>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-start">Healthcare Agent(S) Home Telephone Number</td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="healthcare_agent_telephone[]"
                                                        class="form-control healthcareDisable1 usersTelephoneList"
                                                        placeholder=" (123) 345-6789"
                                                        id="healthcare_agent_telephone1"
                                                        oninput="backupUsersTelephoneList()"
                                                        list="backupUsersTelephoneList">
                                                    <datalist id="backupUsersTelephoneList">
                                                    </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="healthcare_agent_telephone[]"
                                                        class="form-control healthcareDisable2 usersTelephoneList"
                                                        placeholder=" (123) 345-6789"
                                                        id="healthcare_agent_telephone2"
                                                        oninput="backupUsersTelephoneList()"
                                                        list="backupUsersTelephoneList">
                                                    <datalist id="backupUsersTelephoneList">
                                                    </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control healthcareDisable3 usersTelephoneList"
                                                        placeholder=" (123) 345-6789"
                                                        name="healthcare_agent_telephone[]"
                                                        id="healthcare_agent_telephone3"
                                                        oninput="backupUsersTelephoneList()"
                                                        list="backupUsersTelephoneList">
                                                    <datalist id="backupUsersTelephoneList">
                                                    </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control healthcareDisable4 usersTelephoneList"
                                                        placeholder=" (123) 345-6789"
                                                        name="healthcare_agent_telephone[]"
                                                        id="healthcare_agent_telephone4"
                                                        oninput="backupUsersTelephoneList()"
                                                        list="backupUsersTelephoneList">
                                                    <datalist id="backupUsersTelephoneList">
                                                    </datalist>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-start">Healthcare Agent(S) Mobile Number</td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="healthcare_agent_mobile[]"
                                                        class="form-control healthcareDisable1 usersMobileList"
                                                        placeholder=" (123) 345-6789" id="healthcare_agent_mobile1"
                                                        oninput="backupUsersMobileList()"
                                                        list="backupUsersMobileList">
                                                    <datalist id="backupUsersMobileList">
                                                    </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="healthcare_agent_mobile[]"
                                                        class="form-control healthcareDisable2 usersMobileList"
                                                        placeholder=" (123) 345-6789" id="healthcare_agent_mobile2"
                                                         oninput="backupUsersMobileList()"
                                                        list="backupUsersMobileList">
                                                    <datalist id="backupUsersMobileList">
                                                    </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control healthcareDisable3 usersMobileList"
                                                        placeholder=" (123) 345-6789"
                                                        name="healthcare_agent_mobile[]"
                                                        id="healthcare_agent_mobile3"
                                                         oninput="backupUsersMobileList()"
                                                        list="backupUsersMobileList">
                                                    <datalist id="backupUsersMobileList">
                                                    </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control healthcareDisable4 usersMobileList"
                                                        placeholder=" (123) 345-6789"
                                                        name="healthcare_agent_mobile[]"
                                                        id="healthcare_agent_mobile4"
                                                         oninput="backupUsersMobileList()"
                                                        list="backupUsersMobileList">
                                                    <datalist id="backupUsersMobileList">
                                                    </datalist>
                                                </div>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>Objectivity
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="31">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col1 form-control healthcareDisable1"
                                                        onchange="tb4_col(this)" data-type="tb4_col1"
                                                        name="healthcare_agent_objectivity[]" for="field"
                                                        id="healthcare_agent_objectivity1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col2 form-control healthcareDisable2"
                                                        onchange="tb4_col(this)" data-type="tb4_col2"
                                                        name="healthcare_agent_objectivity[]" for="field"
                                                        id="healthcare_agent_objectivity2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col3 form-control healthcareDisable3"
                                                        onchange="tb4_col(this)" data-type="tb4_col3"
                                                        name="healthcare_agent_objectivity[]" for="field"
                                                        id="healthcare_agent_objectivity3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col4 form-control healthcareDisable4"
                                                        onchange="tb4_col(this)" data-type="tb4_col4"
                                                        name="healthcare_agent_objectivity[]" for="field"
                                                        id="healthcare_agent_objectivity4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Emotional Control to Carry Out My Wishes
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="64">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col1 form-control healthcareDisable1"
                                                        onchange="tb4_col(this)" data-type="tb4_col1"
                                                        name="healthcare_agent_carry_wishes[]" for="field"
                                                        id="healthcare_agent_carry_wishes1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col2 form-control healthcareDisable2"
                                                        onchange="tb4_col(this)" data-type="tb4_col2"
                                                        name="healthcare_agent_carry_wishes[]" for="field"
                                                        id="healthcare_agent_carry_wishes2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col3 form-control healthcareDisable3"
                                                        onchange="tb4_col(this)" data-type="tb4_col3"
                                                        name="healthcare_agent_carry_wishes[]" for="field"
                                                        id="healthcare_agent_carry_wishes3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col4 form-control healthcareDisable4"
                                                        onchange="tb4_col(this)" data-type="tb4_col4"
                                                        name="healthcare_agent_carry_wishes[]" for="field"
                                                        id="healthcare_agent_carry_wishes4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Absence of Conflicts of Interest
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="65">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col1 form-control healthcareDisable1"
                                                        onchange="tb4_col(this)" data-type="tb4_col1"
                                                        name="healthcare_agent_conflict_interest[]" for="field"
                                                        id="healthcare_agent_conflict_interest1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col2 form-control healthcareDisable2"
                                                        onchange="tb4_col(this)" data-type="tb4_col2"
                                                        name="healthcare_agent_conflict_interest[]" for="field"
                                                        id="healthcare_agent_conflict_interest2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col3 form-control healthcareDisable3"
                                                        onchange="tb4_col(this)" data-type="tb4_col3"
                                                        name="healthcare_agent_conflict_interest[]" for="field"
                                                        id="healthcare_agent_conflict_interest3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col4 form-control healthcareDisable4"
                                                        onchange="tb4_col(this)" data-type="tb4_col4"
                                                        name="healthcare_agent_conflict_interest[]" for="field"
                                                        id="healthcare_agent_conflict_interest4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Love & Care For My Well-being
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="66">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col1 form-control healthcareDisable1"
                                                        onchange="tb4_col(this)" data-type="tb4_col1"
                                                        name="healthcare_agent_well_being[]" for="field"
                                                        id="healthcare_agent_well_being1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col2 form-control healthcareDisable2"
                                                        onchange="tb4_col(this)" data-type="tb4_col2"
                                                        name="healthcare_agent_well_being[]" for="field"
                                                        id="healthcare_agent_well_being2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col3 form-control healthcareDisable3"
                                                        onchange="tb4_col(this)" data-type="tb4_col3"
                                                        name="healthcare_agent_well_being[]" for="field"
                                                        id="healthcare_agent_well_being3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col4 form-control healthcareDisable4"
                                                        onchange="tb4_col(this)" data-type="tb4_col4"
                                                        name="healthcare_agent_well_being[]" for="field"
                                                        id="healthcare_agent_well_being4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Trustworthiness
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="67">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col1 form-control healthcareDisable1"
                                                        onchange="tb4_col(this)" data-type="tb4_col1"
                                                        name="healthcare_agent_trustworthiness[]" for="field"
                                                        id="healthcare_agent_trustworthiness1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col2 form-control healthcareDisable2"
                                                        onchange="tb4_col(this)" data-type="tb4_col2"
                                                        name="healthcare_agent_trustworthiness[]" for="field"
                                                        id="healthcare_agent_trustworthiness2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col3 form-control healthcareDisable3"
                                                        onchange="tb4_col(this)" data-type="tb4_col3"
                                                        name="healthcare_agent_trustworthiness[]" for="field"
                                                        id="healthcare_agent_trustworthiness3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col4 form-control healthcareDisable4"
                                                        onchange="tb4_col(this)" data-type="tb4_col4"
                                                        name="healthcare_agent_trustworthiness[]" for="field"
                                                        id="healthcare_agent_trustworthiness4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Location
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="68">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col1 form-control healthcareDisable1"
                                                        onchange="tb4_col(this)" data-type="tb4_col1"
                                                        name="healthcare_agent_rolemodel[]" for="field"
                                                        id="healthcare_agent_rolemodel1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col2 form-control healthcareDisable2"
                                                        onchange="tb4_col(this)" data-type="tb4_col2"
                                                        name="healthcare_agent_rolemodel[]" for="field"
                                                        id="healthcare_agent_rolemodel2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col3 form-control healthcareDisable3"
                                                        onchange="tb4_col(this)" data-type="tb4_col3"
                                                        name="healthcare_agent_rolemodel[]" for="field"
                                                        id="healthcare_agent_rolemodel3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb4_col4 form-control healthcareDisable4"
                                                        onchange="tb4_col(this)" data-type="tb4_col4"
                                                        name="healthcare_agent_rolemodel[]" for="field"
                                                        id="healthcare_agent_rolemodel4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><span><b>Average Score:</b></span></td>
                                            <td class="text-end"><input id="tb4_col1_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="healthcare_agent_avg[]" placeholder="00"
                                                    id="healthcare_agent_avg1"></td>
                                            <td class="text-end"><input id="tb4_col2_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="healthcare_agent_avg[]" placeholder="00"
                                                    id="healthcare_agent_avg2"></td>
                                            <td class="text-end"><input id="tb4_col3_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="healthcare_agent_avg[]" placeholder="00"
                                                    id="healthcare_agent_avg3"></td>
                                            <td class="text-end"><input id="tb4_col4_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="healthcare_agent_avg[]" placeholder="00"
                                                    id="healthcare_agent_avg4"></td>
                                        </tr>
                                        <tr>
                                            <td><span><b>Candidate Rank:</b></span></td>
                                            <td class="text-end "><input
                                                    class="tb4_rank text-end form-control bg-white" readonly
                                                    type="text" name="healthcare_agent_rank[]" placeholder="00"
                                                    id="healthcare_agent_rank1"></td>
                                            <td class="text-end "><input
                                                    class="tb4_rank text-end form-control bg-white" readonly
                                                    type="text" name="healthcare_agent_rank[]" placeholder="00"
                                                    id="healthcare_agent_rank2"></td>
                                            <td class="text-end "><input
                                                    class="tb4_rank text-end form-control bg-white" readonly
                                                    type="text" name="healthcare_agent_rank[]" placeholder="00"
                                                    id="healthcare_agent_rank3"></td>
                                            <td class="text-end "><input
                                                    class="tb4_rank text-end form-control bg-white" readonly
                                                    type="text" name="healthcare_agent_rank[]" placeholder="00"
                                                    id="healthcare_agent_rank4"></td>

                                        </tr>
                                        <tr>
                                            <td>select a candidate as the Primary or Back-up #1 or
                                                Back-up #2...</td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="form-control healthcareDisable1" for="field"
                                                        id="healthcare_agent_backup1"
                                                        name="healthcare_agent_backup[]"
                                                        onchange="healthcareValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary" >Primary</option>
                                                        <option value="backup1">Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="form-control healthcareDisable2" for="field"
                                                        id="healthcare_agent_backup2"
                                                        name="healthcare_agent_backup[]"
                                                        onchange="healthcareValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary">Primary</option>
                                                        <option value="backup1" >Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline">
                                                    <select class="form-control healthcareDisable3" for="field"
                                                        id="healthcare_agent_backup3"
                                                        name="healthcare_agent_backup[]"
                                                        onchange="healthcareValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary">Primary</option>
                                                        <option value="backup1">Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="form-control healthcareDisable4" for="field"
                                                        id="healthcare_agent_backup4"
                                                        name="healthcare_agent_backup[]"
                                                        onchange="healthcareValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary">Primary</option>
                                                        <option value="backup1">Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-start">Special Terms/Conditions/Instructions </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control healthcareDisable1" rows="4" name="healthcare_terms_conditions[]"
                                                        id="healthcare_terms_conditions1"></textarea>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control healthcareDisable2" rows="4" name="healthcare_terms_conditions[]"
                                                        id="healthcare_terms_conditions2"></textarea>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control healthcareDisable3" rows="4" name="healthcare_terms_conditions[]"
                                                        id="healthcare_terms_conditions3"></textarea>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control healthcareDisable4" rows="4" name="healthcare_terms_conditions[]"
                                                        id="healthcare_terms_conditions4"></textarea>
                                                </div>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                                <div class="text-danger bolder text-center fw-bold fs-4 errorMsg"
                                    id="validationMessage4"></div>
                            </div>
                        </div>
                    </div>

                    <!--HealthCare Agent for Sattlor 2-->
                    <div class="healthcareSattlor2">
                        <div class="col-12">
                            <p class="text-center  px-5">
                                <hr style="border-top: dotted 2px;" />
                            </p>
                        </div>
                        <div class="col-12 ">
                            <p class="navycolor"><b>Agent(s) for Healthcare Decisions - Co-Creator : </b><b
                                    class="dynamicSettlor2Name"></b>
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="34">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                </button>
                            </p>

                        </div>
                        <div class="col-12">
                            <p class=""> Agent(s) for Healthcare Decisions -
                                A person(s) you trust to make decisions regarding your healthcare
                                for you if you are no longer capable of making those decisions for
                                yourself.
                            </p>
                        </div>
                        <div class="col-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="text-start">Criteria For Selection</th>
                                                <th>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" name="healthcare_agent_name2[]"
                                                            class="form-control healthcare2Name1 NameDataList"
                                                            placeholder="Enter Name Here"
                                                            oninput="NameDataList()"
                                                            list="NameDataList">

                                                        &nbsp;
                                                        <a class="mt-2"
                                                            id="healthcare_agent_name2_reverse_btn_1"><i
                                                                class="fa fa-repeat text-white"></i></a>
                                                        <datalist id="NameDataList">
                                                        </datalist>
                                                    </div>
                                                </th>
                                                <th>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" name="healthcare_agent_name2[]"
                                                            class="form-control healthcare2Name2 NameDataList"
                                                            placeholder="Enter Name Here"
                                                            oninput="NameDataList()"
                                                            list="NameDataList">
                                                        &nbsp;
                                                        <a class="mt-2"
                                                            id="healthcare_agent_name2_reverse_btn_2"><i
                                                                class="fa fa-repeat text-white"></i></a>
                                                        <datalist id="NameDataList">
                                                        </datalist>
                                                    </div>
                                                </th>
                                                <th>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" class="form-control healthcare2Name3 NameDataList"
                                                            name="healthcare_agent_name2[]"
                                                            placeholder="Enter Name Here"
                                                            oninput="NameDataList()"
                                                            list="NameDataList">
                                                        &nbsp;
                                                        <a class="mt-2"
                                                            id="healthcare_agent_name2_reverse_btn_3"><i
                                                                class="fa fa-repeat text-white"></i></a>
                                                        <datalist id="NameDataList">
                                                        </datalist>
                                                    </div>
                                                </th>
                                                <th>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" class="form-control healthcare2Name4 NameDataList"
                                                            name="healthcare_agent_name2[]"
                                                            placeholder="Enter Name Here"
                                                            oninput="NameDataList()"
                                                            list="NameDataList">
                                                        &nbsp;
                                                        <a class="mt-2"
                                                            id="healthcare_agent_name2_reverse_btn_4"><i
                                                                class="fa fa-repeat text-white"></i></a>
                                                        <datalist id="NameDataList">
                                                        </datalist>
                                                    </div>
                                                </th>
                                            </tr>

                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-start">Healthcare Agent(S) Address</td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline">
                                                        <input type="text" name="healthcare_agent_address2[]"
                                                            class="form-control healthcare2Disable1 usersAddressList"
                                                            placeholder="Mailing Address"
                                                            id="healthcare_agent_address2_1"
                                                             oninput="backupUsersAddressList()"
                                                            list="backupUsersAddressList">
                                                        <datalist id="backupUsersAddressList">
                                                        </datalist>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" name="healthcare_agent_address2[]"
                                                            class="form-control healthcare2Disable2 usersAddressList"
                                                            placeholder="Mailing Address"
                                                            id="healthcare_agent_address2_2"
                                                             oninput="backupUsersAddressList()"
                                                            list="backupUsersAddressList">
                                                        <datalist id="backupUsersAddressList">
                                                        </datalist>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text"
                                                            class="form-control healthcare2Disable3 usersAddressList"
                                                            placeholder="Mailing Address"
                                                            name="healthcare_agent_address2[]"
                                                            id="healthcare_agent_address2_3"
                                                             oninput="backupUsersAddressList()"
                                                            list="backupUsersAddressList">
                                                        <datalist id="backupUsersAddressList">
                                                        </datalist>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text"
                                                            class="form-control healthcare2Disable4 usersAddressList"
                                                            placeholder="Mailing Address"
                                                            name="healthcare_agent_address2[]"id="healthcare_agent_address2_4"
                                                             oninput="backupUsersAddressList()"
                                                            list="backupUsersAddressList">
                                                        <datalist id="backupUsersAddressList">
                                                        </datalist>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-start">Healthcare Agent(S) Home Telephone Number</td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" name="healthcare_agent_telephone2[]"
                                                            class="form-control healthcare2Disable1 usersTelephoneList"
                                                            placeholder=" (123) 345-6789"
                                                            id="healthcare_agent_telephone2_1"
                                                            oninput="backupUsersTelephoneList()"
                                                            list="backupUsersTelephoneList">
                                                        <datalist id="backupUsersTelephoneList">
                                                        </datalist>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" name="healthcare_agent_telephone2[]"
                                                            class="form-control healthcare2Disable2 usersTelephoneList"
                                                            placeholder=" (123) 345-6789"
                                                            id="healthcare_agent_telephone2_2"
                                                            oninput="backupUsersTelephoneList()"
                                                            list="backupUsersTelephoneList">
                                                        <datalist id="backupUsersTelephoneList">
                                                        </datalist>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text"
                                                            class="form-control healthcare2Disable3 usersTelephoneList"
                                                            placeholder=" (123) 345-6789"
                                                            name="healthcare_agent_telephone2[]"
                                                            id="healthcare_agent_telephone2_3"
                                                            oninput="backupUsersTelephoneList()"
                                                            list="backupUsersTelephoneList">
                                                        <datalist id="backupUsersTelephoneList">
                                                        </datalist>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text"
                                                            class="form-control healthcare2Disable4 usersTelephoneList"
                                                            placeholder=" (123) 345-6789"
                                                            name="healthcare_agent_telephone2[]"
                                                            id="healthcare_agent_telephone2_4"
                                                            oninput="backupUsersTelephoneList()"
                                                            list="backupUsersTelephoneList">
                                                        <datalist id="backupUsersTelephoneList">
                                                        </datalist>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-start">Healthcare Agent(S) Mobile Number</td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" name="healthcare_agent_mobile2[]"
                                                            class="form-control healthcare2Disable1 usersMobileList"
                                                            placeholder=" (123) 345-6789"
                                                            id="healthcare_agent_mobile2_1"
                                                             oninput="backupUsersMobileList()"
                                                            list="backupUsersMobileList">
                                                        <datalist id="backupUsersMobileList">
                                                        </datalist>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" name="healthcare_agent_mobile2[]"
                                                            class="form-control healthcare2Disable2 usersMobileList"
                                                            placeholder=" (123) 345-6789"
                                                            id="healthcare_agent_mobile2_2"
                                                             oninput="backupUsersMobileList()"
                                                            list="backupUsersMobileList">
                                                        <datalist id="backupUsersMobileList">
                                                        </datalist>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text"
                                                            class="form-control healthcare2Disable3 usersMobileList"
                                                            placeholder=" (123) 345-6789"
                                                            name="healthcare_agent_mobile2[]"
                                                            id="healthcare_agent_mobile2_3"
                                                             oninput="backupUsersMobileList()"
                                                            list="backupUsersMobileList">
                                                        <datalist id="backupUsersMobileList">
                                                        </datalist>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text"
                                                            class="form-control healthcare2Disable4 usersMobileList"
                                                            placeholder=" (123) 345-6789"
                                                            name="healthcare_agent_mobile2[]"
                                                            id="healthcare_agent_mobile2_4"
                                                             oninput="backupUsersMobileList()"
                                                            list="backupUsersMobileList">
                                                        <datalist id="backupUsersMobileList">
                                                        </datalist>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>Objectivity
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                        id="" data-id="31">
                                                        <i class="fa fa-question-circle fs-5"
                                                            aria-hidden="true"></i>
                                                    </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col1 form-control healthcare2Disable1"
                                                            onchange="tb7_col(this)" data-type="tb7_col1"
                                                            name="healthcare_agent_objectivity2[]" for="field"
                                                            id="healthcare_agent_objectivity2_1">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col2 form-control healthcare2Disable2"
                                                            onchange="tb7_col(this)" data-type="tb7_col2"
                                                            name="healthcare_agent_objectivity2[]" for="field"
                                                            id="healthcare_agent_objectivity2_2">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col3 form-control healthcare2Disable3"
                                                            onchange="tb7_col(this)" data-type="tb7_col3"
                                                            name="healthcare_agent_objectivity2[]" for="field"
                                                            id="healthcare_agent_objectivity2_3">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col4 form-control healthcare2Disable4"
                                                            onchange="tb7_col(this)" data-type="tb7_col4"
                                                            name="healthcare_agent_objectivity2[]" for="field"
                                                            id="healthcare_agent_objectivity2_4">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Emotional Control to Carry Out My Wishes
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="64">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col1 form-control healthcare2Disable1"
                                                            onchange="tb7_col(this)" data-type="tb7_col1"
                                                            name="healthcare_agent_carry_wishes2[]" for="field"
                                                            id="healthcare_agent_carry_wishes2_1">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col2 form-control healthcare2Disable2"
                                                            onchange="tb7_col(this)" data-type="tb7_col2"
                                                            name="healthcare_agent_carry_wishes2[]" for="field"
                                                            id="healthcare_agent_carry_wishes2_2">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col3 form-control healthcare2Disable3"
                                                            onchange="tb7_col(this)" data-type="tb7_col3"
                                                            name="healthcare_agent_carry_wishes2[]" for="field"
                                                            id="healthcare_agent_carry_wishes2_3">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col4 form-control healthcare2Disable4"
                                                            onchange="tb7_col(this)" data-type="tb7_col4"
                                                            name="healthcare_agent_carry_wishes2[]" for="field"
                                                            id="healthcare_agent_carry_wishes2_4">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Absence of Conflicts of Interest
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="65">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col1 form-control healthcare2Disable1"
                                                            onchange="tb7_col(this)" data-type="tb7_col1"
                                                            name="healthcare_agent_conflict_interest2[]"
                                                            for="field"
                                                            id="healthcare_agent_conflict_interest2_1">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col2 form-control healthcare2Disable2"
                                                            onchange="tb7_col(this)" data-type="tb7_col2"
                                                            name="healthcare_agent_conflict_interest2[]"
                                                            for="field"
                                                            id="healthcare_agent_conflict_interest2_2">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col3 form-control healthcare2Disable3"
                                                            onchange="tb7_col(this)" data-type="tb7_col3"
                                                            name="healthcare_agent_conflict_interest2[]"
                                                            for="field"
                                                            id="healthcare_agent_conflict_interest2_3">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col4 form-control healthcare2Disable4"
                                                            onchange="tb7_col(this)" data-type="tb7_col4"
                                                            name="healthcare_agent_conflict_interest2[]"
                                                            for="field"
                                                            id="healthcare_agent_conflict_interest2_4">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Love & Care For My Well-being
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="66">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col1 form-control healthcare2Disable1"
                                                            onchange="tb7_col(this)" data-type="tb7_col1"
                                                            name="healthcare_agent_well_being2[]" for="field"
                                                            id="healthcare_agent_well_being2_1">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col2 form-control healthcare2Disable2"
                                                            onchange="tb7_col(this)" data-type="tb7_col2"
                                                            name="healthcare_agent_well_being2[]" for="field"
                                                            id="healthcare_agent_well_being2_2">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col3 form-control healthcare2Disable3"
                                                            onchange="tb7_col(this)" data-type="tb7_col3"
                                                            name="healthcare_agent_well_being2[]" for="field"
                                                            id="healthcare_agent_well_being2_3">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col4 form-control healthcare2Disable4"
                                                            onchange="tb7_col(this)" data-type="tb7_col4"
                                                            name="healthcare_agent_well_being2[]" for="field"
                                                            id="healthcare_agent_well_being2_4">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Trustworthiness
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="67">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col1 form-control healthcare2Disable1"
                                                            onchange="tb7_col(this)" data-type="tb7_col1"
                                                            name="healthcare_agent_trustworthiness2[]"
                                                            for="field" id="healthcare_agent_trustworthiness2_1">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col2 form-control healthcare2Disable2"
                                                            onchange="tb7_col(this)" data-type="tb7_col2"
                                                            name="healthcare_agent_trustworthiness2[]"
                                                            for="field" id="healthcare_agent_trustworthiness2_2">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col3 form-control healthcare2Disable3"
                                                            onchange="tb7_col(this)" data-type="tb7_col3"
                                                            name="healthcare_agent_trustworthiness2[]"
                                                            for="field" id="healthcare_agent_trustworthiness2_3">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col4 form-control healthcare2Disable4"
                                                            onchange="tb7_col(this)" data-type="tb7_col4"
                                                            name="healthcare_agent_trustworthiness2[]"
                                                            for="field" id="healthcare_agent_trustworthiness2_4">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Location
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="68">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col1 form-control healthcare2Disable1"
                                                            onchange="tb7_col(this)" data-type="tb7_col1"
                                                            name="healthcare_agent_rolemodel2[]" for="field"
                                                            id="healthcare_agent_rolemodel2_1">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col2 form-control healthcare2Disable2"
                                                            onchange="tb7_col(this)" data-type="tb7_col2"
                                                            name="healthcare_agent_rolemodel2[]" for="field"
                                                            id="healthcare_agent_rolemodel2_2">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col3 form-control healthcare2Disable3"
                                                            onchange="tb7_col(this)" data-type="tb7_col3"
                                                            name="healthcare_agent_rolemodel2[]" for="field"
                                                            id="healthcare_agent_rolemodel2_3">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb7_col4 form-control healthcare2Disable4"
                                                            onchange="tb7_col(this)" data-type="tb7_col4"
                                                            name="healthcare_agent_rolemodel2[]" for="field"
                                                            id="healthcare_agent_rolemodel2_4">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><span><b>Average Score:</b></span></td>
                                                <td class="text-end"><input id="tb7_col1_avg"
                                                        class="text-end  form-control bg-white" readonly
                                                        type="text" name="healthcare_agent_avg2[]"
                                                        placeholder="00"></td>
                                                <td class="text-end"><input id="tb7_col2_avg"
                                                        class="text-end  form-control bg-white" readonly
                                                        type="text" name="healthcare_agent_avg2[]"
                                                        placeholder="00"></td>
                                                <td class="text-end"><input id="tb7_col3_avg"
                                                        class="text-end  form-control bg-white" readonly
                                                        type="text" name="healthcare_agent_avg2[]"
                                                        placeholder="00"></td>
                                                <td class="text-end"><input id="tb7_col4_avg"
                                                        class="text-end  form-control bg-white" readonly
                                                        type="text" name="healthcare_agent_avg2[]"
                                                        placeholder="00"></td>
                                            </tr>
                                            <tr>
                                                <td><span><b>Candidate Rank:</b></span></td>
                                                <td class="text-end "><input
                                                        class="tb7_rank text-end form-control bg-white" readonly
                                                        type="text" name="healthcare_agent_rank2[]"
                                                        placeholder="00" id="healthcare_agent_rank2_1"></td>
                                                <td class="text-end "><input
                                                        class="tb7_rank text-end form-control bg-white" readonly
                                                        type="text" name="healthcare_agent_rank2[]"
                                                        placeholder="00" id="healthcare_agent_rank2_2"></td>
                                                <td class="text-end "><input
                                                        class="tb7_rank text-end form-control bg-white" readonly
                                                        type="text" name="healthcare_agent_rank2[]"
                                                        placeholder="00" id="healthcare_agent_rank2_3"></td>
                                                <td class="text-end "><input
                                                        class="tb7_rank text-end form-control bg-white" readonly
                                                        type="text" name="healthcare_agent_rank2[]"
                                                        placeholder="00" id="healthcare_agent_rank2_4"></td>

                                            </tr>
                                            <tr>
                                                <td>select a candidate as the Primary or Back-up #1 or
                                                    Back-up #2...</td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="form-control healthcare2Disable1"
                                                            for="field" id="healthcare_agent_backup2_1"
                                                            name="healthcare_agent_backup2[]"
                                                            onchange="healthcare2ValidateDropdowns()">
                                                            <option value="" disabled selected>
                                                            </option>
                                                            <option value="primary" >Primary</option>
                                                            <option value="backup1">Back-up #1
                                                            </option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="form-control healthcare2Disable2"
                                                            for="field" id="healthcare_agent_backup2_2"
                                                            name="healthcare_agent_backup2[]"
                                                            onchange="healthcare2ValidateDropdowns()">
                                                            <option value="" disabled selected>
                                                            </option>
                                                            <option value="primary">Primary</option>
                                                            <option value="backup1" >Back-up #1
                                                            </option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="form-control healthcare2Disable3"
                                                            for="field" id="healthcare_agent_backup2_3"
                                                            name="healthcare_agent_backup2[]"
                                                            onchange="healthcare2ValidateDropdowns()">
                                                            <option value="" disabled selected>
                                                            </option>
                                                            <option value="primary">Primary</option>
                                                            <option value="backup1">Back-up #1
                                                            </option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline">
                                                        <select class="form-control healthcare2Disable4"
                                                            for="field" id="healthcare_agent_backup2_4"
                                                            name="healthcare_agent_backup2[]"
                                                            onchange="healthcare2ValidateDropdowns()">
                                                            <option value="" disabled selected>
                                                            </option>
                                                            <option value="primary">Primary</option>
                                                            <option value="backup1">Back-up #1
                                                            </option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-start">Special Terms/Conditions/Instructions </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <textarea class="form-control healthcare2Disable1" rows="4" name="healthcare_terms_conditions2[]"
                                                            id="healthcare_terms_conditions2_1"></textarea>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <textarea class="form-control healthcare2Disable2" rows="4" name="healthcare_terms_conditions2[]"
                                                            id="healthcare_terms_conditions2_2"></textarea>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <textarea class="form-control healthcare2Disable3" rows="4" name="healthcare_terms_conditions2[]"
                                                            id="healthcare_terms_conditions2_3"></textarea>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <textarea class="form-control healthcare2Disable1" rows="4" name="healthcare_terms_conditions2[]"
                                                            id="healthcare_terms_conditions2_4"></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="text-danger bolder text-center fw-bold fs-4 errorMsg"
                                        id="validationMessage5"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Financial Agent for Satflor 1-->
                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 ">
                        <p class="navycolor"><b>Agent(s) for Financial Decisions - Creator: </b><b
                                class="dynamicSettlor1Name"></b>
                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                data-id="35">
                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                            </button>
                        </p>

                    </div>
                    <div class="col-12">
                        <p class="">
                            Agent(s) for Financial Decisions -
                            A person(s) you trust to make decisions regarding your finances for
                            you if you are no longer capable of making those decisions for
                            yourself.
                        </p>
                    </div>
                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-start">Criteria For Selection</th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline">
                                                    <input type="text" name="financial_agent_name[]"
                                                        class="form-control financialName1 NameDataList"
                                                        placeholder="Enter Name Here" oninput="NameDataList()" list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="financial_agent_name_reverse_btn_1"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                            <datalist id="NameDataList">
                                                            </datalist>
                                                </div>
                                            </th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline">
                                                    <input type="text" name="financial_agent_name[]"
                                                        class="form-control financialName2 NameDataList"
                                                        placeholder="Enter Name Here" oninput="NameDataList()" list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="financial_agent_name_reverse_btn_2"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                            <datalist id="NameDataList">
                                                            </datalist>
                                                </div>
                                            </th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline">
                                                    <input type="text" class="form-control financialName3 NameDataList"
                                                        name="financial_agent_name[]"
                                                        placeholder="Enter Name Here" oninput="NameDataList()" list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="financial_agent_name_reverse_btn_3"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                            <datalist id="NameDataList">
                                                            </datalist>
                                                </div>
                                            </th>
                                            <th>
                                                <div for="field" class="input-group input-group-outline">
                                                    <input type="text" class="form-control financialName4 NameDataList"
                                                        name="financial_agent_name[]"
                                                        placeholder="Enter Name Here" oninput="NameDataList()" list="NameDataList">
                                                    &nbsp;
                                                    <a class="mt-2" id="financial_agent_name_reverse_btn_4"><i
                                                            class="fa fa-repeat text-white"></i></a>
                                                            <datalist id="NameDataList">
                                                            </datalist>
                                                </div>
                                            </th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-start">Financial Agent(S) Address</td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="financial_agent_address[]"
                                                        class="form-control financialDisable1 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        id="financial_agent_address_1"  oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                                        <datalist id="backupUsersAddressList">
                                                        </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" name="financial_agent_address[]"
                                                        class="form-control financialDisable2 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        id="financial_agent_address_2"  oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                                        <datalist id="backupUsersAddressList">
                                                        </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control financialDisable3 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        name="financial_agent_address[]"
                                                        id="financial_agent_address_3"  oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                                        <datalist id="backupUsersAddressList">
                                                        </datalist>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <input type="text" class="form-control financialDisable4 usersAddressList"
                                                        placeholder="Mailing Address"
                                                        name="financial_agent_address[]"
                                                        id="financial_agent_address_4"  oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                                        <datalist id="backupUsersAddressList">
                                                        </datalist>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Health, Age or Availability In the Future
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="69">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col1 form-control financialDisable1"
                                                        onchange="tb5_col(this)" data-type="tb5_col1"
                                                        name="financial_agent_availability[]" for="field"
                                                        id="financial_agent_availability_1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col2 form-control financialDisable2"
                                                        onchange="tb5_col(this)" data-type="tb5_col2"
                                                        name="financial_agent_availability[]" for="field"
                                                        id="financial_agent_availability_2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col3 form-control financialDisable3"
                                                        onchange="tb5_col(this)" data-type="tb5_col3"
                                                        name="financial_agent_availability[]" for="field"
                                                        id="financial_agent_availability_3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col4 form-control financialDisable4"
                                                        onchange="tb5_col(this)" data-type="tb5_col4"
                                                        name="financial_agent_availability[]" for="field"
                                                        id="financial_agent_availability_4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Flexible Schedule
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="70">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col1 form-control financialDisable1"
                                                        onchange="tb5_col(this)" data-type="tb5_col1"
                                                        name="financial_agent_schedule[]" for="field"
                                                        id="financial_agent_schedule_1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col2 form-control financialDisable2"
                                                        onchange="tb5_col(this)" data-type="tb5_col2"
                                                        name="financial_agent_schedule[]" for="field"
                                                        id="financial_agent_schedule_2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col3 form-control financialDisable3"
                                                        onchange="tb5_col(this)" data-type="tb5_col3"
                                                        name="financial_agent_schedule[]" for="field"
                                                        id="financial_agent_schedule_3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col4 form-control financialDisable4"
                                                        onchange="tb5_col(this)" data-type="tb5_col4"
                                                        name="financial_agent_schedule[]" for="field"
                                                        id="financial_agent_schedule_4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Location
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="71">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col1 form-control financialDisable1"
                                                        onchange="tb5_col(this)" data-type="tb5_col1"
                                                        name="financial_agent_location[]" for="field"
                                                        id="financial_agent_location_1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col2 form-control financialDisable2"
                                                        onchange="tb5_col(this)" data-type="tb5_col2"
                                                        name="financial_agent_location[]" for="field"
                                                        id="financial_agent_location_2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col3 form-control financialDisable3"
                                                        onchange="tb5_col(this)" data-type="tb5_col3"
                                                        name="financial_agent_location[]" for="field"
                                                        id="financial_agent_location_3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col4 form-control financialDisable4"
                                                        onchange="tb5_col(this)" data-type="tb5_col4"
                                                        name="financial_agent_location[]" for="field"
                                                        id="financial_agent_location_4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Financial Intelligence & Decision-Making
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="72">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col1 form-control financialDisable1"
                                                        onchange="tb5_col(this)" data-type="tb5_col1"
                                                        name="financial_agent_decision_making[]" for="field"
                                                        id="financial_agent_decision_making_1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col2 form-control financialDisable2"
                                                        onchange="tb5_col(this)" data-type="tb5_col2"
                                                        name="financial_agent_decision_making[]" for="field"
                                                        id="financial_agent_decision_making_2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col3 form-control financialDisable3"
                                                        onchange="tb5_col(this)" data-type="tb5_col3"
                                                        name="financial_agent_decision_making[]" for="field"
                                                        id="financial_agent_decision_making_3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col4 form-control financialDisable4"
                                                        onchange="tb5_col(this)" data-type="tb5_col4"
                                                        name="financial_agent_decision_making[]" for="field"
                                                        id="financial_agent_decision_making_4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Relevant Professional Expertise/Aptitudes
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="73">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col1 form-control financialDisable1"
                                                        onchange="tb5_col(this)" data-type="tb5_col1"
                                                        name="financial_agent_expertise[]" for="field"
                                                        id="financial_agent_expertise_1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col2 form-control financialDisable2"
                                                        onchange="tb5_col(this)" data-type="tb5_col2"
                                                        name="financial_agent_expertise[]" for="field"
                                                        id="financial_agent_expertise_2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col3 form-control financialDisable3"
                                                        onchange="tb5_col(this)" data-type="tb5_col3"
                                                        name="financial_agent_expertise[]" for="field"
                                                        id="financial_agent_expertise_3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col4 form-control financialDisable4"
                                                        onchange="tb5_col(this)" data-type="tb5_col4"
                                                        name="financial_agent_expertise[]" for="field"
                                                        id="financial_agent_expertise_4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Financial Responsibility & Trustworthiness
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="74">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col1 form-control financialDisable1"
                                                        onchange="tb5_col(this)" data-type="tb5_col1"
                                                        name="financial_agent_trustworthiness[]" for="field"
                                                        id="financial_agent_trustworthiness_1">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>

                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col2 form-control financialDisable2"
                                                        onchange="tb5_col(this)" data-type="tb5_col2"
                                                        name="financial_agent_trustworthiness[]" for="field"
                                                        id="financial_agent_trustworthiness_2">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col3 form-control financialDisable3"
                                                        onchange="tb5_col(this)" data-type="tb5_col3"
                                                        name="financial_agent_trustworthiness[]" for="field"
                                                        id="financial_agent_trustworthiness_3">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="tb5_col4 form-control financialDisable4"
                                                        onchange="tb5_col(this)" data-type="tb5_col4"
                                                        name="financial_agent_trustworthiness[]" for="field"
                                                        id="financial_agent_trustworthiness_4">
                                                        <option value=""></option>
                                                        <option value="0">0</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><span><b>Average Score:</b></span></td>
                                            <td class="text-end"><input id="tb5_col1_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="financial_agent_avg[]" placeholder="00"></td>
                                            <td class="text-end"><input id="tb5_col2_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="financial_agent_avg[]" placeholder="00"></td>
                                            <td class="text-end"><input id="tb5_col3_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="financial_agent_avg[]" placeholder="00"></td>
                                            <td class="text-end"><input id="tb5_col4_avg"
                                                    class="text-end  form-control bg-white" readonly type="text"
                                                    name="financial_agent_avg[]" placeholder="00"></td>
                                        </tr>
                                        <tr>
                                            <td><span><b>Candidate Rank:</b></span></td>
                                            <td class="text-end "><input
                                                    class="tb5_rank text-end form-control bg-white" readonly
                                                    type="text" name="financial_agent_rank[]" placeholder="00"
                                                    id="financial_agent_rank_1"></td>
                                            <td class="text-end "><input
                                                    class="tb5_rank text-end form-control bg-white" readonly
                                                    type="text" name="financial_agent_rank[]" placeholder="00"
                                                    id="financial_agent_rank_2"></td>
                                            <td class="text-end "><input
                                                    class="tb5_rank text-end form-control bg-white" readonly
                                                    type="text" name="financial_agent_rank[]" placeholder="00"
                                                    id="financial_agent_rank_3"></td>
                                            <td class="text-end "><input
                                                    class="tb5_rank text-end form-control bg-white" readonly
                                                    type="text" name="financial_agent_rank[]" placeholder="00"
                                                    id="financial_agent_rank_4"></td>

                                        </tr>
                                        <tr>
                                            <td>select a candidate as the Primary or Back-up #1 or
                                                Back-up #2...</td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="form-control financialDisable1" for="field"
                                                        id="financial_agent_backup_1"
                                                        name="financial_agent_backup[]"
                                                        onchange="financialValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary" >Primary</option>
                                                        <option value="backup1">Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="form-control financialDisable2" for="field"
                                                        id="financial_agent_backup_2"
                                                        name="financial_agent_backup[]"
                                                        onchange="financialValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary">Primary</option>
                                                        <option value="backup1" >Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="form-control financialDisable3" for="field"
                                                        id="financial_agent_backup_3"
                                                        name="financial_agent_backup[]"
                                                        onchange="financialValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary">Primary</option>
                                                        <option value="backup1">Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <select class="form-control financialDisable4" for="field"
                                                        id="financial_agent_backup_4"
                                                        name="financial_agent_backup[]"
                                                        onchange="financialValidateDropdowns()">
                                                        <option value="" disabled selected></option>
                                                        <option value="primary">Primary</option>
                                                        <option value="backup1">Back-up #1
                                                        </option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-start">Special Terms/Conditions/Instructions </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control financialDisable1" rows="4" name="financial_terms_conditions[]"
                                                        id="financial_terms_conditions_1"></textarea>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control financialDisable2" rows="4" name="financial_terms_conditions[]"
                                                        id="financial_terms_conditions_2"></textarea>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control financialDisable3" rows="4" name="financial_terms_conditions[]"
                                                        id="financial_terms_conditions_3"></textarea>
                                                </div>
                                            </td>
                                            <td>
                                                <div for="field" class="input-group input-group-outline  ">
                                                    <textarea class="form-control financialDisable4" rows="4" name="financial_terms_conditions[]"
                                                        id="financial_terms_conditions_4"></textarea>
                                                </div>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                                <div class="text-danger bolder text-center fw-bold fs-4 errorMsg"
                                    id="validationMessage6"></div>
                            </div>
                        </div>
                    </div>
                    <!--Financial Agent for Satflor 2-->
                    <div class="healthcareSattlor2">
                        <div class="col-12">
                            <p class="text-center  px-5">
                                <hr style="border-top: dotted 2px;" />
                            </p>
                        </div>
                        <div class="col-12 ">
                            <p class="navycolor"><b>Agent(s) for Financial Decisions - Co-Creator:</b><b
                                    class="dynamicSettlor2Name"></b>
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="35">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                </button>
                            </p>

                        </div>
                        <div class="col-12">
                            <p class="">
                                Agent(s) for Financial Decisions -
                                A person(s) you trust to make decisions regarding your finances for
                                you if you are no longer capable of making those decisions for
                                yourself.
                            </p>
                        </div>
                        <div class="col-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="text-start">Criteria For Selection</th>
                                                <th>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" name="financial_agent_name2[]"
                                                            class="form-control financial2Name1 NameDataList"
                                                            placeholder="Enter Name Here" oninput="NameDataList()" list="NameDataList">
                                                        &nbsp;
                                                        <a class="mt-2"
                                                            id="financial_agent_name2_reverse_btn_1"><i
                                                                class="fa fa-repeat text-white"></i></a>
                                                                <datalist id="NameDataList">
                                                                </datalist>
                                                    </div>
                                                </th>
                                                <th>
                                                    <div for="field" class="input-group input-group-outline">
                                                        <input type="text" name="financial_agent_name2[]"
                                                            class="form-control financial2Name2 NameDataList"
                                                            placeholder="Enter Name Here" oninput="NameDataList()" list="NameDataList">
                                                        &nbsp;
                                                        <a class="mt-2"
                                                            id="financial_agent_name2_reverse_btn_2"><i
                                                                class="fa fa-repeat text-white"></i></a>
                                                                <datalist id="NameDataList">
                                                                </datalist>
                                                    </div>
                                                </th>
                                                <th>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" class="form-control financial2Name3 NameDataList"
                                                            name="financial_agent_name2[]"
                                                            placeholder="Enter Name Here" oninput="NameDataList()" list="NameDataList">
                                                        &nbsp;
                                                        <a class="mt-2"
                                                            id="financial_agent_name2_reverse_btn_3"><i
                                                                class="fa fa-repeat text-white"></i></a>
                                                                <datalist id="NameDataList">
                                                                </datalist>
                                                    </div>
                                                </th>
                                                <th>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" class="form-control financial2Name4 NameDataList"
                                                            name="financial_agent_name2[]"
                                                            placeholder="Enter Name Here" oninput="NameDataList()" list="NameDataList">
                                                        &nbsp;
                                                        <a class="mt-2"
                                                            id="financial_agent_name2_reverse_btn_4"><i
                                                                class="fa fa-repeat text-white"></i></a>
                                                                <datalist id="NameDataList">
                                                                </datalist>
                                                    </div>
                                                </th>
                                            </tr>

                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-start">Financial Agent(S) Address</td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" name="financial_agent_address2[]"
                                                            class="form-control financial2Disable1 usersAddressList"
                                                            placeholder="Mailing Address"
                                                            id="financial_agent_address2_1"  oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                                            <datalist id="backupUsersAddressList">
                                                            </datalist>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text" name="financial_agent_address2[]"
                                                            class="form-control financial2Disable2 usersAddressList"
                                                            placeholder="Mailing Address"
                                                            id="financial_agent_address2_2"  oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                                            <datalist id="backupUsersAddressList">
                                                            </datalist>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text"
                                                            class="form-control financial2Disable3 usersAddressList"
                                                            placeholder="Mailing Address"
                                                            name="financial_agent_address2[]"
                                                            id="financial_agent_address2_3"  oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                                            <datalist id="backupUsersAddressList">
                                                            </datalist>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <input type="text"
                                                            class="form-control financial2Disable4 usersAddressList"
                                                            placeholder="Mailing Address"
                                                            name="financial_agent_address2[]"
                                                            id="financial_agent_address2_4"  oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                                            <datalist id="backupUsersAddressList">
                                                            </datalist>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Health, Age or Availability In the Future
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="69">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col1 form-control financial2Disable1"
                                                            onchange="tb6_col(this)" data-type="tb6_col1"
                                                            name="financial_agent_availability2[]" for="field"
                                                            id="financial_agent_availability2_1">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col2 form-control financial2Disable2"
                                                            onchange="tb6_col(this)" data-type="tb6_col2"
                                                            name="financial_agent_availability2[]" for="field"
                                                            id="financial_agent_availability2_2">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col3 form-control financial2Disable3"
                                                            onchange="tb6_col(this)" data-type="tb6_col3"
                                                            name="financial_agent_availability2[]" for="field"
                                                            id="financial_agent_availability2_3">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col4 form-control financial2Disable4"
                                                            onchange="tb6_col(this)" data-type="tb6_col4"
                                                            name="financial_agent_availability2[]" for="field"
                                                            id="financial_agent_availability2_4">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Flexible Schedule
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="70">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col1 form-control financial2Disable1"
                                                            onchange="tb6_col(this)" data-type="tb6_col1"
                                                            name="financial_agent_schedule2[]" for="field"
                                                            id="financial_agent_schedule2_1">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col2 form-control financial2Disable2"
                                                            onchange="tb6_col(this)" data-type="tb6_col2"
                                                            name="financial_agent_schedule2[]" for="field"
                                                            id="financial_agent_schedule2_2">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col3 form-control financial2Disable3"
                                                            onchange="tb6_col(this)" data-type="tb6_col3"
                                                            name="financial_agent_schedule2[]" for="field"
                                                            id="financial_agent_schedule2_3">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col4 form-control financial2Disable4"
                                                            onchange="tb6_col(this)" data-type="tb6_col4"
                                                            name="financial_agent_schedule2[]" for="field"
                                                            id="financial_agent_schedule2_4">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Location
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="71">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col1 form-control financial2Disable1"
                                                            onchange="tb6_col(this)" data-type="tb6_col1"
                                                            name="financial_agent_location2[]" for="field"
                                                            id="financial_agent_location2_1">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col2 form-control financial2Disable2"
                                                            onchange="tb6_col(this)" data-type="tb6_col2"
                                                            name="financial_agent_location2[]" for="field"
                                                            id="financial_agent_location2_2">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col3 form-control financial2Disable3"
                                                            onchange="tb6_col(this)" data-type="tb6_col3"
                                                            name="financial_agent_location2[]" for="field"
                                                            id="financial_agent_location2_3">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col4 form-control financial2Disable4"
                                                            onchange="tb6_col(this)" data-type="tb6_col4"
                                                            name="financial_agent_location2[]" for="field"
                                                            id="financial_agent_location2_4">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Financial Intelligence & Decision-Making
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="72">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col1 form-control financial2Disable1"
                                                            onchange="tb6_col(this)" data-type="tb6_col1"
                                                            name="financial_agent_decision_making2[]" for="field"
                                                            id="financial_agent_decision_making2_1">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col2 form-control financial2Disable2"
                                                            onchange="tb6_col(this)" data-type="tb6_col2"
                                                            name="financial_agent_decision_making2[]" for="field"
                                                            id="financial_agent_decision_making2_2">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col3 form-control financial2Disable3"
                                                            onchange="tb6_col(this)" data-type="tb6_col3"
                                                            name="financial_agent_decision_making2[]" for="field"
                                                            id="financial_agent_decision_making2_3">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col4 form-control financial2Disable4"
                                                            onchange="tb6_col(this)" data-type="tb6_col4"
                                                            name="financial_agent_decision_making2[]" for="field"
                                                            id="financial_agent_decision_making2_4">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Relevant Professional Expertise/Aptitudes
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="73">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col1 form-control financial2Disable1"
                                                            onchange="tb6_col(this)" data-type="tb6_col1"
                                                            name="financial_agent_expertise2[]" for="field"
                                                            id="financial_agent_expertise2_1">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col2 form-control financial2Disable2"
                                                            onchange="tb6_col(this)" data-type="tb6_col2"
                                                            name="financial_agent_expertise2[]" for="field"
                                                            id="financial_agent_expertise2_2">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col3 form-control financial2Disable3"
                                                            onchange="tb6_col(this)" data-type="tb6_col3"
                                                            name="financial_agent_expertise2[]" for="field"
                                                            id="financial_agent_expertise2_3">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col4 form-control financial2Disable4"
                                                            onchange="tb6_col(this)" data-type="tb6_col4"
                                                            name="financial_agent_expertise2[]" for="field"
                                                            id="financial_agent_expertise2_4">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Financial Responsibility & Trustworthiness
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="74">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col1 form-control financial2Disable1"
                                                            onchange="tb6_col(this)" data-type="tb6_col1"
                                                            name="financial_agent_trustworthiness2[]" for="field"
                                                            id="financial_agent_trustworthiness2_1">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col2 form-control financial2Disable2"
                                                            onchange="tb6_col(this)" data-type="tb6_col2"
                                                            name="financial_agent_trustworthiness2[]" for="field"
                                                            id="financial_agent_trustworthiness2_2">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col3 form-control financial2Disable3"
                                                            onchange="tb6_col(this)" data-type="tb6_col3"
                                                            name="financial_agent_trustworthiness2[]" for="field"
                                                            id="financial_agent_trustworthiness2_3">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="tb6_col4 form-control financial2Disable4"
                                                            onchange="tb6_col(this)" data-type="tb6_col4"
                                                            name="financial_agent_trustworthiness2[]" for="field"
                                                            id="financial_agent_trustworthiness2_4">
                                                            <option value=""></option>
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><span><b>Average Score:</b></span></td>
                                                <td class="text-end"><input id="tb6_col1_avg"
                                                        class="text-end  form-control bg-white" readonly
                                                        type="text" name="financial_agent_avg2[]"
                                                        placeholder="00"></td>
                                                <td class="text-end"><input id="tb6_col2_avg"
                                                        class="text-end  form-control bg-white" readonly
                                                        type="text" name="financial_agent_avg2[]"
                                                        placeholder="00"></td>
                                                <td class="text-end"><input id="tb6_col3_avg"
                                                        class="text-end  form-control bg-white" readonly
                                                        type="text" name="financial_agent_avg2[]"
                                                        placeholder="00"></td>
                                                <td class="text-end"><input id="tb6_col4_avg"
                                                        class="text-end  form-control bg-white" readonly
                                                        type="text" name="financial_agent_avg2[]"
                                                        placeholder="00"></td>
                                            </tr>
                                            <tr>
                                                <td><span><b>Candidate Rank:</b></span></td>
                                                <td class="text-end "><input
                                                        class="tb6_rank text-end form-control bg-white" readonly
                                                        type="text" name="financial_agent_rank2[]"
                                                        placeholder="00" id="financial_agent_rank2_1"></td>
                                                <td class="text-end "><input
                                                        class="tb6_rank text-end form-control bg-white" readonly
                                                        type="text" name="financial_agent_rank2[]"
                                                        placeholder="00" id="financial_agent_rank2_2"></td>
                                                <td class="text-end "><input
                                                        class="tb6_rank text-end form-control bg-white" readonly
                                                        type="text" name="financial_agent_rank2[]"
                                                        placeholder="00" id="financial_agent_rank2_3"></td>
                                                <td class="text-end "><input
                                                        class="tb6_rank text-end form-control bg-white" readonly
                                                        type="text" name="financial_agent_rank2[]"
                                                        placeholder="00" id="financial_agent_rank2_4"></td>

                                            </tr>
                                            <tr>
                                                <td>select a candidate as the Primary or Back-up #1 or
                                                    Back-up #2...</td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="form-control financial2Disable1"
                                                            for="field" id="financial_agent_backup2_1"
                                                            name="financial_agent_backup2[]"
                                                            onchange="financial2ValidateDropdowns()">
                                                            <option value="" disabled selected>
                                                            </option>
                                                            <option value="primary" >Primary</option>
                                                            <option value="backup1">Back-up #1</option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="form-control financial2Disable2"
                                                            for="field" id="financial_agent_backup2_2"
                                                            name="financial_agent_backup2[]"
                                                            onchange="financial2ValidateDropdowns()">
                                                            <option value="" disabled selected>
                                                            </option>
                                                            <option value="primary">Primary</option>
                                                            <option value="backup1" >Back-up #1
                                                            </option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="form-control financial2Disable3"
                                                            for="field" id="financial_agent_backup2_3"
                                                            name="financial_agent_backup2[]"
                                                            onchange="financial2ValidateDropdowns()">
                                                            <option value="" disabled selected>
                                                            </option>
                                                            <option value="primary">Primary</option>
                                                            <option value="backup1">Back-up #1
                                                            </option>

                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <select class="form-control financial2Disable4"
                                                            for="field" id="financial_agent_backup2_4"
                                                            name="financial_agent_backup2[]"
                                                            onchange="financial2ValidateDropdowns()">
                                                            <option value="" disabled selected>
                                                            </option>
                                                            <option value="primary">Primary</option>
                                                            <option value="backup1">Back-up #1
                                                            </option>

                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-start">Special Terms/Conditions/Instructions </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <textarea class="form-control financial2Disable1" rows="4" name="financial_terms_conditions2[]"
                                                            id="financial_terms_conditions2_1"></textarea>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <textarea class="form-control financial2Disable2" rows="4" name="financial_terms_conditions2[]"
                                                            id="financial_terms_conditions2_2"></textarea>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <textarea class="form-control financial2Disable3" rows="4" name="financial_terms_conditions2[]"
                                                            id="financial_terms_conditions2_3"></textarea>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div for="field" class="input-group input-group-outline  ">
                                                        <textarea class="form-control financial2Disable4" rows="4" name="financial_terms_conditions2[]"
                                                            id="financial_terms_conditions2_4"></textarea>
                                                    </div>
                                                </td>
                                            </tr>

                                        </tbody>
                                    </table>
                                    <div class="text-danger bolder text-center fw-bold fs-4 errorMsg"
                                        id="validationMessage7"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="button-row d-flex mt-4">
                        <div class="flex-grow-1">
                            @role('Client')
                                <button class=" btn bg-gradient-light mb-0 js-btn-prev" type="button"
                                    title="Prev">Prev</button>
                            @endrole
                        </div>
                        <button class="btn  btn-primary btn-3d ms-auto  mb-0 me-3  btn-sm  save-only" type="submit"
                        title="Save Only" data-type="2">Save</button>
                        <button class="btn bg-gradient-warning btn-sm mb-0 me-3 save-exist " type="submit"
                            title="Dashboard" data-type="0">Save & Exit</button>

                        <button class="btn btn-primary btn-3d ms-auto ps-3 mb-0  btn-sm  save-next" type="submit"
                            title="Save & Next" data-type="1">Save & Next</button>

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        // begin trustee section
        $("#trustee_reverse_btn_1").on('click', function() {
            $("#trusrtee_address1").val("");
            $("#trusrtee_responsibility1").val("");
            $("#trusrtee_financial_intelligence1").val("");
            $("#trusrtee_professional_expertise1").val("");
            $("#trusrtee_future_availability1").val("");
            $("#trusrtee_family_conflict1").val("");
            $("#trusrtee_cost1").val("");
            $("#financial_standing1").val("");
            $("#tb1_col1_avg").val("");
            $("#trusrtee_terms_conditions1").val("");
            $("#trusrtee_additional_criteria1").val("");
            $("#trusrtee_rank1").val("");
            $("#trusrtee_backup1").val("");

        });
        $("#trustee_reverse_btn_2").on('click', function() {
            $("#trusrtee_address2").val("");
            $("#trusrtee_responsibility2").val("");
            $("#trusrtee_financial_intelligence2").val("");
            $("#trusrtee_professional_expertise2").val("");
            $("#trusrtee_future_availability2").val("");
            $("#trusrtee_family_conflict2").val("");
            $("#trusrtee_cost2").val("");
            $("#financial_standing2").val("");
            $("#tb1_col2_avg").val("");
            $("#trusrtee_rank2").val("");
            $("#trusrtee_terms_conditions2").val("");
            $("#trusrtee_additional_criteria2").val("");
            $("#trusrtee_backup_2").val("");



        });
        $("#trustee_reverse_btn_3").on('click', function() {
            $("#trusrtee_address3").val("");
            $("#trusrtee_responsibility3").val("");
            $("#trusrtee_financial_intelligence3").val("");
            $("#trusrtee_professional_expertise3").val("");
            $("#trusrtee_future_availability3").val("");
            $("#trusrtee_family_conflict3").val("");
            $("#trusrtee_cost3").val("");
            $("#financial_standing3").val("");
            $("#tb1_col3_avg").val("");
            $("#trusrtee_rank3").val("");
            $("#trusrtee_terms_conditions3").val("");
            $("#trusrtee_additional_criteria3").val("");
            $("#trusrtee_backup_3").val("");



        });
        $("#trustee_reverse_btn_4").on('click', function() {
            $("#trusrtee_address4").val("");
            $("#trusrtee_responsibility4").val("");
            $("#trusrtee_financial_intelligence4").val("");
            $("#trusrtee_professional_expertise4").val("");
            $("#trusrtee_future_availability4").val("");
            $("#trusrtee_family_conflict4").val("");
            $("#trusrtee_cost4").val("");
            $("#financial_standing4").val("");
            $("#tb1_col4_avg").val("");
            $("#trusrtee_rank4").val("");
            $("#trusrtee_terms_conditions4").val("");
            $("#trusrtee_additional_criteria4").val("");
            $("#trusrtee_backup_4").val("");



        });
        // end trustee section

        // begin executor section settlor 1
        $("#executor_name_reverse_btn_1").on('click', function() {
            $("#executor_address1").val("");
            $("#executor_health_availability1").val("");
            $("#executor_schedule1").val("");
            $("#executor_location1").val("");
            $("#executor_objectivity1").val("");
            $("#executor_my_heart1").val("");
            $("#executor_experties1").val("");
            $("#executor_decision_making1").val("");
            $("#tb2_col1_avg").val("");
            $("#executor_rank_1").val("");
            $("#executor_backup1").val("");
            $("#executor_terms_conditions1").val("");
            $("#executor_additional_criteria1").val("");



        });
        $("#executor_name_reverse_btn_2").on('click', function() {
            $("#executor_address2").val("");
            $("#executor_health_availability2").val("");
            $("#executor_schedule2").val("");
            $("#executor_location2").val("");
            $("#executor_objectivity2").val("");
            $("#executor_my_heart2").val("");
            $("#executor_experties2").val("");
            $("#executor_decision_making2").val("");
            $("#tb2_col2_avg").val("");
            $("#executor_rank_2").val("");
            $("#executor_backup2").val("");
            $("#executor_terms_conditions2").val("");
            $("#executor_additional_criteria2").val("");



        });
        $("#executor_name_reverse_btn_3").on('click', function() {
            $("#executor_address3").val("");
            $("#executor_health_availability3").val("");
            $("#executor_schedule3").val("");
            $("#executor_location3").val("");
            $("#executor_objectivity3").val("");
            $("#executor_my_heart3").val("");
            $("#executor_experties3").val("");
            $("#executor_decision_making3").val("");
            $("#tb2_col3_avg").val("");
            $("#executor_rank_3").val("");
            $("#executor_backup3").val("");
            $("#executor_terms_conditions3").val("");
            $("#executor_additional_criteria3").val("");



        });
        $("#executor_name_reverse_btn_4").on('click', function() {
            $("#executor_address4").val("");
            $("#executor_health_availability4").val("");
            $("#executor_schedule4").val("");
            $("#executor_location4").val("");
            $("#executor_objectivity4").val("");
            $("#executor_my_heart4").val("");
            $("#executor_experties4").val("");
            $("#executor_decision_making4").val("");
            $("#tb2_col4_avg").val("");
            $("#executor_rank_4").val("");
            $("#executor_backup4").val("");
            $("#executor_terms_conditions4").val("");
            $("#executor_additional_criteria4").val("");



        });
        // begin executor section settlor 2
        $("#executor2_name_reverse_btn_1").on('click', function() {
            $("#executor2_address1").val("");
            $("#executor2_health_availability1").val("");
            $("#executor2_schedule1").val("");
            $("#executor2_location1").val("");
            $("#executor2_objectivity1").val("");
            $("#executor2_my_heart1").val("");
            $("#executor2_experties1").val("");
            $("#executor2_decision_making1").val("");
            $("#tb8_col1_avg").val("");
            $("#executor2_rank_1").val("");
            $("#executor2_backup1").val("");
            $("#executor2_terms_conditions1").val("");
            $("#executor2_additional_criteria1").val("");



        });
        $("#executor2_name_reverse_btn_2").on('click', function() {
            $("#executor2_address2").val("");
            $("#executor2_health_availability2").val("");
            $("#executor2_schedule2").val("");
            $("#executor2_location2").val("");
            $("#executor2_objectivity2").val("");
            $("#executor2_my_heart2").val("");
            $("#executor2_experties2").val("");
            $("#executor2_decision_making2").val("");
            $("#tb8_col2_avg").val("");
            $("#executor2_rank_2").val("");
            $("#executor2_backup2").val("");
            $("#executor2_terms_conditions2").val("");
            $("#executor2_additional_criteria2").val("");



        });
        $("#executor2_name_reverse_btn_3").on('click', function() {
            $("#executor2_address3").val("");
            $("#executor2_health_availability3").val("");
            $("#executor2_schedule3").val("");
            $("#executor2_location3").val("");
            $("#executor2_objectivity3").val("");
            $("#executor2_my_heart3").val("");
            $("#executor2_experties3").val("");
            $("#executor2_decision_making3").val("");
            $("#tb8_col3_avg").val("");
            $("#executor2_rank_3").val("");
            $("#executor2_backup3").val("");
            $("#executor2_terms_conditions3").val("");
            $("#executor2_additional_criteria3").val("");



        });
        $("#executor2_name_reverse_btn_4").on('click', function() {
            $("#executor2_address4").val("");
            $("#executor2_health_availability4").val("");
            $("#executor2_schedule4").val("");
            $("#executor2_location4").val("");
            $("#executor2_objectivity4").val("");
            $("#executor2_my_heart4").val("");
            $("#executor2_experties4").val("");
            $("#executor2_decision_making4").val("");
            $("#tb8_col4_avg").val("");
            $("#executor2_rank_4").val("");
            $("#executor2_backup4").val("");
            $("#executor2_terms_conditions4").val("");
            $("#executor2_additional_criteria4").val("");



        });
        // end executor section
        // begin guardian section

        $("#guardian_name_reverse_btn_1").on('click', function() {
            $("#guardian_address1").val("");
            $("#guardian_child_love1").val("");
            $("#guardian_lifestyle1").val("");
            $("#guardian_health1").val("");
            $("#guardian_environment1").val("");
            $("#guardian_trustworthiness1").val("");
            $("#guardian_location1").val("");
            $("#guardian_attention1").val("");
            $("#guardian_rolemodel1").val("");
            $("#tb3_col1_avg").val("");
            $("#guardian_rank1").val("");
            $("#guardian_backup1").val("");
            $("#guardian_terms_conditions1").val("");
            $("#guardian_additional_criteria1").val("");



        });
        $("#guardian_name_reverse_btn_2").on('click', function() {
            $("#guardian_address2").val("");
            $("#guardian_child_love2").val("");
            $("#guardian_lifestyle2").val("");
            $("#guardian_health2").val("");
            $("#guardian_environment2").val("");
            $("#guardian_trustworthiness2").val("");
            $("#guardian_location2").val("");
            $("#guardian_attention2").val("");
            $("#guardian_rolemodel2").val("");
            $("#tb3_col2_avg").val("");
            $("#guardian_rank2").val("");
            $("#guardian_backup2").val("");
            $("#guardian_terms_conditions2").val("");
            $("#guardian_additional_criteria2").val("");



        });
        $("#guardian_name_reverse_btn_3").on('click', function() {
            $("#guardian_address3").val("");
            $("#guardian_child_love3").val("");
            $("#guardian_lifestyle3").val("");
            $("#guardian_health3").val("");
            $("#guardian_environment3").val("");
            $("#guardian_trustworthiness3").val("");
            $("#guardian_location3").val("");
            $("#guardian_attention3").val("");
            $("#guardian_rolemodel3").val("");
            $("#tb3_col3_avg").val("");
            $("#guardian_rank3").val("");
            $("#guardian_backup3").val("");
            $("#guardian_terms_conditions3").val("");
            $("#guardian_additional_criteria3").val("");



        });

        $("#guardian_name_reverse_btn_4").on('click', function() {
            $("#guardian_address4").val("");
            $("#guardian_child_love4").val("");
            $("#guardian_lifestyle4").val("");
            $("#guardian_health4").val("");
            $("#guardian_environment4").val("");
            $("#guardian_trustworthiness4").val("");
            $("#guardian_location4").val("");
            $("#guardian_attention4").val("");
            $("#guardian_rolemodel4").val("");
            $("#tb3_col4_avg").val("");
            $("#guardian_rank4").val("");
            $("#guardian_backup4").val("");
            $("#guardian_terms_conditions4").val("");
            $("#guardian_additional_criteria4").val("");



        });
        // end guardian section
        // begin health care agent 1 section

        $("#healthcare_agent_name_reverse_btn_1").on('click', function() {
            $("#healthcare_agent_address1").val("");
            $("#healthcare_agent_telephone1").val("");
            $("#healthcare_agent_mobile1").val("");
            $("#healthcare_agent_objectivity1").val("");
            $("#healthcare_agent_carry_wishes1").val("");
            $("#healthcare_agent_conflict_interest1").val("");
            $("#healthcare_agent_trustworthiness1").val("");
            $("#healthcare_agent_well_being1").val("");
            $("#healthcare_agent_trustworthiness1").val("");
            $("#healthcare_agent_other1").val("");
            $("#healthcare_agent_rolemodel1").val("");
            $("#tb4_col1_avg").val("");
            $("#healthcare_agent_rank1").val("");
            $("#healthcare_agent_backup1").val("");
            $("#healthcare_terms_conditions1").val("");
            $("#healthcare_additional_criteria1").val("");



        });
        $("#healthcare_agent_name_reverse_btn_2").on('click', function() {
            $("#healthcare_agent_address2").val("");
            $("#healthcare_agent_telephone2").val("");
            $("#healthcare_agent_mobile2").val("");
            $("#healthcare_agent_objectivity2").val("");
            $("#healthcare_agent_carry_wishes2").val("");
            $("#healthcare_agent_conflict_interest2").val("");
            $("#healthcare_agent_trustworthiness2").val("");
            $("#healthcare_agent_well_being2").val("");
            $("#healthcare_agent_trustworthiness2").val("");
            $("#healthcare_agent_other2").val("");
            $("#healthcare_agent_rolemodel2").val("");
            $("#tb4_col2_avg").val("");
            $("#healthcare_agent_rank2").val("");
            $("#healthcare_agent_backup2").val("");
            $("#healthcare_terms_conditions2").val("");
            $("#healthcare_additional_criteria2").val("");



        });

        $("#healthcare_agent_name_reverse_btn_3").on('click', function() {
            $("#healthcare_agent_address3").val("");
            $("#healthcare_agent_telephone3").val("");
            $("#healthcare_agent_mobile3").val("");
            $("#healthcare_agent_objectivity3").val("");
            $("#healthcare_agent_carry_wishes3").val("");
            $("#healthcare_agent_conflict_interest3").val("");
            $("#healthcare_agent_trustworthiness3").val("");
            $("#healthcare_agent_well_being3").val("");
            $("#healthcare_agent_trustworthiness3").val("");
            $("#healthcare_agent_other3").val("");
            $("#healthcare_agent_rolemodel3").val("");
            $("#tb4_col3_avg").val("");
            $("#healthcare_agent_rank3").val("");
            $("#healthcare_agent_backup3").val("");
            $("#healthcare_terms_conditions3").val("");
            $("#healthcare_additional_criteria3").val("");



        });

        $("#healthcare_agent_name_reverse_btn_4").on('click', function() {
            $("#healthcare_agent_address4").val("");
            $("#healthcare_agent_telephone4").val("");
            $("#healthcare_agent_mobile4").val("");
            $("#healthcare_agent_objectivity4").val("");
            $("#healthcare_agent_carry_wishes4").val("");
            $("#healthcare_agent_conflict_interest4").val("");
            $("#healthcare_agent_trustworthiness4").val("");
            $("#healthcare_agent_well_being4").val("");
            $("#healthcare_agent_trustworthiness4").val("");
            $("#healthcare_agent_other4").val("");
            $("#healthcare_agent_rolemodel4").val("");
            $("#tb4_col4_avg").val("");
            $("#healthcare_agent_rank4").val("");
            $("#healthcare_agent_backup4").val("");
            $("#healthcare_terms_conditions4").val("");
            $("#healthcare_additional_criteria4").val("");



        });
        // end health care agent 1 section

        // begin health care agent 2 section
        $("#healthcare_agent_name2_reverse_btn_1").on('click', function() {
            $("#healthcare_agent_address2_1").val("");
            $("#healthcare_agent_telephone2_1").val("");
            $("#healthcare_agent_mobile2_1").val("");
            $("#healthcare_agent_objectivity2_1").val("");
            $("#healthcare_agent_carry_wishes2_1").val("");
            $("#healthcare_agent_conflict_interest2_1").val("");
            $("#healthcare_agent_well_being2_1").val("");
            $("#healthcare_agent_trustworthiness2_1").val("");
            $("#healthcare_agent_other2_1").val("");
            $("#healthcare_agent_rolemodel2_1").val("");
            $("#tb7_col1_avg").val("");
            $("#healthcare_agent_rank2_1").val("");
            $("#healthcare_agent_backup2_1").val("");
            $("#healthcare_terms_conditions2_1").val("");
            $("#healthcare_additional_criteria2_1").val("");




        });

        $("#healthcare_agent_name2_reverse_btn_2").on('click', function() {
            $("#healthcare_agent_address2_2").val("");
            $("#healthcare_agent_telephone2_2").val("");
            $("#healthcare_agent_mobile2_2").val("");
            $("#healthcare_agent_objectivity2_2").val("");
            $("#healthcare_agent_carry_wishes2_2").val("");
            $("#healthcare_agent_conflict_interest2_2").val("");
            $("#healthcare_agent_well_being2_2").val("");
            $("#healthcare_agent_trustworthiness2_2").val("");
            $("#healthcare_agent_other2_2").val("");
            $("#healthcare_agent_rolemodel2_2").val("");
            $("#tb7_col2_avg").val("");
            $("#healthcare_agent_rank2_2").val("");
            $("#healthcare_agent_backup2_2").val("");
            $("#healthcare_terms_conditions2_2").val("");
            $("#healthcare_additional_criteria2_2").val("");





        });

        $("#healthcare_agent_name2_reverse_btn_3").on('click', function() {
            $("#healthcare_agent_address2_3").val("");
            $("#healthcare_agent_telephone2_3").val("");
            $("#healthcare_agent_mobile2_3").val("");
            $("#healthcare_agent_objectivity2_3").val("");
            $("#healthcare_agent_carry_wishes2_3").val("");
            $("#healthcare_agent_conflict_interest2_3").val("");
            $("#healthcare_agent_well_being2_3").val("");
            $("#healthcare_agent_trustworthiness2_3").val("");
            $("#healthcare_agent_other2_3").val("");
            $("#healthcare_agent_rolemodel2_3").val("");
            $("#tb7_col3_avg").val("");
            $("#healthcare_agent_rank2_3").val("");
            $("#healthcare_agent_backup2_3").val("");
            $("#healthcare_terms_conditions2_3").val("");
            $("#healthcare_additional_criteria2_3").val("");




        });
        $("#healthcare_agent_name2_reverse_btn_4").on('click', function() {
            $("#healthcare_agent_address2_4").val("");
            $("#healthcare_agent_telephone2_4").val("");
            $("#healthcare_agent_mobile2_4").val("");
            $("#healthcare_agent_objectivity2_4").val("");
            $("#healthcare_agent_carry_wishes2_4").val("");
            $("#healthcare_agent_conflict_interest2_4").val("");
            $("#healthcare_agent_well_being2_4").val("");
            $("#healthcare_agent_trustworthiness2_4").val("");
            $("#healthcare_agent_other2_4").val("");
            $("#healthcare_agent_rolemodel2_4").val("");
            $("#tb7_col4_avg").val("");
            $("#healthcare_agent_rank2_4").val("");
            $("#healthcare_agent_backup2_4").val("");
            $("#healthcare_terms_conditions2_4").val("");
            $("#healthcare_additional_criteria2_4").val("");




        });
        // end health care agent 2 section

        // begin financial agent 1 section
        $("#financial_agent_name_reverse_btn_1").on('click', function() {
            $("#financial_agent_address_1").val("");
            $("#financial_agent_availability_1").val("");
            $("#financial_agent_schedule_1").val("");
            $("#financial_agent_location_1").val("");
            $("#financial_agent_decision_making_1").val("");
            $("#financial_agent_expertise_1").val("");
            $("#financial_agent_trustworthiness_1").val("");
            $("#financial_agent_other_1").val("");
            $("#financial_agent_rolemodel_1").val("");
            $("#tb5_col1_avg").val("");
            $("#financial_agent_rank_1").val("");
            $("#financial_agent_backup_1").val("");
            $("#financial_terms_conditions_1").val("");
            $("#financial_additional_criteria_1").val("");




        });
        $("#financial_agent_name_reverse_btn_2").on('click', function() {
            $("#financial_agent_address_2").val("");
            $("#financial_agent_availability_2").val("");
            $("#financial_agent_schedule_2").val("");
            $("#financial_agent_location_2").val("");
            $("#financial_agent_decision_making_2").val("");
            $("#financial_agent_expertise_2").val("");
            $("#financial_agent_trustworthiness_2").val("");
            $("#financial_agent_other_2").val("");
            $("#financial_agent_rolemodel_2").val("");
            $("#tb5_col2_avg").val("");
            $("#financial_agent_rank_2").val("");
            $("#financial_agent_backup_2").val("");
            $("#financial_terms_conditions_2").val("");
            $("#financial_additional_criteria_2").val("");




        });
        $("#financial_agent_name_reverse_btn_3").on('click', function() {
            $("#financial_agent_address_3").val("");
            $("#financial_agent_availability_3").val("");
            $("#financial_agent_schedule_3").val("");
            $("#financial_agent_location_3").val("");
            $("#financial_agent_decision_making_3").val("");
            $("#financial_agent_expertise_3").val("");
            $("#financial_agent_trustworthiness_3").val("");
            $("#financial_agent_other_3").val("");
            $("#financial_agent_rolemodel_3").val("");
            $("#tb5_col3_avg").val("");
            $("#financial_agent_rank_3").val("");
            $("#financial_agent_backup_3").val("");
            $("#financial_terms_conditions_3").val("");
            $("#financial_additional_criteria_3").val("");




        });
        $("#financial_agent_name_reverse_btn_4").on('click', function() {
            $("#financial_agent_address_4").val("");
            $("#financial_agent_availability_4").val("");
            $("#financial_agent_schedule_4").val("");
            $("#financial_agent_location_4").val("");
            $("#financial_agent_decision_making_4").val("");
            $("#financial_agent_expertise_4").val("");
            $("#financial_agent_trustworthiness_4").val("");
            $("#financial_agent_other_4").val("");
            $("#financial_agent_rolemodel_4").val("");
            $("#tb5_col4_avg").val("");
            $("#financial_agent_rank_4").val("");
            $("#financial_agent_backup_4").val("");
            $("#financial_terms_conditions_4").val("");
            $("#financial_additional_criteria_4").val("");




        });

        // end financial agent 1 section

        // begin financial agent 2 section

        $("#financial_agent_name2_reverse_btn_1").on('click', function() {
            $("#financial_agent_address2_1").val("");
            $("#financial_agent_availability2_1").val("");
            $("#financial_agent_schedule2_1").val("");
            $("#financial_agent_location2_1").val("");
            $("#financial_agent_decision_making2_1").val("");
            $("#financial_agent_expertise2_1").val("");
            $("#financial_agent_trustworthiness2_1").val("");
            $("#financial_agent_other2_1").val("");
            $("#financial_agent_rolemodel2_1").val("");
            $("#tb6_col1_avg").val("");
            $("#financial_agent_rank2_1").val("");
            $("#financial_agent_backup2_1").val("");
            $("#financial_terms_conditions2_1").val("");
            $("#financial_additional_criteria2_1").val("");


        });
        $("#financial_agent_name2_reverse_btn_2").on('click', function() {
            $("#financial_agent_address2_2").val("");
            $("#financial_agent_availability2_2").val("");
            $("#financial_agent_schedule2_2").val("");
            $("#financial_agent_location2_2").val("");
            $("#financial_agent_decision_making2_2").val("");
            $("#financial_agent_expertise2_2").val("");
            $("#financial_agent_trustworthiness2_2").val("");
            $("#financial_agent_other2_2").val("");
            $("#financial_agent_rolemodel2_2").val("");
            $("#tb6_col2_avg").val("");
            $("#financial_agent_rank2_2").val("");
            $("#financial_agent_backup2_2").val("");
            $("#financial_terms_conditions2_2").val("");
            $("#financial_additional_criteria2_2").val("");


        });
        $("#financial_agent_name2_reverse_btn_3").on('click', function() {
            $("#financial_agent_address2_3").val("");
            $("#financial_agent_availability2_3").val("");
            $("#financial_agent_schedule2_3").val("");
            $("#financial_agent_location2_3").val("");
            $("#financial_agent_decision_making2_3").val("");
            $("#financial_agent_expertise2_3").val("");
            $("#financial_agent_trustworthiness2_3").val("");
            $("#financial_agent_other2_3").val("");
            $("#financial_agent_rolemodel2_3").val("");
            $("#tb6_col3_avg").val("");
            $("#financial_agent_rank2_3").val("");
            $("#financial_agent_backup2_3").val("");
            $("#financial_terms_conditions2_3").val("");
            $("#financial_additional_criteria2_3").val("");


        });
        $("#financial_agent_name2_reverse_btn_4").on('click', function() {
            $("#financial_agent_address2_4").val("");
            $("#financial_agent_availability2_4").val("");
            $("#financial_agent_schedule2_4").val("");
            $("#financial_agent_location2_4").val("");
            $("#financial_agent_decision_making2_4").val("");
            $("#financial_agent_expertise2_4").val("");
            $("#financial_agent_trustworthiness2_4").val("");
            $("#financial_agent_other2_4").val("");
            $("#financial_agent_rolemodel2_4").val("");
            $("#tb6_col4_avg").val("");
            $("#financial_agent_rank2_4").val("");
            $("#financial_agent_backup2_4").val("");
            $("#financial_terms_conditions2_4").val("");
            $("#financial_additional_criteria2_4").val("");


        });
        // edn financial agent 2 section






    });
</script>
<script src="{{ asset('js/teambuild-dropdown-validation.js') }}"></script>
<script>
    SettlorNameText()
</script>

