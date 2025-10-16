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
            color: black;
            background-color: #fff;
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
            text-align: center;
            font-size: 16px;
        }

        h3 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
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

        ul li {
            line-height: 1.6;
            color: hsl(0, 0%, 0%);
            font-size: 16px;

        }

        ol li {
            line-height: 1.6;
            color: hsl(0, 0%, 0%);
            font-size: 16px;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            font-size: 16px;
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }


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
            margin-top: 10px;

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
        <div class="content">

            <h1 style="text-transform: uppercase">{{ $onboardbacis->client->first_name }}
                {{ $onboardbacis->client->last_name ?? '' }}</h1>
            <h3 style="text-transform: uppercase">Last Will & Testament</h3>
            <h3 style="margin-top: 25px;font-size: 16px;"> PREPARED BY:</h3>
            <h3 style="margin-top: 25px;text-transform:uppercase;font-size: 16px; ">
                {{ $clientCaseData->attorney->full_name }}</h3>
            <h3 style="text-align: center; margin:0px;font-size: 16px;">ATTORNEY AT LAW</h3>
            <p style="text-align: center; margin:0px;"> <strong>Physical Address:
                    {{ $clientCaseData->attorney->address ?? '' }}</strong> </p>
            <p style="text-align: center; margin:0px;"><strong>Mailing Address:
                    {{ $clientCaseData->attorney->address ?? '' }}</strong> </p>
            <p style="text-align: center;margin:0px;"><strong>Email: {{ $clientCaseData->attorney->email ?? '' }}</strong>
            </p>
            <p style="text-align: center;margin:0px;"> <u><strong> Tel:
                        {{ $clientCaseData->attorney->contact ?? '' }}</strong></u></p>
            <p style="text-align: center; margin:0px 0px 20px 0px;"> <u><strong> Fax:
                        {{ $clientCaseData->attorney->contact ?? '' }}</strong></u></p>
            <p style="text-align: center;margin:0px;">Legal Technology Provided By:</p>
            <p style="text-align: center;margin:0px;"> <strong>EstateShield VI, LLC </strong> </p>
            <p style="text-align: center;margin:0px;">P.O. Box 6081</p>
            <p style="text-align: center;margin:0px;">St. Thomas, VI 00804</p>
            <p style="text-align: center;margin:0px;">Telephone: 340-514-9506</p>
            <p style="text-align: center;margin:0px;">Email: myestateshieldvi@gmail.com</p>
            <p style="text-align: center;margin:0px;"> <u>www.myestateshieldvi.com</u></p>
            <div style="page-break-after: always;"></div>

            <h3 style="margin-top: 25px;text-transform:uppercase;font-size: 16px; ">
                {{ $clientCaseData->attorney->full_name }}</h3>

            <h3 style="text-align: center; margin:0px;font-size: 16px;">ATTORNEY AT LAW</h3>
            <p style="text-align: center; margin:0px;"> <strong>Physical Address:
                    {{ $clientCaseData->attorney->address ?? '' }} </strong> </p>
            <p style="text-align: center; margin:0px;"><strong>Mailing Address:
                    {{ $clientCaseData->attorney->address ?? '' }}</strong></p>
            <p style="text-align: center;margin:0px;"><strong>Email:
                    {{ $clientCaseData->attorney->email ?? '' }}</strong></p>
            <p style="text-align: center;margin:0px;"> <u><strong> Tel:
                        {{ $clientCaseData->attorney->contact ?? '' }}</strong></u></p>
            <p style="text-align: center; margin:0px 0px 20px 0px;"> <u><strong> Fax:
                        {{ $clientCaseData->attorney->contact ?? '' }}</strong></u></p>

            <p> Dear <strong style="color:  hsl(0, 0%, 0%)">

                    {{ $onboardbacis->creators[0]->settlor_name ?? '' }}
                    @if (isset($onboardbacis->creators[1]))
                        and {{ $onboardbacis->creators[1]->settlor_name ?? '' }}
                    @endif
                </strong>: </p>
            <p>I commend you on taking important steps to put your estate plan in order by creating
                a Last Will and Testament (or “Will”). This legal document determines how your assets
                will be distributed upon your passing. It names an executor to oversee the probate process,
                if applicable, and ensures your final wishes are carried out. It also designates guardians,
                of your choosing, to care for any minor children or loved ones with special needs.</p>

            <p>
                Though a Will is an essential estate planning document,
                if it is not accompanied by or incorporated into a Trust Agreement, Wills must go through
                probate court process when to settle your estate at your death. Probate can lengthen the
                asset distribution process and increase the eventual costs of settling your affairs. That
                said, I believe the Will we have drafted for you will smoothly guide your estate through
                probate to the final transfer of assets.
            </p>

            <p>
                Please carefully review the enclosed documents, checking for completeness and accuracy.
                I stand behind this document for its purpose. Please do not hesitate to contact us with
                any questions or to discuss next steps.
            </p>

            <p>
                Thank you for allowing my staff to be of service to you.
            </p>
            <p> Sincerely,</p>
            <div class="signature-line">
                <hr>
                <p class="signature-word"> <strong>{{ $clientCaseData->attorney->full_name ?? '' }}</strong></p>
            </div>
            <div style="page-break-after: always;"></div>
            <!--Settlor 1 data-->
            <div>
                <h3 style="text-transform: uppercase"> LAST WILL AND TESTAMENT OF <span
                        style="color:  hsl(0, 0%, 0%)">{{ $onboardbacis->creators[0]->settlor_name ?? 'GRANTOR/SETLOR' }}</span>
                </h3>

                <p> I <strong>{{ $onboardbacis->creators[0]->settlor_name ?? '' }},</strong>
                    presently of <strong>{{ $onboardbacis->creators[0]->settlor_email ?? '' }}</strong>, declare that
                    this is my Last Will and Testament.</p>
                <p><strong>PRELIMINARY DECLARATIONS</strong></p>
                <p><strong><u>Prior Wills and Codicils </u></strong></p>
                <p>
                    1. I revoke all prior Wills and Codicils.
                </p>
                <p><strong><u>Marital Status </u></strong></p>
                <p>
                    @if ($onboardbacis->creators[0]->settlor_maritalStatus == 'Married')
                        2. I am married to {{ $onboardbacis->creators[0]->spouse_name ?? '' }}.
                    @else
                        2. I am not married.
                    @endif

                </p>
                <p><strong><u>Current Children </u></strong></p>
                <p>
                    @php
                    $settlor1Child = $onboardbacis->beneficiaries
                        ->filter(function ($beneficiary) {
                            return $beneficiary->relative_to_settlor == 1 &&
                                ($beneficiary->relative_which_settlor == 1 ||
                                 $beneficiary->relative_which_settlor == 'both');
                        })
                        ->count();
                @endphp
                    @if ($settlor1Child > 0)
                        3. I have the following living children:
                        <br>
                        <ul>
                            @foreach ($onboardbacis->beneficiaries as $beneficiary)
                            @if ($beneficiary->relative_to_settlor=='1')
                                @if ($beneficiary->relative_which_settlor == '1' || $beneficiary->relative_which_settlor == 'both')
                                    <li> {{ $beneficiary->beneficiary_name ?? 'CHAILD NAME' }}</li>
                                @endif
                                @endif
                            @endforeach
                        </ul>
                    @else
                        3. I have no children.
                    @endif
                </p>
                <p>4. The term 'child' or 'children' as used in this Will includes the above listed children and any
                    children of mine that are subsequently born or legally adopted.</p>
                <p><strong>EXECUTOR</strong></p>
                <p><strong><u>Definition</u></strong></p>
                <p>5. The expression 'my Executor' used throughout this Will includes either the singular or plural
                    number, or
                    the masculine or feminine gender as appropriate wherever the fact or context so requires. The term
                    'executor'
                    in this Will is synonymous with and includes the terms 'personal representative', 'executrix' and
                    'trustee'.</p>

                <p><strong><u>Appointment</u></strong></p>
                @php
                    $executors = [
                        'primary' => null,
                        'primary-address' => null,
                        'backup1' => null,
                        'backup1-address' => null,
                        'backup2' => null,
                        'backup2-address' => null,
                        'backup3' => null,
                        'backup3-address' => null,
                    ];

                    foreach ($teamExecutor as $executor) {
                        if (
                            $onboardbacis->creators[0]->id == $executor['sattlor_id'] &&
                            array_key_exists($executor['executor_backup'], $executors)
                        ) {
                            $executors[$executor['executor_backup']] = $executor['executor_name'];
                            // Check if 'executor_address' key exists before accessing it
                            if (array_key_exists('executor_address', $executor)) {
                                $executors[$executor['executor_backup'] . '-address'] = $executor['executor_address'];
                            }
                        }
                    }
                @endphp
                <p>6. I appoint <strong>{{ $executors['primary'] ?? 'None Appointed' }}</strong>, of
                    <strong>{{ $executors['primary-address'] ?? 'Nont Added' }}</strong> as the sole Executor of this
                    Will,
                    but if <strong>{{ $executors['primary'] ?? 'None Appointed' }}</strong> should predecease me, or
                    should refuse or be unable to act or continue to act as my Executor,
                    then I appoint <strong>{{ $executors['backup1'] ?? 'None Appointed' }}</strong> of
                    <strong>{{ $executors['backup1-address'] ?? 'Not Added' }}</strong> to be the sole Executor of this
                    Will in the
                    place of <strong>{{ $executors['primary'] ?? 'None Appointed' }}</strong>.</p>
                <p>7. No bond or other security of any kind will be required of any Executor appointed in this Will.
                </p>
                <p><strong><u>Powers of My Executor</u></strong></p>
                <p>8. I give and appoint to my Executor the following duties and powers with respect to my estate: </p>
                <ol type="a">
                    <li>To pay my legally enforceable debts, funeral expenses and all expenses in connection with the
                        administration of my estate and the trusts created by my Will as soon as convenient after my
                        death. If any
                        of the real property devised in my Will remains subject to a mortgage at the time of my death,
                        then I direct that the devisee taking that mortgaged property will take the property subject to
                        that mortgage
                        and that the devisee will not be entitled to have the mortgage paid out or resolved from the
                        remaining assets of the residue of my estate;
                    </li>
                    <li>To take all legal actions to have the probate of my Will completed as quickly and simply as
                        possible, and as free as possible from any court supervision, under the laws of the United
                        States Virgin Islands;</li>
                    <li>To retain, exchange, insure, repair, improve, sell or dispose of any and all personal property
                        belonging to my estate as my Executor deems advisable without liability for loss or
                        depreciation;</li>
                    <li>To invest, manage, lease, rent, exchange, mortgage, sell, dispose of or give options without
                        being limited as to term and to insure, repair, improve, or add to or otherwise deal with any
                        and all real
                        property belonging to my estate as my Executor deems advisable without liability for loss or
                        depreciation;</li>
                    <li>To purchase, maintain, convert and liquidate investments or securities, and to vote stock, or
                        exercise any option concerning any investments or securities without liability for loss;</li>
                    <li>To open or close bank accounts.</li>
                    <li>To maintain, continue, dissolve, change or sell any business which is part of my estate, or to
                        purchase any business if deemed necessary or beneficial to my estate by my Executor;</li>
                    <li>To maintain, settle, abandon, sue or defend, or otherwise deal with any lawsuits against my
                        estate;</li>
                    <li>To employ any lawyer, accountant or other professional; and </li>
                    <li>Except as otherwise provided in this Will, to act as my Trustee by holding in trust the share of
                        any minor beneficiary, and to keep such share invested, pay the income or capital or as much
                        of either or both as my Executor considers advisable for the maintenance, education, advancement
                        or benefit of such minor beneficiary and to pay or transfer the capital of such share or the
                        amount remaining of that share to such beneficiary when he or she reaches the age of
                        _____________________ years or, prior to such beneficiary reaching the age of
                        ___________________________ years,
                        to pay or transfer such share to any parent or guardian of such beneficiary subject to like
                        conditions and the receipt of any such parent or guardian discharges my Executor. </li>
                </ol>
                <p>9. The above authority and powers granted to my Executor are in addition to any powers and elective
                    rights conferred by state or federal law or by other provision of this Will and may be exercised as
                    often as required, and without application to or approval by any court.</p>
                <p><strong>DISPOSITION OF ESTATE</strong></p>
                <p><strong><u>Specific Bequests</u></strong></p>
                <p>10. Any item that fails to pass to a beneficiary will return to my estate to be included in the
                    residue of my estate. All property given under this Will is subject to any encumbrances or liens
                    attached to the property. My specific bequests are as follows: </p>
                <p><strong>A. Gift of Automobiles & Other Personal Property</strong></p>
                <p>Upon my death, the Executor(s) shall distribute my automobiles and other personal property, outright
                    and free of my estate as follows:</p>
                <table>
                    @php
                        $autoMobileCount = count($autoMobile);

                        $autoMobileCountEmptyRowCount = max(5 - $autoMobileCount, 0);
                    @endphp
                    <tr>
                        <th>Description</th>
                        <th>Owner </th>
                        <th>Beneficiary</th>

                        <th>Contingent Beneficiary</th>
                        <th>Gift %</th>
                        <th>Terms & Conditions</th>

                    </tr>
                    @foreach ($autoMobile as $autoMobileAssets)
                        <tr>
                            <td>{{ $autoMobileAssets->automobile_asset_name ?? '' }}</td>
                            <td>
                                    {{ $onboardbacis->creators[0]?->settlor_name ?? '' }}

                            </td>
                            <td>{{ $autoMobileAssets->automobile_asset_receiver ?? '' }}</td>

                            <td>{{ $autoMobileAssets->automobile_asset_contingent_beneficiary ?? '' }}</td>
                            <td>{{ $autoMobileAssets->automobile_asset_gift_percentage ?? '' }} %</td>
                            <td>{{ $autoMobileAssets->automobile_terms_conditions ?? '' }}</td>

                        </tr>
                    @endforeach
                    @for ($i = 0; $i < $autoMobileCountEmptyRowCount; $i++)
                        <tr>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                        </tr>
                    @endfor

                </table>
                <p><strong>B. Gift of Balance of Tangible Personal Property</strong></p>
                <p>Upon my death, except as may be provided as a specific gift elsewhere in this Will,
                    the Executor(s) shall distribute, outright and free of my estate, all motor vehicles,
                    boats and personal watercraft, household goods, appliances, furniture and furnishings,
                    pictures, silverware, china, glass, books, clothing, jewellery, or other articles of
                    personal use or ornament, and other tangible personal property of a nature, use, or
                    classification similar to the foregoing as follows:</p>
                <table>
                    @php
                        $houseHoldCount = count($houseHold);

                        $houseHoldCountEmptyRowCount = max(5 - $houseHoldCount, 0);
                    @endphp
                    <tr>
                        <th>Description </th>
                        <th>Owner </th>
                        <th>Beneficiary</th>
                        <th>Contingent Beneficiary</th>
                        <th>Gift %</th>
                        <th>Terms & Conditions</th>

                    </tr>
                    @foreach ($houseHold as $houseAsset)
                        <tr>
                            <td>{{ $houseAsset->household_asset_name }}</td>
                            <td>
                                    {{ $onboardbacis->creators[0]->settlor_name ?? '' }}
                            </td>
                            <td>{{ $houseAsset->household_asset_receiver ?? '' }}</td>


                            <td>{{ $houseAsset->household_asset_contigent_beneficiary }}</td>


                            <td>{{ $houseAsset->household_asset_gift_percentage ?? '' }} %</td>
                            <td>{{ $houseAsset->household_terms_conditions ?? '' }}</td>

                        </tr>
                    @endforeach
                    @for ($i = 0; $i < $houseHoldCountEmptyRowCount; $i++)
                        <tr>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                        </tr>
                    @endfor
                </table>
                <p><strong>C. Gift of Real Estate</strong></p>
                <p>Upon my death, the following real property and related improvements shall be distributed, outright
                    and free of my estate as follows:</p>
                <table>
                    @php
                        $realEstateAssetsCount = count($realEstateAssets);

                        $realEstateAssetsCountEmptyRowCount = max(5 - $realEstateAssetsCount, 0);
                    @endphp
                    <tr>
                        <th>Property Address</th>
                        <th>Beneficiary</th>
                        <th>Contingent Beneficiary</th>
                        <th> Gift %</th>
                        <th>Terms & Conditions</th>
                    </tr>
                    @foreach ($realEstateAssets as $realEstateAsset)
                        <tr>
                            <td>{{ $realEstateAsset->asset_realestate_address ?? '' }}</td>
                            <td>{{ $realEstateAsset->getRealEstate->realestate_reveiver_name ?? '' }}</td>
                            <td>{{ $realEstateAsset->getRealEstate->realestate_contingent_beneficiary ?? '' }}</td>
                            <td>{{ $realEstateAsset->getRealEstate->realestate_gift_percentage ?? '' }}</td>
                            <td>{{ $realEstateAsset->getRealEstate->realestate_terms_conditions ?? '' }}</td>
                        </tr>
                    @endforeach
                    @for ($i = 0; $i < $realEstateAssetsCountEmptyRowCount; $i++)
                        <tr>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                        </tr>
                    @endfor
                </table>
                <p><strong>D. Gift of Financial Accounts </strong></p>
                <p>Upon my death, the Executor(s) shall distribute, outright and free of my estate, financial accounts
                    as follows:</p>
                <table>
                    @php
                        $financialAssetsCount = count($financialAssets);

                        $financialAssetsCountEmptyRowCount = max(5 - $financialAssetsCount, 0);
                    @endphp
                    <tr>
                        <th>Financial Institution</th>
                        <th>Account #</th>
                        <th>Beneficiary</th>
                        <th>Contingent Beneficiary</th>
                        <th>Gift %</th>
                        <th>Terms & Conditions</th>
                    </tr>
                    @foreach ($financialAssets as $financialAsset)
                        <tr>
                            <td>{{ $financialAsset->financial_institute_name ?? '' }}</td>
                            <td>{{ $financialAsset->financial_account_number ?? '' }}</td>
                            <td>{{ $financialAsset->getFinancialInstitute->financial_assets_receiver ?? '' }}</td>
                            <td>{{ $financialAsset->getFinancialInstitute->financial_contigent_beneficiary ?? '' }}</td>
                            <td>{{ $financialAsset->getFinancialInstitute->financial_gift_percentage ?? '' }}</td>
                            <td>{{ $financialAsset->getFinancialInstitute->financial_terms_conditions ?? '' }}</td>
                        </tr>
                    @endforeach
                    @for ($i = 0; $i < $financialAssetsCountEmptyRowCount; $i++)
                        <tr>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                        </tr>
                    @endfor
                </table>
                <p><strong>E. Gift of Life Insurance </strong></p>
                <p>Upon my death, the Executor(s) shall distribute proceeds of my life insurance after settlement of
                    liabilities, outright and free of my estate as follows:</p>
                <table>
                    @php
                        $lifeInsuranceAssetsCount = count($lifeInsuranceAssets);

                        $lifeInsuranceAssetsCountEmptyRowCount = max(5 - $lifeInsuranceAssetsCount, 0);
                    @endphp
                    <tr>
                        <th>Insurance Company</th>
                        <th>Policy #</th>
                        <th>Beneficiary</th>
                        <th>Contingent Beneficiary</th>
                        <th>Gift % </th>
                        <th>Terms & Conditions</th>
                    </tr>
                    @foreach ($lifeInsuranceAssets as $lifeInsuranceAsset)
                        <tr>
                            <td>{{ $lifeInsuranceAsset->insurance_company_name ?? '' }}</td>
                            <td>{{ $lifeInsuranceAsset->insurance_policy_number ?? '' }}</td>
                            <td>{{ $lifeInsuranceAsset->getLifeInsurance->life_insurance_receiver ?? '' }}</td>
                            <td>{{ $lifeInsuranceAsset->getLifeInsurance->insurance_contingent_beneficiary ?? '' }}</td>
                            <td>{{ $lifeInsuranceAsset->getLifeInsurance->insurance_gift_percentage ?? '' }}</td>
                            <td>{{ $lifeInsuranceAsset->getLifeInsurance->insurance_terms_conditions ?? '' }}</td>
                        </tr>
                    @endforeach
                    @for ($i = 0; $i < $lifeInsuranceAssetsCountEmptyRowCount; $i++)
                        <tr>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                        </tr>
                    @endfor
                </table>
                <p><strong>F. Gift of Business Interest(s) </strong></p>
                <p>Upon my death, the Executor(s) shall distribute the ownership of my business interests, outright and
                    free of my estate as follows:</p>
                <table>
                    @php
                        $lbusinessAssetsCount = count($businessAssets);

                        $lbusinessAssetsCountEmptyRowCount = max(5 - $lbusinessAssetsCount, 0);
                    @endphp
                    <tr>
                        <th>Business Name</th>
                        <th>% Ownership</th>
                        <th>Beneficiary</th>
                        <th>Contingent Beneficiary</th>
                        <th> Gift % </th>
                        <th>Terms & Conditions</th>
                    </tr>
                    @foreach ($businessAssets as $businessAsset)
                        <tr>
                            <td>{{ $businessAsset->asset_business_name ?? '' }}</td>
                            <td>{{ $businessAsset->asset_business_ownership ?? '' }}%</td>
                            <td>{{ $businessAsset->getBusiness->business_receiver_name ?? '' }}</td>
                            <td>{{ $businessAsset->getBusiness->business_contingent_beneficiary ?? '' }}</td>
                            <td>{{ $businessAsset->getBusiness->business_gift_percentage ?? '' }}</td>
                            <td>{{ $businessAsset->getBusiness->business_terms_conditions ?? '' }}</td>
                        </tr>
                    @endforeach
                    @for ($i = 0; $i < $lbusinessAssetsCountEmptyRowCount; $i++)
                        <tr>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                            <td style="height: 15px"></td>
                        </tr>
                    @endfor
                </table>
                <p><strong><u>Distribution of Residue</u></strong></p>
                <p>11. Beneficiaries of my estate residue will receive and share all of my property and assets not
                    specifically bequeathed or otherwise required for the payment of any debts owed, including but not
                    limited to,
                    expenses associated with the probate of my Will, the payment of taxes, funeral expenses or any other
                    expense
                    resulting from the administration of my Will. The entire estate residue is to be divided between my
                    designated
                    beneficiaries with the beneficiaries receiving a share of the entire estate residue. All property
                    given under
                    this Will is subject to any encumbrances or liens attached to the property. </p>
                <p>
                <p>12. The entire residue of my estate will be transferred to:</p>
                <ul>
                    @foreach ($onboardbacis->beneficiaries as $beneficiary)
                    @if ($beneficiary->relative_which_settlor == '1' || $beneficiary->relative_which_settlor == 'both')
                    <li> {{ $beneficiary->beneficiary_name ?? 'Beneficiary Name' }}</li>
                @endif
                    @endforeach
                </ul>
                <p>for their own use absolutely. </p>
                <p>13. If my beneficiary(ies) is(are) not living at my death, I direct my Executor to divide the residue
                    of
                    my estate into as many equal shares as there shall be children of mine then alive at my death,
                    subject
                    to the provisions hereinafter specified and to pay and transfer one such share to each of those
                    surviving
                    children. If any child of mine shall die before becoming entitled, in accordance with the terms of
                    this
                    Will, to receive the whole of his or her share of my estate, but such child has a child or children
                    which survive me, that child of mine shall be deemed to have survived me for the purposes of this
                    division
                    and the share of that child of mine or the amount remaining thereof shall be distributed according
                    to
                    the provisions hereinafter provided. </p>
                <p>14. If any child of mine shall die before becoming entitled in accordance with the terms of this
                    Will, to receive
                    the whole of his or her share of my estate, I direct that such share or the amount remaining of that
                    share
                    will be divided and transferred in equal shares to each of the surviving children of that deceased
                    child
                    of mine. And if any of such children of my deceased child dies before receiving the whole of his or
                    her
                    share of my estate, that share or the amount remaining thereof will be divided in equal shares
                    amongst
                    the surviving children of that child of mine. But if that deceased child of mine leaves no surviving
                    children, then that share or the amount remaining of that share will be divided amongst my surviving
                    children in equal shares. </p>
                <p><strong><u>Descendants Fail To Survive</u></strong></p>
                <p>15. Should my Beneficiary(ies) predecease me, and should I leave no children, child, grandchildren or
                    grandchild surviving me, or should they all die before becoming entitled to receive the whole of
                    their
                    share of my estate, then I direct my Executor to divide any remaining residue of my estate into one
                    hundred (100) equal shares and to pay and transfer such shares as follows: </p>
                <ul>
                    @foreach ($onboardbacis->beneficiaries2 as $beneficiary)
                    @if ($beneficiary->relative_which_settlor == '1' || $beneficiary->relative_which_settlor == 'both')
                    <li> {{ $beneficiary->beneficiary_name ?? 'Beneficiary Name' }}</li>
                @endif
                    @endforeach
                </ul>
                <p><strong>CHILDREN</strong></p>
                <p><strong><u>Guardian for Minors and Dependents</u></strong></p>
                <p>If my spouse or co-parent does not survive me, or is incapacitated, and there is/are any minor
                    child(ren)
                    of mine who have not attained the legal age of majority or any other dependents of mine, I then
                    appoint the following
                    named individuals in the order listed to act as Guardian for each of my children who may be legally
                    incapacitated or
                    under the age of majority. If no person is listed below, then this provision shall not apply to my
                    estate.</p>
                <p style="margin-bottom: 2px;">First Appointed Guardian: <span style="padding-left: 36px;">
                        @foreach ($teamGardian as $gardian)
                            @if ($gardian['guardian_backup'] === 'primary')
                                <strong> {{ $gardian['guardian_name'] }}</strong>
                            @endif
                        @endforeach
                    </span>
                </p>
                <p style="margin-bottom: 2px; margin-top: 4px;">Second Appointed Guardian: <span
                        style="padding-left: 22px;">
                        @foreach ($teamGardian as $gardian)
                            @if ($gardian['guardian_backup'] === 'backup1')
                                <strong>{{ $gardian['guardian_name'] }}</strong>
                            @endif
                        @endforeach
                    </span></p>

                {{-- <p style="margin-bottom: 2px; margin-top: 4px;">Third Appointed Guardian: <span
                        style="padding-left: 31px;">
                        @foreach ($teamGardian as $gardian)
                            @if ($gardian['guardian_backup'] === 'backup2')
                                <strong> {{ $gardian['guardian_name'] }}</strong>
                            @endif
                        @endforeach
                    </span></p> --}}

{{--
                <p style=" margin-top: 4px;">Fourth Appointed Guardian:
                    <span style="padding-left: 25px;">
                        @foreach ($teamGardian as $gardian)
                            @if ($gardian['guardian_backup'] === 'backup3')
                                <strong>{{ $gardian['guardian_name'] }}</strong>
                            @endif
                        @endforeach

                    </span>
                </p> --}}
                <p>No Guardian named herein shall be required to file or furnish any bond,
                    surety, or other security in any jurisdiction. As used herein, a
                    person who is "incapacitated" shall mean a person who is or becomes
                    impaired by reason of mental illness or deficiency, physical illness,
                    or disability, mental or physical infirmities accompanying advanced age,
                    chronic drug abuse or chronic intoxication, or other cause to the extent
                    of lacking sufficient understanding or capacity to make or communicate reasonable decisions. </p>
                <p><strong>TESTAMENTARY TRUST</strong></p>
                <p><strong><u>Testamentary Trust For Minor Beneficiaries</u></strong></p>
                <p>17. It is my intent to create a testamentary trust (the "Testamentary Trust") for each minor
                    beneficiary named in this Will.
                    I name my Executor(s) as trustee (the "Trustee") of any and all Testamentary Trusts required in this
                    Will. Any assets bequeathed, transferred, or gifted to a minor beneficiary
                    named in this Will are to be held in a separate trust by the Trustee until that minor beneficiary
                    reaches the designated age. Any property left by
                    me to any minor beneficiary in this Will shall be given to my Executor(s) to be managed until that
                    minor beneficiary reaches the age of ______________. </p>
                <p><strong><u>Trust Administration</u></strong></p>
                <p>18. he Trustee shall manage the Testamentary Trust as follows: </p>
                <ol type="a">
                    <li>The assets and property will be managed for the benefit of the minor until the minor reaches the
                        age set by me for final distribution; </li>
                    <li>Upon the minor reaching the age set by me for final distribution, all property and assets
                        remaining in the trust will be transferred to the minor beneficiary as quickly as possible; and
                    </li>
                    <li>Until the minor beneficiary reaches the age set by me for final distribution, my Trustee will
                        keep the assets of the trust invested and pay the
                        whole or such part of the net income derived therefrom and any amount or amounts out of
                        the capital that my Trustee may deem advisable to or for the support, health, maintenance,
                        education, or benefit of that minor beneficiary. </li>
                </ol>
                <p>19. The Trustee may, in the Trustee's discretion, invest and reinvest trust funds in any kind of real
                    or personal property and
                    any kind of investment, provided that the Trustee acts with the care, skill, prudence and diligence,
                    considering all financial
                    and economic considerations, that a prudent person acting in a similar capacity and familiar with
                    such matters would use. </p>
                <p>20.No bond or other security of any kind will be required of any Trustee appointed in this Will. </p>
                <p><strong><u>Trust Termination</u></strong></p>
                <p>21. The Testamentary Trust will end after any of the following: </p>
                <ol type="a">
                    <li>The minor beneficiary reaching the age set by me for final distribution; </li>
                    <li>The minor beneficiary dies; or </li>
                    <li>The assets of the trust are exhausted through distributions. </li>
                </ol>
                <p><strong><u>General Trust Provisions</u></strong></p>
                <p>22. The expression 'my Trustee' used throughout this Will includes either the singular or plural
                    number, or the masculine or
                    feminine gender as appropriate wherever the fact or context so requires. </p>
                <div style="page-break-after: always;"></div>
                <p><strong><u>Powers of Trustee</u></strong></p>
                <p>To carry out the terms of my Will, I give my Trustee the following powers to be used in his or her
                    discretion at any time in the management of a trust created hereunder, namely:</p>
                <ol type="a">
                    <li>The power to make such expenditures as are necessary to carry out the purpose of the trust;
                    </li>
                    <li>Subject to my express direction to the contrary, the power to sell, call in and convert into
                        money any trust property, including real property, that my Trustee in his or her discretion
                        deems advisable; </li>
                    <li>Subject to my express direction to the contrary, the power to mortgage trust property where my
                        Trustee considers it advisable to do so; </li>
                    <li>Subject to my express direction to the contrary, the power to borrow money where my Trustee
                        considers it advisable to do so; </li>
                    <li>Subject to my express direction to the contrary, the power to lend money to the trust
                        beneficiary if my Trustee considers it is in the best interest of the beneficiary to do so;
                    </li>
                    <li>To make expenditures for the purpose of repairing, improving and rebuilding any property; </li>
                    <li>To exercise all rights and options of an owner of any securities held in trust; </li>
                    <li>To lease trust property, including real estate, without being limited as to term; </li>
                    <li>To make investments he or she considers advisable, without being limited to those investments
                        authorized by law for trustees; </li>
                    <li>To receive additional property from any source and in any form of ownership; </li>
                    <li>Instead of acting personally, to employ and pay any other person or persons, including a body
                        corporate, to transact any business or to do any act of any nature in relation to a trust
                        created under my Will
                        including the receipt and payment of money, without being liable for any loss incurred. And I
                        authorize my Trustee to appoint from time to time upon such terms as he or she may think fit any
                        person or persons,
                        including a body corporate, for the purpose of exercising any powers herein expressly or
                        impliedly given to my Trustee with respect to any property belonging to the trust; </li>
                    <li>Without the consent of any persons interested in trusts established hereunder, to compromise,
                        settle or waive any claim or claims at any time due to or by the trust in such manner and to
                        such extent as my
                        Trustee considers to be in the best interest of the trust beneficiary, and to make an agreement
                        with any other person, persons or corporation in respect thereof, which shall be binding upon
                        such beneficiary; </li>
                    <li>To make or not make any election, determination, designation or allocation required or permitted
                        to be made by my Trustee (either alone or jointly with others) under any of the provisions of
                        any local, state,
                        federal, or other taxing statute, in such manner as my Trustee, in his or her absolute
                        discretion, deems advisable, and each such election, determination, designation or allocation
                        when so made shall be final
                        and binding upon all persons concerned; </li>
                    <li>To pay himself or herself a reasonable compensation out of the trust assets; and </li>
                    <li>To employ and rely on the advice given by any attorney, accountant, investment advisor, or other
                        agent to assist the Trustee in the administration of this trust and to compensate them from the
                        trust assets. </li>
                </ol>
                <p>The above authority and powers granted to my Trustee are in addition to any powers and elective
                    rights conferred by statute or federal law or by other provision of this Will and may be exercised
                    as often as required, and without
                    application to or approval by any court.</p>
                <p><strong><u>Other Provisions</u></strong></p>
                <ol type="a">
                    <li>Subject to the terms of this Will, I direct that my Trustee will not be liable for any loss to
                        my estate or to any beneficiary resulting from the exercise by him or her in good faith of any
                        discretion given him or her in this Will; </li>
                    <li>Any trust created in this Will shall be administered as independently of court supervision as
                        possible under the laws of the State having jurisdiction over the trust; and </li>
                    <li>If any trust condition is held invalid, it will not affect other provisions that can be given
                        effect without the invalid provision. </li>
                </ol>
                <p><strong>GENERAL PROVISIONS</strong></p>
                <p><strong><u>Individuals Omitted From Bequests</u></strong></p>
                <p>23. If I have omitted to leave property in this Will to one or more of my heirs as named above or
                    have provided them with zero shares of a bequest, the failure to do so is intentional. </p>
                <p><strong><u>Insufficient Estate</u></strong></p>
                <p>24. If the value of my estate is insufficient to fulfill all of the bequests described in this Will
                    then I give my Executor full authority to decrease each bequest by a proportionate amount. </p>

                <p><strong><u>No Contest Provision</u></strong></p>
                <p>25. If any beneficiary under this Will contests in any court any of the provisions of this Will, then
                    each and all such persons shall not be entitled to any devises, legacies, bequests, or benefits
                    under this Will or any codicil hereto, and such interest or share in my estate shall be disposed of
                    as if that contesting beneficiary had not survived me. </p>
                <p><strong><u>Severability</u></strong></p>
                <p>26. If any provisions of this Will are deemed unenforceable, the remaining provisions will remain in
                    full force and effect. </p>
                <p><strong><u>Additional Clauses</u></strong></p>
                <p>IN WITNESS WHEREOF, I have signed my name on this date, <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 43px;width: 13%;"></span>,
                    at <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 43px;width: 20%;"></span>,
                    United States Virgin Islands, declaring and publishing this instrument as my Last Will, in the
                    presence of the undersigned witnesses, who witnessed and subscribed this Last Will at my request,
                    and in my presence. </p>
                <p style="margin-top: 50px"><span
                        style="border-bottom: 1px solid #000000;display: inline-block;width: 50%;"></span></p>
                <p> {{ $onboardbacis->creators[0]->settlor_name ?? '' }} (Testator) Signature</p>
                <p>SIGNED AND DECLARED by {{ $onboardbacis->creators[0]->settlor_name ?? '' }} on this date <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 43px;width: 13%;"></span>
                    to be the Testator's Last Will, in our presence,
                    at <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 43px;width: 20%;"></span>,
                    United States Virgin Islands, who at the Testator's request and in the presence of
                    the Testator and of each other, all being present at the same time, have signed our names as
                    witnesses.</p>

                <div class="namewitnes-line">
                    <span style="float: left;width:45%">
                        <hr>
                    </span>
                    <span style="float: left;width:45%;">
                        <hr class="two">
                    </span>
                    <div style="clear: both"></div>
                    <span class="namewitword" style="float: left;width:45%;font-size:16px;">Witness #1
                        Signature</span>
                    <span class="signature-witness-one" style="float: left;width:45%;font-size:16px;">Witness #2
                        Signature</span>
                    <div style="clear: both"></div>
                </div>
                <div class="namewitnes-line">
                    <span style="float: left;width:45%">
                        <hr>
                    </span>
                    <span style="float: left;width:45%;">
                        <hr class="two">
                    </span>
                    <div style="clear: both"></div>
                    <span class="namewitword" style="float: left;width:45%;font-size:16px;">Witness #1 Name (Please
                        Print)</span>
                    <span class="signature-witness-one" style="float: left;width:45%;font-size:16px;">Witness #2 Name
                        (Please Print)</span>
                    <div style="clear: both"></div>
                </div>
                <div class="namewitnes-line">
                    <span style="float: left;width:45%">
                        <hr>
                    </span>
                    <span style="float: left;width:45%;">
                        <hr class="two">
                    </span>
                    <div style="clear: both"></div>
                    <span class="namewitword" style="float: left;width:45%;font-size:16px;">Witness #1 Street
                        Address</span>
                    <span class="signature-witness-one" style="float: left;width:45%;font-size:16px;">Witness #2
                        Street Address</span>
                    <div style="clear: both"></div>
                </div>
                <div class="namewitnes-line">
                    <span style="float: left;width:45%">
                        <hr>
                    </span>
                    <span style="float: left;width:45%;">
                        <hr class="two">
                    </span>
                    <div style="clear: both"></div>
                    <span class="namewitword" style="float: left;width:45%;font-size:16px;">Witness #1
                        City/State</span>
                    <span class="signature-witness-one" style="float: left;width:45%;font-size:16px;">Witness #2
                        City/State</span>
                    <div style="clear: both"></div>
                </div>
                <div style="page-break-after: always;"></div>
                <p><strong><u>AFFIDAVIT</u></strong></p>
                <p>THE UNITED STATES VIRGIN ISLANDS</p>
                <p>I, <strong>{{ $onboardbacis->creators[0]->settlor_name ?? '' }}</strong>, declare to the person
                    taking my acknowledgment of this instrument, and to the subscribing witnesses, that I signed this
                    instrument as my Last Will.</p>
                <p style="margin-top: 50px"><span
                        style="border-bottom: 1px solid #000000;display: inline-block;width: 50%;"></span></p>
                <p> Testator</p>
                <p>
                    We, <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 43px;width: 18%;"></span>(Witness)
                    and <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 43px;width: 16%;"></span>(Witness)
                    have been sworn by the officer signing below, and declare to that officer on our oaths that the
                    Testator declared the instrument to be the Testator's Last Will and signed it in our presence and
                    that we each signed the instrument
                    as a witness in the presence of the Testator and of each other.</p>
                <div class="namewitnes-line">
                    <span style="float: left;width:45%">
                        <hr>
                    </span>
                    <span style="float: left;width:45%;">
                        <hr class="two">
                    </span>
                    <div style="clear: both"></div>
                    <span class="namewitword" style="float: left;width:45%;font-size:16px;">Witness #1</span>
                    <span class="signature-witness-one" style="float: left;width:45%;font-size:16px;">Witness
                        #2</span>
                    <div style="clear: both"></div>
                </div>
                <p>Acknowledged and subscribed before me, by means of the physical presence, by the Testator
                    {{ $onboardbacis->creators[0]->settlor_name ?? '' }}, who is personally known to me or who has
                    produced satisfactory proof of
                    identification, and sworn to and subscribed before me by the witnesses, <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 25px;width: 18%;"></span>,
                    (Witness) who is personally known to me or who has produced satisfactory
                    proof of identification, and <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 25px;width: 18%;"></span>,
                    (Witness) who is personally known to me or who has produced satisfactory proof of identification,
                    and subscribed
                    by me in the presence of the Testator and the subscribing witnesses, all on this date <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 25px;width: 15%;"></span>.
                </p>
                <p style="margin-bottom:0px;margin-top:30px;">Seal</p>
                <p style="margin-top:0px;">(Signature of Officer) <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 25px;width: 250px;margin-top:0px;padding-top:0px"></span>
                </p>
                <p style="margin-top: 50px"><span
                        style="border-bottom: 1px solid #000000;display: inline-block;width: 395px;"></span></p>
                <p> (Print, type, or stamp commissioned name and affix official seal)</p>



            </div>
            <!-- End Settlor 2 -->
            @if (isset($onboardbacis->creators[1]))
            <div style="page-break-after: always;"></div>
            <div style="margin-top: 5px">
                <h3 style="text-transform: uppercase"> LAST WILL AND TESTAMENT OF <span
                        style="color:  hsl(0, 0%, 0%)">{{ $onboardbacis->creators[1]->settlor_name ?? 'GRANTOR/SETLOR' }}</span>
                </h3>

                <p> I <strong>{{ $onboardbacis->creators[1]->settlor_name ?? '' }},</strong>
                    presently of <strong>{{ $onboardbacis->creators[1]->settlor_email ?? '' }}</strong>, declare that
                    this is my Last Will and Testament.</p>
                <p><strong>PRELIMINARY DECLARATIONS</strong></p>
                <p><strong><u>Prior Wills and Codicils </u></strong></p>
                <p>
                    1. I revoke all prior Wills and Codicils.
                </p>
                <p><strong><u>Marital Status </u></strong></p>
                <p>
                    @if ($onboardbacis->creators[1]->settlor_maritalStatus == 'Married')
                        2. I am married to {{ $onboardbacis->creators[1]->spouse_name ?? '' }}.
                    @else
                        2. I am not married.
                    @endif

                </p>
                <p><strong><u>Current Children </u></strong></p>
                <p>
                    @php
                    $settlor1Child = $onboardbacis->beneficiaries
                        ->filter(function ($beneficiary) {
                            return $beneficiary->relative_to_settlor == 1 &&
                                ($beneficiary->relative_which_settlor == 2 ||
                                 $beneficiary->relative_which_settlor == 'both');
                        })
                        ->count();
                @endphp
                    @if ($settlor1Child > 0)
                        3. I have the following living children:
                        <br>
                        <ul>
                            @foreach ($onboardbacis->beneficiaries as $beneficiary)
                            @if ($beneficiary->relative_to_settlor=='1')
                                @if ($beneficiary->relative_which_settlor == '2' || $beneficiary->relative_which_settlor == 'both')
                                    <li> {{ $beneficiary->beneficiary_name ?? 'CHAILD NAME' }}</li>
                                @endif
                                @endif
                            @endforeach
                        </ul>
                    @else
                        3. I have no children.
                    @endif
                </p>
                <p>4. The term 'child' or 'children' as used in this Will includes the above listed children and any
                    children of mine that are subsequently born or legally adopted.</p>
                <p><strong>EXECUTOR</strong></p>
                <p><strong><u>Definition</u></strong></p>
                <p>5. The expression 'my Executor' used throughout this Will includes either the singular or plural
                    number, or
                    the masculine or feminine gender as appropriate wherever the fact or context so requires. The term
                    'executor'
                    in this Will is synonymous with and includes the terms 'personal representative', 'executrix' and
                    'trustee'.</p>

                <p><strong><u>Appointment</u></strong></p>
                @php
                    $executors = [
                        'primary' => null,
                        'primary-address' => null,
                        'backup1' => null,
                        'backup1-address' => null,
                        'backup2' => null,
                        'backup2-address' => null,
                        'backup3' => null,
                        'backup3-address' => null,
                    ];

                    foreach ($teamExecutor as $executor) {
                        if (
                            $onboardbacis->creators[1]->id == $executor['sattlor_id'] &&
                            array_key_exists($executor['executor_backup'], $executors)
                        ) {
                            $executors[$executor['executor_backup']] = $executor['executor_name'];
                            // Check if 'executor_address' key exists before accessing it
                            if (array_key_exists('executor_address', $executor)) {
                                $executors[$executor['executor_backup'] . '-address'] = $executor['executor_address'];
                            }
                        }
                    }
                @endphp
                <p>6. I appoint <strong>{{ $executors['primary'] ?? 'None Appointed' }}</strong>, of
                    <strong>{{ $executors['primary-address'] ?? 'Nont Added' }}</strong> as the sole Executor of this
                    Will,
                    but if <strong>{{ $executors['primary'] ?? 'None Appointed' }}</strong> should predecease me, or
                    should refuse or be unable to act or continue to act as my Executor,
                    then I appoint <strong>{{ $executors['backup1'] ?? 'None Appointed' }}</strong> of
                    <strong>{{ $executors['backup1-address'] ?? 'Not Added' }}</strong> to be the sole Executor of this
                    Will in the
                    place of <strong>{{ $executors['primary'] ?? 'None Appointed' }}</strong>.</p>
                <p>7. No bond or other security of any kind will be required of any Executor appointed in this Will.
                </p>
                <p><strong><u>Powers of My Executor</u></strong></p>
                <p>8. I give and appoint to my Executor the following duties and powers with respect to my estate: </p>
                <ol type="a">
                    <li>To pay my legally enforceable debts, funeral expenses and all expenses in connection with the
                        administration of my estate and the trusts created by my Will as soon as convenient after my
                        death. If any
                        of the real property devised in my Will remains subject to a mortgage at the time of my death,
                        then I direct that the devisee taking that mortgaged property will take the property subject to
                        that mortgage
                        and that the devisee will not be entitled to have the mortgage paid out or resolved from the
                        remaining assets of the residue of my estate;
                    </li>
                    <li>To take all legal actions to have the probate of my Will completed as quickly and simply as
                        possible, and as free as possible from any court supervision, under the laws of the United
                        States Virgin Islands;</li>
                    <li>To retain, exchange, insure, repair, improve, sell or dispose of any and all personal property
                        belonging to my estate as my Executor deems advisable without liability for loss or
                        depreciation;</li>
                    <li>To invest, manage, lease, rent, exchange, mortgage, sell, dispose of or give options without
                        being limited as to term and to insure, repair, improve, or add to or otherwise deal with any
                        and all real
                        property belonging to my estate as my Executor deems advisable without liability for loss or
                        depreciation;</li>
                    <li>To purchase, maintain, convert and liquidate investments or securities, and to vote stock, or
                        exercise any option concerning any investments or securities without liability for loss;</li>
                    <li>To open or close bank accounts.</li>
                    <li>To maintain, continue, dissolve, change or sell any business which is part of my estate, or to
                        purchase any business if deemed necessary or beneficial to my estate by my Executor;</li>
                    <li>To maintain, settle, abandon, sue or defend, or otherwise deal with any lawsuits against my
                        estate;</li>
                    <li>To employ any lawyer, accountant or other professional; and </li>
                    <li>Except as otherwise provided in this Will, to act as my Trustee by holding in trust the share of
                        any minor beneficiary, and to keep such share invested, pay the income or capital or as much
                        of either or both as my Executor considers advisable for the maintenance, education, advancement
                        or benefit of such minor beneficiary and to pay or transfer the capital of such share or the
                        amount remaining of that share to such beneficiary when he or she reaches the age of
                        _____________________ years or, prior to such beneficiary reaching the age of
                        ___________________________ years,
                        to pay or transfer such share to any parent or guardian of such beneficiary subject to like
                        conditions and the receipt of any such parent or guardian discharges my Executor. </li>
                </ol>
                <p>9. The above authority and powers granted to my Executor are in addition to any powers and elective
                    rights conferred by state or federal law or by other provision of this Will and may be exercised as
                    often as required, and without application to or approval by any court.</p>
                <p><strong>DISPOSITION OF ESTATE</strong></p>
                <p><strong><u>Specific Bequests</u></strong></p>
                <p>10. Any item that fails to pass to a beneficiary will return to my estate to be included in the
                    residue of my estate. All property given under this Will is subject to any encumbrances or liens
                    attached to the property. My specific bequests are as follows: </p>

                    <p ><strong>A. Gift of Automobiles & Other Personal Property</strong></p>
                    <p>Upon my death, the Executor(s) shall distribute my automobiles and other personal property,
                        outright and free of my estate as follows:</p>
                    <table>
                        @php
                            $autoMobileCount = count($autoMobile2);

                            $autoMobileCountEmptyRowCount = max(5 - $autoMobileCount, 0);
                        @endphp
                        <tr>
                            <th>Description</th>
                            <th>Owner </th>
                            <th>Beneficiary</th>

                            <th>Contingent Beneficiary</th>
                            <th>Gift %</th>
                            <th>Terms & Conditions</th>

                        </tr>
                        @foreach ($autoMobile2 as $autoMobileAssets)
                            <tr>
                                <td>{{ $autoMobileAssets->automobile_asset_name ?? '' }}</td>
                                <td>
                                            {{ $onboardbacis->creators[1]->settlor_name ?? '' }}
                                </td>
                                <td>{{ $autoMobileAssets->automobile_asset_receiver ?? '' }}</td>

                                <td>{{ $autoMobileAssets->automobile_asset_contingent_beneficiary ?? '' }}</td>
                                <td>{{ $autoMobileAssets->automobile_asset_gift_percentage ?? '' }} %</td>
                                <td>{{ $autoMobileAssets->automobile_terms_conditions ?? '' }}</td>

                            </tr>
                        @endforeach
                        @for ($i = 0; $i < $autoMobileCountEmptyRowCount; $i++)
                            <tr>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                            </tr>
                        @endfor

                    </table>
                    <p><strong>B. Gift of Balance of Tangible Personal Property</strong></p>
                    <p>Upon my death, except as may be provided as a specific gift elsewhere in this Will,
                        the Executor(s) shall distribute, outright and free of my estate, all motor vehicles,
                        boats and personal watercraft, household goods, appliances, furniture and furnishings,
                        pictures, silverware, china, glass, books, clothing, jewellery, or other articles of
                        personal use or ornament, and other tangible personal property of a nature, use, or
                        classification similar to the foregoing as follows:</p>
                    <table>
                        @php
                            $houseHoldCount = count($houseHold2);

                            $houseHoldCountEmptyRowCount = max(5 - $houseHoldCount, 0);
                        @endphp
                        <tr>
                            <th>Description </th>
                            <th>Owner </th>
                            <th>Beneficiary</th>
                            <th>Contingent Beneficiary</th>
                            <th>Gift %</th>
                            <th>Terms & Conditions</th>

                        </tr>
                        @foreach ($houseHold2 as $houseAsset)
                            <tr>
                                <td>{{ $houseAsset->household_asset_name }}</td>
                                <td>
                                    {{ $onboardbacis->creators[1]->settlor_name ?? '' }}

                                </td>
                                <td>{{ $houseAsset->household_asset_receiver ?? '' }}</td>


                                <td>{{ $houseAsset->household_asset_contigent_beneficiary }}</td>


                                <td>{{ $houseAsset->household_asset_gift_percentage ?? '' }} %</td>
                                <td>{{ $houseAsset->household_terms_conditions ?? '' }}</td>

                            </tr>
                        @endforeach
                        @for ($i = 0; $i < $houseHoldCountEmptyRowCount; $i++)
                            <tr>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                            </tr>
                        @endfor
                    </table>
                    <p><strong>C. Gift of Real Estate</strong></p>
                    <p>Upon my death, the following real property and related improvements shall be distributed,
                        outright and free of my estate as follows:</p>
                    <table>
                        @php
                            $realEstateAssetsCount = count($realEstateAssets2);

                            $realEstateAssetsCountEmptyRowCount = max(5 - $realEstateAssetsCount, 0);
                        @endphp
                        <tr>
                            <th>Property Address</th>
                            <th>Beneficiary</th>
                            <th>Contingent Beneficiary</th>
                            <th> Gift %</th>
                            <th>Terms & Conditions</th>
                        </tr>
                        @foreach ($realEstateAssets2 as $realEstateAsset)
                            <tr>
                                <td>{{ $realEstateAsset->asset_realestate_address ?? '' }}</td>
                                <td>{{ $realEstateAsset->getRealEstate->realestate_reveiver_name ?? '' }}</td>
                                <td>{{ $realEstateAsset->getRealEstate->realestate_contingent_beneficiary ?? '' }}</td>
                                <td>{{ $realEstateAsset->getRealEstate->realestate_gift_percentage ?? '' }}</td>
                                <td>{{ $realEstateAsset->getRealEstate->realestate_terms_conditions ?? '' }}</td>
                            </tr>
                        @endforeach
                        @for ($i = 0; $i < $realEstateAssetsCountEmptyRowCount; $i++)
                            <tr>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                            </tr>
                        @endfor
                    </table>
                    <p><strong>D. Gift of Financial Accounts </strong></p>
                    <p>Upon my death, the Executor(s) shall distribute, outright and free of my estate, financial
                        accounts as follows:</p>
                    <table>
                        @php
                            $financialAssetsCount = count($financialAssets2);

                            $financialAssetsCountEmptyRowCount = max(5 - $financialAssetsCount, 0);
                        @endphp
                        <tr>
                            <th>Financial Institution</th>
                            <th>Account #</th>
                            <th>Beneficiary</th>
                            <th>Contingent Beneficiary</th>
                            <th>Gift %</th>
                            <th>Terms & Conditions</th>
                        </tr>
                        @foreach ($financialAssets2 as $financialAsset)
                            <tr>
                                <td>{{ $financialAsset->financial_institute_name ?? '' }}</td>
                                <td>{{ $financialAsset->financial_account_number ?? '' }}</td>
                                <td>{{ $financialAsset->getFinancialInstitute->financial_assets_receiver ?? '' }}</td>
                                <td>{{ $financialAsset->getFinancialInstitute->financial_contigent_beneficiary ?? '' }}
                                </td>
                                <td>{{ $financialAsset->getFinancialInstitute->financial_gift_percentage ?? '' }}</td>
                                <td>{{ $financialAsset->getFinancialInstitute->financial_terms_conditions ?? '' }}</td>
                            </tr>
                        @endforeach
                        @for ($i = 0; $i < $financialAssetsCountEmptyRowCount; $i++)
                            <tr>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                            </tr>
                        @endfor
                    </table>
                    <p><strong>E. Gift of Life Insurance </strong></p>
                    <p>Upon my death, the Executor(s) shall distribute proceeds of my life insurance after settlement of
                        liabilities, outright and free of my estate as follows:</p>
                    <table>
                        @php
                            $lifeInsuranceAssetsCount = count($lifeInsuranceAssets2);

                            $lifeInsuranceAssetsCountEmptyRowCount = max(5 - $lifeInsuranceAssetsCount, 0);
                        @endphp
                        <tr>
                            <th>Insurance Company</th>
                            <th>Policy #</th>
                            <th>Beneficiary</th>
                            <th>Contingent Beneficiary</th>
                            <th>Gift % </th>
                            <th>Terms & Conditions</th>
                        </tr>
                        @foreach ($lifeInsuranceAssets2 as $lifeInsuranceAsset)
                            <tr>
                                <td>{{ $lifeInsuranceAsset->insurance_company_name ?? '' }}</td>
                                <td>{{ $lifeInsuranceAsset->insurance_policy_number ?? '' }}</td>
                                <td>{{ $lifeInsuranceAsset->getLifeInsurance->life_insurance_receiver ?? '' }}</td>
                                <td>{{ $lifeInsuranceAsset->getLifeInsurance->insurance_contingent_beneficiary ?? '' }}
                                </td>
                                <td>{{ $lifeInsuranceAsset->getLifeInsurance->insurance_gift_percentage ?? '' }}</td>
                                <td>{{ $lifeInsuranceAsset->getLifeInsurance->insurance_terms_conditions ?? '' }}</td>
                            </tr>
                        @endforeach
                        @for ($i = 0; $i < $lifeInsuranceAssetsCountEmptyRowCount; $i++)
                            <tr>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                            </tr>
                        @endfor
                    </table>
                    <p><strong>F. Gift of Business Interest(s) </strong></p>
                    <p>Upon my death, the Executor(s) shall distribute the ownership of my business interests, outright
                        and free of my estate as follows:</p>
                    <table>
                        @php
                            $lbusinessAssetsCount = count($businessAssets2);

                            $lbusinessAssetsCountEmptyRowCount = max(5 - $lbusinessAssetsCount, 0);
                        @endphp
                        <tr>
                            <th>Business Name</th>
                            <th>% Ownership</th>
                            <th>Beneficiary</th>
                            <th>Contingent Beneficiary</th>
                            <th> Gift % </th>
                            <th>Terms & Conditions</th>
                        </tr>
                        @foreach ($businessAssets2 as $businessAsset)
                            <tr>
                                <td>{{ $businessAsset->asset_business_name ?? '' }}</td>
                                <td>{{ $businessAsset->asset_business_ownership ?? '' }}%</td>
                                <td>{{ $businessAsset->getBusiness->business_receiver_name ?? '' }}</td>
                                <td>{{ $businessAsset->getBusiness->business_contingent_beneficiary ?? '' }}</td>
                                <td>{{ $businessAsset->getBusiness->business_gift_percentage ?? '' }}</td>
                                <td>{{ $businessAsset->getBusiness->business_terms_conditions ?? '' }}</td>
                            </tr>
                        @endforeach
                        @for ($i = 0; $i < $lbusinessAssetsCountEmptyRowCount; $i++)
                            <tr>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                                <td style="height: 15px"></td>
                            </tr>
                        @endfor
                    </table>
                <p><strong><u>Distribution of Residue</u></strong></p>
                <p>11. Beneficiaries of my estate residue will receive and share all of my property and assets not
                    specifically bequeathed or otherwise required for the payment of any debts owed, including but not
                    limited to,
                    expenses associated with the probate of my Will, the payment of taxes, funeral expenses or any other
                    expense
                    resulting from the administration of my Will. The entire estate residue is to be divided between my
                    designated
                    beneficiaries with the beneficiaries receiving a share of the entire estate residue. All property
                    given under
                    this Will is subject to any encumbrances or liens attached to the property. </p>
                <p>
                <p>12. The entire residue of my estate will be transferred to:</p>
                <ul>
                    @foreach ($onboardbacis->beneficiaries as $beneficiary)
                    @if ($beneficiary->relative_which_settlor == '2' || $beneficiary->relative_which_settlor == 'both')
                    <li> {{ $beneficiary->beneficiary_name ?? 'Beneficiary Name' }}</li>
                @endif
                    @endforeach
                </ul>
                <p>for their own use absolutely. </p>
                <p>13. If my beneficiary(ies) is(are) not living at my death, I direct my Executor to divide the residue
                    of
                    my estate into as many equal shares as there shall be children of mine then alive at my death,
                    subject
                    to the provisions hereinafter specified and to pay and transfer one such share to each of those
                    surviving
                    children. If any child of mine shall die before becoming entitled, in accordance with the terms of
                    this
                    Will, to receive the whole of his or her share of my estate, but such child has a child or children
                    which survive me, that child of mine shall be deemed to have survived me for the purposes of this
                    division
                    and the share of that child of mine or the amount remaining thereof shall be distributed according
                    to
                    the provisions hereinafter provided. </p>
                <p>14. If any child of mine shall die before becoming entitled in accordance with the terms of this
                    Will, to receive
                    the whole of his or her share of my estate, I direct that such share or the amount remaining of that
                    share
                    will be divided and transferred in equal shares to each of the surviving children of that deceased
                    child
                    of mine. And if any of such children of my deceased child dies before receiving the whole of his or
                    her
                    share of my estate, that share or the amount remaining thereof will be divided in equal shares
                    amongst
                    the surviving children of that child of mine. But if that deceased child of mine leaves no surviving
                    children, then that share or the amount remaining of that share will be divided amongst my surviving
                    children in equal shares. </p>
                <p><strong><u>Descendants Fail To Survive</u></strong></p>
                <p>15. Should my Beneficiary(ies) predecease me, and should I leave no children, child, grandchildren or
                    grandchild surviving me, or should they all die before becoming entitled to receive the whole of
                    their
                    share of my estate, then I direct my Executor to divide any remaining residue of my estate into one
                    hundred (100) equal shares and to pay and transfer such shares as follows: </p>
                <ul>
                    @foreach ($onboardbacis->beneficiaries2 as $beneficiary)
                    @if ($beneficiary->relative_which_settlor == '2' || $beneficiary->relative_which_settlor == 'both')
                    <li> {{ $beneficiary->beneficiary_name ?? 'Beneficiary Name' }}</li>
                @endif
                    @endforeach
                </ul>
                <p><strong>CHILDREN</strong></p>
                <p><strong><u>Guardian for Minors and Dependents</u></strong></p>
                <p>If my spouse or co-parent does not survive me, or is incapacitated, and there is/are any minor
                    child(ren)
                    of mine who have not attained the legal age of majority or any other dependents of mine, I then
                    appoint the following
                    named individuals in the order listed to act as Guardian for each of my children who may be legally
                    incapacitated or
                    under the age of majority. If no person is listed below, then this provision shall not apply to my
                    estate.</p>
                <p style="margin-bottom: 2px;">First Appointed Guardian: <span style="padding-left: 36px;">
                        @foreach ($teamGardian as $gardian)
                            @if ($gardian['guardian_backup'] === 'primary')
                                <strong> {{ $gardian['guardian_name'] }}</strong>
                            @endif
                        @endforeach
                    </span>
                </p>
                <p style="margin-bottom: 2px; margin-top: 4px;">Second Appointed Guardian: <span
                        style="padding-left: 22px;">
                        @foreach ($teamGardian as $gardian)
                            @if ($gardian['guardian_backup'] === 'backup1')
                                <strong>{{ $gardian['guardian_name'] }}</strong>
                            @endif
                        @endforeach
                    </span></p>

                {{-- <p style="margin-bottom: 2px; margin-top: 4px;">Third Appointed Guardian: <span
                        style="padding-left: 31px;">
                        @foreach ($teamGardian as $gardian)
                            @if ($gardian['guardian_backup'] === 'backup2')
                                <strong> {{ $gardian['guardian_name'] }}</strong>
                            @endif
                        @endforeach
                    </span></p> --}}


                {{-- <p style=" margin-top: 4px;">Fourth Appointed Guardian:
                    <span style="padding-left: 25px;">
                        @foreach ($teamGardian as $gardian)
                            @if ($gardian['guardian_backup'] === 'backup3')
                                <strong>{{ $gardian['guardian_name'] }}</strong>
                            @endif
                        @endforeach

                    </span>
                </p> --}}
                <p>No Guardian named herein shall be required to file or furnish any bond,
                    surety, or other security in any jurisdiction. As used herein, a
                    person who is "incapacitated" shall mean a person who is or becomes
                    impaired by reason of mental illness or deficiency, physical illness,
                    or disability, mental or physical infirmities accompanying advanced age,
                    chronic drug abuse or chronic intoxication, or other cause to the extent
                    of lacking sufficient understanding or capacity to make or communicate reasonable decisions. </p>
                <p><strong>TESTAMENTARY TRUST</strong></p>
                <p><strong><u>Testamentary Trust For Minor Beneficiaries</u></strong></p>
                <p>17. It is my intent to create a testamentary trust (the "Testamentary Trust") for each minor
                    beneficiary named in this Will.
                    I name my Executor(s) as trustee (the "Trustee") of any and all Testamentary Trusts required in this
                    Will. Any assets bequeathed, transferred, or gifted to a minor beneficiary
                    named in this Will are to be held in a separate trust by the Trustee until that minor beneficiary
                    reaches the designated age. Any property left by
                    me to any minor beneficiary in this Will shall be given to my Executor(s) to be managed until that
                    minor beneficiary reaches the age of ______________. </p>
                <p><strong><u>Trust Administration</u></strong></p>
                <p>18. he Trustee shall manage the Testamentary Trust as follows: </p>
                <ol type="a">
                    <li>The assets and property will be managed for the benefit of the minor until the minor reaches the
                        age set by me for final distribution; </li>
                    <li>Upon the minor reaching the age set by me for final distribution, all property and assets
                        remaining in the trust will be transferred to the minor beneficiary as quickly as possible; and
                    </li>
                    <li>Until the minor beneficiary reaches the age set by me for final distribution, my Trustee will
                        keep the assets of the trust invested and pay the
                        whole or such part of the net income derived therefrom and any amount or amounts out of
                        the capital that my Trustee may deem advisable to or for the support, health, maintenance,
                        education, or benefit of that minor beneficiary. </li>
                </ol>
                <p>19. The Trustee may, in the Trustee's discretion, invest and reinvest trust funds in any kind of real
                    or personal property and
                    any kind of investment, provided that the Trustee acts with the care, skill, prudence and diligence,
                    considering all financial
                    and economic considerations, that a prudent person acting in a similar capacity and familiar with
                    such matters would use. </p>
                <p>20.No bond or other security of any kind will be required of any Trustee appointed in this Will. </p>
                <p><strong><u>Trust Termination</u></strong></p>
                <p>21. The Testamentary Trust will end after any of the following: </p>
                <ol type="a">
                    <li>The minor beneficiary reaching the age set by me for final distribution; </li>
                    <li>The minor beneficiary dies; or </li>
                    <li>The assets of the trust are exhausted through distributions. </li>
                </ol>
                <p><strong><u>General Trust Provisions</u></strong></p>
                <p>22. The expression 'my Trustee' used throughout this Will includes either the singular or plural
                    number, or the masculine or
                    feminine gender as appropriate wherever the fact or context so requires. </p>
                <div style="page-break-after: always;"></div>
                <p><strong><u>Powers of Trustee</u></strong></p>
                <p>To carry out the terms of my Will, I give my Trustee the following powers to be used in his or her
                    discretion at any time in the management of a trust created hereunder, namely:</p>
                <ol type="a">
                    <li>The power to make such expenditures as are necessary to carry out the purpose of the trust;
                    </li>
                    <li>Subject to my express direction to the contrary, the power to sell, call in and convert into
                        money any trust property, including real property, that my Trustee in his or her discretion
                        deems advisable; </li>
                    <li>Subject to my express direction to the contrary, the power to mortgage trust property where my
                        Trustee considers it advisable to do so; </li>
                    <li>Subject to my express direction to the contrary, the power to borrow money where my Trustee
                        considers it advisable to do so; </li>
                    <li>Subject to my express direction to the contrary, the power to lend money to the trust
                        beneficiary if my Trustee considers it is in the best interest of the beneficiary to do so;
                    </li>
                    <li>To make expenditures for the purpose of repairing, improving and rebuilding any property; </li>
                    <li>To exercise all rights and options of an owner of any securities held in trust; </li>
                    <li>To lease trust property, including real estate, without being limited as to term; </li>
                    <li>To make investments he or she considers advisable, without being limited to those investments
                        authorized by law for trustees; </li>
                    <li>To receive additional property from any source and in any form of ownership; </li>
                    <li>Instead of acting personally, to employ and pay any other person or persons, including a body
                        corporate, to transact any business or to do any act of any nature in relation to a trust
                        created under my Will
                        including the receipt and payment of money, without being liable for any loss incurred. And I
                        authorize my Trustee to appoint from time to time upon such terms as he or she may think fit any
                        person or persons,
                        including a body corporate, for the purpose of exercising any powers herein expressly or
                        impliedly given to my Trustee with respect to any property belonging to the trust; </li>
                    <li>Without the consent of any persons interested in trusts established hereunder, to compromise,
                        settle or waive any claim or claims at any time due to or by the trust in such manner and to
                        such extent as my
                        Trustee considers to be in the best interest of the trust beneficiary, and to make an agreement
                        with any other person, persons or corporation in respect thereof, which shall be binding upon
                        such beneficiary; </li>
                    <li>To make or not make any election, determination, designation or allocation required or permitted
                        to be made by my Trustee (either alone or jointly with others) under any of the provisions of
                        any local, state,
                        federal, or other taxing statute, in such manner as my Trustee, in his or her absolute
                        discretion, deems advisable, and each such election, determination, designation or allocation
                        when so made shall be final
                        and binding upon all persons concerned; </li>
                    <li>To pay himself or herself a reasonable compensation out of the trust assets; and </li>
                    <li>To employ and rely on the advice given by any attorney, accountant, investment advisor, or other
                        agent to assist the Trustee in the administration of this trust and to compensate them from the
                        trust assets. </li>
                </ol>
                <p>The above authority and powers granted to my Trustee are in addition to any powers and elective
                    rights conferred by statute or federal law or by other provision of this Will and may be exercised
                    as often as required, and without
                    application to or approval by any court.</p>
                <p><strong><u>Other Provisions</u></strong></p>
                <ol type="a">
                    <li>Subject to the terms of this Will, I direct that my Trustee will not be liable for any loss to
                        my estate or to any beneficiary resulting from the exercise by him or her in good faith of any
                        discretion given him or her in this Will; </li>
                    <li>Any trust created in this Will shall be administered as independently of court supervision as
                        possible under the laws of the State having jurisdiction over the trust; and </li>
                    <li>If any trust condition is held invalid, it will not affect other provisions that can be given
                        effect without the invalid provision. </li>
                </ol>
                <p><strong>GENERAL PROVISIONS</strong></p>
                <p><strong><u>Individuals Omitted From Bequests</u></strong></p>
                <p>23. If I have omitted to leave property in this Will to one or more of my heirs as named above or
                    have provided them with zero shares of a bequest, the failure to do so is intentional. </p>
                <p><strong><u>Insufficient Estate</u></strong></p>
                <p>24. If the value of my estate is insufficient to fulfill all of the bequests described in this Will
                    then I give my Executor full authority to decrease each bequest by a proportionate amount. </p>

                <p><strong><u>No Contest Provision</u></strong></p>
                <p>25. If any beneficiary under this Will contests in any court any of the provisions of this Will, then
                    each and all such persons shall not be entitled to any devises, legacies, bequests, or benefits
                    under this Will or any codicil hereto, and such interest or share in my estate shall be disposed of
                    as if that contesting beneficiary had not survived me. </p>
                <p><strong><u>Severability</u></strong></p>
                <p>26. If any provisions of this Will are deemed unenforceable, the remaining provisions will remain in
                    full force and effect. </p>
                <p><strong><u>Additional Clauses</u></strong></p>
                <p>IN WITNESS WHEREOF, I have signed my name on this date, <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 43px;width: 13%;"></span>,
                    at <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 43px;width: 20%;"></span>,
                    United States Virgin Islands, declaring and publishing this instrument as my Last Will, in the
                    presence of the undersigned witnesses, who witnessed and subscribed this Last Will at my request,
                    and in my presence. </p>
                <p style="margin-top: 50px"><span
                        style="border-bottom: 1px solid #000000;display: inline-block;width: 50%;"></span></p>
                <p> {{ $onboardbacis->creators[1]->settlor_name ?? '' }} (Testator) Signature</p>
                <p>SIGNED AND DECLARED by {{ $onboardbacis->creators[1]->settlor_name ?? '' }} on this date <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 43px;width: 13%;"></span>
                    to be the Testator's Last Will, in our presence,
                    at <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 43px;width: 20%;"></span>,
                    United States Virgin Islands, who at the Testator's request and in the presence of
                    the Testator and of each other, all being present at the same time, have signed our names as
                    witnesses.</p>

                <div class="namewitnes-line">
                    <span style="float: left;width:45%">
                        <hr>
                    </span>
                    <span style="float: left;width:45%;">
                        <hr class="two">
                    </span>
                    <div style="clear: both"></div>
                    <span class="namewitword" style="float: left;width:45%;font-size:16px;">Witness #1
                        Signature</span>
                    <span class="signature-witness-one" style="float: left;width:45%;font-size:16px;">Witness #2
                        Signature</span>
                    <div style="clear: both"></div>
                </div>
                <div class="namewitnes-line">
                    <span style="float: left;width:45%">
                        <hr>
                    </span>
                    <span style="float: left;width:45%;">
                        <hr class="two">
                    </span>
                    <div style="clear: both"></div>
                    <span class="namewitword" style="float: left;width:45%;font-size:16px;">Witness #1 Name (Please
                        Print)</span>
                    <span class="signature-witness-one" style="float: left;width:45%;font-size:16px;">Witness #2 Name
                        (Please Print)</span>
                    <div style="clear: both"></div>
                </div>
                <div class="namewitnes-line">
                    <span style="float: left;width:45%">
                        <hr>
                    </span>
                    <span style="float: left;width:45%;">
                        <hr class="two">
                    </span>
                    <div style="clear: both"></div>
                    <span class="namewitword" style="float: left;width:45%;font-size:16px;">Witness #1 Street
                        Address</span>
                    <span class="signature-witness-one" style="float: left;width:45%;font-size:16px;">Witness #2
                        Street Address</span>
                    <div style="clear: both"></div>
                </div>
                <div class="namewitnes-line">
                    <span style="float: left;width:45%">
                        <hr>
                    </span>
                    <span style="float: left;width:45%;">
                        <hr class="two">
                    </span>
                    <div style="clear: both"></div>
                    <span class="namewitword" style="float: left;width:45%;font-size:16px;">Witness #1
                        City/State</span>
                    <span class="signature-witness-one" style="float: left;width:45%;font-size:16px;">Witness #2
                        City/State</span>
                    <div style="clear: both"></div>
                </div>
                <div style="page-break-after: always;"></div>
                <p><strong><u>AFFIDAVIT</u></strong></p>
                <p>THE UNITED STATES VIRGIN ISLANDS</p>
                <p>I, <strong>{{ $onboardbacis->creators[1]->settlor_name ?? '' }}</strong>, declare to the person
                    taking my acknowledgment of this instrument, and to the subscribing witnesses, that I signed this
                    instrument as my Last Will.</p>
                <p style="margin-top: 50px"><span
                        style="border-bottom: 1px solid #000000;display: inline-block;width: 50%;"></span></p>
                <p> Testator</p>
                <p>
                    We, <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 43px;width: 18%;"></span>(Witness)
                    and <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 43px;width: 16%;"></span>(Witness)
                    have been sworn by the officer signing below, and declare to that officer on our oaths that the
                    Testator declared the instrument to be the Testator's Last Will and signed it in our presence and
                    that we each signed the instrument
                    as a witness in the presence of the Testator and of each other.</p>
                <div class="namewitnes-line">
                    <span style="float: left;width:45%">
                        <hr>
                    </span>
                    <span style="float: left;width:45%;">
                        <hr class="two">
                    </span>
                    <div style="clear: both"></div>
                    <span class="namewitword" style="float: left;width:45%;font-size:16px;">Witness #1</span>
                    <span class="signature-witness-one" style="float: left;width:45%;font-size:16px;">Witness
                        #2</span>
                    <div style="clear: both"></div>
                </div>
                <p>Acknowledged and subscribed before me, by means of the physical presence, by the Testator
                    {{ $onboardbacis->creators[1]->settlor_name ?? '' }}, who is personally known to me or who has
                    produced satisfactory proof of
                    identification, and sworn to and subscribed before me by the witnesses, <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 25px;width: 18%;"></span>,
                    (Witness) who is personally known to me or who has produced satisfactory
                    proof of identification, and <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 25px;width: 18%;"></span>,
                    (Witness) who is personally known to me or who has produced satisfactory proof of identification,
                    and subscribed
                    by me in the presence of the Testator and the subscribing witnesses, all on this date <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 25px;width: 15%;"></span>.
                </p>
                <p style="margin-bottom:0px;margin-top:30px;">Seal</p>
                <p style="margin-top:0px;">(Signature of Officer) <span
                        style="border-bottom: 1px solid #000000;display: inline-block;margin-top: 25px;width: 250px;margin-top:0px;padding-top:0px"></span>
                </p>
                <p style="margin-top: 50px"><span
                        style="border-bottom: 1px solid #000000;display: inline-block;width: 395px;"></span></p>
                <p> (Print, type, or stamp commissioned name and affix official seal)</p>
            </div>
            @endif
        </div>
    </div>
</body>

</html>
