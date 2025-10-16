<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <style>
        .trust-page {
            /*   width: 700px;*/
            /* Assuming standard A4 size (210mm x 297mm) */
            height: 100%;
            margin: 0px;
            padding: 10px;
            background-color: #fff;
            text-align: justify;
            /* border: 1px solid #ccc;*/
            font-family: 'Times New Roman';
            color: #000000;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }


        .logo img {
            width: 100px;
        }

        .print-button {
            padding: 10px 20px;
            font-size: 16px;
            background-color: hsl(118, 76%, 42%);
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        .reject-button {
            padding: 10px 20px;
            font-size: 16px;
            background-color: red;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        h1 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            /* margin-left: 100px; */
            color: #000000;
        }
        h4 {
            font-size: 16px !important;
        }


        p {
            font-size: 16px;
            line-height: 1.6;
            color: #000000;
            text-align: justify;
            margin-top: 5px;
            padding-left: 0px !important

        }

        #date {
            border-bottom: 1px solid #000000;
            display: inline-block;
            width: 10%;
            /* Adjust the width as needed */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000000;
            padding: 10px;
            text-align: left;
            padding-block: 0px;
        }

        th {
            background-color: black color: #fff;
        }

        td {
            font-size: 16px;
            line-height: 1.6;
            color: #000000;
            text-align: justify;
            margin-top: 5px;
        }

        hr {
            margin: 30px 0;
            /* Add some space above and below the horizontal line */
            border: none;
            border-top: 2px solid #ccc;
            width: 20%;
        }

        #line-first {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 30%;
            /* Adjust the width as needed */
            margin-top: 20px;
            float: left;
        }

        #line-second {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 30%;
            /* Adjust the width as needed */
            /* margin-top: 43px; */
        }

        #line-third {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 30%;
            /* Adjust the width as needed */
            /* margin-top: 43px;  */
        }

        #line-f {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 25%;
            /* Adjust the width as needed */
            margin-top: 10px;
            /* Adjust the margin as needed */
            margin-left: 62;
        }

        #line-g {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 25%;
            /* Adjust the width as needed */
            margin-left: 61%;
            float: left;

        }

        #line-h {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 25%;
            /* Adjust the width as needed */
            margin-left: 62%;

        }

        #signature {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 30%;
            /* Adjust the width as needed */
            margin-top: 10px;
            /* Adjust the margin as needed */

        }


        #date {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 30%;
            /* Adjust the width as needed */
            margin-top: 10px;
            /* Adjust the margin as needed */

        }

        #name-print {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 28%;
            /* Adjust the width as needed */
            margin-top: 10px;
            /* Adjust the margin as needed */

        }

        #sign {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 10%;
            /* Adjust the width as needed */
            margin-top: 10px;
            /* Adjust the margin as needed */

        }

        #dayof {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 15%;
            /* Adjust the width as needed */
            margin-top: 10px;
            /* Adjust the margin as needed */
        }

        #sig {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 43%;
            /* Adjust the width as needed */
            margin-top: 10px;/
        }

        .radioInput {
            margin: auto;
            display: flex;
        }

        .no-print {
            display: none;
        }
        ul li{
            font-size: 16px;
            line-height: 1.6;
        }
        strong{
            font-size: 16px;
        }
    </style>
    <title> MyEstateShield – USVI Wills & Trusts</title>
</head>

<body>
    <div class="trust-page print-content">
        {{-- <div class="header">
            <div class="logo">
                <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('backend/assets/img/Logo.png'))) }}"
                    alt="Logo">
            </div>
        </div> --}}
        <h1 style="text-align: center;">ADVANCED DIRECTIVES FOR HEALTHCARE</h1>
        <p> I,<strong style="color: #000000"> {{ $onboardbacis->creators[0]->settlor_name ?? 'SETTLOR #1' }}</strong>,
            write this document as a directive regarding my medical care. I revoke any prior advance dircetives for health care and durable power of attorney for health care.</p>

        <h4 style="margin-bottom: 5px;">PART I. MY DURABLE POWER OF ATTORNEY FOR HEALTH CARE</h4>
        <p>I appoint this person to make decisions about my medical care if there ever comes a time when I cannot make
            those decisions myself.
            I appoint this person to make decisions about my medical care if there ever comes a time when I cannot make
            those decisions myself.
            I want the person I appointed, my doctors, my family, and others to be guided by decisions I have made in
            the parts of the form that follow: </p>
                <p style="margin-bottom: 2px;"><strong>Name:</strong><span style="padding-left: 60px;">
                    @if ($healthcareAgent1s1)
                    {{ $healthcareAgent1s1->healthcare_agent_name ?? 'HEALTH CARE AGENT #1' }}
                @else
                    HEALTH CARE AGENT #1
                @endif
                </span>
            </p>
            <p style="margin-bottom: 2px;"><strong>Telephone:</strong><span style="padding-left: 28px;">
                @if ($healthcareAgent1s1)
                {{ $healthcareAgent1s1->healthcare_agent_telephone ?? 'HEALTH CARE AGENT#1 TEL#' }}
            @else
                HEALTH CARE AGENT#1 TEL#
            @endif
            </span>
        </p>
        <p style="margin-bottom: 2px;"><strong>Mobile:</strong><span style="padding-left: 50px;">
            @if ($healthcareAgent1s1)
            {{ $healthcareAgent1s1->healthcare_agent_mobile ?? 'HEALTH CARE AGENT#1 CELL#' }}
        @else
            HEALTH CARE AGENT#1 CELL#
        @endif
        </span>
    </p>
    <p style="margin-bottom: 2px;"><strong>Address:</strong><span style="padding-left: 41px;">
        @if ($healthcareAgent1s1)
        {{ $healthcareAgent1s1->healthcare_agent_address ?? 'HEALTH CARE AGENT #1 ADDRESS' }}
    @else
        HEALTH CARE AGENT #1 ADDRESS
    @endif
    </span>
</p>
        <p style="margin-bottom:5px !important;margin-top:15px !important;">If the person above cannot or will not make
            decisions for me, I appoint
            this person:</p>
            <p style="margin-bottom: 2px;"><strong>Name:</strong><span style="padding-left: 60px;">
                @if ($healthcareAgent2s1)
                {{ $healthcareAgent2s1->healthcare_agent_name ?? 'HEALTH CARE AGENT #1' }}
            @else
                HEALTH CARE AGENT #1
            @endif
            </span>
        </p>
        <p style="margin-bottom: 2px;"><strong>Telephone:</strong><span style="padding-left: 28px;">
            @if ($healthcareAgent2s1)
            {{ $healthcareAgent2s1->healthcare_agent_telephone ?? 'HEALTH CARE AGENT#1 TEL#' }}
        @else
            HEALTH CARE AGENT#1 TEL#
        @endif
        </span>
    </p>
    <p style="margin-bottom: 2px;"><strong>Mobile:</strong><span style="padding-left: 50px;">
        @if ($healthcareAgent2s1)
        {{ $healthcareAgent2s1->healthcare_agent_mobile ?? 'HEALTH CARE AGENT#1 CELL#' }}
    @else
        HEALTH CARE AGENT#1 CELL#
    @endif
    </span>
</p>
<p style="margin-bottom: 2px;"><strong>Address:</strong><span style="padding-left: 41px;">
    @if ($healthcareAgent2s1)
    {{ $healthcareAgent2s1->healthcare_agent_address ?? 'HEALTH CARE AGENT #1 ADDRESS' }}
@else
    HEALTH CARE AGENT #1 ADDRESS
@endif
</span>
</p>

            <!--New Page insert-->
            <p style="margin-top: 15px;">
                <strong> <u>AGENT'S AUTHORITY</u></strong><br>
                My Agent is authorized to act for me in all matters relating
                 to my health care. My Agent's powers include, but are not limited to: </p>

                 <ul>
                    <li>
                        Full power to consent, refuse consent, or withdraw consent to all medical, surgical,
                         hospital and related health care treatments and procedures on my behalf, according to
                          my wishes as stated in this document, or as stated in separate Advanced Medical Directives,
                           Living Will, or other similar type document, or as expressed to my Agent by me.
                    </li>
                    <li>Full power to make decisions on whether to provide, withhold, or withdraw artificial
                        nutrition and hydration on my behalf, according to my wishes as stated in this document, or as
                         stated in separate Advanced Medical Directives, Living Will, or other similar type document, or
                          as expressed to my Agent by me. </li>
                    <li>Full power to review and receive any information regarding my physical or mental health,
                        including medical and hospital records, in accordance with the Health Insurance Portability
                        and Accountability Act of 1996, 42 USC 1320d ("HIPAA"), and the American Recovery
                         and Reinvestment Act of 2009 ("ARRA"). </li>
                    <li>Full power to sign any releases in order to obtain this information.</li>
                    <li>Full power to sign any documents required to request, withdraw, or
                         refuse treatment or to be released or transferred to another medical facility. </li>
                 </ul>
                 <p>
                 My Agent does not have authority to act for me for any other purpose unrelated to my health care.
                  All of my Agent's actions under this power during any period when I am unable to make or communicate
                   health care decisions have the same effect on my heirs, devisees and personal representatives as if I were competent and acting for myself.
            </p>
            <p style="margin-top: 15px;">
                <strong> <u>WHEN AGENT'S AUTHORITY BECOMES EFFECTIVE </u></strong><br>
                The designation of my Agent will become effective as soon as this document is signed and will remain in effect until my death, or until I revoke
                 it. This designation will not be affected by my subsequent disability or incompetence.
            </p>
            <p style="margin-top: 15px;">
                <strong> <u>AGENT'S OBLIGATIONS </u></strong><br>
                My Agent will make health care decisions for me in accordance with this document, and in accordance with any instructions I give in Advanced Medical Directives,
                 Living Will or other such document (either included in this document or as a separate document), and my other wishes to the extent known to my Agent. To the
                  extent my wishes are unknown, my Agent will make health care decisions for me in accordance with what my Agent determines to be in my best interest. In
                   determining my best interest, my Agent will consider my personal values to the extent known to my Agent.
            </p>
            <p style="margin-top: 15px;">
                <strong> <u>EFFECT OF COPY</u></strong><br>
                A copy of this Designation of Health Care Agent has the same effect as the original.
            </p>
            <p style="margin-top: 15px;">
                <strong> <u>SEVERABILITY</u></strong><br>
                If any part or parts of this Designation of Health Care Agent is found to be invalid
                 or illegal under applicable law by a court of competent jurisdiction, the invalidity or
                  illegality of such part or parts shall not in any way affect the remaining parts, and this
                   document shall be construed as though the invalid or illegal part or parts had never been
                    included herein. But if the intent of this Designation of Health Care Agent would be
                     defeated by such construction, then it shall not be so construed.

            </p>
            <div style="page-break-after: always;"></div>
        <h4 style=" margin-bottom: 2px;">PART 2. MY LIVING WILL </h4>
        <h4 style=" margin-top: 10px;margin-bottom:0px">LIFE SUSTAINING MEASURES (Select Only One)</h4>

        <table>
            <tr>
                <td style="width: 55%;"> <strong> <u>I WANT</u> </strong> treatment or care to be provided to me if
                    necessary to keep me alive. Subjective
                    evaluations of my future quality of life are not to be a factor. I want the administration of
                    medication or performance of any procedure
                    deemed necessary to keep me as comfortable and free of pain as possible, but not to the extent that
                    such care would shorten my life.
                    I do not want any treatment to be performed on me or withdrawn from me at any time with the intent
                    to cause my death or with the
                    knowledge that such action or omission will unavoidably lead to my death.</td>
                <td style="width:15%;">
                    <input class="radioInput" readonly disabled type="radio"
                        {{ $advanceDirectives?->directives_life_sustaining_measure === 'sustaining_2' ? 'checked' : '' }}>
                </td>
            </tr>


            <tr>
                <td style="width: 55%;"> <strong> <u>I WANT</u> </strong>life-sustaining measures to be started as
                    necessary and I want my Agent and other
                    family members to be advised of my condition or change in condition as soon as possible thereafter.
                    If there is no significant improvement
                    in my condition after my Agent considers a reasonable length of time, I would like my Agent at that
                    point to direct my physicians to
                    discontinue further life sustaining treatments, permitting me to die naturally with only the
                    administration of medication or performance
                    of any procedure deemed necessary to keep me as comfortable and as free of pain as possible, even if
                    such care prolongs my dying or
                    shortens my life.</td>
                <td style="width:15%;">
                    <input class="radioInput" readonly disabled type="radio"
                        {{ $advanceDirectives?->directives_life_sustaining_measure === 'sustaining_3' ? 'checked' : '' }}>
                </td>
            </tr>
            <tr>
                <td style="width: 55%;"> <strong> <u>I WANT</u> </strong>life-sustaining measures to the extent that my
                    Agent, after consulting with my physicians,
                    thinks they are appropriate for me.</td>
                <td style="width:15%;">
                    <input class="radioInput" readonly disabled type="radio"
                        {{ $advanceDirectives?->directives_life_sustaining_measure === 'sustaining_4' ? 'checked' : '' }}>
                </td>
            </tr>
            <tr>
                <td style="width: 55%;"> <strong> <u>I DO NOT WANT</u>
                    </strong> life-sustaining treatments. If life sustaining treatments are started, I want them
                    stopped. I want to be permitted to die naturally
                    with only the administration of medication or performance of any procedure deemed necessary to keep
                    me as comfortable and as free of pain as
                    possible, even if such care prolongs my dying or shortens my life.</td>
                <td style="width:15%;">
                    <input class="radioInput" readonly disabled type="radio"
                        {{ $advanceDirectives?->directives_life_sustaining_measure === 'sustaining_1' ? 'checked' : '' }}>
                </td>
            </tr>
            <tr>
                <td style="width: 55%;"> <strong> <u>I HAVE NO PREFERENCE</u> </strong>regarding the use of
                    life-sustaining measures.</td>
                <td style="width:15%;">
                    <input class="radioInput" readonly disabled type="radio"
                        {{ $advanceDirectives?->directives_life_sustaining_measure === 'sustaining_5' ? 'checked' : '' }}>
                </td>
            </tr>

        </table>
        <div style="page-break-after: always;"></div>
        <h4 style="margin-top: 20px; margin-bottom: 0px;">RESUSCITATION</h4>
        <table>
            <tr>
                <td style="width: 65%;"> <strong> <u>I WANT</u> </strong>to be resuscitated if my heart stops or if I
                    stop breathing. </td>
                <td style="width:18%;">
                    <input class="radioInput" readonly disabled type="radio"
                        {{ $advanceDirectives?->directives_resuscitation === 'resuscitation_1' ? 'checked' : '' }}>
                </td>
            </tr>

            <tr>
                <td style="width: 65%;"> <strong> <u>I DO NOT WANT</u> </strong> to be resuscitated if my heart stops or
                    if I stop breathing. </td>
                <td style="width:18%;">
                    <input class="radioInput" readonly disabled type="radio"
                        {{ $advanceDirectives?->directives_resuscitation === 'resuscitation_2' ? 'checked' : '' }}>
                </td>
            </tr>






        </table>
        {{-- <div style="page-break-after: always;"></div> --}}
        <h4 style="margin-top: 20px; margin-bottom: 0px;">ORGAN DONATION (Select Only One)</h4>
        <table>

            <tr>
                <td style="width: 77%;"> <strong> <u>I WANT</u> </strong> to donate any organ or tissue that would be of
                    value for transplant.
                    My Agent shall have the power to direct the donation of all or any part of my body for transplant.
                </td>
                <td style="width:15.5%;">
                    <input class="radioInput" readonly disabled type="radio"
                        {{ $advanceDirectives?->organ_donation === 'organ_donation_1' ? 'checked' : '' }}>
                </td>
            </tr>

            <tr>
                <td style="width: 77%;"> <strong> <u>I DO NOT WANT</u> </strong>to donate any of my organs or tissues.
                </td>
                <td style="width:15.5%;">
                    <input class="radioInput" readonly disabled type="radio"
                        {{ $advanceDirectives?->organ_donation === 'organ_donation_2' ? 'checked' : '' }}>
                </td>
            </tr>

            <tr>
                <td style="width: 77%;"> <strong> <u>I HAVE NO PREFERENCE </u> </strong>regarding donation of my organs
                    and tissues.</td>
                <td style="width:15.5%;">
                    <input class="radioInput" readonly disabled type="radio"
                        {{ $advanceDirectives?->organ_donation === 'organ_donation_3' ? 'checked' : '' }}>
                </td>
            </tr>

            <tr>
                <td style="width: 55%;">
                    <strong><u>I WANT</u></strong> to donate only the following organs and tissue and only for the
                    specified purpose(s) below:
                </td>
                <td style="width:15.5%;">
                    <input class="radioInput" readonly disabled type="radio"
                        {{ $advanceDirectives?->organ_donation === 'organ_donation_4' ? 'checked' : '' }}>
                </td>
            </tr>
            <tr>

                <td style="width: 65%;">
                    <p style="margin-bottom:0px">Specific Organ(s) I Wish to Donate is/are: </p>
                    <p style="margin-bottom:0px"> <span style="margin-right:200px;">{{ $advanceDirectives?->donate_orgin_name ?? '' }}</span></p>

                    <p style="margin-bottom:0px">Purpose: </p>
                    <p style="margin-bottom:0px"> <span style="margin-right:200px;">{{ $advanceDirectives?->donate_orgin_purpose ?? '' }}</span>
                    </p>


                </td>
                <td style="width:21.5%;"></td>
            </tr>
        </table>
        {{-- <div style="page-break-after: always;"></div> --}}
        <h4 style="margin-top: 20px; margin-bottom: 0px;">CONFLICTS (Select Only One)</h4>

        <table>

            <tr>
                <td style="width: 65%;"> If my Health Care Agent disagrees with my physicians concerning whether there
                    is reasonable hope of my
                    recovery or regaining a meaningful quality of life, or if there is a conflict between directions in
                    my written medical advanced
                    directives and instructions from my Health Care Agent, the selected party shall control: </td>
                <td style="width:18.5%;">
                    <p style="margin: auto;">
                        {{ $advanceDirectives?->directives_conflicts == 'my_healthcare_agent'
                            ? 'My Healthcare Agent'
                            : ($advanceDirectives?->directives_conflicts == 'my_physician'
                                ? 'My Physician'
                                : ($advanceDirectives?->directives_conflicts == 'my_instructions'
                                    ? 'My Instructions'
                                    : 'NA')) }}
                    </p>
                </td>
            </tr>

        </table>
        <div style="page-break-after: always;"></div>
        <h4 style="margin-top: 20px; margin-bottom: 0px;">DISPOSITION OF REMAINS (Select Only One)</h4>

        <table>

            <tr>
                <td style="width: 65%;"> Burial</td>
                <td style="width:18.5%;">
                    <p style="margin: auto;">

                        {{ $advanceDirectives?->Disposition_burial == '1' ? 'Yes' : 'No' }}</p>
                </td>
            </tr>
            <tr>
                <td style="width: 65%;"> Cremation</td>
                <td style="width:18.5%;">
                    <p style="margin: auto;">
                        {{ $advanceDirectives?->Disposition_burial == '2' ? 'Yes' : 'No' }}</p>
                </td>
            </tr>
            <tr>
                <td style="width: 65%;"> Mausoleum</td>
                <td style="width:18.5%;">
                    <p style="margin: auto;">
                        {{ $advanceDirectives?->Disposition_burial == '3' ? 'Yes' : 'No' }}</p>
                </td>
            </tr>
        </table>

        <h4 style="margin-top: 20px; margin-bottom: 0px;">AUTOPSY (Select Only One)</h4>

        <table>

            <tr>
                <td style="width: 65%;">I <strong><u> WANT</u></strong> an autopsy under any circumstance.</td>
                <td style="width:19%;">
                    <input class="radioInput" readonly disabled type="radio"
                        {{ $advanceDirectives?->directives_autopsy === '1' ? 'checked' : '' }}>
                </td>
            </tr>


            <tr>
                <td style="width: 65%;"> I <strong><u>WANT</u></strong> an autopsy if my doctor recommends it.</td>
                <td style="width:19%;">
                    <input class="radioInput" readonly disabled type="radio"
                        {{ $advanceDirectives?->directives_autopsy === '2' ? 'checked' : '' }}>
                </td>
            </tr>


            <tr>
                <td style="width: 65%;"> I <strong><u>DO NOT</u></strong> want an autopsy.</td>
                <td style="width:19%;">
                    <input class="radioInput" readonly disabled type="radio"
                        {{ $advanceDirectives?->directives_autopsy === '3' ? 'checked' : '' }}>
                </td>
            </tr>
        </table>


        <h4 style="margin-top: 20px; margin-bottom: 0px;">FUNNERAL ARRANGEMENTS (Answer Any That Apply)</h4>

        <table>
            <tr>
                <td style="width: 65%;padding-top:6px !important;padding-bottom:6px !important">Person in charge of final arrangements</td>
                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                    <p style="margin: auto;">
                        {{ $advanceDirectives?->funeral_arrangements_person ?? '' }}</p>
                </td>
            </tr>
            <tr>
                <td style="width: 65%;padding-top:6px !important;padding-bottom:6px !important">Telephone Number</td>
                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                    <p style="margin: auto;">
                        {{ $advanceDirectives?->arrangements_person_telephone ?? '' }}</p>
                </td>
            </tr>


            <tr>
                <td style="width: 65%;padding-top:6px !important;padding-bottom:6px !important">Address, City, State of Person in Charge</td>
                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                    <p style="margin: auto;">
                        {{ $advanceDirectives?->arrangements_person_address ?? '' }}</p>
                </td>
            </tr>
            <tr>
                <td style="width: 65%;padding-top:6px !important;padding-bottom:6px !important"> Place of Service</td>
                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                    <p style="margin: auto;"> {{ $advanceDirectives?->funeral_service_name ?? '' }}
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width: 65%;padding-top:6px !important;padding-bottom:6px !important">Name, Address, City, State of Service</td>
                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                    <p style="margin: auto;">
                        {{ $advanceDirectives?->funeral_service_address ?? '' }}
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width: 65%;padding-top:6px !important;padding-bottom:6px !important">Name of Pallbearers (Please Ask the Individuals)</td>
                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                    <p style="margin: auto;"> {{ $advanceDirectives?->pallbearers_name ?? '' }}</p>
                </td>
            </tr>

            <tr>
                <td style="width: 65%;padding-top:6px !important;padding-bottom:6px !important">Funeral Speaker(s)</td>
                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                    <p style="margin: auto;"> {{ $advanceDirectives?->funeral_speaker ?? '' }}</p>
                </td>
            </tr>


            <tr>
                <td style="width: 65%;padding-top:6px !important;padding-bottom:6px !important">Requested Readings, if applicable</td>
                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                    <p style="margin: auto;"> {{ $advanceDirectives?->requested_readings ?? '' }}
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width: 65%;padding-top:6px !important;padding-bottom:6px !important">Favourite Music, if applicable</td>
                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                    <p style="margin: auto;"> {{ $advanceDirectives?->favorite_music ?? '' }}</p>
                </td>
            </tr>



            <tr>
                <td style="width: 65%;padding-top:6px !important;padding-bottom:6px !important">Burial Wardrobe & Jewellery, if applicable</td>
                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                    <p style="margin: auto;"> {{ $advanceDirectives?->burial_wardrobe ?? '' }}</p>
                </td>
            </tr>

            <tr>
                <td style="width: 65%;padding-top:6px !important;padding-bottom:6px !important">Any Additional Thoughts or Requests</td>
                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                    <p style="margin: auto;">
                        {{ $advanceDirectives?->directives_additional_througts ?? '' }}</p>
                </td>
            </tr>
        </table>
        <div style="page-break-after: always;"></div>
        <h4 style=" margin-bottom: 2px;">PART 3. GENERAL PROVISIONS</h4>
        <h4 style=" margin-top: 10px; margin-bottom: 0px;">RELEASE FROM LIABILITY (Select Only One)</h4>

        <table>

            <tr>
                <td style="width: 55%;"> My Health Care Agent <strong>SHALL NOT</strong> incur any liability to me or
                    my estate for making reasonable
                    choices, in good faith, concerning the actions authorized in my advanced medical directives.</td>
                <td style="width:19%;">
                    <p style="margin: auto;">
                        {{ $advanceDirectives?->release_agent_liability == '1' ? 'Yes' : 'No' }}</p>
                </td>
            </tr>
        </table>
        <h4 style=" margin-bottom: 2px;">PART 4. DURATION</h4>
        <p>This instrument shall remain in full force and in effect as long as I may live and shall not be affected by
            any disability or physical
            incapacity. </p>


        <h4 style=" margin-top: 20px; margin-bottom: 2px;"> PART 5. SIGNATURES</h4>
        <h4 style=" margin-top: 10px; margin-bottom: 2px;">A. YOUR SIGNATURE </h4>
        <p>By my signature below, I show that I understand the purpose and the effect of this document. </p>
        <p style=" margin-top: 2px; margin-bottom: 2px;"><strong>Signature:</strong> <span
            id="signature"></span> <strong style="margin-left: 80px;">Date:</strong> <span
            id="date"></span></p>
        <p style=" margin-top: 30px;"><strong>Name Printed:</strong> <span id="name-print"> </span></p>
 <div style="page-break-after: always;"></div>
        <h4 style=" margin-top: 33px; margin-bottom: 5px;">B. YOUR WITNESSES’ SIGNATURES </h4>

        <p>I believe the person who has signed this advanced directive to be of sound mind, that he/she signed or
            acknowledged this advance
            directive in my presence and that he/she appears not to be acting under pressure, duress, fraud, or undue
            influence. </p>

        <p style=" margin-top: 25px; margin-bottom: 2px;"> <strong>WITNESS # 1</strong></p>

        <p><strong>Signature:</strong> <span id="signature"></span> <strong style="margin-left: 80px;">Date:</strong>
            <span id="date"></span></p>


        <p><strong>Name Printed:</strong><span id="name-print"></span> </p>


        <p style=" margin-top: 25px; margin-bottom: 2px;"> <strong>WITNESS # 2</strong></p>


        <p><strong>Signature:</strong><span id="signature"></span> <strong style="margin-left: 80px;">Date:</strong>
            <span id="date"></span></p>


        <p><strong>Name Printed:</strong><span id="name-print"></span> </p>

        {{-- <div style="page-break-after: always;"></div> --}}
        <h4 style="color: #000000;margin-left:0px; margin-top: 30px; margin-bottom: 2px;">NOTARY ACKNOWLEDGMENT</h4>
        <p style="margin-bottom: 2px;">UNITED STATES VIRGIN ISLANDS</p>
        <p style="margin-bottom: 2px; margin-top: 0px;">JUDICIAL DIVISION OF <span id="signature" style="width: 470px;"></span></p>

        <p style="margin-bottom: 2px;margin-top:10px;">The foregoing instrument was acknowledged before me on this date <span
                id="dayof"  style="width: 206px;"></span></p>
        <br>
        by <strong style="color: #000000">{{ $onboardbacis->creators[0]->settlor_name ?? 'SETTLOR #1' }}</strong>.

        <br>
        <br>
        <span style="margin-top: 30px;width:644px" id="sig"></span>
        <br>
       <p> Notary Public in and for the United States Virgin Islands</p>

        <p style="margin-top: 30px;">My commission expires: <span style="width:482px !important"
                id="sig"></span></p>

        {{-- <h4 style="color: #000000;margin-left:2px; margin-top: 30px; margin-bottom: 10px;">INSERT NOTARY SEAL BELOW</h4> --}}

        <!--***********Settlor 2 section-->
        @if (isset($onboardbacis->creators[1]))
            <div style="page-break-after: always;"></div>
            <div style="margin-top: 5px">
                {{-- <div class="header">
                    <div class="logo">
                        <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('backend/assets/img/Logo.png'))) }}"
                            alt="Logo">
                    </div>
                </div> --}}
                <h1 style="text-align: center;">ADVANCED DIRECTIVES FOR HEALTHCARE</h1>
                <p> I,<strong style="color: #000000"> {{ $onboardbacis->creators[1]->settlor_name }}</strong>, write
                    this document as a directive regarding my medical care. I revoke any prior advance dircetives for health care and durable power of attorney for health care</p>

                <h4>PART I. MY DURABLE POWER OF ATTORNEY FOR HEALTH CARE</h4>
                <p>I appoint this person to make decisions about my medical care if there ever comes a time when I
                    cannot make those decisions myself.
                    I appoint this person to make decisions about my medical care if there ever comes a time when I
                    cannot make those decisions myself.
                    I want the person I appointed, my doctors, my family, and others to be guided by decisions I have
                    made in the parts of the form that follow: </p>
                    <p style="margin-bottom: 2px;"><strong>Name:</strong><span style="padding-left: 60px;">
                        @if ($healthcareAgent1s2)
                        {{ $healthcareAgent1s2->healthcare_agent_name ?? 'HEALTH CARE AGENT #1' }}
                    @else
                        HEALTH CARE AGENT #1
                    @endif
                    </span>
                </p>
                <p style="margin-bottom: 2px;"><strong>Telephone:</strong><span style="padding-left: 28px;">
                    @if ($healthcareAgent1s2)
                    {{ $healthcareAgent1s2->healthcare_agent_telephone ?? 'HEALTH CARE AGENT#1 TEL#' }}
                @else
                    HEALTH CARE AGENT#1 TEL#
                @endif
                </span>
            </p>
            <p style="margin-bottom: 2px;"><strong>Mobile:</strong><span style="padding-left: 50px;">
                @if ($healthcareAgent1s2)
                {{ $healthcareAgent1s2->healthcare_agent_mobile ?? 'HEALTH CARE AGENT#1 CELL#' }}
            @else
                HEALTH CARE AGENT#1 CELL#
            @endif
            </span>
        </p>
        <p style="margin-bottom: 2px;"><strong>Address:</strong><span style="padding-left: 41px;">
            @if ($healthcareAgent1s2)
            {{ $healthcareAgent1s2->healthcare_agent_address ?? 'HEALTH CARE AGENT #1 ADDRESS' }}
        @else
            HEALTH CARE AGENT #1 ADDRESS
        @endif
        </span>
    </p>

                <p style="margin-bottom:5px !important;margin-top:15px !important;">If the person above cannot or will
                    not make decisions for me, I appoint this person:</p>
                    <p style="margin-bottom: 2px;"><strong>Name:</strong><span style="padding-left: 60px;">
                        @if ($healthcareAgent2s2)
                        {{ $healthcareAgent2s2->healthcare_agent_name ?? 'HEALTH CARE AGENT #1' }}
                    @else
                        HEALTH CARE AGENT #1
                    @endif
                    </span>
                </p>
                <p style="margin-bottom: 2px;"><strong>Telephone:</strong><span style="padding-left: 28px;">
                    @if ($healthcareAgent2s2)
                    {{ $healthcareAgent2s2->healthcare_agent_telephone ?? 'HEALTH CARE AGENT#1 TEL#' }}
                @else
                    HEALTH CARE AGENT#1 TEL#
                @endif
                </span>
            </p>
            <p style="margin-bottom: 2px;"><strong>Mobile:</strong><span style="padding-left: 50px;">
                @if ($healthcareAgent2s2)
                {{ $healthcareAgent2s2->healthcare_agent_mobile ?? 'HEALTH CARE AGENT#1 CELL#' }}
            @else
                HEALTH CARE AGENT#1 CELL#
            @endif
            </span>
        </p>
        <p style="margin-bottom: 2px;"><strong>Address:</strong><span style="padding-left: 41px;">
            @if ($healthcareAgent2s2)
            {{ $healthcareAgent2s2->healthcare_agent_address ?? 'HEALTH CARE AGENT #1 ADDRESS' }}
        @else
            HEALTH CARE AGENT #1 ADDRESS
        @endif
        </span>
    </p>
                         <!--New Page insert-->
            <p style="margin-top: 15px;">
                <strong> <u>AGENT'S AUTHORITY</u></strong><br>
                My Agent is authorized to act for me in all matters relating
                 to my health care. My Agent's powers include, but are not limited to: </p>

                 <ul>
                    <li>
                        Full power to consent, refuse consent, or withdraw consent to all medical, surgical,
                         hospital and related health care treatments and procedures on my behalf, according to
                          my wishes as stated in this document, or as stated in separate Advanced Medical Directives,
                           Living Will, or other similar type document, or as expressed to my Agent by me.
                    </li>
                    <li>Full power to make decisions on whether to provide, withhold, or withdraw artificial
                        nutrition and hydration on my behalf, according to my wishes as stated in this document, or as
                         stated in separate Advanced Medical Directives, Living Will, or other similar type document, or
                          as expressed to my Agent by me. </li>
                    <li>Full power to review and receive any information regarding my physical or mental health,
                        including medical and hospital records, in accordance with the Health Insurance Portability
                        and Accountability Act of 1996, 42 USC 1320d ("HIPAA"), and the American Recovery
                         and Reinvestment Act of 2009 ("ARRA"). </li>
                    <li>Full power to sign any releases in order to obtain this information.</li>
                    <li>Full power to sign any documents required to request, withdraw, or
                         refuse treatment or to be released or transferred to another medical facility. </li>
                 </ul>
                 <p>
                 My Agent does not have authority to act for me for any other purpose unrelated to my health care.
                  All of my Agent's actions under this power during any period when I am unable to make or communicate
                   health care decisions have the same effect on my heirs, devisees and personal representatives as if I were competent and acting for myself.
            </p>
            <p style="margin-top: 15px;">
                <strong> <u>WHEN AGENT'S AUTHORITY BECOMES EFFECTIVE </u></strong><br>
                The designation of my Agent will become effective as soon as this document is signed and will remain in effect until my death, or until I revoke
                 it. This designation will not be affected by my subsequent disability or incompetence.
            </p>
            <p style="margin-top: 15px;">
                <strong> <u>AGENT'S OBLIGATIONS </u></strong><br>
                My Agent will make health care decisions for me in accordance with this document, and in accordance with any instructions I give in Advanced Medical Directives,
                 Living Will or other such document (either included in this document or as a separate document), and my other wishes to the extent known to my Agent. To the
                  extent my wishes are unknown, my Agent will make health care decisions for me in accordance with what my Agent determines to be in my best interest. In
                   determining my best interest, my Agent will consider my personal values to the extent known to my Agent.
            </p>
            <p style="margin-top: 15px;">
                <strong> <u>EFFECT OF COPY</u></strong><br>
                A copy of this Designation of Health Care Agent has the same effect as the original.
            </p>
            <p style="margin-top: 15px;">
                <strong> <u>SEVERABILITY</u></strong><br>
                If any part or parts of this Designation of Health Care Agent is found to be invalid
                 or illegal under applicable law by a court of competent jurisdiction, the invalidity or
                  illegality of such part or parts shall not in any way affect the remaining parts, and this
                   document shall be construed as though the invalid or illegal part or parts had never been
                    included herein. But if the intent of this Designation of Health Care Agent would be
                     defeated by such construction, then it shall not be so construed.

            </p>

                        <h4 style=" margin-bottom: 2px;">PART 2. MY LIVING WILL </h4>
                        <h4 style=" margin-top: 10px;;margin-bottom:0px;">LIFE SUSTAINING MEASURES (Select Only One)
                        </h4>

                        <table>
                            <tr>
                                <td style="width: 55%;padding-block:0px;"> <strong> <u>I WANT</u> </strong> treatment
                                    or care to be provided to me if necessary to keep me alive. Subjective
                                    evaluations of my future quality of life are not to be a factor. I want the
                                    administration of medication or performance of any procedure
                                    deemed necessary to keep me as comfortable and free of pain as possible, but not to
                                    the extent that such care would shorten my life.
                                    I do not want any treatment to be performed on me or withdrawn from me at any time
                                    with the intent to cause my death or with the
                                    knowledge that such action or omission will unavoidably lead to my death.</td>
                                <td style="width:15%;">
                                    <input class="radioInput" readonly disabled type="radio"
                                        {{ $advanceDirectives2?->directives_life_sustaining_measure === 'sustaining_2' ? 'checked' : '' }}>
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 55%;padding-block:0px;"> <strong> <u>I WANT</u>
                                    </strong>life-sustaining measures to be started as necessary and I want my Agent and
                                    other
                                    family members to be advised of my condition or change in condition as soon as
                                    possible thereafter. If there is no significant improvement
                                    in my condition after my Agent considers a reasonable length of time, I would like
                                    my Agent at that point to direct my physicians to
                                    discontinue further life sustaining treatments, permitting me to die naturally with
                                    only the administration of medication or performance
                                    of any procedure deemed necessary to keep me as comfortable and as free of pain as
                                    possible, even if such care prolongs my dying or
                                    shortens my life.</td>
                                <td style="width:15%;">
                                    <input class="radioInput" readonly disabled type="radio"
                                        {{ $advanceDirectives2?->directives_life_sustaining_measure === 'sustaining_3' ? 'checked' : '' }}>
                                </td>
                            </tr>
                            <div style="page-break-after: always;"></div>
                            <tr>
                                <td style="width: 55%;padding-block:0px;"> <strong> <u>I WANT</u>
                                    </strong>life-sustaining measures to the extent that my Agent, after consulting with
                                    my physicians,
                                    thinks they are appropriate for me.</td>
                                <td style="width:15%;">
                                    <input class="radioInput" readonly disabled type="radio"
                                        {{ $advanceDirectives2?->directives_life_sustaining_measure === 'sustaining_4' ? 'checked' : '' }}>
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 55%;padding-block:0px;"> <strong> <u>I DO NOT WANT</u>
                                    </strong> life-sustaining treatments. If life sustaining treatments are started, I
                                    want them stopped. I want to be permitted to die naturally
                                    with only the administration of medication or performance of any procedure deemed
                                    necessary to keep me as comfortable and as free of pain as
                                    possible, even if such care prolongs my dying or shortens my life.</td>

                                <td style="width:15%;">
                                    <input class="radioInput" readonly disabled type="radio"
                                        {{ $advanceDirectives2?->directives_life_sustaining_measure === 'sustaining_1' ? 'checked' : '' }}>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 55%;padding-block:0px;"> <strong> <u>I HAVE NO PREFERENCE</u>
                                    </strong>regarding the use of
                                    life-sustaining measures.</td>
                                <td style="width:15%;">
                                    <input class="radioInput" readonly disabled type="radio"
                                        {{ $advanceDirectives2?->directives_life_sustaining_measure === 'sustaining_5' ? 'checked' : '' }}>
                                </td>
                            </tr>

                        </table>

                        <div style="page-break-after: always;"></div>
                        <h4 style="margin-top: 20px; margin-bottom: 0px;">RESUSCITATION</h4>

                        <table>
                            <tr>
                                <td style="width: 65%;padding-block:0px;"> <strong> <u>I WANT</u> </strong>to be
                                    resuscitated if my heart stops or if I stop breathing. </td>
                                <td style="width:18%;">
                                    <input class="radioInput" readonly disabled type="radio"
                                        {{ $advanceDirectives2?->directives_resuscitation === 'resuscitation_1' ? 'checked' : '' }}>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 65%;padding-block:0px;"> <strong> <u>I DO NOT WANT</u> </strong> to
                                    be resuscitated if my heart stops or if I stop breathing. </td>
                                <td style="width:18%;">
                                    <input class="radioInput" readonly disabled type="radio"
                                        {{ $advanceDirectives2?->directives_resuscitation === 'resuscitation_2' ? 'checked' : '' }}>
                                </td>
                            </tr>






                        </table>
                        {{-- <div style="page-break-after: always;"></div> --}}
                        <h4 style="margin-top: 20px; margin-bottom: 0px;padding-block:0px;">ORGAN DONATION (Select Only One)</h4>
                        <table>

                            <tr>
                                <td style="width: 65%;padding-block:0px;"> <strong> <u>I WANT</u> </strong> to donate
                                    any organ or tissue that would be of value for transplant.
                                    My Agent shall have the power to direct the donation of all or any part of my body
                                    for transplant. </td>
                                <td style="width:15.5%;">
                                    <input class="radioInput" readonly disabled type="radio"
                                        {{ $advanceDirectives2?->organ_donation === 'organ_donation_1' ? 'checked' : '' }}>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 65%;padding-block:0px;"><strong> <u>I DO NOT WANT</u> </strong>to
                                    donate any of my organs or tissues.
                                </td>
                                <td style="width:15.5%;padding-block:0px;">
                                    <input class="radioInput" readonly disabled type="radio"
                                        {{ $advanceDirectives2?->organ_donation === 'organ_donation_2' ? 'checked' : '' }}>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 65%;padding-block:0px;"> <strong> <u>I HAVE NO PREFERENCE </u>
                                    </strong>regarding donation of my organs and tissues.</td>
                                <td style="width:15.5%;">
                                    <input class="radioInput" readonly disabled type="radio"
                                        {{ $advanceDirectives2?->organ_donation === 'organ_donation_3' ? 'checked' : '' }}>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 65%;padding-block:0px;">
                                    <strong><u>I WANT</u></strong> to donate only the following organs and tissue and
                                    only for the specified purpose(s) below:
                                </td>
                                <td style="width:15.5%;">
                                    <input class="radioInput" readonly disabled type="radio"
                                        {{ $advanceDirectives2?->organ_donation === 'organ_donation_4' ? 'checked' : '' }}>
                                </td>
                            </tr>

                            <tr>

                                <td style="width: 65%;padding-block:0px;">
                                    <p>Specific Organ(s) I Wish to Donate is/are: </p>
                                    <p> <span style="margin-right:380px;">
                                            {{ $advanceDirectives2?->donate_orgin_name ?? '' }}</span></p>

                                    <p>Purpose: </p>
                                    <p><span style="margin-right:340px;">
                                            {{ $advanceDirectives2?->donate_orgin_purpose ?? '' }}</span></p>

                                    {{-- <span id="line-first">
                                    </span> --}}
                                    {{-- <span id="line-g"></span> --}}
                                </td>
                                <td style="width:18%;"></td>
                            </tr>




                        </table>

                        <h4 style="margin-top: 20px; margin-bottom: 0px;">CONFLICTS (Select Only One)</h4>

                        <table>

                            <tr>
                                <td style="width: 65%;padding-block:0px;"> If my Health Care Agent disagrees with my
                                    physicians concerning whether there is reasonable hope of my
                                    recovery or regaining a meaningful quality of life, or if there is a conflict
                                    between directions in my written medical advanced
                                    directives and instructions from my Health Care Agent, the selected party shall
                                    control:</td>
                                <td style="width:18%;">
                                    <p style="margin: auto">
                                        {{ $advanceDirectives2?->directives_conflicts == 'my_healthcare_agent'
                                            ? 'My Healthcare Agent'
                                            : ($advanceDirectives2?->directives_conflicts == 'my_physician'
                                                ? 'My Physician'
                                                : ($advanceDirectives2?->directives_conflicts == 'my_instructions'
                                                    ? 'My Instructions'
                                                    : 'NA')) }}
                                    </p>
                                </td>
                            </tr>






                        </table>


                        <div style="page-break-after: always;"></div>
                        <h4 style="margin-top: 20px; margin-bottom: 0px;padding-block:0px;">DISPOSITION OF REMAINS
                            (Select Only One)</h4>

                        <table>

                            <tr>
                                <td style="width: 65%;"> Burial</td>
                                <td style="width:18%;">
                                    <p style="margin: auto;">
                                        {{ $advanceDirectives2?->Disposition_burial == '1' ? 'Yes' : 'No' }}</p>
                                </td>
                            </tr>


                            <tr>
                                <td style="width: 65%;"> Cremation</td>
                                <td style="width:18%">
                                    <p style="margin: auto;">
                                        {{ $advanceDirectives2?->Disposition_burial == '2' ? 'Yes' : 'No' }}</p>
                                </td>
                            </tr>


                            <tr>
                                <td style="width: 65%;"> Mausoleum</td>
                                <td style="width:18%">
                                    <p style="margin: auto;">
                                        {{ $advanceDirectives2?->Disposition_burial == '3' ? 'Yes' : 'No' }}</p>
                                </td>
                            </tr>
                        </table>
                        <h4 style="margin-top: 20px; margin-bottom: 0px;">AUTOPSY (Select Only One)</h4>

                        <table>

                            <tr>
                                <td style="width: 65%;padding-block:0px;">I <strong><u> WANT</u></strong> an autopsy
                                    under any circumstance.</td>
                                <td style="width:18%;">
                                    <input class="radioInput" readonly disabled type="radio"
                                        {{ $advanceDirectives2?->directives_autopsy === '1' ? 'checked' : '' }}>
                                </td>
                            </tr>


                            <tr>
                                <td style="width: 65%;padding-block:0px;"> I <strong><u>WANT</u></strong> an autopsy if
                                    my doctor recommends it.</td>
                                </td>
                                <td style="width:18%;">
                                    <input class="radioInput" readonly disabled type="radio"
                                        {{ $advanceDirectives2?->directives_autopsy === '2' ? 'checked' : '' }}>
                                </td>
                            </tr>


                            <tr>
                                <td style="width: 65%;"> I <strong><u>DO NOT</u></strong> want an autopsy.</td>
                                <td style="width:18%;">
                                    <input class="radioInput" readonly disabled type="radio"
                                        {{ $advanceDirectives2?->directives_autopsy === '3' ? 'checked' : '' }}>
                                </td>
                            </tr>

                        </table>



                        <h4 style="margin-top: 20px; margin-bottom: 0px;padding-block:0px;">FUNNERAL ARRANGEMENTS
                            (Answer Any That Apply)</h4>

                        <table>
                            <tr>
                                <td style="width: 65%;padding-top:6px !important;padding-bottom:6px !important">Person in charge of final arrangements </td>
                                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                                    <p style="margin: auto;">
                                        {{ $advanceDirectives2?->funeral_arrangements_person ?? '' }}</p>
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 65%;padding-top:6px !important;padding-bottom:6px !important">Telephone Number</td>
                                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                                    <p style="margin: auto;">
                                        {{ $advanceDirectives2?->arrangements_person_telephone ?? '' }}</p>
                                </td>
                            </tr>


                            <tr>
                                <td style="width: 65%;padding-top:6px !important;padding-bottom:6px !important"> Address, City, State of Person in Charge</td>
                                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                                    <p style="margin: auto;">
                                        {{ $advanceDirectives2?->arrangements_person_address ?? '' }}</p>
                                </td>
                            </tr>


                            <tr>
                                <td style="width: 65%;padding-top:6px !important;padding-bottom:6px !important"> Place of Service</td>
                                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                                    <p style="margin: auto;">
                                        {{ $advanceDirectives2?->funeral_service_name ?? '' }}</p>
                                </td>
                            </tr>


                            <tr>
                                <td style="width: 65%;padding-top:6px !important;padding-bottom:6px !important"> Name, Address, City, State of Service</td>
                                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                                    <p style="margin: auto;">
                                        {{ $advanceDirectives2?->funeral_service_address ?? '' }}</p>
                                </td>
                            </tr>


                            <tr>
                                <td style="width: 65%;padding-block:0px;padding-top:6px !important;padding-bottom:6px !important"> Name of Pallbearers (Please Ask the
                                    Individuals)</td>
                                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                                    <p style="margin: auto;">
                                        {{ $advanceDirectives2?->pallbearers_name ?? '' }}
                                    </p>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 65%;padding-top:6px !important;padding-bottom:6px !important">Funeral Speaker(s)</td>
                                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                                    <p style="margin: auto;">
                                        {{ $advanceDirectives2?->funeral_speaker ?? '' }}
                                    </p>
                                </td>
                            </tr>


                            <tr>
                                <td style="width: 65%;padding-top:6px !important;padding-bottom:6px !important">Requested Readings, if applicable</td>
                                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                                    <p style="margin: auto;">
                                        {{ $advanceDirectives2?->requested_readings ?? '' }}</p>
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 65%;padding-block:0px;padding-top:6px !important;padding-bottom:6px !important"> Favourite Music, if applicable</td>
                                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                                    <p style="margin: auto;">
                                        {{ $advanceDirectives2?->favorite_music ?? '' }}
                                    </p>
                                </td>
                            </tr>



                            <tr>
                                <td style="width: 65%;padding-block:0px;padding-top:6px !important;padding-bottom:6px !important">Burial Wardrobe & Jewellery, if applicable
                                </td>
                                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                                    <p style="margin: auto;">
                                        {{ $advanceDirectives2?->burial_wardrobe ?? '' }}
                                    </p>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 65%;padding-block:0px;padding-top:6px !important;padding-bottom:6px !important">Any Additional Thoughts or Requests</td>
                                <td style="width:25%;padding-top:6px !important;padding-bottom:6px !important">
                                    <p style="margin: auto;">
                                        {{ $advanceDirectives2?->directives_additional_througts ?? '' }}</p>
                                </td>
                            </tr>


                        </table>
                        <div style="page-break-after: always;"></div>


                        <h4 style=" margin-bottom: 2px;">PART 3. GENERAL PROVISIONS</h4>
                        <h4 style=" margin-top: 10px; margin-bottom: 0px;">RELEASE FROM LIABILITY (Select Only One)
                        </h4>

                        <table>

                            <tr>
                                <td style="width: 65%;padding-block:0px;"> My Health Care Agent <strong>SHALL
                                        NOT</strong> incur any liability to me or my estate for making reasonable
                                    choices, in good faith, concerning the actions authorized in my advanced medical
                                    directives.</td>
                                <td style="width:18%;">
                                    <p style="margin: auto;">
                                        {{ $advanceDirectives2?->release_agent_liability == '1' ? 'Yes' : 'No' }}</p>
                                </td>
                            </tr>

                        </table>
                        <h4 style=" margin-bottom: 2px;">PART 4. DURATION</h4>
                        <p>This instrument shall remain in full force and in effect as long as I may live and shall not
                            be affected by any disability or physical
                            incapacity. </p>

                        <h4 style=" margin-top: 20px; margin-bottom: 2px;"> PART 5. SIGNATURES</h4>
                        <h4 style=" margin-top: 10px; margin-bottom: 2px;">A. YOUR SIGNATURE </h4>
                        <p>By my signature below, I show that I understand the purpose and the effect of this document.
                        </p>
                        <p style=" margin-top: 2px; margin-bottom: 2px;"><strong>Signature:</strong> <span
                                id="signature"></span> <strong style="margin-left: 80px;">Date:</strong> <span
                                id="date"></span></p>
                        <p style=" margin-top: 30px; margin-bottom: 2px;"><strong>Name Printed:</strong> <span
                                id="name-print"> </span></p>
                                <div style="page-break-after: always;"></div>
                        <h4 style=" margin-top: 33px; margin-bottom: 5px;">B. YOUR WITNESSES’ SIGNATURES </h4>

                        <p>I believe the person who has signed this advanced directive to be of sound mind, that he/she
                            signed or acknowledged this advance
                            directive in my presence and that he/she appears not to be acting under pressure, duress,
                            fraud, or undue influence. </p>

                        <p style=" margin-top: 25px; margin-bottom: 2px;"> <strong>WITNESS # 1</strong></p>

                        <p><strong>Signature:</strong><span id="signature"></span> <strong
                                style="margin-left: 80px;">Date:</strong> <span id="date"></span></p>
                        <p><strong>Name Printed:</strong><span id="name-print"></span> </p>


                        <p style=" margin-top: 25px; margin-bottom: 2px;"> <strong>WITNESS # 2</strong></p>

                        <p><strong>Signature:</strong><span id="signature"></span> <strong
                                style="margin-left: 80px;">Date:</strong> <span id="date"></span></p>
                        <p><strong>Name Printed:</strong><span id="name-print"></span> </p>

                        {{-- <div style="page-break-after: always;"></div> --}}
                        <h4 style="color: #000000;margin-left:0px; margin-top: 30px; margin-bottom: 2px;">NOTARY
                            ACKNOWLEDGMENT</h4>
                        <p style="margin-bottom: 2px;">UNITED STATES VIRGIN ISLANDS</p>
                        <p style="margin-bottom: 2px; margin-top: 0px;">JUDICIAL DIVISION OF<span
                                id="signature" style="width: 470px;"></span></p>
                        <p style="margin-bottom: 2px;margin-top:10px;">The foregoing instrument was acknowledged before me on this date
                            <span id="dayof" style="width: 206px;"></span></p>
                        <br>
                        by <strong style="color: #000000">{{ $onboardbacis->creators[1]->settlor_name }}</strong>.
                        <br>
                        <br>
                        <span style="margin-top: 30px;width:644px"  id="sig"></span>
                        <br>
                        <p>Notary Public in and for the United States Virgin Islands</p>
                        <p style="margin-top: 30px;">My commission expires: <span style="width:482px !important"
                                id="sig"></span></p>
                        {{-- <h4 style="color: #000000;margin-left:2px; margin-top: 30px; margin-bottom: 10px;">INSERT NOTARY SEAL BELOW</h4> --}}
            </div>
        @endif
    </div>

    <script>
        function printPage() {
            // Add 'no-print' class to the button
            document.querySelector('button').classList.add('no-print');

            // Call the print method
            window.print();
            // Remove the 'no-print' class after printing is done
            setTimeout(function() {
                document.querySelector('button').classList.remove('no-print');

            }, 1000); // Adjust the delay as needed
        }
    </script>
</body>

</html>
