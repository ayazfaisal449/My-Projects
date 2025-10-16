@extends('layouts.portal.master')
@section('title')
    Add Patient
@endsection
@section('type')
    Doctor
@endsection
@section('style')
    <style>
        .nav.nav-pills .active {
            background: #fff;
            border-radius: 0.75rem;
            position: relative;
        }

        .custom-background {
            background-image: url('../assets/img/Banner.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            width: 100%;
            height: 150px;
            border-radius: 16px;
        }

        @media (max-width: 768px) {
            .custom-background {
                height: 150px;
            }
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid">
        <div class="col-12">
            <div class="multisteps-form">
                <div class="row">
                    <div class="col-12 col-lg-10 mx-auto mb-3">
                        <div class="multisteps-form__progress">
                            <button class="multisteps-form__progress-btn js-active" type="button" title="basicinfo">
                                <span>BASIC INFO</span>
                            </button>
                            <button class="multisteps-form__progress-btn" type="button" title="Insurance">INSURANCE</button>
                            <button class="multisteps-form__progress-btn" type="button" title="Vaccine">VACCINE</button>
                            <button class="multisteps-form__progress-btn" type="button"
                                title="Allergies">ALLERGIES</button>
                            <button class="multisteps-form__progress-btn" type="button" title="Past">PAST
                                SURGERIES</button>
                            <button class="multisteps-form__progress-btn" type="button" title="DoctorNotes">DOCTOR'S
                                NOTES</button>
                            <button class="multisteps-form__progress-btn" type="button" title="Appointment">APPOINTMENT
                                NOTES</button>

                            <button class="multisteps-form__progress-btn" type="button" title="Trearment">
                                TREATMENTS</button>
                        </div>
                    </div>
                </div>
                <!--form panels-->
                <div class="row">
                    <div class="col-12 col-lg-7 m-auto">
                        <form class="multisteps-form__form mb-8">
                            <!--single form panel-->
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white js-active"
                                data-animation="FadeIn">
                                <h5 class="font-weight-bolder text-info">Basic Information</h5>
                                <p class="text-sm ">Lorem ipsum is a dummy text!</p>
                                <div class="multisteps-form__content">
                                    <div class="row mt-3">
                                        <div class="col-md-4">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="First Name" />
                                        </div>
                                        <div class="col-md-4">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Middle Name" />
                                        </div>
                                        <div class="col-md-4">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Last Name" />
                                        </div>
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Nick Name" />
                                        </div>
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Email Address" />
                                        </div>
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Dob" />
                                        </div>
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Contact #" />
                                        </div>
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Emergency Contact" />
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <select class="form-control" name="choices-sizes" id="choices-sizes">
                                                <option value="Choice 1" selected="">Gender</option>
                                                <option value="Choice 2">Male</option>
                                                <option value="Choice 3">Female</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <select class="form-control" name="choices-category" id="choices-category">
                                                <option value="Choice 1" selected="">Material Status</option>
                                                <option value="Choice 2">Married</option>
                                                <option value="Choice 3">UnMarried</option>

                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="City" />
                                        </div>
                                    </div>
                                    <hr class="horizontal dark my-3" />
                                    <h5 class="font-weight-bolder text-info">Address Details</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Street Address" />
                                        </div>
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="City" />
                                        </div>
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="State" />
                                        </div>
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Zip Code" />
                                        </div>
                                    </div>

                                    <div class="button-row d-flex mt-4">
                                        <button class="btn btn-info ms-auto mb-0 js-btn-next" type="button"
                                            title="Next">Next</button>
                                    </div>
                                </div>
                            </div>
                            <!--single form panel-->
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">Insurance</h5>
                                    <p class="text-sm text-info js-btn-next ">Skip</p>
                                </div>
                                <p class="text-sm  ">Lorem ipsum is a dummy text!</p>
                                <div class="multisteps-form__content">
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Number" />
                                        </div>
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Number" />
                                        </div>
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Number" />
                                        </div>
                                    </div>

                                    <label class="form-label  mb-0 text-xs font-weight-bold">Send Bill Directly to
                                        Insurance</label>
                                    <div class="d-flex gap-4">
                                        <div class="form-check">
                                            <input type="radio" id="radio3" name="radioDisabled"
                                                id="customRadioDisabled" class="form-check-input" disabled>
                                            <label class="custom-control-label" for="customRadioDisabled">Yes</label>
                                        </div>
                                        <div class="form-check">
                                            <input type="radio" id="radio3" name="radioDisabled"
                                                id="customRadioDisabled" class="form-check-input" disabled>
                                            <label class="custom-control-label" for="customRadioDisabled">No</label>
                                        </div>
                                    </div>
                                    <label class="form-label  mb-0 text-xs font-weight-bold">Attachments</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <label class="btn " style="background-color: #E1E7E7;">
                                            <img src="{{ asset('portal/assets/img/upload.png') }}" /> Choose File
                                            <input type="file" class="form-control" style="display: none;">
                                        </label>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <div class="  mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <button class="btn ms-auto btn-info mb-0 js-btn-next" type="button"
                                                title="Next">Next</button>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <!--single form panel-->
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">Vaccine</h5>
                                    <p class="text-sm text-info js-btn-next ">Skip</p>
                                </div>
                                <p class="text-sm  ">Lorem ipsum is a dummy text!</p>
                                <div class="multisteps-form__content">
                                    <div id="add-Supervision-template" class="row mt-3">
                                        <div class="col-md-12 mb-3">
                                            <select class="form-control" name="choices-vaccine" id="choices-vaccine">
                                                <option value="Choice 1" selected="">Vaccine Type</option>
                                                <option value="Choice 2">Vaccine A</option>
                                                <option value="Choice 3">Vaccine B</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Entry Data" />
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <select class="form-control" name="choices-doctors" id="choices-doctors">
                                                <option value="Choice 1" selected="">Doctor</option>
                                                <option value="Choice 2">Doctor A</option>
                                                <option value="Choice 3">Doctor B</option>
                                            </select>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <select class="form-control" name="choices-hospital" id="choices-hospital">
                                                <option value="Choice 1" selected="">Hospital</option>
                                                <option value="Choice 2">Hospital A</option>
                                                <option value="Choice 3">Hospital B</option>

                                            </select>
                                        </div>
                                    </div>
                                    <p id="add-Supervision" class="text-sm text-info text-end font-weight-bold"
                                        style="cursor: pointer;"><i class="fa fa-plus-circle mx-2"
                                            aria-hidden="true"></i>Add More</p>
                                    <div id="Supervision-plan"></div>
                                    <div class="d-flex justify-content-end">
                                        <div class="  mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <button class="btn ms-auto btn-info mb-0 js-btn-next" type="button"
                                                title="Next">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--single form panel-->
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white "
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">Allergies & Intolerance</h5>
                                    <p class="text-sm text-info js-btn-next ">Skip</p>
                                </div>
                                <p class="text-sm  ">Lorem ipsum is a dummy text!</p>
                                <div class="multisteps-form__content ">
                                    <div id="add-Visitors-template" class="row ">
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Allergy Name" />
                                        </div>
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Entry Data" />
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <select class="form-control" name="choices-doctors" id="choices-doctors-one">
                                                <option value="Choice 1" selected="">Doctor</option>
                                                <option value="Choice 2">Doctor A</option>
                                                <option value="Choice 3">Doctor B</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <select class="form-control" name="choices-hospital"
                                                id="choices-hospital-two">
                                                <option value="Choice 1" selected="">Hospital</option>
                                                <option value="Choice 2">Hospital A</option>
                                                <option value="Choice 3">Hospital B</option>

                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <div class="input-group input-group-outline">
                                                <textarea class="multisteps-form__textarea form-control mb-3" rows="3" placeholder="Add Details"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="input-group input-group-outline">
                                                <textarea class="multisteps-form__textarea form-control" rows="3" placeholder="Sensitivity"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <p id="add-Visitors" class="text-sm text-info text-end font-weight-bold"
                                        style="cursor: pointer;"><i class="fa fa-plus-circle mx-2 mt-3"
                                            aria-hidden="true"></i>Add More</p>
                                    <div id="Visitors-plan"></div>
                                    <div class="d-flex justify-content-end">
                                        <div class="  mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <button class="btn ms-auto btn-info mb-0 js-btn-next" type="button"
                                                title="Next">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white "
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">Past Surgeries</h5>
                                    <p class="text-sm text-info js-btn-next ">Skip</p>
                                </div>
                                <p class="text-sm  ">Lorem ipsum is a dummy text!</p>
                                <div class="multisteps-form__content ">
                                    <div id="add-Visitors-template" class="row ">
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Surgery Name" />
                                        </div>
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" value="2025-01-01"
                                                type="date" placeholder="Entry Data" />
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <select class="form-control" name="choices-doctors" id="choices-doctors-two">
                                                <option value="Choice 1" selected="">Doctor</option>
                                                <option value="Choice 2">Doctor A</option>
                                                <option value="Choice 3">Doctor B</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <select class="form-control" name="choices-hospital"
                                                id="choices-hospital-one">
                                                <option value="Choice 1" selected="">Hospital</option>
                                                <option value="Choice 2">Hospital A</option>
                                                <option value="Choice 3">Hospital B</option>

                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <div class="input-group input-group-outline">
                                                <textarea class="multisteps-form__textarea form-control mb-3" rows="3" placeholder="Add Details"></textarea>
                                            </div>
                                        </div>

                                        <div class="col-6" id="add-Accounts-template">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Attachments</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <label class="btn " style="background-color: #E1E7E7;">
                                                    <img src="{{ asset('portal/assets/img/upload.png') }}" /> Choose File
                                                    <input type="file" class="form-control" style="display: none;">
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-6">
                                            <p id="add-Accounts" class="text-sm text-info text-end font-weight-bold"
                                                style="cursor: pointer;"><i class="fa fa-plus-circle mx-2 mt-3"
                                                    aria-hidden="true"></i>Add More</p>
                                        </div>
                                    </div>

                                    <div id="Accounts-plan"></div>
                                    <div class="d-flex justify-content-end">
                                        <div class="  mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <button class="btn ms-auto btn-info mb-0 js-btn-next" type="button"
                                                title="Next">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">General Doctor's Notes</h5>
                                    <p class="text-sm text-info js-btn-next ">Skip</p>
                                </div>
                                <p class="text-sm  ">Lorem ipsum is a dummy text!</p>
                                <div class="multisteps-form__content ">
                                    <div class="row" id="add-Documents-template">
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Entry Data" />
                                        </div>

                                        <div class="col-md-12 mb-3">
                                            <select class="form-control" name="choices-doctors"
                                                id="choices-doctors-three">
                                                <option value="Choice 1" selected="">Doctor</option>
                                                <option value="Choice 2">Doctor A</option>
                                                <option value="Choice 3">Doctor B</option>
                                            </select>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <select class="form-control" name="choices-hospital"
                                                id="choices-hospital-three">
                                                <option value="Choice 1" selected="">Hospital</option>
                                                <option value="Choice 2">Hospital A</option>
                                                <option value="Choice 3">Hospital B</option>

                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <div class="input-group input-group-outline">
                                                <textarea class="multisteps-form__textarea form-control mb-3" rows="3" placeholder="Add Details"></textarea>
                                            </div>
                                        </div>

                                    </div>

                                    <p id="add-Documents" class="text-sm text-info text-end font-weight-bold"
                                        style="cursor: pointer;"><i class="fa fa-plus-circle mx-2 mt-3"
                                            aria-hidden="true"></i>Add More</p>
                                    <div id="Documents-plan"></div>
                                    <div class="d-flex justify-content-end">
                                        <div class="  mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <button class="btn ms-auto btn-info mb-0 js-btn-next" type="button"
                                                title="Next">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">Appointment Notes</h5>
                                    <p class="text-sm text-info js-btn-next ">Skip</p>
                                </div>
                                <p class="text-sm  ">Add the appointment notes with symptoms here!</p>
                                <div class="multisteps-form__content ">
                                    <div class="row" id="add-appointment-template">
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Entry Data" />
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <select class="form-control" name="choices-doctors"
                                                id="choices-doctors-four">
                                                <option value="Choice 1" selected="">Doctor</option>
                                                <option value="Choice 2">Doctor A</option>
                                                <option value="Choice 3">Doctor B</option>
                                            </select>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <select class="form-control" name="choices-hospital"
                                                id="choices-hospital-four">
                                                <option value="Choice 1" selected="">Hospital</option>
                                                <option value="Choice 2">Hospital A</option>
                                                <option value="Choice 3">Hospital B</option>

                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Symptom" />
                                        </div>
                                        <div class="col-12">
                                            <div class="input-group input-group-outline">
                                                <textarea class="multisteps-form__textarea form-control mb-3" rows="3" placeholder="Add Details"></textarea>
                                            </div>
                                        </div>

                                    </div>
                                    <p id="add-appointment" class="text-sm text-info text-end font-weight-bold"
                                        style="cursor: pointer;"><i class="fa fa-plus-circle mx-2 mt-3"
                                            aria-hidden="true"></i>Add More</p>
                                    <div id="appointment-plan"></div>
                                    <div class="d-flex justify-content-end">
                                        <div class="  mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <button class="btn ms-auto btn-info mb-0 js-btn-next" type="button"
                                                title="Next">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">Treatment</h5>
                                    <p class="text-sm text-info js-btn-next ">Skip</p>
                                </div>
                                <p class="text-sm  ">Add the treatment with symptoms here!</p>

                                <div class="multisteps-form__content ">
                                    <div class="mt-4 border-radius-lg" id="add-Treatment-template"
                                        style="border: 1px solid #DBDBDD;">
                                        <div class="table-responsive ">
                                            <table class="table table-flush" id="products-list">
                                                <thead class="" style="background-color: #EBEFFA;">
                                                    <tr>
                                                        <th class="text-dark w-20 opacity-9">Test Date</th>
                                                        <th class="text-dark opacity-9">INR</th>
                                                        <th class="text-dark opacity-9">Dose <br /> (mg/da)</th>
                                                        <th class="text-dark  opacity-9">Suggested Dose <br /> (mg/da)</th>
                                                        <th class="text-dark   opacity-9">Omits <br /> (Days)</th>
                                                        <th class="text-dark   opacity-9">Review<br /> (Days)</th>
                                                        <th class="text-dark   opacity-9">Suggested <br />Review (Days)
                                                        </th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>

                                                        <td>
                                                            <div class="input-group input-group-outline ">
                                                                <input class="form-control bg-white" type="text"
                                                                    placeholder="20-Oct-2023" />
                                                            </div>
                                                        </td>
                                                        <td class="text-sm">
                                                            <div class="input-group input-group-outline ">
                                                                <input class="form-control bg-white" type="text"
                                                                    placeholder="2.5" />
                                                            </div>
                                                        </td>
                                                        <td class="text-sm">
                                                            <div class="input-group input-group-outline ">
                                                                <input class="form-control bg-white" type="text"
                                                                    placeholder="2.5" />
                                                            </div>
                                                        </td>
                                                        <td class="text-sm">
                                                            <div class="input-group input-group-outline ">
                                                                <input class="form-control bg-white" type="text"
                                                                    placeholder="2.5" />
                                                            </div>
                                                        </td>
                                                        <td class="text-sm">
                                                            <div class="input-group input-group-outline ">
                                                                <input class="form-control bg-white" type="text"
                                                                    placeholder="2.5" />
                                                            </div>
                                                        </td>
                                                        <td class="text-sm">
                                                            <div class="input-group input-group-outline ">
                                                                <input class="form-control bg-white" type="text"
                                                                    placeholder="2.5" />
                                                            </div>
                                                        </td>
                                                        <td class="text-sm">
                                                            <div class="input-group input-group-outline ">
                                                                <input class="form-control bg-white" type="text"
                                                                    placeholder="7" />
                                                            </div>
                                                        </td>
                                                    </tr>

                                                </tbody>

                                            </table>
                                        </div>

                                    </div>
                                    <div id="Treatment-plan" class=""></div>
                                    <div class="row mt-3">
                                        <div class="col-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Attachments</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <label class="btn " style="background-color: #E1E7E7;">
                                                    <img src="{{ asset('portal/assets/img/upload.png') }}" /> Choose File
                                                    <input type="file" class="form-control" style="display: none;">
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <p id="add-Treatment" class="text-sm text-info text-end font-weight-bold"
                                                style="cursor: pointer;"><i class="fa fa-plus-circle mx-2 mt-3"
                                                    aria-hidden="true"></i>Add More</p>
                                            <div id="appointment-plan">
                                            </div>

                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <div class="  mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <a href="Patients.html">
                                                <button class="btn ms-auto btn-info mb-0 " type="button"
                                                    title="Next">Next</button>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        document.getElementById("add-Treatment").addEventListener("click", function() {
            let template = document.getElementById("add-Treatment-template");
            let newDocument = template.cloneNode(true);
            let inputs = newDocument.getElementsByTagName("input");
            for (let i = 0; i < inputs.length; i++) {
                inputs[i].value = "";
            }
            document.getElementById("Treatment-plan").appendChild(newDocument);
        });
        document.getElementById("add-appointment").addEventListener("click", function() {
            let template = document.getElementById("add-appointment-template");
            let newDocument = template.cloneNode(true);
            let inputs = newDocument.getElementsByTagName("input");
            for (let i = 0; i < inputs.length; i++) {
                inputs[i].value = "";
            }
            document.getElementById("appointment-plan").appendChild(newDocument);
        });
        document.getElementById("add-Documents").addEventListener("click", function() {
            let template = document.getElementById("add-Documents-template");
            let newDocument = template.cloneNode(true);
            let inputs = newDocument.getElementsByTagName("input");
            for (let i = 0; i < inputs.length; i++) {
                inputs[i].value = "";
            }
            document.getElementById("Documents-plan").appendChild(newDocument);
        });
        document.getElementById("add-Accounts").addEventListener("click", function() {

            let template = document.getElementById("add-Accounts-template");
            let newAaccounts = template.cloneNode(true);
            let inputs = newAaccounts.getElementsByTagName("input");
            for (let i = 0; i < inputs.length; i++) {
                inputs[i].value = "";
            }
            document.getElementById("Accounts-plan").appendChild(newAaccounts);
        });
        document.getElementById("add-Supervision").addEventListener("click", function() {
            let template = document.getElementById("add-Supervision-template");
            let newSupervision = template.cloneNode(true);
            let inputs = newSupervision.getElementsByTagName("input");
            for (let i = 0; i < inputs.length; i++) {
                inputs[i].value = ""; // Clear the input fields
            }
            document.getElementById("Supervision-plan").appendChild(newSupervision);
        });
        document.getElementById("add-Visitors").addEventListener("click", function() {

            let template = document.getElementById("add-Visitors-template");
            let newVisitors = template.cloneNode(true);
            let inputs = newVisitors.getElementsByTagName("input");
            for (let i = 0; i < inputs.length; i++) {
                inputs[i].value = ""; // Clear the input fields
            }
            document.getElementById("Visitors-plan").appendChild(newVisitors);
        });



        if (document.getElementById('choices-hospital')) {
            var element = document.getElementById('choices-hospital');
            const example = new Choices(element, {
                searchEnabled: false
            });
        };

        if (document.getElementById('choices-doctors')) {
            var element = document.getElementById('choices-doctors');
            const example = new Choices(element, {
                searchEnabled: false
            });
        };
        if (document.getElementById('choices-hospital-two')) {
            var element = document.getElementById('choices-hospital-two');
            const example = new Choices(element, {
                searchEnabled: false
            });
        };







        if (document.getElementById('choices-doctors-three')) {
            var element = document.getElementById('choices-doctors-three');
            const example = new Choices(element, {
                searchEnabled: false
            });
        };
        if (document.getElementById('choices-hospital-four')) {
            var element = document.getElementById('choices-hospital-four');
            const example = new Choices(element, {
                searchEnabled: false
            });
        };

        if (document.getElementById('choices-doctors-four')) {
            var element = document.getElementById('choices-doctors-four');
            const example = new Choices(element, {
                searchEnabled: false
            });
        };
        if (document.getElementById('choices-vaccine')) {
            var element = document.getElementById('choices-vaccine');
            const example = new Choices(element, {
                searchEnabled: false
            });
        };
    </script>
@endsection
