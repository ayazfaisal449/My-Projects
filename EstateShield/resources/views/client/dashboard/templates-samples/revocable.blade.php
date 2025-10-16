<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title> MyEstateShield – USVI Wills & Trusts</title>


    <style>
        .trust-page {
             /*   width: 700px;*/
            /* Assuming standard A4 size (210mm x 297mm) */
            height: 130%;
            margin: 0 auto;
            color: #000000;
            margin-inline: 0.cm;
            background-color: #fff;
            font-size: 16px !important;
            font-family: 'Times New Roman';
            text-align: justify;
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
            font-weight: bold;
            margin-bottom: 20px;
            /* margin-left: 100px; */
            color: #000000;
            text-align: center;

        }

        h3 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            /* margin-left: 100px; */
            color: #020202;
            text-align: start;

        }
        h4,h5 {
            text-align: center;
            font-size: 16px;
            margin-bottom: 20px;

        }

        p {
            font-size: 16px;
            line-height: 1.6;
            color: #000000;
            text-align: justify;
            /* margin-top: 20px; */
            /* padding: 10px; */
        }
        ul li{
            font-size: 16px;
            line-height: 1.6;
            color: #000000;

        }
        li{
            font-size: 16px;
            line-height: 1.6;
        }
        table th,td{
            font-size: 16px;
            line-height: 1.6;
            color: #000000;
        }
        ol li{
            font-size: 16px;
            line-height: 1.6;
            color: #000000;
        }

        .strong {
            font-size: 16px;
            color: #000000;
        }

        #line {
            border-bottom: 1px solid #000000;
            display: inline-block;
            width: 60%;
            /* Adjust the width as needed */
            margin-top: 43px;
            /* Adjust the margin as needed */

        }

        .namewitnes-line {
            margin-top: 10%;

        }

        .namewitnes-line {
            margin-top: 10%;

        }

        .namewitnes-line hr {
            border: none;
            border-top: 1px solid #000;
            width: 40%;
            margin-left: 0px;
        }
        .namewitnes-line .three {
            margin-top: 3%;
        }

        .namewitnes-line .two {
            border: none;
            border-top: 1px solid #000;
            margin-left: 60%;
        }
        .namewitnes-line .four {
            border: none;
            border-top: 1px solid #000;
            margin-left: 60%;
        }

        .witnesssline-two {
            margin-top: 5%;

        }

        .signature-witness-one {
            display: block;
            margin-top: 5px;
            font-weight: bold;

            margin-top: 0%;
            margin-left: 60%;
        }

        .signature-witness {
            display: inline-block;
            margin-top: 3px;
            font-weight: bold;
            margin-top: 0%;
            margin-left: 60%;
        }

        #sigdate {
            border-bottom: 1px solid #000000;
            display: inline-block;
            width: 14%;
            /* Adjust the width as needed */
            margin-top: 20px;

        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        #signature {
            border-bottom: 1px solid #000000;
            display: inline-block;
            width: 25%;
            /* Adjust the width as needed */
            margin-top: 43px;
        }
        td{
            color: #000000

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

</head>

<body>
    <div class="trust-page">


    <h3 style="margin-bottom: 25px; text-align: center;;text-transform:uppercase;"> {{$onboardbacis->trust_name ?? '' }}</h3>
    <h3  style="margin-bottom: 25px; margin-top: 25px;text-align: center;">REVOCABLE LIVING TRUST</h3>
    <h3 style="text-align: center; margin:0px;text-align: center;">PREPARED BY</h3>
    <h3 style="margin-top: 25px; text-align: center;;text-transform:uppercase;"> {{ $clientCaseData->attorney->full_name }}</h3>
    <h3 style="text-align: center; margin:0px;">ATTORNEY AT LAW</h3>
    <p style="text-align: center; margin:0px;"> <strong>Physical Address: {{ $clientCaseData->attorney->address??'' }} </strong> </p>
    <p style="text-align: center; margin:0px;"><strong>Mailing Address: {{ $clientCaseData->attorney->address??'' }}</strong></p>
    <p style="text-align: center;margin:0px;"><strong>Email: {{ $clientCaseData->attorney->email??'' }}</strong></p>
    <p style="text-align: center;margin:0px;"> <u><strong> Tel: {{ $clientCaseData->attorney->contact??'' }}</strong></u></p>
    <p style="text-align: center; margin:0px 0px 20px 0px;"> <u><strong> Fax: {{ $clientCaseData->attorney->contact??'' }}</strong></u></p>

    <p style="text-align: center;margin:0px; margin-top: 25px;">Legal Technology Provided By:</p>
    <p style="text-align: center;margin:0px;"> <strong>EstateShield VI, LLC</strong> </p>
    <p style="text-align: center;margin:0px;">P.O. Box 6081</p>
    <p style="text-align: center;margin:0px;">St. Thomas, VI 00804</p>
    <p style="text-align: center;margin:0px;">Telephone: 340-514-9506</p>
    <p style="text-align: center;margin:0px;">Email: myestateshieldvi@gmail.com</p>
    <p style="text-align: center;margin:0px;"> <u>www.myestateshieldvi.com</u></p>
    <div style="page-break-after: always;"></div>

    <h3 style="margin-top: 25px;text-align: center;text-transform:uppercase "> {{ $clientCaseData->attorney->full_name }}</h3>

    <h3 style="text-align: center; margin:0px;ftext-transform:uppercase">ATTORNEY AT LAW</h3>
    <p style="text-align: center; margin:0px;"> Physical Address: {{ $clientCaseData->attorney->address??'' }}</p>
    <p style="text-align: center; margin:0px;">Mailing Address: {{ $clientCaseData->attorney->address??'' }}</p>
    <p style="text-align: center;margin:0px;">Email: {{ $clientCaseData->attorney->email??'' }}</p>
    <p style="text-align: center;margin:0px;"> <u> Tel: {{ $clientCaseData->attorney->contact??'' }}</u></p>
    <p style="text-align: center; margin:0px 0px 20px 0px;"> <u> Fax: {{ $clientCaseData->attorney->contact??'' }}</u></p>

    <p> Dear <strong style="color:  hsl(0, 0%, 0%)" >{{ $onboardbacis->creators[0]->settlor_name?? '' }}</strong>@if (isset($onboardbacis->creators[1]->spouse_name)) and<strong> {{ $onboardbacis->creators[1]->spouse_name ??'SPOUSE NAME'}}</strong>@endif,</p>
        <p>
        Congratulations on taking important steps to put your estate in order by creating a revocable living trust.
        The enclosed estate planning documents are designed to protect you and your family from the experience of probate and
        conservatorship proceedings. Properly funded, your revocable living trust will provide for ongoing management of your
        assets if you should become incapacitated, and the private and orderly disposition of your estate according to your instructions,
        thus sparing your loved ones the time, expense, and distress of probate. </p>
        <p style="margin-bottom: 0px;margin-top: 5px;">Please carefully review the enclosed documents, checking for completeness and accuracy. I stand behind the fitness of these documents for their purpose and my staff and I will assist you with any questions you may have concerning these documents or funding of your revocable living trust. My priority is to provide you with competent legal representation regarding your estate plan. Therefore, please do not hesitate to contact us with your questions or to discuss next steps. </p>
        <p style="margin-bottom: 0px;margin-top: 10px;">Thank you for allowing my staff to be of service to you.</p>
        <p style="margin-bottom: 0px;margin-top: 0px;">Sincerely yours,</p>
        <p style="margin-top: 30px;margin-bottom: 0px;padding-top: 0px;padding-bottom: 0px;"></span> <span id="sigdate" style="width:300px;"></span></p>
        <strong style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;text-transform:uppercase;">{{ $clientCaseData->attorney->full_name }} </strong>

        <div style="page-break-after: always;"></div>


        <h4 style="text-transform: uppercase">REVOCABLE LIVING TRUST</h4>
        <h4 style="text-transform: uppercase">{{$onboardbacis->trust_name??''}} </h4>
        <p style=""><strong>DEFINITIONS</strong></p>
        <p>
            <ul>
                <li>The expression ‘Settlor’ used throughout this Revocable Living Trust includes either the singular or plural number, or the masculine or feminine gender as appropriate wherever the fact or context so requires. The term ‘Settlor’ in this Revocable Living Trust is synonymous with and includes the terms ‘grantor’, ‘principal’ and ‘trust creator’.</li>
                <li>The expression ‘Trustee’ used throughout this Revocable Living Trust includes either the singular or plural number, or the masculine or feminine gender as appropriate wherever the fact or context so requires. The term ‘trustee’ in this Revocable Living Trust is synonymous with and includes the terms ‘administrator’, ‘custodian’ and ‘fiduciary’.</li>
                <li>The expression ‘Beneficiary’ used throughout this Trust Agreement includes either the singular or plural number, or the masculine or feminine gender as appropriate wherever the fact or context so requires. The term ‘Beneficiary’ in this Revocable Living Trust is synonymous with and includes the terms ‘inheritor’, ‘heir’ and ‘recipient’.</li>
                <li>The expression ‘Descendant’ used throughout this Trust Agreement includes either the singular or plural number, or the masculine or feminine gender as appropriate wherever the fact or context so requires. The term ‘Descendant’ in this Revocable Living Trust is synonymous with and includes the terms ‘kin’, ‘offspring’ and ‘family’.</li>
            </ul>
        </p>
        <p>THIS TRUST AGREEMENT (referred to herein as the "Trust Agreement" or the "Agreement") is created on this date <strong style="color: #000000"><span
            id="sigdate"></strong>, by
             <strong style="color: #000000">
                @foreach ($onboardbacis->creators as $creator)
                {{$creator->settlor_name??''}} of
                ({{$creator->settlor_email??'NA'}}),
                @endforeach
                </strong>
            as Settlor(s) (the “Settlor”), and as initial Trustee(s) (the “Trustee”).</p>
        <p style=""><strong>WITNESSETH</strong></p>
        <p style="margin-bottom: 0px;margin-top: 0px;">The Settlor desire to create a trust to be held, administered, and distributed in accordance with the provisions of this Trust Agreement. Accordingly, the Settlor has transferred to the Trustee all the properties listed on the attached Schedule of Trust Assets. These properties, together with any other property which may hereafter be conveyed to the Trustee subject to the trust hereby created, shall be held, administered, and distributed by the Trustee upon the trust and for the purposes and uses herein set forth (collectively, the "Trust Assets"). </p>
        <p style="margin-bottom: 0px;margin-top: 10px;">The Trustee hereby acknowledge receipt of the properties listed in Schedule of Trust Assets, and consents to have and to hold such property, as well as any additional property as may be added to this Trust pursuant to the provisions of this Trust Agreement, IN TRUST, upon the terms and conditions set forth in this Trust Agreement and as may be amended or restated from time to time.</p>

        <p style=""><strong>ARTICLE I IDENTIFICATION</strong></p>
        <p style="margin-bottom: 0px;margin-top: 10px;"><strong>A. <u>Title of Trust</u>.</strong>  The initial trust created under this Trust Agreement shall be known as
            the “<strong style="color: #000000">{{$onboardbacis->trust_name??''}}</strong>” and may be referred to throughout this Trust Agreement as the “Trust.” The Trust Agreement may be revoked, modified, amended, and restated as set forth herein below.</p>
       <p style="margin-bottom: 0px;margin-top:10px;"> <strong>B. <u>Settlor Names</u>. </strong>
             The Settlor’s name(s) are as follows:</p>
             <strong style="color: #000000;">
                @foreach ($onboardbacis->creators as $creator)
                <li style="margin-left: 28px;margin-bottom: 0px;margin-top: 0px;">{{ $creator->settlor_name??'-' }}</li>
                @endforeach
                </strong>
        <p style="margin-bottom: 0px;margin-top: 10px;"><strong >C.  <u> Settlor’s Children</u>.</strong> The Settlor(s) has <strong
                    style="color: #000000">{{$onboardbacis->beneficiaries->where('relative_to_settlor', '1')->count()}}</strong> child(ren), namely:<br>

                    @foreach ($onboardbacis->beneficiaries as $beneficiary)
                    @if ($beneficiary->relative_to_settlor=='1')
                    <li style="margin-left: 28px;">
                        <strong
                        style="color: #000000"> {{$beneficiary->beneficiary_name??'na'}}
                    </strong>
                       </li>
                    {{-- {{$beneficiary->beneficiary_dob??'na'}}, --}}
                    @endif
                    @endforeach
                All references in this Trust Agreement to "Settlor’s children" are to them and to all children hereafter born to or adopted by the Settlor. In addition, all references in this Trust Agreement to "Settlor’s descendants" are to the Settlor’s children (as defined above) and to all their respective descendants.</p>


         <p style="margin-bottom: 0px;margin-top: 10px;"> <strong>D.	<u>Residuary Beneficiary(ies)</u>.</strong> The Settlor has included the following party(ies) as the current beneficiary(ies) in this Trust Agreement:


                @foreach ($onboardbacis->beneficiaries as $beneficiary)
                <li style="margin-left: 28px;margin-bottom: 0px;margin-top: 0px;"> <strong style="color: #000000"> {{$beneficiary->beneficiary_name??'NA'}}</strong>  </li>
                @endforeach


        </p>

        <p style=""><strong>ARTICLE II REVOCABLE TRUST DURING SETTLOR’S LIFE</strong></p>

        <p style="margin-bottom: 0px;margin-top: 10px;"><strong>A. <u>Revocability By Settlor</u>. </strong>Unless the Settlor is incapacitated, the Settlor has the power from time to time, during the Settlor lifetime by duly acknowledged, written instrument, to alter, amend, modify, restate, revoke, or terminate any of the provisions of this Trust Agreement. Unless the Settlor is acting as sole Trustee, the Settlor must provide notice of any such alteration, amendment, modification, restatement, revocation, or termination to any other Trustee, as provided in Paragraph D of Article VI of this Agreement. Upon the death of the Settlor, this Agreement shall become irrevocable.
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;"><strong>B. <u>Distributions During Settlor Lifetime</u>. </strong>During the life of the Settlor, the Trustee shall hold, manage, sell, exchange, invest, and reinvest the Trust property, collect all income, and, after deducting such expenses as are properly payable, shall accumulate and distribute the income and principal as herein provided. The Trustee shall distribute the income and principal of the Trust to the Settlor in such amounts as the Settlor may at any time direct. All undistributed trust income shall be accumulated and added to principal. If the Settlor becomes incapacitated, the Trustee shall distribute such amounts of the income and principal of the Trust for the comfort, health, support, maintenance, or other needs of the Settlor as the Trustee shall determine, in the Trustee's discretion, to be necessary or appropriate to maintain the Settlor in accordance with the Settlor’s accustomed standard of living at the time of the execution of this Trust Agreement. </p>

        <p style="margin-bottom: 0px;margin-top: 10px;"><strong>C. <u>Additions Following Death of Settlor</u>. </strong>Following the death of the Settlor, the Trustee shall add to the Trust all property which was owned by the Settlor and which is received by such Trustee under the Settlor’s Will and all non-probate assets (which shall include, but shall not be limited to, any payments from an employee or self-employed benefit plan, individual retirement account or annuity, or any proceeds of any insurance policy on the life of the Settlor) which are payable to the Trustee hereunder.</p>

        <p style="margin-bottom: 0px;margin-top: 10px;"><strong>D. <u>Termination</u>. </strong>The Trust created by this Article shall terminate upon the death of the Settlor and the Trust property shall be distributed as provided in the succeeding provisions of this Trust Agreement.</p>

        <p style=""><strong>ARTICLE III DISTRIBUTIONS UPON TERMINATION</strong></p>
        <p style="margin-bottom: 0px;margin-top: 0px;">Following the death of the Settlor and the additions in Paragraph C of Article II, the Trustee shall make the following distributions:</p>
        <p style="margin-bottom: 0px;margin-top: 10px;"><strong>A. <u>Gifts at Death</u>. </strong>The Trustee shall make the following distributions prior to the payments in Paragraph D of this Article:</p>

        <p style="margin-bottom: 0px;margin-top: 10px;"><strong>1. GIFT OF REAL ESTATE</strong></p>
        @foreach ($realEstateWhoGet as $realEstate)
        <p style="margin-bottom: 0px;margin-top: 0px;">
          Upon the death of the Settlor, the Trustee shall distribute my interest in the real property located at <strong>{{$realEstate->assetRealEstate->asset_realestate_address??''}}</strong> ("Property") to <strong>{{$realEstate->realestate_reveiver_name??''}}</strong> born <strong>{{ \Carbon\Carbon::parse($realEstate->realestate_reveiver_dob ?? '')->format('F j, Y') }}</strong>, per stirpes.
           If <strong>{{$realEstate->realestate_reveiver_name??''}}</strong> predeceases
           me or is unable or unwilling to accept this distribution, I distribute this Property to <strong>{{$realEstate->realestate_contingent_beneficiary??''}}</strong> born <strong>{{ \Carbon\Carbon::parse($realEstate->realestate_contingent_beneficiary_dob ?? '')->format('F j, Y') }}</strong>, per stirpes.
          In connection with this distribution, I further direct that:<br>
          {{$realEstate->realestate_terms_conditions??''}}</p>
          @endforeach
          <p style="margin-bottom: 0px;margin-top: 10px;"><strong>2. GIFT OF BUSINESS INTEREST(S)</strong></p>
            @foreach ($businessAssetsWhoGet as $businessAsset)
          <p style="margin-bottom: 0px;margin-top: 0px;">
            Upon the death of the Settlor, the Trustee shall distribute my <strong>{{$businessAsset->businessInterest->asset_business_ownership??''  }} %</strong> interest in <strong>{{$businessAsset->businessInterest->asset_business_name??''  }}</strong>, to <strong>{{$businessAsset->business_receiver_name??''  }}</strong> born <strong>{{ \Carbon\Carbon::parse($businessAsset->business_receiver_dob ?? '')->format('F j, Y') }}</strong>, per stirpes. If  <strong>{{$businessAsset->business_receiver_name??''  }}</strong> predeceases me or is unable or unwilling to accept this distribution, I distribute this interest to  <strong>{{$businessAsset->business_contingent_beneficiary??''  }}</strong> born <strong>{{ \Carbon\Carbon::parse($businessAsset->business_contingent_beneficiary_dob ?? '')->format('F j, Y') }}</strong>, per stirpes.
            In connection with this distribution, I further direct that:<br>
            {{$businessAsset->business_terms_conditions??''  }}
          </p>
          @endforeach
          <p style="margin-bottom: 0px;margin-top: 10px;text-transform: uppercase;"><strong>3. Life Insurance Proceeds</strong></p>
          <p style="margin-bottom: 0px;margin-top: 0px;">
            Upon the death of {{$onboardbacis?->creators[0]->settlor_name??''}}, the Trustee shall aggregate all proceeds from life insurance policies, including the following policies and any life insurance policies that {{$onboardbacis?->creators[0]->settlor_name??''}} acquires hereafter:
          </p>
          <p style="margin-bottom: 0px;margin-top: 0px;">
            <ul>
                @foreach($lifeInsuranceAssetsSettlor1 as $insuranceCompany)
                <li style="margin-top: 0px;padding-top:0px">

                    {{$insuranceCompany->insurance_policy_number??''}} issued by {{$insuranceCompany->insurance_company_name??''}} OWNED BY {{$onboardbacis?->creators[0]->settlor_name??''}}
                </li>
                  @endforeach
                </ul>
          </p>
          <p style="margin-bottom: 0px;margin-top: 0px;">
            The Trustee shall utilize these aggregated life insurance proceeds in the following order of priority:
            <ol>
                <li style="margin-top: 0px;padding-top:0px">
                   First, for the payment of enforceable debts <strong>(which MAY include mortgage debt)</strong>, enforceable estate claims and estate expenses;
                </li>
                <li style="margin-top: 0px;padding-top:0px">
                  Second, the remaining proceeds shall be divided and allocated as follows:
                </li>
            </ol>
          </p>
          @if ($whoGetInsuranceSettlor1->insurance_allocation_method == 'percentage_allocation')
          <p style="margin-bottom: 0px;margin-top: 10px;text-transform: uppercase;text-decoration:underline"><strong>PERCENTAGE ALLOCATION METHOD – {{$onboardbacis?->creators[0]->settlor_name??''}} </strong></p>
          <p style="margin-bottom: 10px;">The Trustee shall allocate the remaining life insurance proceeds in the following proportions: </p>

            <p style="margin-bottom: 0px;margin-top: 0px;"> a)	<strong>SPOUSE PERCENTAGE</strong> for the health and support of my spouse, {{$onboardbacis?->creators[0]->spouse_name??''}}  born {{ \Carbon\Carbon::parse($onboardbacis?->creators[0]->spouse_dob ?? '')->format('F j, Y') }}, {{$InsuranceSpouseGiftSettlor1->gift_amount??'0'  }}%. In the event my spouse predeceases me, the SPOUSE PERCENTAGE shall be allocated to my children equally, per stirpes.</p>

            <p style="margin-bottom: 0px;margin-top: 0px;"> b)	<strong>CHILDREN PERCENTAGE </strong>
                for the education, health, support and any further benefit of the following child(ren), per stirpes:
                <ul>
                   @foreach ($InsuranceChildGiftSettlor1 as $childGift)
                   <li style="margin-top: 0px;padding-top:0px"><strong>{{$childGift?->whoGetBeneficiary->beneficiary_name??''  }}, </strong>  born {{ \Carbon\Carbon::parse($childGift?->whoGetBeneficiary->beneficiary_dob ?? '')->format('F j, Y') }}, <strong>{{$childGift->gift_amount??'0'  }}%</strong></li>
                   @endforeach

                </ul>
            </p>
            <p style="margin-bottom: 0px;margin-top: 0px;"> c)	<strong>OTHER BENEFICIARIES  </strong>
                to the following other beneficiaries:
                <ul>
                    @foreach ($InsuranceBeneficiaryGiftSettlor1 as $beneficiaryGift)
                    <li style="margin-top: 0px;padding-top:0px">
                        <strong>{{$beneficiaryGift?->whoGetBeneficiary->beneficiary_name??''  }}, </strong> born {{ \Carbon\Carbon::parse($beneficiaryGift?->whoGetBeneficiary->beneficiary_dob ?? '')->format('F j, Y') }},  <strong>{{$beneficiaryGift->gift_amount??''  }}%</strong>. If <strong> {{$beneficiaryGift?->whoGetBeneficiary->beneficiary_name??''  }}</strong> predeceases me or is unable or unwilling to accept this distribution, I distribute this interest to <strong>{{$beneficiaryGift->contingent_beneficiary??''  }}</strong>  born {{ \Carbon\Carbon::parse($beneficiaryGift->contingent_beneficiary_dob ?? '')->format('F j, Y') }}, per stirpes.
                    </li>
                    @endforeach

                 </ul>
                 In connection with this distribution, I further direct that: {{$whoGetInsuranceSettlor1->insurance_terms_conditions??''  }}

            </p>
          @elseif ($whoGetInsuranceSettlor1->insurance_allocation_method == 'specific_dollar_allocation')
          <p style="margin-bottom: 0px;margin-top: 10px;text-transform: uppercase;text-decoration:underline"><strong>SPECIFIC DOLLAR ALLOCATION METHOD  – {{$onboardbacis?->creators[0]->settlor_name??''}} </strong></p>
          <p style="margin-bottom: 0px;margin-top: 10px;">The Trustee shall allocate the remaining life insurance proceeds as follows: </p>
          <p style="margin-bottom: 0px;margin-top: 0px;"> a) The sum of $ <strong>{{$InsuranceSpouseGiftSettlor1->gift_amount??'0'  }}</strong> to a Surviving Spouse Trust, if applicable, for the health and maintenance of my spouse, <strong>{{$onboardbacis?->creators[0]->spouse_name??''}}</strong>  born {{ \Carbon\Carbon::parse($onboardbacis?->creators[0]->spouse_dob ?? '')->format('F j, Y') }}. In the event my spouse predeceases me, the SPOUSE AMOUNT shall be allocated to my children equally, per stirpes. </p>
          <p style="margin-bottom: 0px;margin-top: 0px;"> b)  The following sum(s) to Children's Trust(s) for the education, health, and any further benefit of my children:
            <ul>
                @foreach ($InsuranceChildGiftSettlor1 as $childGift)
                <li style="margin-top: 0px;padding-top:0px"><strong>{{$childGift?->whoGetBeneficiary->beneficiary_name??''  }}, </strong>  born {{ \Carbon\Carbon::parse($childGift?->whoGetBeneficiary->beneficiary_dob ?? '')->format('F j, Y') }}, <strong>$ {{$childGift->gift_amount??'0'  }}</strong></li>
                @endforeach

             </ul>
          </p>
          <p style="margin-bottom: 0px;margin-top: 0px;"> c)
           If applicable, any remaining proceeds after the preceding allocations shall be distributed as follows:
           <ul>
            @foreach ($InsuranceBeneficiaryGiftSettlor1 as $beneficiaryGift)
            <li style="margin-top: 0px;padding-top:0px">
                <strong>{{$beneficiaryGift?->whoGetBeneficiary->beneficiary_name??''  }}, </strong> born {{ \Carbon\Carbon::parse($beneficiaryGift?->whoGetBeneficiary->beneficiary_dob ?? '')->format('F j, Y') }}, <strong>$ {{$beneficiaryGift->gift_amount??''  }}</strong>. If <strong> {{$beneficiaryGift?->whoGetBeneficiary->beneficiary_name??''  }}</strong> predeceases me or is unable or unwilling to accept this distribution, I distribute this interest to <strong>{{$beneficiaryGift->contingent_beneficiary??''  }}</strong>  born {{ \Carbon\Carbon::parse($beneficiaryGift->contingent_beneficiary_dob ?? '')->format('F j, Y') }}, per stirpes.
            </li>
            @endforeach
            In connection with this distribution, I further direct that: {{$whoGetInsuranceSettlor1->insurance_terms_conditions??''  }}

         </ul>
          </p>

          @elseif ($whoGetInsuranceSettlor1->insurance_allocation_method == 'trustee_discretion')
          <p style="margin-bottom: 0px;margin-top: 10px;text-transform: uppercase;text-decoration:underline"><strong>TRUSTEE’S DISCRETION METHOD  – {{$onboardbacis?->creators[0]->settlor_name??''}} </strong></p>
          <p style="margin-bottom: 0px;margin-top: 10px;">{{$whoGetInsuranceSettlor1->insurance_trustee_discretion??''  }} </p>
          @endif
          <!--settlor 2--->
          @if (count($onboardbacis->creators) > 1)
          <p style="margin-bottom: 0px;margin-top: 10px;">
            Upon the death of {{$onboardbacis?->creators[1]->settlor_name??''}}, The Trustee shall aggregate all proceeds from life insurance policies, including the following policies and any life insurance policies that {{$onboardbacis?->creators[1]->settlor_name??''}} acquires hereafter:
          </p>
          <p style="margin-bottom: 0px;margin-top: 0px;">
            <ul>
                @foreach($lifeInsuranceAssetsSettlor2 as $insuranceCompany)
                <li style="margin-top: 0px;padding-top:0px">

                    {{$insuranceCompany->insurance_policy_number??''}} issued by {{$insuranceCompany->insurance_company_name??''}} OWNED BY {{$onboardbacis?->creators[1]->settlor_name??''}}
                </li>
                  @endforeach
                </ul>
          </p>
          <p style="margin-bottom: 0px;margin-top: 0px;">
            The Trustee shall utilize these aggregated life insurance proceeds in the following order of priority:
            <ol>

                <li style="margin-top: 0px;padding-top:0px">
                   First, for the payment of enforceable debts <strong>(which MAY include mortgage debt)</strong>, enforceable estate claims and estate expenses;
                </li>
                <li style="margin-top: 0px;padding-top:0px">
                  Second, the remaining proceeds shall be divided and allocated as follows:
                </li>
            </ol>

          </p>
          @if ($whoGetInsuranceSettlor2->insurance_allocation_method == 'percentage_allocation')
          <p style="margin-bottom: 0px;margin-top: 10px;text-transform: uppercase;text-decoration:underline"><strong>PERCENTAGE ALLOCATION METHOD – {{$onboardbacis?->creators[1]->settlor_name??''}} </strong></p>
          <p style="margin-bottom: 10px;">The Trustee shall allocate the remaining life insurance proceeds in the following proportions: </p>

            <p style="margin-bottom: 0px;margin-top: 0px;"> a)	<strong>SPOUSE PERCENTAGE</strong> for the health and support of my spouse, {{$onboardbacis?->creators[1]->spouse_name??''}},  born {{ \Carbon\Carbon::parse($onboardbacis?->creators[1]->spouse_dob ?? '')->format('F j, Y') }},  {{$InsuranceSpouseGiftSettlor2->gift_amount??'0'  }}%. In the event my spouse predeceases me, the SPOUSE PERCENTAGE shall be allocated to my children equally, per stirpes.</p>

            <p style="margin-bottom: 0px;margin-top: 0px;"> b)	<strong>CHILDREN PERCENTAGE </strong>
                for the education, health, support and any further benefit of the following child(ren), per stirpes:
                <ul>
                   @foreach ($InsuranceChildGiftSettlor2 as $childGift)
                   <li style="margin-top: 0px;padding-top:0px"><strong>{{$childGift?->whoGetBeneficiary->beneficiary_name??''  }}, </strong>  born {{ \Carbon\Carbon::parse($childGift?->whoGetBeneficiary->beneficiary_dob ?? '')->format('F j, Y') }}, <strong>{{$childGift->gift_amount??'0'  }}%</strong></li>
                   @endforeach

                </ul>
            </p>
            <p style="margin-bottom: 0px;margin-top: 0px;"> c)	<strong>OTHER BENEFICIARIES  </strong>
                to the following other beneficiaries:
                <ul>
                    @foreach ($InsuranceBeneficiaryGiftSettlor2 as $beneficiaryGift)
                    <li style="margin-top: 0px;padding-top:0px">
                        <strong>{{$beneficiaryGift?->whoGetBeneficiary->beneficiary_name??''  }}, </strong> born {{ \Carbon\Carbon::parse($beneficiaryGift?->whoGetBeneficiary->beneficiary_dob ?? '')->format('F j, Y') }}, <strong>{{$beneficiaryGift->gift_amount??''  }}%</strong>. If <strong> {{$beneficiaryGift?->whoGetBeneficiary->beneficiary_name??''  }}</strong> predeceases me or is unable or unwilling to accept this distribution, I distribute this interest to <strong>{{$beneficiaryGift->contingent_beneficiary??''  }}</strong>  born {{ \Carbon\Carbon::parse($beneficiaryGift->contingent_beneficiary_dob ?? '')->format('F j, Y') }}, per stirpes.
                    </li>
                    @endforeach

                 </ul>
                 In connection with this distribution, I further direct that: {{$whoGetInsuranceSettlor2->insurance_terms_conditions??''  }}

            </p>
          @elseif ($whoGetInsuranceSettlor2->insurance_allocation_method == 'specific_dollar_allocation')
          <p style="margin-bottom: 0px;margin-top: 10px;text-transform: uppercase;text-decoration:underline"><strong>SPECIFIC DOLLAR ALLOCATION METHOD  – {{$onboardbacis?->creators[1]->settlor_name??''}} </strong></p>
          <p style="margin-bottom: 0px;margin-top: 10px;">The Trustee shall allocate the remaining life insurance proceeds as follows: </p>
          <p style="margin-bottom: 0px;margin-top: 0px;"> a) The sum of $ <strong>{{$InsuranceSpouseGiftSettlor2->gift_amount??'0'  }}</strong> to a Surviving Spouse Trust, if applicable, for the health and maintenance of my spouse, <strong>{{$onboardbacis?->creators[1]->spouse_name??''}}</strong>  born {{ \Carbon\Carbon::parse($onboardbacis?->creators[1]->spouse_dob ?? '')->format('F j, Y') }}. In the event my spouse predeceases me, the SPOUSE AMOUNT shall be allocated to my children equally, per stirpes. </p>
          <p style="margin-bottom: 0px;margin-top: 0px;"> b)  The following sum(s) to Children's Trust(s) for the education, health, and any further benefit of my children:
            <ul>
                @foreach ($InsuranceChildGiftSettlor2 as $childGift)
                <li style="margin-top: 0px;padding-top:0px"><strong>{{$childGift?->whoGetBeneficiary->beneficiary_name??''  }}, </strong>  born {{ \Carbon\Carbon::parse($childGift?->whoGetBeneficiary->beneficiary_dob ?? '')->format('F j, Y') }}, <strong>$ {{$childGift->gift_amount??'0'  }}</strong></li>
                @endforeach

             </ul>
          </p>
          <p style="margin-bottom: 0px;margin-top: 0px;"> c)
           If applicable, any remaining proceeds after the preceding allocations shall be distributed as follows:
           <ul>
            @foreach ($InsuranceBeneficiaryGiftSettlor2 as $beneficiaryGift)
            <li style="margin-top: 0px;padding-top:0px">
                <strong>{{$beneficiaryGift?->whoGetBeneficiary->beneficiary_name??''  }}, </strong> born {{ \Carbon\Carbon::parse($beneficiaryGift?->whoGetBeneficiary->beneficiary_dob ?? '')->format('F j, Y') }}, <strong>$ {{$beneficiaryGift->gift_amount??''  }}</strong>. If <strong> {{$beneficiaryGift?->whoGetBeneficiary->beneficiary_name??''  }}</strong> predeceases me or is unable or unwilling to accept this distribution, I distribute this interest to <strong>{{$beneficiaryGift->contingent_beneficiary??''  }}</strong>  born {{ \Carbon\Carbon::parse($beneficiaryGift->contingent_beneficiary_dob ?? '')->format('F j, Y') }}, per stirpes.
            </li>
            @endforeach
            In connection with this distribution, I further direct that: {{$whoGetInsuranceSettlor2->insurance_terms_conditions??''  }}

         </ul>
          </p>

          @elseif ($whoGetInsuranceSettlor1->insurance_allocation_method == 'trustee_discretion')
          <p style="margin-bottom: 0px;margin-top: 10px;text-transform: uppercase;text-decoration:underline"><strong>TRUSTEE’S DISCRETION METHOD  – {{$onboardbacis?->creators[0]->settlor_name??''}} </strong></p>
          <p style="margin-bottom: 0px;margin-top: 10px;">{{$whoGetInsuranceSettlor2->insurance_trustee_discretion??''  }} </p>
          @endif

          @endif
          <p style="margin-bottom: 0px;margin-top: 10px;text-transform: uppercase;"><strong>4. Financial Accounts</strong></p>
          <p style="margin-bottom: 0px;margin-top: 0px;">
            Upon the death of all Settlors, when this trust becomes irrevocable, the Trustee shall utilize the combined proceeds of all financial accounts including bank accounts, safety deposits, securities, annuities, life insurance cash value balances, digital currency, and similar asset types or accounts (refer to Schedule of Trust Assets), in the following order of priority:
          </p>
          <p style="margin-bottom: 0px;margin-top: 0px;">
            <ol>
                <li style="margin-top: 0px;padding-top:0px">
                    First, for the payment of enforceable debts (which MAY include mortgage debt), enforceable estate claims and estate expenses;
                </li>
                <li style="margin-top: 0px;padding-top:0px">
                	Second, the remaining proceeds shall be divided and allocated as follows:
                </li>
            </ol>
          </p>
          @if ($whoGetAccounts->financial_allocation_method == 'percentage_allocation')
          <p style="margin-bottom: 0px;margin-top: 10px;text-transform: uppercase;text-decoration:underline"><strong>PERCENTAGE ALLOCATION METHOD</strong></p>
          <p style="margin-bottom: 0px;margin-top: 0px;">
            Upon the death of all Settlors, the Trustee shall allocate the remaining proceeds in the following proportions:
          </p>
          <p style="margin-bottom: 0px;margin-top: 0px;"> a)	<strong>CHILDREN PERCENTAGE  </strong>
            for the education, health, support and any further benefit of the following child(ren), per stirpes:
            <ul>
                @foreach ($AccountsChildGifts as $childGift)
                <li style="margin-top: 0px;padding-top:0px">
                    <strong>{{$childGift?->whoGetBeneficiary->beneficiary_name??''  }}, </strong> born {{ \Carbon\Carbon::parse($childGift?->whoGetBeneficiary->beneficiary_dob ?? '')->format('F j, Y') }}, <strong>{{$childGift->gift_amount??''  }} %</strong>.
                </li>
                @endforeach
             </ul>

        </p>
        <p style="margin-bottom: 0px;margin-top: 0px;"> b)	<strong>OTHER BENEFICIARIES  </strong>
            to the following other beneficiaries:
            <ul>
                @foreach ($AccountsBeneficiaryGifts as $beneficiaryGift)
                <li style="margin-top: 0px;padding-top:0px">
                    <strong>{{$beneficiaryGift?->whoGetBeneficiary->beneficiary_name??''  }}, </strong> born {{ \Carbon\Carbon::parse($beneficiaryGift?->whoGetBeneficiary->beneficiary_dob ?? '')->format('F j, Y') }}, <strong>{{$beneficiaryGift->gift_amount??''  }}%</strong>. If <strong> {{$beneficiaryGift?->whoGetBeneficiary->beneficiary_name??''  }}</strong> predeceases me or is unable or unwilling to accept this distribution, I distribute this interest to <strong>{{$beneficiaryGift->contingent_beneficiary??''  }}</strong>  born {{ \Carbon\Carbon::parse($beneficiaryGift->contingent_beneficiary_dob ?? '')->format('F j, Y') }}, per stirpes.
                </li>
                @endforeach

             </ul>
             In connection with this distribution, I further direct that: {{$whoGetAccounts->financial_terms_conditions??''  }}

        </p>

          @elseif ($whoGetAccounts->financial_allocation_method == 'specific_dollar_allocation')
          <p style="margin-bottom: 0px;margin-top: 10px;text-transform: uppercase;text-decoration:underline"><strong>SPECIFIC DOLLAR ALLOCATION METHOD </strong></p>
          <p style="margin-bottom: 0px;margin-top: 0px;">
            Upon the death of all Settlors, the Trustee shall allocate the remaining proceeds in the following proportions:
          </p>
          <p style="margin-bottom: 0px;margin-top: 0px;"> a)
            The following sum(s) to Children's Trust(s) for the education, health, and any further benefit of my children:
            <ul>
                @foreach ($AccountsChildGifts as $childGift)
                <li style="margin-top: 0px;padding-top:0px">
                    <strong>{{$childGift?->whoGetBeneficiary->beneficiary_name??''  }}, </strong> born {{ \Carbon\Carbon::parse($childGift?->whoGetBeneficiary->beneficiary_dob ?? '')->format('F j, Y') }}, <strong>$ {{$childGift->gift_amount??''  }} </strong>.
                </li>
                @endforeach
             </ul>
          </p>
          <p style="margin-bottom: 0px;margin-top: 0px;">
            b)	If applicable, any proceeds remaining after these allocations shall be distributed as follows {{$AccountsBeneficiaryGifts->sum('gift_amount')  }}:
            <ul>
                @foreach ($AccountsBeneficiaryGifts as $beneficiaryGift)
                <li style="margin-top: 0px;padding-top:0px">
                    <strong>{{$beneficiaryGift?->whoGetBeneficiary->beneficiary_name??''  }}, </strong> born {{ \Carbon\Carbon::parse($beneficiaryGift?->whoGetBeneficiary->beneficiary_dob ?? '')->format('F j, Y') }}, <strong>$ {{$beneficiaryGift->gift_amount??''  }}</strong>. If <strong> {{$beneficiaryGift?->whoGetBeneficiary->beneficiary_name??''  }}</strong> predeceases me or is unable or unwilling to accept this distribution, I distribute this interest to <strong>{{$beneficiaryGift->contingent_beneficiary??''  }}</strong>  born {{ \Carbon\Carbon::parse($beneficiaryGift->contingent_beneficiary_dob ?? '')->format('F j, Y') }}, per stirpes.
                </li>
                @endforeach

             </ul>
             In connection with this distribution, I further direct that: {{$whoGetAccounts->financial_terms_conditions??''  }}
          </p>
          <p style="margin-bottom: 0px;margin-top: 0px;">Should the residual proceeds be insufficient to fund the above-listed allocations, distribute the remaining proceeds at the time of distribution in proportion to the above-mentioned distributions.</p>
          <p style="margin-bottom: 0px;margin-top: 0px;">
            For the avoidance of doubt, while this trust remains revocable, i.e. during the lifetime of the Settlor, the Settlor shall retain total control and discretion over the use of all financial accounts of the trust.
          </p>

          @elseif ($whoGetAccounts->financial_allocation_method == 'trustee_discretion')
          <p style="margin-bottom: 0px;margin-top: 10px;text-transform: uppercase;text-decoration:underline"><strong>TRUSTEE’S DISCRETION METHOD</strong></p>
          <p style="margin-bottom: 0px;margin-top: 10px;">{{$whoGetAccounts->financial_trustee_discretion??''  }} </p>
          @endif

          <p style="margin-bottom: 0px;margin-top: 10px;"><strong>5.  GIFT OF AUTOMOBILES</strong></p>
          @foreach ($autoMobile as $auto )
          <p style="margin-bottom: 0px;margin-top: 0px;">
            The Trustee shall distribute the <strong>{{$auto->automobile_asset_name??''  }}</strong>, <strong>{{$auto->vehicle_identification_number??''  }}</strong> to <strong>{{$auto->automobile_asset_receiver??''  }}</strong>. If <strong>{{$auto->automobile_asset_receiver??''  }}</strong> predeceases me or is unable or unwilling to accept this distribution, I distribute this vehicle to <strong>{{$auto->automobile_asset_contingent_beneficiary??''  }}</strong>.
        In connection with this distribution, I further direct that: {{$auto->automobile_terms_conditions??''  }}

          </p>
         @endforeach
         <p style="margin-bottom: 0px;margin-top: 10px;"><strong>6.  GIFT OF BALANCE OF TANGIBLE PERSONAL PROPERTY</strong></p>
         <p style="margin-bottom: 0px;margin-top: 0px;">
            Upon the death of the Settlor, except as may be provided as a specific gift elsewhere in this Trust Agreement or as may be effectively disposed of in the Settlor’s Will (including gifts of tangible personal property items associated with a gift of real property, if applicable), the Trustee shall distribute, outright and free of Trust, all motor vehicles, boats and personal watercraft, household goods, appliances, furniture and furnishings, pictures,
             silverware, china, glass, books, clothing, jewelry, or other articles of personal use or ornament, and other tangible personal property of a nature, use, or classification similar to the foregoing as follows:
         </p>
         @foreach ($houseHold as $houseAsset)

         <p style="margin-bottom: 0px;margin-top: 0px;">
            The Trustee shall distribute <strong>{{$houseAsset->household_asset_name??''}}</strong> to <strong>{{$houseAsset->household_asset_receiver??''}}</strong>. If <strong>{{$houseAsset->household_asset_receiver??''}}</strong> predeceases me or is unable or unwilling to accept this distribution, I distribute this item to <strong>{{$houseAsset->household_asset_contigent_beneficiary}}</strong>.
            In connection with this distribution, I further direct that: {{$houseAsset->household_terms_conditions??''}}


         </p>
        @endforeach
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;">
            <strong><u>B.	Payment of Taxes</u>.</strong>
        </p>
        <p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;text-align: justify;">1. Following the death of the Settlor, all estate, inheritance, or similar taxes (including interest and penalties thereon) arising in connection with the Settlor’s death with respect to any property included in the Settlor’s gross estate for the purpose of calculating such taxes, whether or not such property passes under this Trust Agreement, under the Settlor’s Will, or otherwise, shall be paid from the remaining Trust Assets without apportionment.</p>

        <p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;">2. To the extent the remaining Trust Assets are insufficient for the payment of such taxes, then any excess taxes, except as otherwise specifically provided in this Paragraph B, shall be paid on a pro rata basis from all the assets passing by reason of the Settlor’s death.</p>

        <p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;">3. Notwithstanding the foregoing, no portion of such taxes shall be apportioned or charged to property qualifying fully for the charitable deduction for federal estate tax purposes; provided, however, to the extent that the assets passing by reason of the Settlor’s death that do not qualify for the charitable deduction are insufficient for the payment of such taxes, then any excess taxes shall be paid on a pro rata basis from the assets that qualify for the charitable deduction.</p>

        <p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;">4. The provisions of this Paragraph B shall not apply to any generation-skipping transfer taxes imposed by 26 U.S.C. Section 2601, which taxes shall instead be payable in accordance with the provisions of 26 U.S.C. Section 2603.</p>

        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;">
            <strong><u>C.	Payment of Debts</u>. </strong>
        </p>
        <p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;">The Trustee, in the Trustee's discretion, may pay from the Trust property all or any part of the Settlor’s funeral expenses, claims which are legally enforceable against the Settlor’s estate, and other reasonable expenses of administration of the Settlor’s estate. The payments made pursuant to this Paragraph shall be made prior to the distributions provided for in Paragraph D of this Article. The Trustee may make such payments directly or may pay over the amounts thereof to the duly qualified executor, personal representative, or administrator of the Settlor’s estate. Written statements by the executor, personal representative, or administrator of the Settlor’s estate of the sums that may be paid under this Paragraph shall be sufficient evidence of their amounts, and the Trustee shall be under no duty to confirm that such payments were applied properly. Except as otherwise specifically provided in this Trust Agreement, if at the time of the Settlor’s death any of the Settlor’s property is subject to a mortgage, lien, or other debt, the Settlor directs that the devisee taking such property shall take it subject to such mortgage, lien, or other debt, and that such person shall not be entitled to have the obligation secured thereby paid out of the Settlor’s general estate. The Trustee is specifically given the right to renew, refinance, and extend, in any form that the Trustee deems best, any secured or unsecured debt or charge existing at the time of the Settlor’s death.</p>

        <p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;"><strong>D. <u>Remainder and Residue</u>. </strong></p>
        <p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px; margin-left: 10px;"><strong>1. Descendants Survive. </strong>

            If any one or more of the Settlor’s descendants survive the Settlor, all the remaining income and principal of the Trust shall be distributed, in equal parts, to the Settlor’s descendants who survive the Settlor per stirpes, with particular items to be allocated as they may agree, or if they cannot agree, as the Trustee shall determine in the Trustee's sole and absolute discretion; provided that, the Trustee that hold, administer, and distribute all remaining income and principal of the Trust in accordance with the terms and provisions of Article IV in the case of a descendant who has not attained the age of twenty-one (21). </p>

        <p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px; margin-left: 10px;"><strong>2. Descendants Fail to Survive</strong>.  If none of the Settlor’s descendants survive the Settlor, the remaining trust property shall be distributed to the following beneficiar(y)ies:
         <ul>
            @foreach($onboardbacis->beneficiaries2 as $beneficiary)
            <li style="margin-top: 0px;padding-top:0px">
                <strong style="color: #000000">{{$beneficiary->beneficiary_name??''}}</strong>
            </li>
              @endforeach
            </ul>
            <p style=""><strong>ARTICLE IV TRUSTS FOR DESCENDANTS</strong></p>
        <p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;"><strong>A. <u>Applicability</u>.</strong>
            If any property is to be distributed to an individual that has not yet attained the age of twenty-one (21), the Trustee shall not distribute such property outright, but instead shall hold all such property in a separate trust for the primary benefit of such individual (who shall be the primary beneficiary of such trust and may be hereinafter referred to as the "Beneficiary" or "Primary Beneficiary"). Each trust created by this Article shall be known by the name of the Beneficiary for whom it is created.

        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>B. <u>Distributions</u>.</strong>
            With regard to each trust created by this Article, the Trustee shall distribute to the Beneficiary of such trust and any descendants of such Beneficiary, in equal or unequal shares, such amounts of the net income and principal of such trust as the Trustee deems advisable for the health, support, maintenance, and education of the Beneficiary or descendants of the Beneficiary, taking into consideration the age, education, and station in life of the Beneficiary or descendants of the Beneficiary. In addition, the Independent Trustee, if one is acting, in the Independent Trustee's discretion, may distribute to the Beneficiary and any descendants of the Beneficiary, in equal shares, such amounts of the net income and principal of such trust as the Independent Trustee deems advisable for the best interests of the Beneficiary or descendants of the Beneficiary, taking into consideration the age, education, and station in life of the Beneficiary or descendants of the Beneficiary. The Trustee shall not be required to take into account funds reasonably available to a permissible beneficiary of a trust created under this Article for such purposes from all other sources known to the Trustee.
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>C. <u>Distribution Considerations</u>.</strong>
            A trust under this Article is created primarily for the benefit of the   Beneficiary of such trust. Accordingly, the Settlor approves, but does not direct or require, a decision by the Trustee to distribute the entire trust income and principal to the Beneficiary during the term of the trust.
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>D. <u>Limited Power of Appointment</u>.</strong>
            The Beneficiary of a trust created by this Article shall have a power of appointment exercisable by specific reference in the Beneficiary's Will to such power of appointment, and may direct distribution of such trust, on the Beneficiary's death, to any one or more individuals or entities other than the Beneficiary, the Beneficiary's creditors, the Beneficiary's estate, or the creditors of the Beneficiary's estate. </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>E. <u>Termination</u>. </strong>
            Each trust created by this Article shall terminate on the earlier of either the death of the Beneficiary of the trust or when the Beneficiary attains age twenty-one (21). Upon the termination of a trust created by this Article, the Trustee shall distribute all of the remaining property of such trust to the Beneficiary thereof. If the Beneficiary's death is the event that terminates such trust, the Trustee shall distribute all of the remaining unappointed property of such trust to the Beneficiary's then living descendants per stirpes. However, if no descendants of such Beneficiary are then living, the Trustee shall distribute the property per stirpes to the then living descendants of the nearest lineal ancestor of the deceased Beneficiary who is also one of the Settlor’s descendants and who has descendants then living. However, if no such descendant is then living, the Trustee shall distribute the property to the Settlor’s descendants who are then living per stirpes; provided, however, if none of the Settlor’s descendants is then living, the Trustee shall distribute one such share to the Settlor’s heirs, in equal parts. Any distribution which is made to an individual who is one of the Settlor’s descendants upon the termination of a trust created by this Article shall be distributed outright if such individual has attained age twenty-one (21), or, if such individual has not attained that age, shall be held by the Trustee in a separate trust for the benefit of such individual (who will be the "Beneficiary" or "Primary Beneficiary" of such trust) to be administered as provided in this Article; provided, however, any such distribution to an individual who is the Beneficiary of a trust then being held under the provisions of this Article shall be added to the principal and administered as a part of such Beneficiary's trust.
        </p>
        <p style=""><strong>ARTICLE V TRUSTEE PROVISIONS </strong></p>
        @php
            $successor1 =null;
            $successor2 =null;
            $successor3 =null;
            $successor4 =null;
            foreach ($successors as  $successor) {
                if ($successor->trusrtee_backup =='primary') {
                    $successor1 = $successor->trusrtee_name??'';
                }
                elseif ($successor->trusrtee_backup =='backup1') {
                    $successor2 = $successor->trusrtee_name??'';
                }
                elseif ($successor->trusrtee_backup =='backup2') {
                    $successor3 = $successor->trusrtee_name??'';
                }
                elseif ($successor->trusrtee_backup =='backup3') {
                    $successor4 = $successor->trusrtee_name??'';
                }

            }
        @endphp
        <p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;"><strong>A. <u>Additional and Successor Trustees</u>.</strong></p>
        <p><strong>1. </strong>While living and not Incapacitated, the Settlor reserves the right, at any time, to appoint additional and successor Trustee. Upon the Settlor’s death or if the Settlor becomes Incapacitated, the Settlor appoints <span class="strong">{{ $successor1 }}</span>, to serve as Successor Trustee, or, if <span class="strong">{{ $successor1 }}</span> shall fail to qualify, cease to act, or otherwise refuse to act, the Settlor appoints  <span
                class="strong">{{ $successor2 }}</span>, to serve as Second Successor Trustee; provided,
            however, if <span class="strong">{{ $successor2 }}</span> shall fail to qualify, cease to act, or otherwise refuse to act, the Settlor appoints,<span class=" #sigdate" >{{ $successor3 }}</span>,
            to serve as Third Successor Trustee. </p>


        <p><strong>2. </strong>After the Settlor’s death or if the Settlor becomes Incapacitated, the individual Trustee of each trust hereunder shall have the power, by giving notice to the other acting Trustee of such trust, or, if there are none, to the adult beneficiaries of such trust pursuant to the procedure in Paragraph D of Article VI of this Trust Agreement, to name an individual or corporation as an additional or successor Trustee of such trust. Any appointment of successor Trustee shall be fully revocable by the Trustee making such appointment at any time prior to the appointing Trustee's ceasing to act as a Trustee. Any appointment of additional and successor Trustees made in Subdivision 1 of this Paragraph A shall take precedence over an appointment made under this Subdivision.</p>
        <p><strong>3. </strong>If at any time after the Settlor’s death or after the Settlor becomes Incapacitated there is no appointed or acting Trustee of any trust established hereunder, a majority of the adult beneficiaries of the trust shall have the power to appoint a successor Trustee by acknowledged written instrument or, if there are no adult beneficiaries, or a majority of the adult beneficiaries cannot come to an agreement, a court of competent jurisdiction shall appoint the successor Trustee.</p>
        <p> <strong>B. <u>Removal of Trustee by Settlor</u>. </strong>
            Unless the Settlor is Incapacitated, the Settlor may at any time remove the Trustee of the Trust created under Article II, with or without cause, and shall appoint the successor Trustee if removal without such appointment will result in a vacancy in the office of Trustee. The Settlor may appoint a Corporate Fiduciary to serve as successor Trustee, or the Settlor may appoint any other individual or individuals as successor Trustee. If the Settlor is not serving as Trustee, the Settlor may elect at any time to be the sole Trustee or a Co-Trustee by providing notice as provided in Paragraph C of Article VI to the Trustee.
        </p>
        <p><strong >C. <u>Resignation of Trustee</u>.  </strong>

            Any Trustee of any trust created under this Trust Agreement may resign by giving notice as provided in Paragraph C of Article VI to the Settlor, if the Settlor is then living and not Incapacitated, or, if the Settlor is not then living or is Incapacitated, to the other acting Trustee of such trust, if any, or, if there are none, to the next named successor Trustee, of such trust, if any. If the Settlor is not living or is Incapacitated and if there is neither another acting Trustee nor a named successor Trustee of such trust, the Trustee shall provide such notice to the adult beneficiaries of such trust.
        </p>
        <p><strong >D. <u>Acceptance of Trustee</u>.</strong>
            Each additional or successor Trustee may accept the Trusteeship by giving notice of acceptance as provided in Paragraph C of Article VI to the Settlor, if the Settlor is then living and not Incapacitated, or, if the Settlor is not then living or is Incapacitated, to the other acting Trustee of such trust, or, if there are none, to the adult beneficiaries of such trust. </p>
        <p><strong >E. <u>Expenses and Commissions</u>.</strong>
            Every Trustee shall be reimbursed for the reasonable costs and expenses incurred in connection with such Trustee's duties. The alternate and successor Trustee, including any Corporate Fiduciary, shall be entitled to fair and reasonable compensation for services rendered by such Trustee in an amount not exceeding the customary and prevailing charges for services of a similar character at the time and place such services are performed.
        </p>
        <p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;"><strong>F. <u>Waiver of Bond</u>.</strong> No Trustee acting hereunder shall be required to give bond or other security in any jurisdiction.</p>

        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>G. <u>Multiple Trustees</u>.</strong>
            Except as otherwise provided in this Trust Agreement, if two or more Trustees are named or serving hereunder and any one or more, but not all, decline or cease to serve for any reason, and no successor Trustee is named herein, then the remaining Trustee or Co-Trustee, as the case may be, shall continue to serve in such capacity.
        </p>
        <p style="margin-top: 10px;"> <strong>H. <u>Actions by Co-Trustees</u>.</strong> In all matters relating to each trust created under this Trust Agreement, the decision of a majority of the Trustee then serving shall control. Any writing signed by the Trustee whose decision shall control shall be valid and effective for all purposes as if signed by all such Trustee.</p>

        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>I. <u>Acts of Prior Trustees</u>.</strong>
            Each Trustee shall be relieved of any duty to examine the acts of any prior Trustee and no court accounting shall be required. Each successor Trustee shall be responsible only for those properties that are actually delivered to such Trustee. Each successor Trustee, upon accepting the Trusteeship and upon receipt of those properties actually delivered to such successor Trustee, shall be vested with all the estates, titles, rights, powers, duties, immunities, and discretions granted to the prior Trustee. </p>

        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>J. <u>Corporate Fiduciary</u>.</strong>
            The term "Corporate Fiduciary" shall mean a bank having trust powers or a trust company either of which must have (alone or when combined with its parent organization and affiliate) capital and surplus in excess of $10,000,000 (U.S.), and the successor (by merger, consolidation, change of name, or any other form of reorganization, or if such Corporate Fiduciary ever transfers all of its existing business of serving as a fiduciary to any other bank or trust company or corporation) bank or trust company to any such Corporate Fiduciary named herein or serving hereunder. If a bank or trust company is specifically named herein or was a Corporate Fiduciary (as defined above) when it accepted its fiduciary position hereunder, it shall not cease to be considered a Corporate Fiduciary because its capital and surplus presently is or later declines below the amount stated above. In any instance where a Corporate Fiduciary is required to be appointed as a successor Trustee or Co-Trustee in connection with the removal of any Trustee or Co-Trustee, the instrument of removal shall contain the acceptance of the Corporate Fiduciary so appointed evidenced on it. If a Corporate Fiduciary is serving as a Co-Trustee, it shall have exclusive custody of the properties, books, and records of the trust as to which it is serving, but shall make such properties, books, and records available for inspection and copying by every other Trustee of such trust.
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>K. <u>HIPAA Release</u>.</strong> The initial Trustee and each additional or successor Trustee shall be deemed to be the Settlor’s "personal representative" for the purposes of accessing the Settlor’s "protected health information" pursuant to the Health Insurance Portability and Accountability Act of 1996 ("HIPAA") (42 U.S.C. Section 1320d) and its regulations, more particularly, 45 C.F.R. Section 160.103, et seq. (or any successor statute or regulations thereto). The Settlor hereby grants to each such Trustee the right to receive and to disclose the Settlor’s protected health information, pursuant to HIPAA and its attendant regulations for the purposes of determining the Settlor’s capacity to act as the Trustee hereunder and to administer any trust established hereunder. In the event that any Trustee, additional Trustee, or successor Trustee is not treated as the Settlor’s "personal representative" for the purposes of accessing the Settlor’s "protected health information" pursuant to HIPAA, the Settlor authorizes the Settlor’s duly appointed attorney-in-fact and the Settlor’s duly appointed healthcare agent to disclose the Settlor’s "protected health information" to the Trustee, additional Trustee, or successor Trustee of any trust established hereunder. </p>

        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>L. <u>Involuntary Removal</u>. </strong>
            An individual Trustee serving hereunder other than the Settlor shall be treated as having failed to serve or as having ceased to serve if such Trustee refuses to arrange for or submit to a mental status examination requested by any individual specifically named to serve as a successor to such fiduciary, the purpose of which is to determine whether such Trustee should be permitted to continue to serve as Trustee hereunder, provided that such examinations shall not occur more frequently than once every two years, and provided further that the cost of such examinations shall be paid by the relevant trust if it concerns the Trusteeship of one trust, or equally by several trusts if it concerns the Trusteeship of more than one trust.
        </p>
        <p style=""><strong>ARTICLE VI ADMINISTRATIVE PROVISIONS </strong></p>

        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>A. <u>Survivorship</u>.</strong>
            No person shall be deemed to have survived the Settlor if such person shall die within fifteen (15) days after the Settlor’s death. Any person who is prohibited by law from inheriting property from the Settlor shall be treated as having failed to survive the Settlor.
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>B. <u>Support Obligation</u>.</strong>
            Notwithstanding anything to the contrary in this Trust Agreement, (1) no Trustee shall make discretionary distributions of income or principal from any trust that would to any extent reduce or discharge any person's (other than the Settlor’s) legal obligation to support any beneficiary of any trust hereunder, and (2) no limited power of appointment granted in this Trust Agreement shall be exercised in such a manner so as to satisfy the power holder's legal obligation of support.

        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>C. <u>Notice</u>.</strong>
            Any notice required or permitted to be given pursuant to the terms of this Trust Agreement must be given by a written and acknowledged instrument actually delivered to the person to whom it is required or permitted to be given. Any notice required or permitted to be given to a minor or an Incapacitated person shall be given to such minor's parents or guardian or to such Incapacitated person's guardian or conservator. If such notice concerns a Trusteeship, it shall state its effective date and shall be given at least 30 days prior to such effective date, unless such period of notice is waived by the individuals entitled to receive such notice. Any action permitted to be taken by a minor or an Incapacitated person shall be taken by such minor's parent or guardian or by such Incapacitated person's guardian or conservator.
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>D. <u>Reliance on Legal Opinion</u>.</strong>
            In acting or declining to act, each Trustee may rely upon the written opinion of a competent attorney licensed and in good standing in the jurisdiction where the subject matter of any opinion is sought, any facts stated in any instrument, furnished in writing and believed to be true, or any other evidence deemed sufficient. Each Trustee shall be indemnified and further held harmless from any liability for any action taken, or for the failure to take any action, if done in good faith and without gross negligence.
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>E. <u>Undistributed Income</u>. </strong>
            At the end of the accounting year of the trust, where the income is not required to be distributed, any undistributed income shall be added to principal; provided, however, any distributions from a trust made pursuant to 26 U.S.C. Section 663(b) shall be deemed to have been made on the last day of the preceding accounting year of such trust.
        </p>

        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>F. <u>Allocation of GST Exemption</u>.</strong>
            The Trustee, in the Trustee's discretion, may assist the executor, personal representative, or administrator of the estate of the Settlor in allocating any remaining portion of the Settlor’s generation-skipping transfer tax exemption as defined in 26 U.S.C. Section 2631 to any property as to which the Settlor is the transferor, including any property transferred by the Settlor during life as to which the Settlor did not make an allocation prior to the Settlor’s death and/or among any generation-skipping transfers (as defined in 26 U.S.C. Section 2611) resulting under this Trust Agreement and/or that may later occur with respect to any trust established under this Trust Agreement, and the Trustee shall never be liable to any person by reason of such allocation, if it is made in good faith and without gross negligence.
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>G. <u>Division of Trusts</u>.</strong>
            The Trustee may, in the Trustee's discretion, set apart, to constitute two separate trusts, any property which would otherwise have been allocated to a trust created hereunder and which would have had an inclusion ratio, as defined in 26 U.S.C. Section 2642(a), of neither one nor zero so that one such trust has an inclusion ratio of one and the other such trust has an inclusion ratio of zero. The Trustee shall not make any adjustments in the interests of any beneficiaries as the result of any such elections or allocations and shall incur no liability for making such elections or allocations if done in good faith.

        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>H. <u>Combination of Trusts</u>.</strong>
            After the death of the Settlor, the Trustee, in the Trustee's discretion, may combine any trust created under this Trust Agreement with any other trust or trusts if the terms of such trusts are substantially similar, if such trusts have the same primary beneficiaries, and if such trusts have the same inclusion ratio as defined in 26 U.S.C. Section 2642. The Trustee shall not be obligated to combine such trusts. If trusts which are combined are to terminate at different times, the combined trust shall terminate in stages, with a pro rata portion of the combined trust being distributed to the appropriate beneficiaries when each such trust terminates. If trusts which are combined are to terminate at the same time but have different contingent beneficiaries, the remaining property of the combined trust shall be divided pro rata among the contingent beneficiaries of each trust. Any such pro rata distributions shall be made in proportion to the value of each trust at the time such trusts were combined.
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>I. <u>Maximum Duration of Trusts</u>. </strong>
          Notwithstanding anything to the contrary contained in this Trust Agreement, each trust created by this Trust Agreement, unless earlier terminated according to the terms of this Trust Agreement, shall continue in perpetuity if so permitted under the governing law of such trust. If a trust is not permitted under the governing law of such trust to continue in perpetuity, then such trust shall terminate on the latest date which will enable such trust to comply with the common-law or statutory rule against perpetuities of the governing law of such trust. If applicable, for purposes of determining the date by which such trust must terminate under such governing law, the maximum duration of such trust shall be measured by the lives of the following persons who are living on the Settlor’s date of death: (1) the Settlor’s descendants, and (2) the descendants of the Settlor’s parents. If the governing law of a trust provides that a separate rule against perpetuities or similar rule applies only to certain types of property, such as (without limitation) real property, then such shorter period of duration shall apply solely to such property, and the remainder of the trust shall continue to be held in trust for the maximum permissible period under such governing law. If the Trustee at any time combines and administers as one trust any trust or trusts created hereunder and any trust or trusts under any other instrument, such combined trust shall not continue beyond the earlier date on which either of such trusts would, without regard to such combination, have been required to terminate under the rule against perpetuities or other applicable law governing the maximum duration of trusts. If any trust (including a combined trust) would, but for the terms of this Paragraph, continue beyond such date, such trust shall nevertheless at that time terminate and the remaining property of such trust shall be distributed to the Beneficiary (or primary beneficiary) of such trust, or, in the case of a trust for the benefit of multiple beneficiaries with no named Beneficiary or primary beneficiary, as provided in the termination provisions of such trust. While any trust hereunder is deemed a United States Virgin Islands trust, such trust shall terminate, if not earlier terminated, as required by the United States Virgin Islands common law Rule Against Perpetuities.
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>J. <u>Property, Books of Account, and Records</u>.</strong>
            All properties, books of account, and records of any trust created under this Agreement shall be made available for inspection at all times during normal business hours to the Settlor or to any person designated by the Settlor. At any time prior to the death of the Settlor, the Trustee shall provide a current account showing receipts, disbursements, and inventory of the Trust assets to the Settlor, if requested by the Settlor.
        </p>
        <p style=""><strong>ARTICLE VII TRUSTEE POWERS</strong></p>
        <p> <strong>A. <u>Powers.</u></strong>
            Each Trustee shall have and possess the following powers and authorities (each of which shall be exercisable in the discretion of such Trustee) with respect to this Trust Agreement:
        </p>
        <p> <strong>1. Retention of Property.</strong>
            To retain, without liability for any depreciation or loss occasioned by such retention (or the prudence of the retention of such investment), any property (including any form of business entity or interests in real property) transferred to the Trustee by the Settlor or any other person when the Trustee determines that, because of the circumstances involved, any trust created hereunder would be better served by not diversifying the investment in such property;
        </p>
        <p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;"><strong>2. Dealing in Trust Assets.</strong>
            To exchange, sell, convey, or lease (including leases for terms exceeding the duration of any trust created by this Trust Agreement) for cash, property, or credit, or to partition, from time to time, publicly or privately, at such prices, on such terms, times, and conditions and by instruments of such character and with such covenants as the Trustee may deem proper, all or any part of the assets of each trust, and no vendee or lessee of the Trustee shall be required to look to the application made by the Trustee of any funds paid to the Trustee;
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>3. Borrowing.</strong>
            To borrow money from any source (including any Trustee or from the Settlor’s testamentary estate) and to mortgage, pledge, or in any other manner encumber all or any part of the assets of any trust as may be advisable in the judgment of the Trustee for the advantageous administration of such trust;
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>4. Investment.</strong>
            To invest and reinvest any part of any trust in any kind of property whatsoever, real or personal (including oil, gas, and other mineral leases, royalties, overriding royalties, and other interests), whether or not productive of income, and such investments and reinvestments may be made without regard to the proportion that such property or property of a similar character held may bear to the entire trust estate if the Trustee determines that, because of the circumstances involved, such trust would be better served by not diversifying such investment or reinvestments; provided, however, the standard for assessing the investment performance of a Trustee who is an individual shall be as provided for in Title 15, Chapter 53 of the United States Virgin Islands Code, as amended from time to time (or the applicable laws and regulations of the jurisdiction in which the Settlor resides at the time of her death), and such rule shall be applied to the investment performance of the entire portfolio, taking into account the purposes, terms, and provisions stated herein, and not the investment performance of any single investment considered apart from the rest of the portfolio; provided, further, the Settlor may direct the Trustee as to the investments to be made by the Trustee, and the Trustee shall not be liable to any person for any losses resulting from following the written direction of the Settlor in investing trust assets;
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>5. Delegation and Agents.</strong>

            To employ attorneys, accountants, investment managers, specialists, and such other agents as the Trustee shall deem necessary or desirable; to have the authority to nominate an investment manager or managers to manage all or any part of the assets of any trust, and to delegate to said manager investment discretion and such nomination shall include the power to acquire and dispose of such assets; and to charge the compensation of such attorneys, accountants, investment advisors, investment managers, specialists, and other agents and any other expenses against such trust;
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;"> <strong>6. Securities.</strong>

            To register and carry any securities or other property in the name of the Trustee or in the name of the nominee of any Corporate Fiduciary (or to hold any such property unregistered) without increasing or decreasing the fiduciary liability of the Trustee; to exercise any option, right, or privilege to purchase or to convert bonds, notes, stocks (including shares or fractional shares of stock of any Corporate Fiduciary), securities, or other property, and to borrow money for the purpose of exercising any such option, right, or privilege; to vote any stock which may be held in any trust; and if two or more Trustees are serving hereunder and no such Trustee is a Corporate Fiduciary, to open any type of account in such a manner that all activities associated with such account may be handled by one of the Co-Trustees acting alone;
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>7. Dealing with Interested Parties.</strong>
            To enter into any transaction on behalf of any trust (including loans to beneficiaries for adequate security and adequate interest) despite the fact that another party to any such transaction may be: (i) a trust of which any Trustee under this Trust Agreement is also a Trustee; (ii) an estate of which any Trustee under this Trust Agreement is also an executor, personal representative, or administrator; (iii) a business or trust controlled by any Trustee under this Trust Agreement or of which any such Trustee, or any director, officer, or employee of any such Corporate Fiduciary, is also a director, officer, or employee; or (iv) the Settlor, any other beneficiary or any Trustee under this Trust Agreement acting individually;
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>8. Distributions to Minor or Incapacitated Beneficiaries.</strong> To make, in the Trustee's discretion, any distribution required or permitted to be made to any beneficiary under this Trust Agreement, in any of the following ways when such beneficiary is a minor or is Incapacitated: (i) to such beneficiary directly; (ii) to the guardian or conservator of such beneficiary's person or estate; (iii) by utilizing the same, directly and without the interposition of any guardian or conservator, for the health, support, maintenance, or education of such beneficiary; (iv) to a person or financial institution serving as custodian for such beneficiary under a Uniform Gifts to Minors Act or a Uniform Transfers to Minors Act of any state; (v) by reimbursing the person who is actually taking care of such beneficiary (even though such person is not the legal guardian or conservator) for expenditures made by such person for the benefit of such beneficiary; and (vi) by managing such distribution as a separate fund on the beneficiary's behalf; and the written receipts of the persons receiving such distributions shall be a full and complete acquittance to the Trustee;
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;">
            <strong>9.  Purchasing.</strong>
            To purchase any of the property (including speculative investments) in the testamentary estate of the Settlor at its fair market value and to retain any property so acquired without liability for depreciation or loss occasioned by such purchase and retention;
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>10. Lending.</strong>
            To lend money to the testamentary estate of the Settlor upon adequate security and for adequate interest;
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>11. Life Insurance.</strong>
            To invest the assets of any trust in any life insurance policy or policies (including term insurance) on the life of one or more of the beneficiaries of the trusts, or on the life of any person or persons in whom one or more of the beneficiaries of such trust have an insurable interest;
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>12. Storing Personal Property.</strong>
            To store personal property given to a person who is a minor or who is Incapacitated for later distribution to such person, or to sell such property and add the proceeds of sale to a trust of which such person is a beneficiary;
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>13. Distributions in Kind.</strong>
            To make divisions, partitions, or distributions in money or in kind, or partly in each, whenever required or permitted to divide, partition, or distribute all or any part of any trust; and, in making any such divisions, partitions, or distributions, the judgment of the Trustee in the selection and valuation of the assets to be so divided, partitioned, or distributed shall be binding and conclusive, and the Trustee shall not be liable for any differing tax consequences to the beneficiaries hereunder; and, further, the Trustee shall be authorized to make distributions from any trust created by this Trust Agreement on a non-pro rata basis, and in the case of non-pro rata distributions of principal, no such distributions shall be charged against the share or shares ultimately allocated to any beneficiary or trust upon termination thereof;
        </p>

        <p style="margin-bottom: 0px;margin-top: 10px;"> <strong>14. Releasing Fiduciary Powers.</strong>
            To release, in the discretion of the Trustee, any fiduciary power at any time, in whole or in part, temporarily or permanently, whenever the Trustee may deem it advisable, by an instrument in writing executed and acknowledged by the Trustee;
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>15. Corporate Fiduciary Funds.</strong>
            To invest and reinvest all or part of the assets of any trust in any common trust fund of any Corporate Fiduciary;
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>16. Margin Accounts.</strong>
            To open and maintain margin accounts or similar accounts with brokerage firms, banks, or others for purposes of investing the properties of each trust; to conduct, maintain, and operate these accounts, directly or through designation of another as agent, for purchase, sale, and exchange of stocks, bonds, commodities, options (including puts and calls, both covered and uncovered), and other securities; and in connection therewith, to borrow money, obtain guarantees, and engage in all other activities necessary or incidental to conducting, maintaining, and operating such accounts;
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;"> <strong>17. Closely Held Businesses.</strong>

            To continue any business (whether a proprietorship, corporation, partnership, limited partnership, or other business entity) which may be transferred to any trust for such time as the Trustee may deem it to be in the best interest of such trust; to employ in the conduct of any such business such capital out of any trust as the Trustee may deem proper; to borrow money for use in any such business alone or with other persons financially interested in such business, and to secure such loan or loans by a mortgage, pledge, or any other manner of encumbrance of, not only such trust's interest in such business, but also such portion of such trust outside of such business as the Trustee may deem proper; to organize, either alone or jointly with others, new corporations, partnerships, limited partnerships, or other business entities; and generally to exercise with respect to the continuance, management, sale, or liquidation of any business which may be transferred to any trust, or of any new business or business interest, all the powers which may be necessary for its successful operation;
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;"> <strong>18. Environmental Interests.</strong>
            To execute lease, pooling, or unitization agreements (including agreements of such nature extending beyond the terms of any trust) with respect to any mineral or royalty interest held or acquired by any trust; to drill or contract for the drilling of wells for oil, gas, or other minerals; to make dry hole or bottom hole contributions; to enter into any operating agreements with reference to any mineral leases or properties held or acquired by any trust; and generally, with reference to oil, gas, and other mineral properties and operations, to enter into such agreements and to do all such other things (whether or not presently recognized as common or proper practice by those engaged in the business of prospecting for, developing, producing, processing, transporting, or marketing oil, gas, or other minerals) as the Trustee may deem to be advantageous;
        </p>

        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>19. Transfer to Agent.</strong>
            To transfer such sums of the property of the Trust to an individual serving as agent or attorney-in-fact under a valid power of attorney signed by the Settlor or to several individuals serving jointly as agents or attorneys-in-fact under a valid power of attorney signed by the Settlor as such agent or agents may request in order to make gifts, which are specifically authorized by such power of attorney, on behalf of the Settlor, or alternatively, to transfer such sums of the property of the Trust directly to one or more persons or charities as directed by the Settlor’s agent or attorney-in-fact under a valid power of attorney as long as such transfers are specifically authorized by such power of attorney; </p>
        <p style="margin-bottom: 0px;margin-top: 10px;"> <strong>20. Investment Advisory Services.</strong>
            To select and employ, at the discretion of the Trustee but at the expense of the trusts, any person, firm, or corporation, engaged in rendering investment advisory services or investment management services, to furnish professional assistance or management in connection with making investments, managing securities, or making any other decisions with respect to the purchase, retention, sale, or other disposition of property or securities belonging to the trusts;
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;"> <strong>21. Employment of Financial Institution.</strong>
            To employ a bank or trust company located anywhere within the United States, at the discretion of the Trustee but at the expense of the trusts, as custodian or agent; to have stock and securities registered in the name of such agent or custodian or a nominee thereof without designation of fiduciary capacity; and to nominate such bank or trust company to perform such other ministerial functions as the Trustee may direct. While such stock or securities are in the custody of any such bank or trust company, the Trustee shall be under no obligation to inspect or verify such stock or securities nor shall the Trustee be responsible for any loss by such bank or trust company;
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;"> <strong>22. Real Property.</strong>
            To make leases and subleases and grant options to lease for any period of time, though commencing in the future or extending beyond the duration of any trust; to operate, maintain, improve, rehabilitate, alter, demolish, abandon, release, or dedicate any real property; and to develop or subdivide real property, grant easements, and take any other action with respect to real property that an individual owner could take; </p>

        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>23. Tax Elections.</strong>
            To make, in the discretion of the Trustee, elections permitted under 26 U.S.C. Section 643(g) to treat estimated tax payments made by any trust as made by any one or more of the beneficiaries of such trust;
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>24. Administration of Undivided Interests.</strong>
            To administer undivided interests held by multiple trusts (if any) created under this Trust Agreement as one fund; </p>
        <p style="margin-bottom: 0px;margin-top: 10px;"> <strong>25. Digital Assets.</strong>
            To access, control, use, cancel, deactivate, or delete a Settlor’s Digital Accounts and Digital Assets, and to access, control, use, deactivate, or dispose of the Settlor’s Digital Devices. "Digital Accounts" are electronic systems for creating, generating, sending, sharing, communicating, receiving, storing, displaying, or processing information which provides access to a Digital Asset which is stored on any type of Digital Device, regardless of the ownership of the Digital Device upon which the Digital Asset is stored. "Digital Assets" mean data, files, text messages, emails, documents, audio, video, images, sounds, social media content, social networking content, apps, codes, health care records, health insurance records, credit card points, travel-related miles and points, computer source codes, computer programs, software, software licenses, databases, or the like, including access credentials such as usernames, passwords and answers to secret questions, which are created, generated, sent, communicated, shared, received, or stored by electronic means on a Digital Device. "Digital Devices" are electronic devices that can create, generate, send, share, communicate, receive, store, display, or process information; and
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>26. Withholding Distributions.</strong>
            Whenever in this Trust Agreement a beneficiary is entitled to receive any distribution from the trust estate or income hereunder, the Trustee may withhold any distribution to such beneficiary if the Trustee, in the exercise of sole and absolute discretion, shall decide that conditions exist wherein such beneficiary would not benefit from such distribution. Instead, the Trustee may, in the exercise of sole and absolute discretion, disburse such assets for the benefit of such beneficiary or withhold making distributions to the beneficiary until the Trustee determines the beneficiary's circumstances have changed. Situations where the Trustee may use such exercise of the Trustee's discretion shall include but are not limited to litigation involving the beneficiary, divorce, or bankruptcy proceedings or the beneficiary's inability to properly manage the assets; and</p>

        <p style="margin-bottom: 0px;margin-top: 10px;"> <strong>27. Other Acts.</strong>
            To perform other acts necessary or appropriate for the proper administration of any trust, execute and deliver necessary instruments, and give full receipts and discharges.
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>B. <u>Statutory and Common Law Powers</u>.</strong>
            In addition to the power granted to each Trustee under Paragraph A of this Article VIII, each Trustee shall have and possess all powers and authorities conferred by statute or common law in any jurisdiction in which such Trustee may act, including all powers and authorities conferred by the United States Virgin Islands (or the applicable laws and regulations of the jurisdiction in which the Settlor resides at the time of their death), and by any future amendments thereto, except for any instance in which such powers and authorities may conflict with the express provisions of this Trust Agreement, in which case the express provisions of this Trust Agreement shall control.
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>C. <u>Allocation of Principal and Income</u>.

            </strong>
            The Trustee shall determine, in the Trustee's sole and absolute discretion, the allocation or apportionment of all receipts and disbursements between income and principal; provided, however, in exercising this discretion, the Trustee may consider the provisions of Title 15, Chapter 53 and Chapter 57 of the United States Virgin Islands Code, as amended from time to time (or the applicable laws and regulations of the jurisdiction in which the Settlor resides at the time of his death) but shall not be bound by those provisions.
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>D. <u>Uneconomical Trusts</u>.</strong>
            With regard to any trust created by this Trust Agreement after the death of the Settlor, the Trustee of such trust shall have the power, in the Trustee's discretion, to terminate such trust if the fair market value of such trust falls below the amount that would have had the same purchasing power as $100,000 had on the January 1st following the date of execution of this Trust Agreement (based on the U.S. Consumer Price Index for All Urban Consumers applicable to the jurisdiction in which the Settlor resides at the time of her death) or becomes so small in relation to the cost of administering such trust that continued administration thereof is uneconomical or contrary to the primary purpose of such trust, and upon termination, the Trustee shall distribute the principal and accrued or undistributed income of such trust to the primary beneficiary of such trust or, if there is no primary beneficiary, in accordance with the termination provisions specific to the trust so terminated. Notwithstanding the foregoing, if a beneficiary of a share is serving as a Trustee hereunder, he or she shall have no power to participate in any decision to terminate the trust as to said share, and if there is no Trustee who is not also a beneficiary of said share, it may be terminated only in the discretion of the court having jurisdiction over the administration of the trust.
        </p>
        <p style=""><strong>ARTICLE VIII DEFINITIONS AND MISCELLANEOUS PROVISIONS</strong></p>
        <p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;"><strong>A. <u>Additions To Trust</u>.</strong>
            The Settlor, or any other person, may at any time grant, transfer, or convey, either by inter vivos transfer or by Will, to the Trustee such additional property as he or she desires to become a part of any trust hereby created and, subject to acceptance by the Trustee, such additional property shall be allocated to the trusts on the basis specified in the instrument by which such property is transferred, and shall thereafter be held, administered, and distributed by the Trustee in accordance with the provisions of this Trust Agreement.
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>B. <u>Spendthrift Provisions</u>.</strong> After the death of the Settlor, each trust created by this Trust Agreement shall be a spendthrift trust to the fullest extent allowed by law. Prior to the actual receipt of trust property by any beneficiary, no property (income or principal) distributable under any trust created by this Trust Agreement shall, voluntarily or involuntarily, be subject to anticipation or assignment by any beneficiary, or to attachment by or to the interference or control of any creditor or assignee of any beneficiary, or be taken or reached by any legal or equitable process in satisfaction of any debt or liability of any beneficiary, and any attempted transfer or encumbrance of any interest in such property by any beneficiary hereunder prior to distribution shall be void.</p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>C. <u>Disclaimer</u>.</strong>
          Any person (referred to herein as the "Disclaimant") who would be the primary beneficiary of a trust provided for under this Trust Agreement, acting alone and without the joinder of any other person, shall have the right to irrevocably disclaim all or any portion of any property of the trust or other property that would (absent such disclaimer) be distributable or payable to a trust of which such person would be the primary beneficiary. Any property (or portion thereof) so disclaimed shall be distributed or paid in the same manner as would have been the case had the Disclaimant failed to survive the Settlor as provided in this Trust Agreement. In the case of any trust provided for under this Trust Agreement to which property (or a portion thereof) becomes payable by reason of a disclaimer, then, notwithstanding any provision in this Trust Agreement to the contrary, the Disclaimant shall have no power or authority (whether a fiduciary or non-fiduciary power or authority) with respect to such trust and shall have no beneficial interest in such trust that, if it were held or possessed by such Disclaimant after the disclaimer, would cause the disclaimer to fail to be a qualified disclaimer (as defined in 26 U.S.C. Section 2518(b)). However, the Disclaimant may (except to the extent expressly disclaimed in the instrument of disclaimer) continue to have or possess such powers and authorities (whether fiduciary or nonfiduciary powers or authorities) as to such trust and such beneficial interests in such trust as otherwise conferred by this Trust Agreement that would not cause the disclaimer to fail to be a qualified disclaimer. Any disclaimer pursuant to this Paragraph shall be made in the manner provided by law and may be made by the executor of a deceased primary beneficiary, by the guardian of the estate of a minor, or by the guardian or conservator of the estate of an Incapacitated primary beneficiary even if such executor, guardian, or conservator may personally benefit, directly or indirectly, by reason of the disclaimer. The person who would be the primary beneficiary of a trust is the person designated as the primary beneficiary thereof in this Trust Agreement or, if the trust has only one current beneficiary, such current beneficiary. </p>

        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>D. <u>Virtual Representation</u>.</strong> If a legal proceeding, question, or dispute involving a trust created hereunder requires the joinder of the beneficiaries of such trust, and one or more beneficiaries lack the legal capacity or cannot be joined as parties to any legal proceeding (an "unrepresented beneficiary"), then a beneficiary with a substantially identical interest who has the capacity to join the legal proceeding and whose interests do not conflict with the interests of an unrepresented beneficiary may virtually represent such unrepresented beneficiary in the legal proceeding unless the court determines that the appointment of a guardian ad litem is necessary to adequately protect the unrepresented beneficiary's interests.</p>

        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>E. <u>General Power of Appointment</u>.</strong> If, without regard to this Paragraph, any part of a trust created by this Trust Agreement would be subject to the imposition of a generation-skipping transfer tax upon the death of a beneficiary thereof, then such beneficiary shall have the general testamentary power to appoint all or any part of such trust to the creditors of such beneficiary's estate; provided that such general power shall not apply to more than the largest amount, if any, of such trust where the marginal estate tax together with any state inheritance or estate tax (after taking into account all available credits) that would be attributable to the inclusion of such trust in the beneficiary's gross estate would be less than the marginal generation-skipping transfer tax (after taking into account all available credits) that would be attributable to such trust if taxed as a taxable termination. If any estate, inheritance, or other death taxes are payable by reason of such beneficiary's death as a result of the inclusion of all or any portion of the property of such trust in such beneficiary's gross estate because of this general power of appointment, the Trustee of such trust shall pay to the executors, personal representatives, or administrators of such beneficiary's estate from the remaining unappointed property of such trust the difference between the amount of such taxes that are payable and the amount of such taxes that would be payable if such beneficiary did not possess this general power of appointment over any portion of such trust, unless such beneficiary shall direct otherwise in such beneficiary's Will.</p>

        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>F. <u>Limited Power of Appointment</u>.</strong>
            Notwithstanding anything to the contrary contained in this Trust Agreement (except in the case of a general power of appointment granted pursuant to Paragraph E of this Article), with respect to any limited power of appointment granted to any person under this Trust Agreement, such power shall not be exercisable in favor of such person, such person's creditors, such person's estate, or the creditors of such person's estate. The exercise of any limited power of appointment by any holder thereof shall supersede the power of the Trustee over the trust property so appointed; provided, however, the exercise of such power shall not affect any distributions of trust property previously made by the Trustee.
        </p>

        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>G. <u>Trustee</u>.</strong> Unless another meaning is clearly indicated or required by context or circumstances, the term "Trustee" shall mean and include the initial Trustee, any alternate Trustee, and any successor Trustee or Co-Trustee. An "Independent Trustee" of a trust is a Trustee who meets the definition under 26 U.S.C. Section 674(c) and is either a Corporate Fiduciary or an individual Trustee who is not a beneficiary of such trust and who has no legal obligation to support any beneficiary of such trust.</p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>H. <u>Descendants</u>.</strong> Except as otherwise provided in this Trust Agreement, references to "descendants" or a "descendant" shall mean the lineal blood descendants or descendant of any degree of the ancestor designated; provided, however, that such references shall include as then living descendants, with respect to any provision of this Trust Agreement, descendants who have been conceived at any specific point in time relevant to such provision and who thereafter survive birth. </p>

        <p>The term "descendant" or "descendants" shall include a person conceived through assistive reproductive techniques or procedures, unless: (1) the person was born to an individual who was acting solely as a surrogate on behalf of another individual and did not intend to treat the person as her child, or (2) the person was born to an individual who acted solely as the donor of genetic material on behalf of another individual and did not intend to treat the person as his or her child.</p>
        <p>Except as hereinafter provided in this Paragraph, an adopted child and such adopted child's descendants by blood or adoption shall be considered under this Trust Agreement to be descendants of the adopting parent or parents and of anyone who is by blood or adoption a lineal ancestor of the adopting parent or of either of the adopting parents.</p>
        <p>Notwithstanding any provision in this Trust Agreement to the contrary, the following persons shall not be included in the definition of "descendants" for any purposes hereunder: (1) any person who is adopted (by anyone other than the Settlor) after reaching age eighteen (18) and (2) any person who is the descendant (whether by blood or adoption) of such person.</p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;"><strong>I.<u> Incapacitated</u>.</strong>
            A beneficiary (other than the Settlor) shall be deemed "Incapacitated" if the Trustee, in the Trustee's discretion, determines that such beneficiary lacks the ability, due to a physical or mental condition, to manage his or her own personal and financial affairs. The Settlor or Trustee shall be deemed "Incapacitated" if and for as long as (1) a court of competent jurisdiction has made a finding to that effect, (2) a guardian or conservator of the Settlor’s or such Trustee's person or estate has been appointed by a court of competent jurisdiction and is serving as such, or (3) two physicians (licensed to practice medicine in the state where the Settlor or Trustee is domiciled at the time of the certification, and one of whom shall be board certified in the specialty most closely associated with the cause of the Settlor’s or Trustee's incapacity) certify that due to a physical or mental condition the Settlor or Trustee lacks the ability to manage his or her own personal and financial affairs. An Incapacitated Settlor or Trustee shall be deemed to have regained capacity if there is a finding to that effect by a court of competent jurisdiction or if two physicians (with the same qualifications described above) certify that the Settlor or Trustee is capable of managing his or her personal and financial affairs.
        </p>

        <p style="margin-bottom: 0px;margin-top: 5px;padding-top: 5px;padding-bottom: 0px;"><strong>J. <u>Discretion</u>. </strong> Whenever in this Trust Agreement an action is authorized in the discretion of the Trustee, the term "discretion" shall mean the reasonable discretion of the Trustee.</p>

        <p style="margin-bottom: 0px;margin-top: 5px;padding-top: 5px;padding-bottom: 0px;"><strong>K. <u>Internal Revenue Code</u>. </strong>
            References to various Sections of the "Code", or to "26 U.S.C." followed by Section numbers, are to such designated Sections of the Internal Revenue Code of 1986 (26 U.S.C. Section 1 et seq.), as amended.
        </p>

        <p style="margin-bottom: 0px;margin-top: px;padding-top: 5px;padding-bottom: 0px;"><strong>L. <u>Heirs</u>. </strong>
            References to "Heirs" are to those persons who would inherit separate personal property from the person designated under the statutes of descent and distribution of the United States Virgin Islands if such person died intestate and unmarried at such time. A distribution to "Heirs" is a distribution in the shares and manner prescribed under such statutes.
        </p>
        <p style="margin-bottom: 0px;margin-top: 5px;padding-top: 5px;padding-bottom: 0px;"><strong>M. <u>Per Stirpes</u>.</strong> When a distribution is to be made to a person's descendants "per stirpes," property shall be divided into as many equal shares as there are: (1) members of the nearest generation of descendants who survive such person, and (2) deceased members of that generation who left descendants who survive such person. This division into shares shall begin at the generation nearest to such person that has a surviving member. Each surviving member of the nearest generation of descendants with a member who survives such person shall receive one share, and the share that would have passed to each deceased member of that generation who left descendants who survive such person shall be divided in a similar manner (by reapplying the preceding rule) among his or her descendants who survive such person. For example, if a person has deceased children and surviving children when a distribution is to be made, the assets will be divided into equal shares at the child level and distributed per stirpes below that level; however, if the person has no surviving children at such time, that equal division will be made at the grandchild level (or lower, if appropriate) and distributed per stirpes below that level. This definition is intended to override any conflicting or contrary statutory or common law definition.</p>

        <p style="margin-bottom: 0px;margin-top: 5px;padding-top: 5px;padding-bottom: 0px;"><strong>N. <u>Savings Clause</u>.</strong> For the purposes of this Trust Agreement, either gender shall be interpreted as encompassing the other gender, and the singular shall encompass the plural and vice versa as the meaning shall dictate.</p>

        <p style="margin-bottom: 0px;margin-top: 5px;padding-top: 5px;padding-bottom: 0px;"><strong>O. <u>Severability</u>.</strong> If any clause or term of this Trust Agreement is held to be unenforceable or invalid as a matter of law, all other provisions of this Trust Instrument shall remain in effect to the fullest extent permissible under the governing law of this Trust Agreement.</p>

        <p style="margin-bottom: 0px;margin-top: 5px;padding-top: 5px;padding-bottom: 0px;"><strong>P. <u>Counterparts</u>.</strong> This Trust Agreement may be executed in multiple counterpart originals, and the counterparts shall all constitute a single, original instrument.</p>
        <p style="margin-bottom: 0px;margin-top: 5px;padding-top: 5px;padding-bottom: 0px;"><strong>Q. <u>Governing Law</u>.</strong> All issues and proceedings regarding the construction, validity, and administration of any trust created under this Trust Agreement shall be controlled by the laws of the United States Virgin Islands. After the death of the Settlor, the Trustee may change the situs of any such trust to another jurisdiction or designate the laws of another jurisdiction as the controlling law with respect to the administration of a particular trust if the primary beneficiary of such trust (or at least one of the beneficiaries in the case of the trust created under Article IV) resides in such designated jurisdiction, in which case, the laws of such designated jurisdiction shall apply to such trust as of the date specified in such designation. Any such designation shall be in writing and shall be delivered to each beneficiary of the affected trust.</p>
        {{-- <div style="page-break-after: always;"></div> --}}
        <p style=""><strong>ARTICLE IX NO-CONTEST CLAUSE </strong></p>
        <p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;">If any beneficiary of a trust created hereunder in any manner, directly or indirectly, contests the validity of this Trust Agreement or any of its provisions, or institutes or joins in, except as a party defendant, any proceeding to contest the validity of this Trust Agreement or any trust created hereunder, or to prevent any provision hereof from being carried out in accordance with the terms hereof, then all benefits provided for such contesting beneficiary, and such contesting beneficiary's descendants, are revoked and shall pass as if that contesting beneficiary and such contesting beneficiary's descendants had failed to survive the Settlor. The provisions of this Article shall be enforceable unless in a court action determining whether this no contest clause should be enforced, the party bringing the contest establishes that the contest was brought and maintained in good faith and that probable cause existed for bringing the contest. Each benefit conferred herein is made on the condition precedent that the beneficiary receiving such benefit shall accept and agree to all the provisions of this Trust Agreement, including the provisions of any trust created hereunder, and the provisions of this Article are an essential part of each and every benefit. The Trustee shall be reimbursed for the reasonable costs and expenses, including attorneys' fees, incurred in connection with the defense of any such contest.</p>

        <p style=""><strong>ARTICLE X RIGHT TO RESIDE IN HOMESTEAD PROPERTY</strong></p>
        <p style="margin-bottom: 0px;margin-top: 5px;padding-top: 5px;padding-bottom: 0px;">Notwithstanding any other provision of this Trust Agreement, the Settlor shall have the right to use and occupy as the Settlor’s principal residence and as homestead property any real property owned by the Trust created under Article II during the Settlor’s lifetime and until the death of the Settlor or until this Trust Agreement is revoked or terminated, whichever occurs first.</p>

        <p style=""><strong>ARTICLE XI OTHER MISCELLANEOUS TRUSTS</strong></p>
        <p style="margin-bottom: 0px;margin-top:10px;padding-top: 5px;padding-bottom: 0px;"><strong><u>Subchapter S Stock</u>.</strong>
          Notwithstanding any provision in this Trust Agreement to the contrary, if any stock of an S corporation (as defined in 26 U.S.C. Section 1361(a)) is to be distributed to the Trustee of any trust created under this Trust Agreement, the Trustee may, in the Trustee's discretion, elect to hold such stock as a qualified subchapter S trust (as defined in 26 U.S.C. Section 1361(d)(3)) or as an electing small business trust (as defined in 26 U.S.C. Section 1361(e)). If the Trustee elects to treat any such trust as an electing small business trust, then the Trustee shall apportion to such trust a reasonable share of the unallocated expenses of all the trusts created under this Trust Agreement, as required by the Code and the related Treasury Regulations. The Trustee shall not be liable to any beneficiary if the election to treat a trust as an electing small business trust results in additional taxes or in the loss of income tax deductions or credits. If the Trustee elects to treat any such stock as a qualified subchapter S trust (referred to herein as an "S corporation trust"), then within the time period prescribed by 26 U.S.C. Section 1361(c), the Trustee shall instead hold such S corporation stock in a separate S corporation trust for the benefit of the primary beneficiary of the trust from which such stock is set aside; provided, however, with regard to any S corporation stock owned by the trust created under Article IV, such stock shall be distributed to the beneficiaries who would receive the property of such trust if it were to terminate at such time, with such stock being held and administered in separate S corporation trusts under this Paragraph and with each such beneficiary being treated as the primary beneficiary of that beneficiary's S corporation trust. Each S corporation trust shall require that: (1) such primary beneficiary shall be sole beneficiary of the S corporation trust created for his or her benefit under this Paragraph, and no income or principal shall be distributed to any person other than the primary beneficiary; (2) all of the income of each S corporation trust shall be distributed to the primary beneficiary at least annually and, upon the death of the primary beneficiary, any accrued but unpaid income shall be distributed to such primary beneficiary's estate; (3) principal distributions may be made to the primary beneficiary in the manner specified in the trust from which such stock is set aside; (4) each S corporation trust created under this Paragraph shall terminate in accordance with the termination provisions of the trust from which the S corporation stock was set aside and, upon such termination, all of the remaining principal of such S corporation trust shall be distributed in the same manner as the remaining property of the trust from which the S corporation stock was set aside; and (5) the election under 26 U.S.C. Section 1361(d)(2) shall be made in the manner and within the time required by said Section. Any trust to which the provisions of this Paragraph apply is intended to constitute a qualified subchapter S trust, as defined in 26 U.S.C. Section 1361(d)(3), or an electing small business trust, as defined in 26 U.S.C. Section 1361(e), and any provision of this Trust Agreement which may conflict with or fail to satisfy this intention shall be disregarded, reconciled or amplified to accomplish this objective.
        </p>
        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;">IN WITNESS WHEREOF the Settlor(s) and the Trustee(s) has hereunto set his/her hand as of the date first above written. </p>

<!--  -->
<div style="page-break-after: always;"></div>
<p style="margin-bottom: 0px;margin-top: 15px;padding-top: 5px;padding-bottom: 0px;">SETTLOR(S):</p>
<p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;"><span id="signature"></span><br><strong style="color: #000000">{{$onboardbacis->creators[0]->settlor_name??''}}</strong> </p>
<p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;"><span id="signature"></span><br><strong style="color: #000000">  @if (count($onboardbacis->creators) > 1)
    {{$onboardbacis->creators[1]->settlor_name??''}}
    @endif</strong> </p>
<p style="margin-bottom: 0px;margin-top: 15px;padding-top: 5px;padding-bottom: 0px;">TRUSTEE(S):</p>
<p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;"><span id="signature"></span><br><strong style="color: #000000">{{$onboardbacis->creators[0]->settlor_name??''}} </strong> </p>
<p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;"><span id="signature"></span><br><strong style="color: #000000">     @if (count($onboardbacis->creators) > 1)
    {{$onboardbacis->creators[1]->settlor_name??''}}
    @endif</strong> </p>








        <!--  -->
        <!-- <div class="namewitnes-line">
            <div style="display: flex;">
                <strong>Witnesses (two separate witnesses)</strong>
         <strong style="margin-left: 39%">SETTLOR(S):</strong></div>
            <hr style="margin-top: 3%;">
            <span>
                <hr class="two">
            </span>
            <span class="signature-witness-one" style="color: #000000"></span>
            <hr class="three">
            <span>
                <hr class="four" >
            </span>
            <span class="signature-witness-one" style="color: #000000">
                @if (count($onboardbacis->creators) > 1)
                {{$onboardbacis->creators[1]->settlor_name??''}}
                @endif
            </span>

            <div class="witnesssline-two">
                <span class="signature-witness" style="margin-bottom: 3%"style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;"><strong>TRUSTEE(S)</strong>:</span>

                <hr class="signature-w-t" style="margin-left: 60%; padding:0%;">
                <span class="signature-witness-one" style="color: #000000"> {{$onboardbacis->creators[0]->settlor_name??''}} </span>

            <span>
                <hr class="four"  style="margin-top: 3%">
            </span>
            <span class="signature-witness-one" style="color: #000000">
                @if (count($onboardbacis->creators) > 1)
                {{$onboardbacis->creators[1]->settlor_name??''}}
                @endif
            </span>
            </div>
        </div> -->
        <p style="margin-bottom: 0px;margin-top: 15px;padding-top: 5px;padding-bottom: 0px;">WITNESSES:</p>
        <p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;">Witnesses (two separate witnesses) </p>
        <span id="signature"></span><br>
        <span id="signature"></span>

        <p style="margin-bottom: 0px;margin-top: 10px;padding-top: 5px;padding-bottom: 0px;">UNITED STATES VIRGIN ISLANDS</p>
        <p style="margin-top: 0px;margin-bottom: 0px;padding-top: 0px;padding-bottom: 0px;"> <span>On this date  </span> <span
                id="sigdate"></span> the abovesigned person(s), known to me (or satisfactorily proven) to be the person(s) whose name(s) is/are subscribed to the instrument referenced herein, and acknowledged that he/she/they executed the same for the uses and purposes therein contained.

        <p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 0px;">IN WITNESS WHEREOF I hereunto set my hand and official seal.</p>
        <p style="margin-top: 20px;margin-bottom: 0px;padding-top: 0px;padding-bottom: 0px;"></span>Notary Public: <span id="sigdate" style="width:403px;"></span></p>
        <p style="margin-top: 20px;margin-bottom: 0px;padding-top: 0px;padding-bottom: 0px;"></span>Registration Number: <span id="sigdate" style="width: 358px"></span></p>

        {{-- <p style="margin-bottom: 0px;margin-top: 0px;padding-top: 5px;padding-bottom: 100px;"><strong>INSERT NOTARY SEAL </strong></p> --}}
        <div style="page-break-after: always;"></div>


        <h3 style="text-align: center;text-transform:uppercase;">SCHEDULE OF INITIAL TRUST PROPERTY</h3>
        <h3 style="text-align: center; margin-bottom: 0px; padding-bottom: 0px;text-transform:uppercase;">PERSONAL PROPERTY</h3>
        <h3 style="text-align: center;text-transform:uppercase;">Tangible Property</h3>
        <p>In consideration of the sum of Ten Dollars ($10.00) and other good and valuable consideration, the receipt and sufficiency of which are hereby irrevocably acknowledged, the Settlor(s), of
            <strong>{{$onboardbacis->trust_name??''}}</strong> do hereby sell(s), assign(s), convey(s), transfer(s) and set over to  <strong style="color: #000000"> {{$onboardbacis->creators[0]->settlor_name??''}} and  @if (count($onboardbacis->creators) > 1)
                {{$onboardbacis->creators[1]->settlor_name??''}},
                @endif
            </strong> TRUSTEE(S) of <strong style="color: #000000">{{$onboardbacis->trust_name??''}}</strong>,
             all of his/her/their tangible personal property wherever located. The retention of possession or use of such property by the Settlor(s) during his or her lifetime is with the express approval and consent of the Trustee(s) of the said Trust, and shall not be deemed to be a reconveyance or retention of ownership by the Settlor(s). Notwithstanding the foregoing, the Settlor(s) retain(s) the right, pursuant to the terms of the Trust Agreement establishing the Trust, to sell, transfer, give away or otherwise withdraw said property from the Trust during their lifetime.<br>
                  <br>
            IN WITNESS WHEREOF the Settlor(s) has(ve) signed this instrument of transfer on this date <strong style="color: #000000">{{ now()->format('d-M-Y') }}</strong>

            following his/her/their execution of the Trust Agreement, establishing
            <strong style="color: #000000"> {{$onboardbacis->trust_name??' '}}</strong>.
        </p>
        {{-- <p><strong style="color: #000000">Enter Name Of The Trust</strong></p> --}}
        <p style=" margin-block: 0px;padding-block: 0px;margin-top:30px;"><span id="sigdate" style="width:300px;" ></span>
            <br>
            <strong style="color: #000000">{{$onboardbacis->creators[0]->settlor_name??''}}</strong>
        </p>
        <p style=" margin-block: 0px;padding-block: 0px;margin-top:20px;"><span id="sigdate" style="width:300px"></span>
            <br>
            <strong style="color: #000000">
                @if (count($onboardbacis->creators) > 1)
                {{$onboardbacis->creators[1]->settlor_name??''}}
                @endif
            </strong>
        </p>


        <p>UNITED STATES VIRGIN ISLANDS</p>
        <p style="margin-top: 2px; margin-bottom: 4px;padding-top: 0; margin-top: 0;"> <span >On this date </span> <span
                id="sigdate"></span> the abovesigned person(s), satisfactorily proven to be the person(s) whose name(s) is/are subscribed to the instrument referenced herein, and acknowledged that he/she/they executed the same for the uses and purposes therein contained.

        <p style="margin-top: 2px; margin-bottom: 4px;padding-top: 0; margin-top: 10;">IN WITNESS WHEREOF I     hereunto set my hand and official seal.</p>
        <p style="margin-top: 2px; margin-bottom: 4px;padding-top: 0; margin-top: 0;"></span>Notary Public: <span id="sigdate" style="width:403px"></span></p>
        <p style="margin-top: 2px; margin-bottom: 4px;padding-top: 0; margin-top: 0;"></span>Registration Number: <span id="sigdate" style="width: 358px;"></span></p>


    </div>
<script>
        function printPage() {
            // Add 'no-print' class to the button
            document.querySelector('button').classList.add('no-print');

            // Call the print method
            window.print();
            // Remove the 'no-print' class after printing is done
            setTimeout(function () {
            document.querySelector('button').classList.remove('no-print');

            }, 1000); // Adjust the delay as needed
        }
    </script>
</body>

</html>
