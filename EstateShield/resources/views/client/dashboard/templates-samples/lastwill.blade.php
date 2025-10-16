<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title> MyEstateShield – USVI Wills & Trusts</title>
    <style>
        .pdf-page {
            /*   width: 700px;*/
            /* Assuming standard A4 size (210mm x 297mm) */
            height: 100%;
            margin: 0 auto;
            margin-inline: 0.8cm;
            color: #000000;
            background-color: #fff;
            font-family: 'Times New Roman';
            text-align: justify;
            font-size: 16px !important;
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
        h1 {
            font-size: 16px;
            margin-bottom: 20px;
            /* margin-left: 100px; */
            text-align: center;

        }

        h3,h4,h5 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            /* margin-left: 100px; */
            text-align: center;

        }


        #grantor {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            margin-left: 100px;
            color: hsl(118, 76%, 42%);

        }

        p {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 10px;
            text-align: justify;
        }

       ol,ul li {
            line-height: 1.6;
            color: hsl(0, 0%, 0%);
            font-size: 16px;

        }
       li strong{
            font-size: 16px;
        }
        .nonTable p{
                margin-top: 3px;
                margin-bottom:5px;

        }

        .signature-line {
            /* text-align: center; */
        }

        .signature-line hr {
            border: none;
            border-top: 1px solid #000;
            margin-top: 3.5%;
            width: 25%;
            /* padding-inline: 21px; */
            margin-left: 0% !important;
        }

        .namewitnes-line {
            margin-top: 4.5%;

        }

        .namewitnes-line hr {
            border: none;
            border-top: 1px solid #000;
            width: 60%;
            margin-left: 0px;
        }

        .namewitnes-line .two {
            border: none;
            border-top: 1px solid #000;

        }

        .witnesssline-two {
            margin-top: 3%;

        }



        /* .witnesssline-two hr{
    border: none;
  border-top: 1px solid #000;
  width: 40%;
  margin-left: 0px;
}
.signature-word { */
        /* display: block;
  margin-top: 5px;
  font-weight: bold;
  margin-top: 3%;
  color: hsl(118, 76%, 42%);
} */

        .line {
            border-bottom: 1px solid black;
            display: inline-block;
            width: 25%;
            /* Adjust the width as needed */
            margin: 0 10px;
            /* Adjust the margin as needed */
        }

        .linetwo {
            border-bottom: 1px solid black;
            display: inline-block;
            width: 40%;
            /* Adjust the width as needed */
            margin-top: 2% !important;

            /* Adjust the margin as needed */
        }

        .namewitword {
            display: block;
            margin-top: 5px;
            font-weight: bold;
            /* margin-top: 10px; */

        }

        .signature-witness-one {
            display: block;
            margin-top: 5px;
            font-weight: bold;
            margin-top: 10px;
        }

        .namewitness-two {
            display: block;
            margin-top: 5px;
            font-weight: bold;
            margin-top: 0%;
        }

        .witness {
            text-align: justify;
            margin-top: 3%;
        }

        .acknowledge h1 {
            margin-top: 20%;
            color: #20639B;
            text-align: justify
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

        .no-print {
            display: none;
        }
    </style>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>
    <div class="pdf-page">
        {{-- <div id="header">
            <div class="logo">
                <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('backend/assets/img/Logo.png'))) }}"
                    alt="Logo">
            </div>
        </div> --}}

        <div class="content">

        <!--Settlor 1 data-->
            <div>

                <h1 style="text-transform: uppercase"> Pour over Will Of <span style="color:  hsl(0, 0%, 0%)">{{ $onboardbacis->creators[0]->settlor_name ??
                        'GRANTOR/SETLOR' }}</span>
                </h1>


            <p> I <strong style="color:  hsl(0, 0%, 0%)" >{{ $onboardbacis->creators[0]->settlor_name ?? '' }},</strong>
                make, publish, and declare this to be my pour over Last Will & Testament, revoking all wills and codicils at any time heretofore made by me. I am married to  <strong>{{ $onboardbacis->creators[0]->spouse_name ?? 'SPOUSE
                    NAME' }}</strong>.

                 I have the following child(ren): <br>
                @if ($onboardbacis->beneficiaries)
            <ol style="padding-inline: 16px;">

                @foreach ($onboardbacis->beneficiaries as $beneficiary)
                @if ($beneficiary->relative_to_settlor=='1')
                @if ($beneficiary->relative_which_settlor == '1' || $beneficiary->relative_which_settlor == 'both')
                <li style="font-size: 16px;">
                    <strong style="color:  hsl(0, 0%, 0%);">
                        {{ $beneficiary->beneficiary_name ?? 'CHAILD NAME' }}

                        {{-- @if (!$loop->last)
                        ,
                        @endif --}}
                    </strong>
                </li>
                @endif
                @endif
                @endforeach
            </ol>
            @else
            <strong style="color:  hsl(0, 0%, 0%);">  CHAILD NAME #1,#2 etc</strong>
            @endif

            </p>
            <p>
                <strong>1. PAYMENT OF DEBTS:</strong>

                I direct that all my legally enforceable debts, the expenses of my last illness and funeral, the expenses of the administration
                of my estate, any written charitable pledges, and all estate, inheritance and similar taxes payable with respect to property passing
                 under this will, and any interest or penalties thereon, shall be paid out of my residuary estate, without apportionment and with no
                 right of reimbursement from any recipient of any such property. All estate, inheritance, and similar taxes payable with respect to
                 property included in my estate but not passing under this will, and any interest or penalties thereon, shall be apportioned against
                 and paid from such property in the manner provided by law in the absence of a contrary direction in this will. The provisions of this
                 Article shall not apply to the extent that contrary provisions concerning the payment or apportionment of any such taxes have been or
                 shall be made in any inter vivos instrument executed by me relating to any insurance, trusts, gifts or other transfers, jointly owned
                 property or accounts, or property subject to power of appointment. My Executor shall not pay any indebtedness, whether secured or
                 unsecured, which has not matured at the time of my death.
            </p>

            <p>
                <strong>2. NOMINATION OF EXECUTOR:</strong>

                I appoint <strong style="color:  hsl(0, 0%, 0%); ">
                @php
                $executors = [
                'primary' => null,
                'backup1' => null,
                'backup2' => null,
                'backup3' => null,
                ];

                foreach ($teamExecutor as $executor) {
                if ($onboardbacis->creators[0]->id == $executor['sattlor_id'] &&
                array_key_exists($executor['executor_backup'], $executors)) {
                $executors[$executor['executor_backup']] = $executor['executor_name'];
                }
                }
                @endphp

                {{ $executors['primary']??'None Appointed' }}
                </strong>to be my Executor. If my executor shall fail to qualify for any reason as my Executor, or having qualified, shall die,
                resign, or cease to act for any reason as my Executor, I appoint the following named individuals to serve in the order listed,
                unless otherwise stated as Contingent Executors:
            <ol>

                    <li class="li" style="color:  hsl(0, 0%, 0%); font-size: 16px;">
                        <strong>  {{ $executors['backup1']??'None Appointed' }}  </strong>
                    </li>
                    {{-- <li class="li" style="color:  hsl(0, 0%, 0%); font-size: 16px;">
                        <strong> {{ $executors['backup2']??'None Appointed' }} </strong>
                    </li>
                    <li class="li" style="color:  hsl(0, 0%, 0%); font-size: 16px;">
                        <strong> {{ $executors['backup3']??'None Appointed' }} </strong>
                    </li> --}}
            </ol>

            </p>

            <p>
                <strong>3. TANGIBLE PERSONAL PROPERTY:</strong>

                I give all tangible personal property owned by me at the time of my death including without limitation personal effects,
                clothing, jewellery, furniture, furnishings, household goods, frequent flier miles, points with any type of "reward" program,
                automobiles, and other vehicles, together with all insurance policies relating thereto, to the Trustee(s) of the

                <strong style="color:  hsl(0, 0%, 0%); ">{{ $onboardbacis->trust_name ?? '' }}</strong>.
            </p>
            <p>
                <strong>4. RESIDUARY ESTATE:</strong>

                I give all the rest, residue and remainder of my property and estate, both real and personal, of whatever kind and wherever located,
                that I own or to which I shall be in any manner entitled at the time of my death (collectively referred to as my "residuary estate"),
                to the Trustee(s) of the <strong style="color:  hsl(0, 0%, 0%); ">{{
                    $onboardbacis->trust_name ?? '' }}</strong>
                    to be held in trust and disposed of in accordance with the terms, covenants and conditions of such trust. If any provision in this
                    Pour over Last Will & Testament shall conflict with a provision of the above-named trust, the provision of the trust shall be given full
                    force and effect, and the contrary provision herein shall be deemed ineffective. I may leave with this will or with the above-named
                    trust a written statement or list of tangible personal property, which I may alter from time to time, for the purpose of directing my
                    executor and/or directing the trustee(s) of the above-named trust in the distribution of my tangible personal property among my
                    beneficiaries and I require that my executor and/or trustee(s) honor my wishes therein expressed. Any items of tangible personal
                    property not distributed hereunder may, at the sole discretion of my executor and/or trustee(s), be donated to charitable organizations
                     or liquidated and the proceeds distributed as part of the above-named trust. All costs incurred by my executor and/or trustee(s) in
                     connection with obtaining possession, appraising, safeguarding, delivering, or selling such property shall be paid as expenses of
                     administration of the <strong style="color:  hsl(0, 0%, 0%); ">{{ $onboardbacis->trust_name ?? '' }}</strong>.
            </p>
            <p>

                <strong>5. POWERS OF EXECUTOR:</strong>

            <ul style="list-style: lower-alpha;font-size: 16px;">
                <li>I grant to my Executor all powers conferred on executors under the United States Virgin Islands Code, as amended, or any successor
                    thereto, and all statutory powers conferred upon executors wherever my Executor may act.

                </li>

                <li>I also grant to my Executor the power to retain, sell at public or private sale, exchange, grant options on, invest and reinvest, and
                     otherwise deal with any kind of property, real or personal, for cash or on credit; to hold, manage, insure, repair, improve, demolish,
                      divide, and otherwise deal with and dispose of any property; to borrow money and mortgage, encumber or pledge any property to secure
                      loans; to divide and distribute property in cash or in kind; to exercise all powers of an absolute owner of property; to compromise
                      and release claims with or without consideration; and to employ attorneys, accountants and other persons for services or advice.</li>

                      <li>The term "Executor" wherever used herein shall mean the executors, executor, or executrix in office at any given time.
                </li>
                <li>No Executor named herein shall be required to file or furnish any bond, surety, or other security in any jurisdiction. </li>
                <li>No Successor Executor named herein shall be responsible for, or shall be required to inquire into, any fiduciary actions occurring
                    prior to said successor's appointment as executor hereunder.</li>

                <li>If my Executor is not a resident of United States Virgin Islands at the time of qualification hereunder, my Executor is authorized,
                    pursuant to:
                    <ol type="I">
                        <li>Appoint any person residing in the United States Virgin Islands, or any organization permitted to provide fiduciary services in
                            the United States Virgin Islands, to serve as co-fiduciary for the purpose of permitting my Executor to qualify as Executor without the requirement of obtaining surety or;
                        </li>

                        <li>Appoint any person residing in the United States Virgin Islands to serve as a resident agent for service of process.
                        </li>

                    </ol>
                </li>


                <li>Any bank, trust company or similar institution at any time serving as Executor or Coexecutor hereunder shall be entitled to receive
                    compensation for its services in accordance with its standard schedule of compensation in effect when such compensation is payable.
                    In the event that any bank, trust company or similar institution named herein merges or is acquired by another entity, such corporate
                    successor shall automatically be substituted as Executor hereunder.</li>


                <li>In connection with the preparation of any tax return for me or my estate, I authorize my Executor:

                    <ol type="I">
                        <li>To determine whether to elect to qualify any property as qualified terminable interest property for Federal and/or State estate tax
                            purposes;
                        </li>

                        <li>To make any election available under 2652(a)(3) of the Internal Revenue Code with respect to qualified terminable interest property as
                            my Executor may deem advisable;
                        </li>
                        <li>To make any election available with respect to Chapter 13 of the Internal Revenue Code and to allocate the same to property eligible
                            for such allocation, whether or not such property is held hereunder, including property transferred by me during my life as to which I
                            did not make an allocation prior to my death, in such amounts and proportions as my Executor may deem advisable;
                        </li>
                        <li>To determine whether to include or exclude any item of property;</li>

                        <li>To determine within permitted limits the date of valuation of my estate;</li>
                        <li>To determine whether certain deductions shall be taken as income tax deductions or estate tax deductions; and</li>
                        <li>To determine whether to adjust between principal and income.</li>
                    </ol>
                </li>


            </ul>
            </p>

            <p>
                <strong>6. SPENDTHRIFT PROVISION:</strong>
                No disposition, charge or encumbrance on any income or principal of any trust hereunder by any beneficiary thereof shall be valid or
                binding upon my Executor. No beneficiary shall have the right to assign, transfer, encumber or otherwise dispose of any such income
                or principal until the same shall be paid to such beneficiary by my Executor. No such income or principal shall be subject in any
                manner to any claim of any creditor of any beneficiary. The right of any beneficiary to any income or principal hereunder shall be
                subject to all charges or deductions which my Executor may make under law or any provision of this
                <strong style="color:  hsl(0, 0%, 0%); ">{{ $onboardbacis->trust_name ?? 'NA' }}.</strong>
            </p>

            <p>
                <strong>7. NOMINATION OF GUARDIANS:</strong>

                If my spouse or co-parent does not survive me, or is incapacitated, and there is/are any child(ren) of mine who have not attained the
                legal age of majority, I then appoint the following named individuals in the order listed to act as Guardian for each of my children
                who may be legally incapacitated or under the age of majority. If no person is listed below, then this provision shall not apply
                <strong>{{ $onboardbacis->trust_name ?? 'NA' }}</strong>.
            </p>
        <div class="nonTable">
            <p style="margin-bottom: 2px;">First Appointed Guardian: <span style="padding-left: 36px;">
                @foreach ($teamGardian as $gardian)
                @if ($gardian['guardian_backup'] === 'primary')
                <strong> {{ $gardian['guardian_name'] }}</strong>
                @endif
                @endforeach
            </span>
    </p>
    <p style="margin-bottom: 2px; margin-top: 4px;">Second Appointed Guardian: <span style="padding-left: 22px;">
        @foreach ($teamGardian as $gardian)
        @if ($gardian['guardian_backup'] === 'backup1')
        <strong>{{ $gardian['guardian_name'] }}</strong>
        @endif
        @endforeach
    </span></p>
    {{-- <p style="margin-bottom: 2px; margin-top: 4px;">Third Appointed Guardian: <span style="padding-left: 31px;">
        @foreach ($teamGardian as $gardian)
        @if ($gardian['guardian_backup'] === 'backup2')
        <strong> {{ $gardian['guardian_name'] }}</strong>
        @endif
        @endforeach
    </span></p>
    <p style=" margin-top: 4px;">Fourth Appointed Guardian:
        <span style="padding-left: 25px;">
                @foreach ($teamGardian as $gardian)
                @if ($gardian['guardian_backup'] === 'backup3')
                <strong>{{ $gardian['guardian_name'] }}</strong>
                @endif
                @endforeach

        </span>
    </p> --}}
        </div>
            <p>No Guardian named herein shall be required to file or furnish any bond, surety, or other security in any jurisdiction. As used herein,
                 a person who is "incapacitated" shall mean a person who is or becomes impaired by reason of mental illness or deficiency, physical
                 illness, or disability, mental or physical infirmities accompanying advanced age, chronic drug abuse or chronic intoxication, or
                 other cause to the extent of lacking sufficient understanding or capacity to make or communicate reasonable decisions.</p>

            <p>IN WITNESS WHEREOF, I, <strong style="color:  hsl(0, 0%, 0%); ">{{ $onboardbacis->creators[0]->settlor_name }},</strong>
                sign, publish and declare this instrument as Pour over Last Will & Testament on

            <div class="namewitnes-line">
                <span style="float: left;width:45%">
                <hr>
                </span>
                 <span style="float: left;width:45%;">
                    <hr class="two">
                </span>
                <div style="clear: both"></div>
                <span class="namewitword" style="float: left;width:45%;font-size:16px;">{{ $onboardbacis->creators[0]->settlor_name??'' }}</span>
                <span class="signature-witness-one" style="float: left;width:45%;font-size:16px;">Date</span>
                <div style="clear: both"></div>
 </div>



            <div>

                <h3 class="witness" style="margin-bottom: 10px;">WITNESS</h3>


                <p style="margin-top: 2px;">The foregoing instrument was signed, sealed, published and declared by {{ $onboardbacis->creators[0]->settlor_name??'' }}, the abovenamed Testator, to be his/her last
                    will and testament in our presence, all being present at the same time, and we, at his/her request and in his/her presence and
                    in the presence of each other, have subscribed our names as witnesses on the date above written.
                </p>
            </div>
            <div>
                <div style="margin-top: 20px; margin-bottom: 20px;">
                  <span class="namewitword" style="font-size: 16px !important;float:left; margin-right: 12px;" >Print Name of Witness #1: </span>
                  <span class="linetwo"></span>

          </div>

           <div style="margin-top: 20px; margin-bottom: 20px;">
              <span class="namewitword" style="font-size: 16px !important;float: left; margin-right: 20px;" >Signature of Witness #1: </span>
              <span class="linetwo"></span>
          </div>
          <div style="margin-top: 20px; margin-bottom: 20px;">
              <span class="namewitword " style="font-size: 16px !important;float: left; margin-right: 11px;">Print Name of Witness #2: </span>
              <span class="linetwo"></span>
          </div>
          <div style="margin-top: 20px; margin-bottom: 20px; width: 100%;">
              <span class="namewitword" style="font-size: 16px !important; float: left; margin-right: 20px;">Signature of Witness #2: </span>
              <span class="linetwo"></span>
          </div>
          </div>
          <div style="page-break-after: always;"></div>

            <div class="acknowledge">
                <h3 style="margin-block:1px; text-align: left;">ACKNOWLEDGMENT AND AFFIDAVIT</h3>

                <p>TERRITOTY OF UNITED STATES VIRGIN ISLANDS</p>
                <p>
                    We, <strong style="color:  hsl(0, 0%, 0%); ">{{ $onboardbacis->creators[0]->settlor_name ?? ''}}</strong>,<span class="line"></span><strong style="color:  hsl(0, 0%, 0%); ">(Witness)</strong>, and
                    <span class="line"></span><strong style="color:  hsl(0, 0%, 0%); ">(Witness)</strong>,
                    the Testator and the witnesses respectively, whose names are signed to the attached or foregoing
                    instrument, being first duly sworn, do hereby declare to the undersigned authority that the
                    Testator,<strong style="color:  hsl(0, 0%, 0%); ">

                        {{ $onboardbacis->creators[0]->settlor_name ?? ''}}</strong>, signed and executed said instrument as his/her Pour over Last Will & Testament in the presence and hearing of the witnesses, and that he/she had
                    signed willingly, and that he/she executed it as his/her free and voluntary act and deed for the purposes therein expressed, and that each of the
                    witnesses at the request of the Testator, in the presence and hearing of the Testator and each other, signed the will as witness, and that to the best
                    of his/her knowledge the Testator was at the time at least eighteen years of age, of sound mind and under no constraint, duress, fraud or undue influence.
                </p>


            </div>
            <div class="signature-line" style="margin-top: 4%">
                <hr>
                <span class="signature-word"> <strong style="font-size: 16px;"> Signature of Testator</strong></span>
            </div>
            <div class="signature-line" style="margin-top: 4%">
                <hr>
                <span class="signature-word"> <strong style="font-size: 16px;">Signature Witness #1</strong></span>
            </div>
            <div class="signature-line"  style="margin-top: 4%">
                <hr>
                <span class="signature-word"><strong style="font-size: 16px;">Signature Witness #2</strong></span>
            </div>


        </div>
        <!--***********Settlor 2 section-->
        @if (isset($onboardbacis->creators[1]))

        <div style="page-break-after: always;"></div>

            <h1 style="text-transform: uppercase">Pour over Will OF <span class="" style="color:  hsl(0, 0%, 0%);text-transform:uppercase; ">{{ $onboardbacis->creators[1]->settlor_name ??
                    'GRANTOR/SETLOR' }}</span>
            </h1>
            <p>
                I<strong style="color:  hsl(0, 0%, 0%); ">

                    {{ $onboardbacis->creators[1]->settlor_name ?? ''}}</strong>, make, publish, and declare this to be my Pour over Last Will & Testament, revoking all wills and codicils at any time heretofore made by me.
                 I am married to <strong style="color:  hsl(0, 0%, 0%); ">{{ $onboardbacis->creators[1]->spouse_name ??
                    'SPOUSE NAME' }}</strong>.

                I have the following child(ren): <br>
                @if ($onboardbacis->beneficiaries)
            <ol>

                @foreach ($onboardbacis->beneficiaries as $beneficiary)
                @if ($beneficiary->relative_to_settlor=='1')
                @if ($beneficiary->relative_which_settlor == '2' || $beneficiary->relative_which_settlor == 'both')
                <li>
                    <strong style="color:hsl(0, 0%, 0%);">
                        {{ $beneficiary->beneficiary_name ?? 'CHAILD NAME' }}

                        {{-- @if (!$loop->last)
                        ,
                        @endif --}}
                    </strong>
                </li>
                @endif
                @endif
                @endforeach
            </ol>
            @else
            <strong style="color:hsl(0, 0%, 0%);"> CHAILD NAME #1,#2 etc</strong>
            @endif
            </p>

            <p>
                <strong>1. PAYMENT OF DEBTS:</strong>

                I direct that all my legally enforceable debts, the expenses of my last illness and funeral, the expenses of the administration
                of my estate, any written charitable pledges, and all estate, inheritance and similar taxes payable with respect to property passing
                 under this will, and any interest or penalties thereon, shall be paid out of my residuary estate, without apportionment and with no
                 right of reimbursement from any recipient of any such property. All estate, inheritance, and similar taxes payable with respect to
                 property included in my estate but not passing under this will, and any interest or penalties thereon, shall be apportioned against
                 and paid from such property in the manner provided by law in the absence of a contrary direction in this will. The provisions of this
                 Article shall not apply to the extent that contrary provisions concerning the payment or apportionment of any such taxes have been or
                 shall be made in any inter vivos instrument executed by me relating to any insurance, trusts, gifts or other transfers, jointly owned
                 property or accounts, or property subject to power of appointment. My Executor shall not pay any indebtedness, whether secured or
                 unsecured, which has not matured at the time of my death.
            </p>

            <p>

                <strong>2. NOMINATION OF EXECUTOR</strong>
                @php
                $executors = [
                'primary' => null,
                'backup1' => null,
                'backup2' => null,
                'backup3' => null,
                ];

                foreach ($teamExecutor as $executor) {
                if ($onboardbacis->creators[1]->id == $executor['sattlor_id'] &&
                array_key_exists($executor['executor_backup'], $executors)) {
                $executors[$executor['executor_backup']] = $executor['executor_name'];
                }
                }
                @endphp

                I appoint <strong style="color:hsl(0, 0%, 0%);">
                    @php
                    $executors = [
                        'primary' => null,
                        'backup1' => null,
                        'backup2' => null,
                        'backup3' => null,
                    ];

                    foreach ($teamExecutor as $executor) {
                        if ($onboardbacis->creators[1]->id == $executor['sattlor_id'] && array_key_exists($executor['executor_backup'], $executors)) {
                            $executors[$executor['executor_backup']] = $executor['executor_name'];
                        }
                    }
                @endphp

                    {{ $executors['primary']??'None Appointed' }}
                </strong>to be my Executor. If my executor shall fail to qualify for any reason as my Executor, or having qualified, shall die, resign, or cease to act for any reason as my Executor, I appoint the following named individuals to serve in the order listed, unless otherwise stated as Contingent Executors:
            <ol>

                    <li class="li" style="color:hsl(0, 0%, 0%);">
                        <strong> {{ $executors['backup1'] }} </strong>
                    </li>


                    {{-- <li class="li" style="color:hsl(0, 0%, 0%);">
                        <strong>   {{ $executors['backup2'] }}</strong>
                    </li>


                    <li class="li" style="color:hsl(0, 0%, 0%);">
                        <strong>    {{ $executors['backup3'] }}</strong>
                    </li> --}}


            </ol>

            </p>

            <p>

                <strong>3. TANGIBLE PERSONAL PROPERTY:</strong>

                I give all tangible personal property owned by me at the time of my death including without limitation personal effects,
                clothing, jewellery, furniture, furnishings, household goods, frequent flier miles, points with any type of "reward" program,
                automobiles, and other vehicles, together with all insurance policies relating thereto, to the Trustee(s) of the
                <strong style="color:hsl(0, 0%, 0%);">{{ $onboardbacis->trust_name ?? '' }}</strong>.
            </p>
            <p>

                <strong>4. RESIDUARY ESTATE:</strong>
                I give all the rest, residue and remainder of my property and estate, both real and personal, of whatever kind and wherever located, that
                I own or to which I shall be in any manner entitled at the time of my death (collectively referred to as my "residuary estate"), to the
                Trustee(s) of the <strong style="color:hsl(0, 0%, 0%);">{{
                    $onboardbacis->trust_name ?? '' }}</strong> to be held in trust and disposed of in accordance with the terms, covenants and conditions of
                    such trust. If any provision in this Pour over Last Will & Testament shall conflict with a provision of the above-named trust, the provision of
                    the trust shall be given full force and effect, and the contrary provision herein shall be deemed ineffective. I may leave with this will
                     or with the above-named trust a written statement or list of tangible personal property, which I may alter from time to time, for the
                     purpose of directing my executor and/or directing the trustee(s) of the above-named trust in the distribution of my tangible personal
                     property among my beneficiaries and I require that my executor and/or trustee(s) honor my wishes therein expressed. Any items of tangible
                     personal property not distributed hereunder may, at the sole discretion of my executor and/or trustee(s), be donated to charitable
                     organizations or liquidated and the proceeds distributed as part of the above-named trust. All costs incurred by my executor and/or
                     trustee(s) in connection with obtaining possession, appraising, safeguarding, delivering, or selling such property shall be paid as
                     expenses of administration of the
                <strong style="color:hsl(0, 0%, 0%);">{{ $onboardbacis->trust_name ?? '' }}</strong>.
            </p>
            <p>

                <strong>5. POWERS OF EXECUTOR:</strong>

            <ul style="list-style: lower-alpha;font-size: 16px;">
                <li>I grant to my Executor all powers conferred on executors under the United States Virgin Islands Code, as amended, or any successor
                    thereto, and all statutory powers conferred upon executors wherever my Executor may act.

                </li>

                <li>I also grant to my Executor the power to retain, sell at public or private sale, exchange, grant options on, invest and reinvest, and
                     otherwise deal with any kind of property, real or personal, for cash or on credit; to hold, manage, insure, repair, improve, demolish,
                      divide, and otherwise deal with and dispose of any property; to borrow money and mortgage, encumber or pledge any property to secure
                      loans; to divide and distribute property in cash or in kind; to exercise all powers of an absolute owner of property; to compromise
                      and release claims with or without consideration; and to employ attorneys, accountants and other persons for services or advice.</li>

                      <li>The term "Executor" wherever used herein shall mean the executors, executor, or executrix in office at any given time.
                </li>
                <li>No Executor named herein shall be required to file or furnish any bond, surety, or other security in any jurisdiction. </li>
                <li>No Successor Executor named herein shall be responsible for, or shall be required to inquire into, any fiduciary actions occurring
                    prior to said successor's appointment as executor hereunder.</li>

                <li>If my Executor is not a resident of United States Virgin Islands at the time of qualification hereunder, my Executor is authorized,
                    pursuant to:
                    <ol type="I">
                        <li>Appoint any person residing in the United States Virgin Islands, or any organization permitted to provide fiduciary services in
                            the United States Virgin Islands, to serve as co-fiduciary for the purpose of permitting my Executor to qualify as Executor without the requirement of obtaining surety or;
                        </li>

                        <li>Appoint any person residing in the United States Virgin Islands to serve as a resident agent for service of process.
                        </li>

                    </ol>
                </li>


                <li>Any bank, trust company or similar institution at any time serving as Executor or Coexecutor hereunder shall be entitled to receive
                    compensation for its services in accordance with its standard schedule of compensation in effect when such compensation is payable.
                    In the event that any bank, trust company or similar institution named herein merges or is acquired by another entity, such corporate
                    successor shall automatically be substituted as Executor hereunder.</li>


                <li>In connection with the preparation of any tax return for me or my estate, I authorize my Executor:

                    <ol type="I">
                        <li>To determine whether to elect to qualify any property as qualified terminable interest property for Federal and/or State estate tax
                            purposes;
                        </li>

                        <li>To make any election available under 2652(a)(3) of the Internal Revenue Code with respect to qualified terminable interest property as
                            my Executor may deem advisable;
                        </li>
                        <li>To make any election available with respect to Chapter 13 of the Internal Revenue Code and to allocate the same to property eligible
                            for such allocation, whether or not such property is held hereunder, including property transferred by me during my life as to which I
                            did not make an allocation prior to my death, in such amounts and proportions as my Executor may deem advisable;
                        </li>
                        <li>To determine whether to include or exclude any item of property;</li>

                        <li>To determine within permitted limits the date of valuation of my estate;</li>
                        <li>To determine whether certain deductions shall be taken as income tax deductions or estate tax deductions; and</li>
                        <li>To determine whether to adjust between principal and income.</li>
                    </ol>
                </li>


            </ul>
            </p>

                <p>
                    <strong>6. SPENDTHRIFT PROVISION:</strong>
                    No disposition, charge or encumbrance on any income or principal of any trust hereunder by any beneficiary thereof shall be valid or
                    binding upon my Executor. No beneficiary shall have the right to assign, transfer, encumber or otherwise dispose of any such income
                    or principal until the same shall be paid to such beneficiary by my Executor. No such income or principal shall be subject in any
                    manner to any claim of any creditor of any beneficiary. The right of any beneficiary to any income or principal hereunder shall be
                    subject to all charges or deductions which my Executor may make under law or any provision of this
                    <strong style="color:hsl(0, 0%, 0%);">{{ $onboardbacis->trust_name ?? 'NA' }}.</strong>
            </p>
            <p>
                <strong> 7. NOMINATION OF GUARDIANS:</strong>
                If my spouse or co-parent does not survive me, or is incapacitated, and there is/are any child(ren) of mine who have not attained the
                legal age of majority, I then appoint the following named individuals in the order listed to act as Guardian for each of my children
                who may be legally incapacitated or under the age of majority. If no person is listed below, then this provision shall not apply
                <strong style="color:hsl(0, 0%, 0%);">{{ $onboardbacis->trust_name ?? 'NA' }}</strong>.
            </p>
            <div class="nonTable">
                <p style="margin-bottom: 2px;">First Appointed Guardian: <span style="padding-left: 36px;">
                    @foreach ($teamGardian as $gardian)
                    @if ($gardian['guardian_backup'] === 'primary')
                    <strong> {{ $gardian['guardian_name'] }}</strong>
                    @endif
                    @endforeach
                </span>
        </p>
        <p style="margin-bottom: 2px; margin-top: 4px;">Second Appointed Guardian: <span style="padding-left: 22px;">
            @foreach ($teamGardian as $gardian)
            @if ($gardian['guardian_backup'] === 'backup1')
            <strong>{{ $gardian['guardian_name'] }}</strong>
            @endif
            @endforeach
        </span></p>
        {{-- <p style="margin-bottom: 2px; margin-top: 4px;">Third Appointed Guardian: <span style="padding-left: 31px;">
            @foreach ($teamGardian as $gardian)
            @if ($gardian['guardian_backup'] === 'backup2')
            <strong> {{ $gardian['guardian_name'] }}</strong>
            @endif
            @endforeach
        </span></p>
        <p style=" margin-top: 4px;">Fourth Appointed Guardian:
            <span style="padding-left: 25px;">
                    @foreach ($teamGardian as $gardian)
                    @if ($gardian['guardian_backup'] === 'backup3')
                    <strong>{{ $gardian['guardian_name'] }}</strong>
                    @endif
                    @endforeach

            </span>
        </p> --}}
            </div>
            <p>No Guardian named herein shall be required to file or furnish any bond, surety, or other security in any jurisdiction. As used herein,
                a person who is "incapacitated" shall mean a person who is or becomes impaired by reason of mental illness or deficiency, physical
                illness, or disability, mental or physical infirmities accompanying advanced age, chronic drug abuse or chronic intoxication, or
                other cause to the extent of lacking sufficient understanding or capacity to make or communicate reasonable decisions.</p>

            <p>IN WITNESS WHEREOF, I, <strong style="color:  hsl(0, 0%, 0%); ">{{ $onboardbacis->creators[1]->settlor_name ?? '' }},</strong>
                sign, publish and declare this instrument as Pour over Last Will & Testament on
                <!-- {{-- <span>
                    <hr style="margin-top: 40px;border-top: 1px solid; width:40%;float: left;">
                </span> --}} -->
            </p>

            <div class="namewitnes-line">
                <span style="float: left;width:45%">
                <hr>
                </span>
                 <span style="float: left;width:45%;">
                    <hr class="two">
                </span>
                <div style="clear: both"></div>
                <span class="namewitword" style="float: left;width:45%;font-size:16px;">{{ $onboardbacis->creators[1]->settlor_name??'' }}</span>
                <span class="signature-witness-one" style="float: left;width:45%;font-size:16px;">Date</span>
                <div style="clear: both"></div>
 </div>

            <div>

                <h3 class="witness" style="margin-bottom: 10px;">WITNESS</h3>


                <p style="margin-top: 2px;">The foregoing instrument was signed, sealed, published and declared by {{ $onboardbacis->creators[0]->settlor_name??'' }}, the abovenamed Testator, to be his/her last
                    will and testament in our presence, all being present at the same time, and we, at his/her request and in his/her presence and
                    in the presence of each other, have subscribed our names as witnesses on the date above written.
                </p>
            </div>
            <div>
                <div style="margin-top: 20px; margin-bottom: 20px;">
                  <span class="namewitword" style="font-size: 16px !important;float:left; margin-right: 12px;" >Print Name of Witness #1: </span>
                  <span class="linetwo"></span>

          </div>

           <div style="margin-top: 20px; margin-bottom: 20px;">
              <span class="namewitword" style="font-size: 16px !important;float: left; margin-right: 20px;" >Signature of Witness #1: </span>
              <span class="linetwo"></span>
          </div>
          <div style="margin-top: 20px; margin-bottom: 20px;">
              <span class="namewitword " style="font-size: 16px !important;float: left; margin-right: 11px;">Print Name of Witness #2: </span>
              <span class="linetwo"></span>
          </div>
          <div style="margin-top: 20px; margin-bottom: 20px; width: 100%;">
              <span class="namewitword" style="font-size: 16px !important; float: left; margin-right: 20px;">Signature of Witness #2: </span>
              <span class="linetwo"></span>
          </div>
          </div>
          <div style="page-break-after: always;"></div>
            <div class="acknowledge">
            <h3 style="margin-top:3%">ACKNOWLEDGMENT AND AFFIDAVIT</h3>

                <p>TERRITOTY OF UNITED STATES VIRGIN ISLANDS</p>
                <p>
                    We, <strong style="color:  hsl(0, 0%, 0%); ">{{ $onboardbacis->creators[1]->settlor_name ?? ''}}</strong>, <span class="line"></span><strong style="color:  hsl(0, 0%, 0%); ">(Witness)</strong>, and
                    <span class="line"></span><strong style="color:  hsl(0, 0%, 0%); ">(Witness)</strong>,
                    the Testator and the witnesses respectively, whose names are signed to the attached or foregoing instrument, being first duly sworn, do hereby declare to the undersigned authority that the Testator,
                    <strong style="color:  hsl(0, 0%, 0%); ">{{ $onboardbacis->creators[1]->settlor_name ?? ''}}</strong>, signed and executed said instrument as his/her Pour over Last Will & Testament in the presence and hearing of the witnesses, and that he/she had signed willingly, and that he/she executed it as his/her free and voluntary act and deed for the purposes therein expressed, and that each of the witnesses at the request of the Testator, in the presence and hearing of the Testator and each other, signed the will as witness, and that to the best of his/her knowledge the Testator was at the time at least eighteen years of age, of sound mind and under no constraint, duress, fraud or undue influence.
                </p>


            </div>
            <div class="signature-line" style="margin-top: 4%">
                <hr>
                <span class="signature-word"><strong  style="font-size: 16px;"> Signature of Testator</strong></span>
            </div>
            <div class="signature-line" style="margin-top: 4%">
                <hr>
                <span class="signature-word"><strong style="font-size: 16px;"> Signature Witness #1</strong></span>
            </div>
            <div class="signature-line" style="margin-top: 4%">
                <hr>
                <span class="signature-word"><strong style="font-size: 16px;"> Signature Witness #2</strong></span>
            </div>
        </div>
@endif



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
