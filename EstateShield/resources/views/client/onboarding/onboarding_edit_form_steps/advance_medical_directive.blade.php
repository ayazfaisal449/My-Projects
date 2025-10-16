<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<div class="card">
    <div class="card-body">
        <div class="multisteps-form__content">
            <form id="AdvanceDirectivesSubmit">
                {{-- <input type="hidden" class="form-control trustInput" value="0" name="trust_id"> --}}
                <input type="hidden" class="form-control" value="{{ $basicInfo->id }}" name="trust_id">
                <div class="row mt-3">
                    <div class="col-12">

                        <p class="mb-1 navycolor"><b>Purpose:</b></p>
                        <p>To make your wishes known to all involved as to how to proceed with
                            your care.</p>
                    </div>
                    <div class="col-12">
                        <p class="mb-1 navycolor"><b>Background:</b></p>
                        <p>The following are some directions you may like to give doctors,
                            hospital and your healthcare agent, if at anytime you suffer a
                            terminal condition and it is determined that you will not recover
                            and:
                            1) your death is imminent or:
                            2) you are in a persistent vegetative state
                            where the provision of life prolonging procedures would only
                            artificially prolong the dying process.</p>

                    </div>
                    <div class="col-12">
                        <p class="mb-1 navycolor"><b>Instructions:</b></p>
                        <p>For each section, read and carefully consider the choices below.
                            These can then be discussed with your estate attorney to formally
                            document and make effective as part of your estate plan.</p>
                    </div>
                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="w-100">
                                    <tr>
                                        <th class="text-start " style="width: 70%">

                                        </th>

                                        <th class="text-center" style="width: 15%">
                                            <span class="">Select One</span>
                                        </th>

                                         <th class="text-center healthcareSattlor2" style="width: 15%">
                                            <span class="">Select One</span>
                                        </th>

                                    </tr>
                                </table>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-start " style="width: 70%">
                                                LIFE-SUSTAINING MEASURES
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="12">
                                                    <i class="fa text-white fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </th>

                                            <th class="text-center" style="width: 15%">
                                                <span class="dynamicSettlor1Name">{{ $basicInfo?->creators[0]?->settlor_name ?? 'Creator' }}</span>
                                            </th>

                                            <th class="text-center healthcareSattlor2" style="width: 15%">
                                                <span class="dynamicSettlor2Name">{{ $basicInfo?->creators[1]?->settlor_name ?? 'Co-Creator' }}</span>
                                            </th>

                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><span><b>DIRECTIVE #1:</b></span>
                                                <span>
                                                     I DO NOT WANT life-sustaining treatments. If life sustaining treatments are started,
                                                      I want them stopped. I want to be permitted to die naturally with only the administration
                                                       of medication or performance of any procedure deemed necessary to keep me as comfortable
                                                       and as free of pain as possible, even if such care prolongs my dying or shortens my life.
                                                </span>

                                            </td>
                                            <td class="text-center">
                                                <input type="radio" value="sustaining_1"
                                                    {{ $advancedirectives?->directives_life_sustaining_measure == 'sustaining_1' ? 'checked' : '' }}
                                                    name="directives_life_sustaining_measure">
                                            </td>

                                            <td class="text-center healthcareSattlor2">

                                                <input type="radio"
                                                    value="sustaining_1"{{ $advancedirectives2?->directives_life_sustaining_measure == 'sustaining_1' ? 'checked' : '' }}
                                                    name="directives_life_sustaining_measure2">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><span><b>DIRECTIVE #2:</b></span>
                                                <span>
                                                     I WANT all medically indicated treatments to preserve my life regardless of condition or prognosis—including
                                                      all life-sustaining measures without exception. Quality of life assessments must NOT factor into treatment
                                                      decisions. Provide comfort care alongside life-sustaining treatments, but never if it might hasten death.
                                                       Life preservation always takes priority. I expressly prohibit any action or omission intended
                                                      to or foreseeably leading to my death. My Agent must vigorously advocate for these directives. </span>

                                            </td>
                                            <td class="text-center">
                                                <input type="radio" value="sustaining_2"
                                                    name="directives_life_sustaining_measure"
                                                    {{ $advancedirectives?->directives_life_sustaining_measure == 'sustaining_2' ? 'checked' : '' }}>
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <input type="radio" value="sustaining_2"
                                                    name="directives_life_sustaining_measure2"
                                                    {{ $advancedirectives2?->directives_life_sustaining_measure == 'sustaining_2' ? 'checked' : '' }}>
                                            </td>

                                        </tr>
                                        {{-- <tr>
                                            <td>
                                                <span>
                                                    <b>DIRECTIVE #3: </b>  I WANT life-sustaining measures initiated when medically necessary, with immediate notification
                                                     to my Agent and family members of my condition or any significant changes. If after the time period I've listed below: (1)
                                                      my attending physician and a consulting specialist confirm no significant improvement with minimal recovery prospects, AND (2)
                                                       medical evaluation indicates my future quality of life would likely include severe cognitive impairment, inability to recognize
                                                        loved ones, inability to communicate, or permanent dependence on medical equipment for basic functions, I authorize my Agent
                                                         to discontinue life-sustaining treatments (including mechanical ventilation, dialysis, artificial nutrition/hydration, and
                                                          other extraordinary measures). I direct that comfort care continue, including pain management and palliative treatments,
                                                           even if such care might unintentionally affect my lifespan.
                                            </td>
                                            <td class="text-center">
                                                <input type="radio" value="sustaining_3"
                                                    name="directives_life_sustaining_measure"
                                                    {{ $advancedirectives?->directives_life_sustaining_measure == 'sustaining_3' ? 'checked' : '' }}>
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <input type="radio" value="sustaining_3"
                                                    name="directives_life_sustaining_measure2"
                                                    {{ $advancedirectives2?->directives_life_sustaining_measure == 'sustaining_3' ? 'checked' : '' }}>
                                            </td>


                                        </tr>
                                        <tr>
                                            <td>
                                                <span>
                                                    <b>I WANT</b> life-sustaining measures to
                                                    the extent that my Agent, after consulting
                                                    with my physicians, thinks they are
                                                    appropriate for me.
                                            </td>
                                            <td class="text-center">
                                                <input type="radio" value="sustaining_4"
                                                    name="directives_life_sustaining_measure"
                                                    {{ $advancedirectives?->directives_life_sustaining_measure == 'sustaining_4' ? 'checked' : '' }}>
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <input type="radio" value="sustaining_4"
                                                    name="directives_life_sustaining_measure2"
                                                    {{ $advancedirectives2?->directives_life_sustaining_measure == 'sustaining_4' ? 'checked' : '' }}>
                                            </td>



                                        </tr>
                                        <tr>
                                            <td>
                                                <span>
                                                    <b>I HAVE NO PREFERENCE</b> regarding the
                                                    use of life-sustaining measures.
                                            </td>
                                            <td class="text-center">
                                                <input type="radio" value="sustaining_5"
                                                    name="directives_life_sustaining_measure"
                                                    {{ $advancedirectives?->directives_life_sustaining_measure == 'sustaining_5' ? 'checked' : '' }}>
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <input type="radio" value="sustaining_5"
                                                    name="directives_life_sustaining_measure2"
                                                    {{ $advancedirectives2?->directives_life_sustaining_measure == 'sustaining_5' ? 'checked' : '' }}>
                                            </td>


                                        </tr> --}}
                                         <tr>
                                            <td>
                                               How many days do you consider to be a “reasonable” period of time for your Agent to decide when to discontinue life sustaining measures? </td>
                                            <td class="text-center">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="number" min="0" class="form-control "
                                                        name="days_life_sustaining_measure" value="{{ $advancedirectives?->days_life_sustaining_measure ?? '' }}"/>

                                                </div>
                                            </td>
                                            <td class="text-center healthcareSattlor2">
                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" min="0" class="form-control "
                                                        name="days_life_sustaining_measure2" value="{{ $advancedirectives2?->days_life_sustaining_measure ?? '' }}"/>

                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>


                        </div>

                    </div>

                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>

                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-start " style="width: 70%">
                                                RESUSCITATION
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="13">
                                                    <i class="fa text-white fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </th>

                                            <th class="text-center " style="width: 15%">
                                                <span class="dynamicSettlor1Name">{{ $basicInfo?->creators[0]?->settlor_name ?? 'Creator' }}</span>
                                            </th>

                                            <th class="text-center healthcareSattlor2" style="width: 15%">
                                                <span class="dynamicSettlor2Name">{{ $basicInfo?->creators[1]?->settlor_name ?? 'Co-Creator' }}</span>
                                            </th>

                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <b>I WANT </b> to be resuscitated if my heart
                                                stops or if I stop breathing. </span>

                                            </td>
                                            <td class="text-center">
                                                <input type="radio" name="directives_resuscitation"
                                                    value="resuscitation_1"
                                                    {{ $advancedirectives?->directives_resuscitation == 'resuscitation_1' ? 'checked' : '' }}>
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <input type="radio" name="directives_resuscitation2"
                                                    value="resuscitation_1"
                                                    {{ $advancedirectives2?->directives_resuscitation == 'resuscitation_1' ? 'checked' : '' }}>
                                            </td>


                                        </tr>
                                        <tr>
                                            <td>
                                                <b>I DO NOT WANT</b> to be resuscitated if my
                                                heart stops or if I stop breathing.
                                            </td>
                                            <td class="text-center">
                                                <input type="radio" name="directives_resuscitation"
                                                    value="resuscitation_2"
                                                    {{ $advancedirectives?->directives_resuscitation == 'resuscitation_2' ? 'checked' : '' }}>
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <input type="radio" name="directives_resuscitation2"
                                                    value="resuscitation_2"
                                                    {{ $advancedirectives2?->directives_resuscitation == 'resuscitation_2' ? 'checked' : '' }}>
                                            </td>

                                        </tr>
                                        {{-- <tr>
                                <td>
                                    <b>I DO NOT WANT</b> to be resuscitated if my
                                    heart stops or if I stop breathing.
                                </td>
                                <td class="text-center">
                                    <input type="radio" name="directives_resuscitation" value="resuscitation_3">
                                </td>


                            </tr> --}}

                                    </tbody>
                                </table>
                            </div>


                        </div>

                    </div>
                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-start " colspan="2" style="width: 70%">ORGAN
                                                DONATION
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="14">
                                                    <i class="fa text-white fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </th>

                                            <th class="text-center" style="width: 15%">
                                                <span class="dynamicSettlor1Name">{{ $basicInfo?->creators[0]?->settlor_name ?? 'Creator' }}</span>
                                            </th>

                                            <th class="text-center healthcareSattlor2" style="width: 15%">
                                                <span class="dynamicSettlor2Name">{{ $basicInfo?->creators[1]?->settlor_name ?? 'Co-Creator' }}</span>
                                            </th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="2">
                                                <b>I WANT</b> to donate any organ or tissue that would be of value for transplant.
                                                 My Agent shall have the power to direct the donation of all or any part of my body for transplant.
                                            </td>
                                            <td class="text-center">
                                                <input type="radio" name="organ_donation"
                                                    value="organ_donation_1"{{ $advancedirectives?->organ_donation == 'organ_donation_1' ? 'checked' : '' }}>
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <input type="radio" name="organ_donation2"
                                                    value="organ_donation_1"{{ $advancedirectives2?->organ_donation == 'organ_donation_1' ? 'checked' : '' }}>
                                            </td>


                                        </tr>
                                        <tr>
                                           <td colspan="2">
                                                <b>I DO NOT WANT</b> to donate any of my organs or tissues.
                                            </td>
                                            <td class="text-center">
                                                <input type="radio" name="organ_donation" value="organ_donation_2"
                                                    {{ $advancedirectives?->organ_donation == 'organ_donation_2' ? 'checked' : '' }}>
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <input type="radio" name="organ_donation2" value="organ_donation_2"
                                                    {{ $advancedirectives2?->organ_donation == 'organ_donation_2' ? 'checked' : '' }}>
                                            </td>

                                        </tr>
{{--
                                        <tr>
                                            <td colspan="2">
                                                <b>I HAVE NO PREFERENCE</b> regarding donation
                                                of my organs and tissues.
                                            </td>

                                            <td class="text-center">
                                                <input type="radio" name="organ_donation" value="organ_donation_3"
                                                    {{ $advancedirectives?->organ_donation == 'organ_donation_3' ? 'checked' : '' }}>
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <input type="radio" name="organ_donation2" value="organ_donation_3"
                                                    {{ $advancedirectives2?->organ_donation == 'organ_donation_3' ? 'checked' : '' }}>
                                            </td>

                                        </tr> --}}
                                        <tr>
                                            <td colspan="2">
                                                <b>I WANT</b> to donate only the following
                                                organs and tissue and only for the specified
                                                purpose(s) below:
                                            </td>

                                            <td class="text-center">
                                                <input type="radio" name="organ_donation" value="organ_donation_4"
                                                    {{ $advancedirectives?->organ_donation == 'organ_donation_4' ? 'checked' : '' }}>
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <input type="radio" name="organ_donation2" value="organ_donation_4"
                                                    {{ $advancedirectives2?->organ_donation == 'organ_donation_4' ? 'checked' : '' }}>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td style="border-bottom-width: 0;">
                                                Specific Organ(s) I Wish to Donate is/are:
                                            </td>
                                            <td style="border-bottom-width: 0;">
                                                <p class="text-xs text-bolder dynamicSettlor1Name">{{ $basicInfo?->creators[0]?->settlor_name ?? 'Creator' }} </p>
                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control"
                                                        name="donate_orgin_name"
                                                        value="{{ $advancedirectives?->donate_orgin_name ?? '' }}">
                                                </div>
                                            </td>

                                            <td style="border-bottom-width: 0;" class="healthcareSattlor2">
                                                <p class="text-xs text-bolder dynamicSettlor2Name">{{ $basicInfo?->creators[1]?->settlor_name ?? 'Co-Creator' }} </p>
                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control"
                                                        name="donate_orgin_name2"
                                                        value="{{ $advancedirectives2?->donate_orgin_name ?? '' }}">
                                                </div>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td style="border-bottom-width: 0;">
                                                Specific Purpose(s)
                                            </td>
                                            <td style="border-bottom-width: 0;">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control"
                                                        name="donate_orgin_purpose"
                                                        value="{{ $advancedirectives?->donate_orgin_purpose ?? '' }}">
                                                </div>
                                            </td>

                                            <td style="border-bottom-width: 0;" class="healthcareSattlor2">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control"
                                                        name="donate_orgin_purpose2"
                                                        value="{{ $advancedirectives2?->donate_orgin_purpose ?? '' }}">
                                                </div>
                                            </td>

                                            <td class="text-center">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>


                        </div>

                    </div>


                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>

                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-start " style="width: 70%">
                                                CONFLICTS
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                                data-id="37">
                                                <i class="fa text-white fa-question-circle fs-5" aria-hidden="true"></i>
                                                                </button>
                                            </th>

                                            <th class="text-center" style="width: 15%">
                                                <span class="dynamicSettlor1Name">{{ $basicInfo?->creators[0]?->settlor_name ?? 'Creator' }}</span>
                                            </th>

                                            <th class="text-center healthcareSattlor2" style="width: 15%">
                                                <span class="dynamicSettlor2Name">{{ $basicInfo?->creators[1]?->settlor_name ?? 'Co-Creator' }}</span>
                                            </th>

                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                If my Health Care Agent disagrees with my physicians
                                                concerning whether there is reasonable hope of my
                                                recovery or regaining a meaningful quality of life, or
                                                if there is a conflict between directions in my written
                                                medical advanced directives and instructions from my
                                                Health Care Agent, the selected party shall control:

                                            </td>
                                            <td class="text-center">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <select class="form-control" name="directives_conflicts">
                                                        <option value="my_physician"
                                                            {{ $advancedirectives?->directives_conflicts == 'my_physician' ? 'selected' : '' }}>
                                                            My Physician</option>
                                                        <option value="my_healthcare_agent"
                                                            {{ $advancedirectives?->directives_conflicts == 'my_healthcare_agent' ? 'selected' : '' }}>
                                                            My Healthcare Agent</option>
                                                        <option value="my_instructions"
                                                            {{ $advancedirectives?->directives_conflicts == 'my_instructions' ? 'selected' : '' }}>
                                                            My Instructions</option>
                                                    </select>
                                                </div>
                                            </td>

                                            <td class="text-center healthcareSattlor2">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <select class="form-control" name="directives_conflicts2">
                                                        <option value="my_physician"
                                                            {{ $advancedirectives2?->directives_conflicts == 'my_physician' ? 'selected' : '' }}>
                                                            My Physician</option>
                                                        <option value="my_healthcare_agent"
                                                            {{ $advancedirectives2?->directives_conflicts == 'my_healthcare_agent' ? 'selected' : '' }}>
                                                            My Healthcare Agent</option>
                                                        <option value="my_instructions"
                                                            {{ $advancedirectives2?->directives_conflicts == 'my_instructions' ? 'selected' : '' }}>
                                                            My Instructions</option>
                                                    </select>
                                                </div>
                                            </td>



                                        </tr>


                                    </tbody>
                                </table>
                            </div>


                        </div>

                    </div>

                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>

                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-start " style="width: 70%">
                                                RELEASE AGENT FROM LIABILITY
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="15">
                                                    <i class="fa text-white fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </th>

                                            <th class="text-center" style="width: 15%">
                                                <span class="dynamicSettlor1Name">{{ $basicInfo?->creators[0]?->settlor_name ?? 'Creator' }}</span>
                                            </th>

                                            <th class="text-center healthcareSattlor2" style="width: 15%">
                                                <span class="dynamicSettlor2Name">{{ $basicInfo?->creators[1]?->settlor_name ?? 'Co-Creator' }}</span>
                                            </th>

                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                My Health Care Agent <b>SHALL NOT</b> incur any
                                                liability to me or my estate for making reasonable
                                                choices, in good faith, concerning the actions
                                                authorized in my advanced medical directives
                                            </td>
                                            <td class="text-center">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <select class="form-control" name="release_agent_liability">
                                                        <option value="1"
                                                            {{ $advancedirectives?->release_agent_liability == '1' ? 'selected' : '' }}>
                                                            Release my agent from liability</option>
                                                        <option value="0"
                                                            {{ $advancedirectives?->release_agent_liability == '0' ? 'selected' : '' }}>
                                                            Do not release my agent from liability</option>

                                                    </select>
                                                </div>
                                            </td>
                                            <td class="text-center healthcareSattlor2">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <select class="form-control" name="release_agent_liability2">
                                                        <option value="1"
                                                            {{ $advancedirectives2?->release_agent_liability == '1' ? 'selected' : '' }}>
                                                            Release my agent from liability</option>
                                                        <option value="0"
                                                            {{ $advancedirectives2?->release_agent_liability == '0' ? 'selected' : '' }}>
                                                            Do not release my agent from liability</option>

                                                    </select>
                                                </div>
                                            </td>


                                        </tr>


                                    </tbody>
                                </table>
                            </div>


                        </div>

                    </div>
                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>

                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-start " style="width: 70%">
                                                DISPOSITION OF REMAINS
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                                data-id="38">
                                                <i class="fa text-white fa-question-circle fs-5" aria-hidden="true"></i>
                                                                </button>
                                            </th>

                                            <th class="text-center" style="width: 15%">
                                                <span class="dynamicSettlor1Name">{{ $basicInfo?->creators[0]?->settlor_name ?? 'Creator' }}</span>
                                            </th>

                                            <th class="text-center healthcareSattlor2" style="width: 15%">
                                                <span class="dynamicSettlor2Name">{{ $basicInfo?->creators[1]?->settlor_name ?? 'Co-Creator' }}</span>
                                            </th>

                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Burial </td>
                                            <td class="text-center">
                                                <input type="radio" name="Disposition_burial"
                                                    {{ $advancedirectives?->Disposition_burial == '1' ? 'checked' : '' }}
                                                    value="1">
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <input type="radio" name="Disposition_burial2"
                                                    {{ $advancedirectives2?->Disposition_burial == '1' ? 'checked' : '' }}
                                                    value="1">
                                            </td>

                                        </tr>

                                        <tr>
                                            <td>
                                                Cremation </td>
                                            <td class="text-center ">
                                                <input type="radio" name="Disposition_burial"
                                                    {{ $advancedirectives?->Disposition_burial == '2' ? 'checked' : '' }}
                                                    value="2">
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <input type="radio" name="Disposition_burial2"
                                                    {{ $advancedirectives2?->Disposition_burial == '2' ? 'checked' : '' }}
                                                    value="2">
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>Mausoleum </td>
                                            <td class="text-center ">
                                                <input type="radio" name="Disposition_burial"
                                                    {{ $advancedirectives?->Disposition_burial == '3' ? 'checked' : '' }}
                                                    value="3">
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <input type="radio" name="Disposition_burial2"
                                                    {{ $advancedirectives2?->Disposition_burial == '3' ? 'checked' : '' }}
                                                    value="3">
                                            </td>

                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-start " style="width: 70%">
                                                AUTOPSY(<small class="text-xs">Select only One</small>)

                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="12">
                                                    <i class="fa text-white fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>                                            </th>

                                            <th class="text-center" style="width: 15%">
                                                <span class="dynamicSettlor1Name">{{ $basicInfo?->creators[0]?->settlor_name ?? 'Creator' }}</span>
                                            </th>

                                            <th class="text-center healthcareSattlor2" style="width: 15%">
                                                <span class="dynamicSettlor2Name">{{ $basicInfo?->creators[1]?->settlor_name ?? 'Co-Creator' }}</span>
                                            </th>

                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <b>I WANT </b> an autopsy under any circumstances </span>

                                            </td>
                                            <td class="text-center">
                                                <input type="radio" name="directives_autopsy" value="1"
                                                    {{ $advancedirectives?->directives_autopsy == '1' ? 'checked' : '' }}>
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <input type="radio" name="directives_autopsy2" value="1"
                                                    {{ $advancedirectives2?->directives_autopsy == '1' ? 'checked' : '' }}>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>
                                                <b>I WANT</b> an autopsy if my doctor recommends it.
                                            </td>
                                            <td class="text-center">
                                                <input type="radio" name="directives_autopsy" value="2"
                                                    {{ $advancedirectives?->directives_autopsy == '2' ? 'checked' : '' }}>
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <input type="radio" name="directives_autopsy2" value="2"
                                                    {{ $advancedirectives2?->directives_autopsy == '2' ? 'checked' : '' }}>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>
                                                <b>I DO NOT</b> WANT an autopsy .
                                            </td>
                                            <td class="text-center">
                                                <input type="radio" name="directives_autopsy" value="3"
                                                    {{ $advancedirectives?->directives_autopsy == '3' ? 'checked' : '' }}>
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <input type="radio" name="directives_autopsy2" value="3"
                                                    {{ $advancedirectives2?->directives_autopsy == '3' ? 'checked' : '' }}>
                                            </td>

                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-start " style="width: 50%">
                                                FUNERAL ARRANGEMENTS
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                                data-id="39">
                                                <i class="fa text-white fa-question-circle fs-5" aria-hidden="true"></i>
                                                                </button>
                                            </th>

                                            <th class="text-center" style="width: 25%">
                                                <span class="dynamicSettlor1Name">{{ $basicInfo?->creators[0]?->settlor_name ?? 'Creator' }}</span>
                                            </th>

                                            <th class="text-center healthcareSattlor2" style="width: 25%">
                                                <span class="dynamicSettlor2Name">{{ $basicInfo?->creators[1]?->settlor_name ?? 'Co-Creator' }}</span>
                                            </th>

                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                Person in charge of final arrangements </td>
                                            <td class="text-center">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control NameDataList"
                                                        name="funeral_arrangements_person"
                                                        value="{{ $advancedirectives?->funeral_arrangements_person ?? '' }}"
                                                        oninput="NameDataList()" list="NameDataList"  />
                                                        <datalist id="NameDataList">

                                                        </datalist>

                                                </div>
                                            </td>

                                            <td class="text-center healthcareSattlor2">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control NameDataList"
                                                        name="funeral_arrangements_person2"
                                                        value="{{ $advancedirectives2?->funeral_arrangements_person ?? '' }}"
                                                        oninput="NameDataList()" list="NameDataList"  />
                                                        <datalist id="NameDataList">

                                                        </datalist>

                                                </div>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>
                                                Telephone Number </td>
                                            <td class="text-center">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control usersTelephoneList"
                                                        name="arrangements_person_telephone"
                                                        value="{{ $advancedirectives?->arrangements_person_telephone ?? '' }}"
                                                        oninput="backupUsersTelephoneList()"
                                                        list="backupUsersTelephoneList" />
                                                        <datalist id="backupUsersTelephoneList">
                                                        </datalist>

                                                </div>
                                            </td>

                                            <td class="text-center healthcareSattlor2">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control usersTelephoneList"
                                                        name="arrangements_person_telephone2"
                                                        value="{{ $advancedirectives2?->arrangements_person_telephone ?? '' }}"
                                                        oninput="backupUsersTelephoneList()"
                                                        list="backupUsersTelephoneList"/>
                                                        <datalist id="backupUsersTelephoneList">
                                                        </datalist>

                                                </div>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>
                                                Address, City, State of Person In Charge </td>
                                            <td class="text-center">
                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control usersAddressList"
                                                        name="arrangements_person_address"
                                                        value="{{ $advancedirectives?->arrangements_person_address ?? '' }}"
                                                        oninput="backupUsersAddressList()"
                                                            list="backupUsersAddressList"/>
                                                        <datalist id="backupUsersAddressList">
                                                        </datalist>
                                                </div>
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control usersAddressList"
                                                        name="arrangements_person_address2"
                                                        value="{{ $advancedirectives2?->arrangements_person_address ?? '' }}"
                                                        oninput="backupUsersAddressList()"
                                                            list="backupUsersAddressList" />
                                                        <datalist id="backupUsersAddressList">
                                                        </datalist>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>
                                                Place of Service </td>
                                            <td class="text-center">
                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control "
                                                        name="funeral_service_name"
                                                        value="{{ $advancedirectives?->funeral_service_name ?? '' }}" />
                                                </div>
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control"
                                                        name="funeral_service_name2"
                                                        value="{{ $advancedirectives2?->funeral_service_name ?? '' }}" />
                                                </div>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>
                                                Name, Address, City, State of Service
                                            <td class="text-center">
                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control usersAddressList"
                                                        name="funeral_service_address"
                                                        value="{{ $advancedirectives?->funeral_service_address ?? '' }}"
                                                        oninput="backupUsersAddressList()"
                                                        list="backupUsersAddressList" />
                                                        <datalist id="backupUsersAddressList">
                                                        </datalist>
                                                </div>
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control usersAddressList"
                                                        name="funeral_service_address2"
                                                        value="{{ $advancedirectives2?->funeral_service_address ?? '' }}"
                                                        oninput="backupUsersAddressList()"
                                                            list="backupUsersAddressList" />
                                                        <datalist id="backupUsersAddressList">
                                                        </datalist>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>
                                                Name of Pallbearers (Please Ask The Individuals)
                                            <td class="text-center">
                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control NameDataList"
                                                        name="pallbearers_name"
                                                        value="{{ $advancedirectives?->pallbearers_name ?? '' }}"
                                                        oninput="NameDataList()" list="NameDataList" />
                                                        <datalist id="NameDataList">

                                                        </datalist>

                                                </div>
                                            </td>

                                            <td class="text-center healthcareSattlor2">
                                                <div class="input-group input-group-outline mb-3 is-filled ">
                                                    <input type="text" class="form-control NameDataList"
                                                        name="pallbearers_name2"
                                                        value="{{ $advancedirectives2?->pallbearers_name ?? '' }}"
                                                        oninput="NameDataList()" list="NameDataList" />
                                                        <datalist id="NameDataList">

                                                        </datalist>

                                                </div>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>
                                                Funeral Speaker(s)
                                            <td class="text-center ">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control NameDataList" name="funeral_speaker"
                                                        value="{{ $advancedirectives?->funeral_speaker ?? '' }}"
                                                        oninput="NameDataList()" list="NameDataList" />
                                                        <datalist id="NameDataList">

                                                        </datalist>

                                                </div>
                                            </td>

                                            <td class="text-center healthcareSattlor2">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control NameDataList"
                                                        name="funeral_speaker2"
                                                        value="{{ $advancedirectives2?->funeral_speaker ?? '' }}"
                                                        oninput="NameDataList()" list="NameDataList" />
                                                        <datalist id="NameDataList">

                                                        </datalist>

                                                </div>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>
                                                Requested Readings, if applicable </td>
                                            <td class="text-center">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control"
                                                        name="requested_readings"
                                                        value="{{ $advancedirectives?->requested_readings ?? '' }}" />

                                                </div>
                                            </td>

                                            <td class="text-center healthcareSattlor2">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control"
                                                        name="requested_readings2"
                                                        value="{{ $advancedirectives2?->requested_readings ?? '' }}" />

                                                </div>
                                            </td>

                                        </tr>

                                        <tr>
                                            <td>
                                                Favorite Music, if applicable
                                            <td class="text-center">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control" name="favorite_music"
                                                        value="{{ $advancedirectives?->favorite_music ?? '' }}" />

                                                </div>
                                            </td>

                                            <td class="text-center healthcareSattlor2">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control" name="favorite_music2"
                                                        value="{{ $advancedirectives2?->favorite_music ?? '' }}" />

                                                </div>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>
                                                Burial Wardrobe & Jewelry, if applicable
                                            <td class="text-center">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control" name="burial_wardrobe"
                                                        value="{{ $advancedirectives?->burial_wardrobe ?? '' }}" />

                                                </div>
                                            </td>

                                            <td class="text-center healthcareSattlor2">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <input type="text" class="form-control"
                                                        name="burial_wardrobe2"
                                                        value="{{ $advancedirectives2?->burial_wardrobe ?? '' }}" />

                                                </div>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>
                                                Any additional thoughts and requests
                                            <td class="text-center">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <textarea class="form-control" rows="6" name="directives_additional_througts">{{ $advancedirectives?->directives_additional_througts ?? '' }}</textarea>

                                                </div>
                                            </td>

                                            <td class="text-center healthcareSattlor2">

                                                <div class="input-group input-group-outline mb-3 is-filled">
                                                    <textarea class="form-control" rows="6" name="directives_additional_througts2">{{ $advancedirectives2?->directives_additional_througts ?? '' }}</textarea>

                                                </div>
                                            </td>

                                        </tr>
                                    </tbody>
                                </table>
                            </div>


                        </div>

                    </div>
                    <div class="button-row d-flex mt-4">
                        <div class="flex-grow-1">
                            <button class=" btn bg-gradient-light mb-0 js-btn-prev" type="button"
                                title="Prev">Prev</button>
                        </div>
                        <button class="btn  btn-primary btn-3d ms-auto  mb-0 me-3  btn-sm  save-only" type="submit"
                        title="Save Only" data-type="2">Save</button>
                        <button class="btn bg-gradient-warning mb-0 me-3 save-exist " type="submit"
                            title="Dashboard" data-type="0">Save & Exit</button>

                        <button class="btn btn-primary btn-3d ms-auto ps-3 mb-0  btn-sm  save-next" type="submit"
                            title="Save & Next" data-type="1">Save & Next</button>

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    $(document).ready(function() {
        // Define pairs of related input fields
        const inputPairs = [
            { first: 'funeral_arrangements_person', second: 'funeral_arrangements_person2' },
            { first: 'arrangements_person_telephone', second: 'arrangements_person_telephone2' },
            { first: 'arrangements_person_address', second: 'arrangements_person_address2' },
            { first: 'funeral_service_name', second: 'funeral_service_name2' },
            { first: 'funeral_service_address', second: 'funeral_service_address2' },
            { first: 'pallbearers_name', second: 'pallbearers_name2' },
            { first: 'funeral_speaker', second: 'funeral_speaker2' },
            { first: 'requested_readings', second: 'requested_readings2' },
            { first: 'favorite_music', second: 'favorite_music2' },
            { first: 'burial_wardrobe', second: 'burial_wardrobe2' },
            { first: 'directives_additional_througts', second: 'directives_additional_througts2' }
        ];

        function toggleFields(firstFieldName, secondFieldName) {
            const firstField = $(`.form-control[name="${firstFieldName}"]`);
            const secondField = $(`.form-control[name="${secondFieldName}"]`);

      }

        function handleDisabledFieldClick(event) {

            const secondField = $(event.target);
            const secondFieldName = secondField.attr('name');
            const pair = inputPairs.find(pair => pair.second === secondFieldName);
            const firstField = $(`.form-control[name="${pair.first}"]`);

            if (firstField.val().trim() === "") {

                    // Show toaster message
                    toastr.warning("Please fill left side first");

                    // Redirect focus to the first field
                    firstField.focus();

            } else {
                console.log("No matching pair found for:", secondFieldName);
            }
        }

        // Apply the toggling function to all pairs
        inputPairs.forEach(pair => {
            $(`.form-control[name="${pair.first}"]`).on('input', function() {
                toggleFields(pair.first, pair.second);
            });

            $(`.form-control[name="${pair.second}"]`).on('click', handleDisabledFieldClick);

            // Initial call to set the correct state on page load
            toggleFields(pair.first, pair.second);
        });
    });

</script>
{{-- <script>
    populateSettlorNames()
</script> --}}
