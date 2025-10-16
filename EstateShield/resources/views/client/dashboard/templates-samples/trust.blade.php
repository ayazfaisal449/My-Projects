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
            margin: 0 auto;
            padding: 10px;
            background-color: #fff;
            font-family: 'Times New Roman';
            font-size: 16px !important;
            line-height: 1.6;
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
            margin-left: 100px;
            color: #000000;
            margin-left: 35%;
        }

        h2, h3{
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            /* margin-left: 100px; */
            color: #000000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            font-size: 16px;
            border: 1px solid #ccc !important;
            padding: 2px 2px;
            text-align: left;
        }



        td {
            color: #000000
        }

        .lineone {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 100%;
            /* Adjust the width as needed */
            margin-top: 60px;
            /* Adjust the margin as needed */
        }

        .linetwo {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 100%;
            /* Adjust the width as needed */
            margin-top: 60px;
            /* Adjust the margin as needed */
        }


        #witnes {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 20%;
            /* Adjust the width as needed */
            margin-top: 43px;
            /* Adjust the margin as needed */

        }

        .linethree {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 100%;
            /* Adjust the width as needed */
            margin-top: 60px;
            /* Adjust the margin as needed */
        }

        #signed {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 29.5%;
            /* Adjust the width as needed */
            margin-top: 43px;
            /* Adjust the margin as needed */
        }

        #signed-two {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 30%;
            /* Adjust the width as needed */
            margin-top: 43px;
            /* Adjust the margin as needed */

        }

        #settlor {
            /* color: #000000; */
            /* margin-left: 6%; */
            padding-top: 3%;
        }

        #settlor2 {

            /* color: #000000; */
            /* margin-left: 6%; */
        }

        #line-last {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 30%;
            /* Adjust the width as needed */
            margin-top: 43px;
            /* Adjust the margin as needed */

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
    <title> MyEstateShield – USVI Wills & Trusts</title>
</head>

<body>
    <div class="trust-page">
        <h1 style="text-align: center; margin-left: 0px;">SCHEDULE OF TRUST ASSETS</h1>
        <h1 style="text-align: center; margin-left: 0px;text-transform:uppercase">Incorporated by reference into the <strong>{{ $onboardbacis->trust_name ?? '' }} </strong></h1>

        <p>The undersigned Settlor(s) herein confirm(s) that the following property is conveyed and transferred to the above-named Revocable Living Trust,
            as of the date given.</p>
        <p ><strong> REAL ESTATE:</strong></p>
        @php
        $realEstateCount = count($realEstateTrustAssets);
        $realEstateCountEmptyRowCount = max(5 - $realEstateCount, 0);
        $businessEstateCount = count($businessTrustAssets);
        $businessEstateCountEmptyRowCount = max(5 - $businessEstateCount, 0);
        $financialEstateCount = count($financialTrustAssets);
        $financialEstateCountEmptyRowCount = max(10 - $financialEstateCount, 0);
        $lifeInsuranceEstateCount = count($lifeInsuranceTrustAssets);
        $lifeInsuranceEstateCountEmptyRowCount = max(5 - $lifeInsuranceEstateCount, 0);
      @endphp

        <table>
            <tr>
                <th style="padding: 3px;width:30%;">Property Address</th>
                <th style="padding: 3px;width:25%;">Owner</th>
                <th style="padding: 3px;">Property ID Number</th>
            </tr>

            @foreach ($realEstateTrustAssets as $realestate)
            <tr>
                <td>{{ $realestate->asset_realestate_address ?? '' }}</td>
                <td>
                    @if ($realestate->realestate_entity_owned == 1)
                    {{ $onboardbacis?->creators[0]?->settlor_name ??'' }}
                    @elseif ($realestate->realestate_entity_owned == 2)
                        {{ $onboardbacis?->creators[1]?->settlor_name ??'' }}
                     @elseif ($realestate->realestate_entity_owned == 'both')
                     {{ $onboardbacis?->creators[0]?->settlor_name ??'' }} & {{ $onboardbacis?->creators[1]?->settlor_name ??'' }}
                    @else
                    --
                    @endif

                </td>
                <td>{{ $realestate->realestate_id_number?? '' }}</td>
            </tr>
            @endforeach
            @for ($i = 0; $i < $realEstateCountEmptyRowCount; $i++)
                <tr>
                    <td style="height: 21px"></td>
                    <td style="height: 21px"></td>
                    <td style="height: 21px"></td>
                </tr>
            @endfor
        </table>

        <p> <strong>BUSINESS INTERESTS:</strong> </p>

        <table>
            <tr>
                <th style="padding: 3px;width:30%;">Name of Business</th>

                <th style="padding: 3px;width:25%;">Owner</th>
                <th style="padding: 3px;">Ownership % </th>
            </tr>
            @foreach ($businessTrustAssets as $basset)
            <tr>
                <td>{{ $basset->asset_business_name ?? '' }}</td>
                <td>

                    @if ($basset->business_entity_owns == 1)
                    {{ $onboardbacis?->creators[0]?->settlor_name ??'' }}
                    @elseif ($basset->business_entity_owns == 2)
                        {{ $onboardbacis?->creators[1]?->settlor_name ??'' }}
                     @elseif ($basset->business_entity_owns == 'both')
                     {{ $onboardbacis?->creators[0]?->settlor_name ??'' }} & {{ $onboardbacis?->creators[1]?->settlor_name ??'' }}
                    @else
                    --
                    @endif
                </td>
                <td>{{ $basset->asset_business_ownership ?? '' }}%</td>
            </tr>
            @endforeach
            @for ($i = 0; $i < $businessEstateCountEmptyRowCount; $i++)
            <tr>
                <td style="height: 21px"></td>
                <td style="height: 21px"></td>
                <td style="height: 21px"></td>
            </tr>
        @endfor
        </table>
        <div style="page-break-after: always;"></div>
        <p><strong>FINANCIAL ASSETS:</strong></p>
        <table>
            <tr>
                <th style="padding: 3px;width:30%;">Financial Institution</th>
                <th style="padding: 3px;width:25%;">Account Number</th>
                <th style="padding: 3px;width:25%;">Owner</th>
                <th style="padding: 3px;">Beneficiary</th>

            </tr>
            @foreach ($financialTrustAssets as $funancial)
            <tr>
                <td>{{ $funancial->financial_institute_name ?? '' }}</td>
                <td>{{ $funancial->financial_account_number ?? '' }}</td>
                <td>
                    @if ($funancial->financial_entity_owns == 1)
                    {{ $onboardbacis?->creators[0]?->settlor_name ??'' }}
                    @elseif ($funancial->financial_entity_owns == 2)
                        {{ $onboardbacis?->creators[1]?->settlor_name ??'' }}
                     @elseif ($funancial->financial_entity_owns == 'both')
                     {{ $onboardbacis?->creators[0]?->settlor_name ??'' }} & {{ $onboardbacis?->creators[1]?->settlor_name ??'' }}
                    @else
                    --
                    @endif
                </td>
                <td>{{ $funancial->financial_account_beneficiary ?? '' }}</td>
            </tr>

            @endforeach
            @for ($i = 0; $i < $financialEstateCountEmptyRowCount; $i++)
            <tr>
                <td style="height: 21px"></td>
                <td style="height: 21px"></td>
                <td style="height: 21px"></td>
                <td style="height: 21px"></td>
            </tr>
            @endfor
        </table>

        <p><strong style="text-transform:u">LIFE INSURANCE:</strong></p>


        <table>

            <tr>
                <th style="padding: 3px;width:30%;">Insurance Company </th>
                <th style="padding: 3px;width:25%;">Policy Number</th>
                <th style="padding: 3px;width:25%;">Owner</th>
                <th style="padding: 3px;">Insured</th>
            </tr>
            @foreach ($lifeInsuranceTrustAssets as $insuranceassets)

            <tr>
                <td>{{$insuranceassets->insurance_company_name??''}}</td>
                <td> {{$insuranceassets->insurance_policy_number??''}}</td>
                <td>
                    @if ($insuranceassets->insurance_entity_owns == 1)
                    {{ $onboardbacis?->creators[0]?->settlor_name ??'' }}
                    @elseif ($insuranceassets->insurance_entity_owns == 2)
                        {{ $onboardbacis?->creators[1]?->settlor_name ??'' }}
                     @elseif ($insuranceassets->insurance_entity_owns == 'both')
                     {{ $onboardbacis?->creators[0]?->settlor_name ??'' }} & {{ $onboardbacis?->creators[1]?->settlor_name ??'' }}
                    @else
                    --
                    @endif
                </td>
                <td>{{$insuranceassets->insurance_insured_person??''}}</td>
            </tr>
              @endforeach
              @for ($i = 0; $i < $lifeInsuranceEstateCountEmptyRowCount; $i++)
              <tr>
                  <td style="height: 21px"></td>
                  <td style="height: 21px"></td>
                  <td style="height: 21px"></td>
                  <td style="height: 21px"></td>
              </tr>
              @endfor
        </table>

        <div style="page-break-after: always;"></div>

        <p style="padding:2px;">It is our/my intent that all of the above properties, real, personal and/or mixed, be transferred into our/my Revocable Living
            Trust as of this date. WITNESS our/my signature on this date:<span id="witnes" style="width: 115px;margin-top:15px;"></span>
        </p>
          <h3 style=" margin-top: 43px;margin-bottom: 0px;">SIGNATURES & NOTARY ACKNOWLEDGEMENT</h3>

        <p>
            On this day <span id="line-last" style="width: 80px; margin-top: 15px;"></span> before me, personally appeared
            <strong style="color: #000000">{{ $onboardbacis->creators[0]->settlor_name ?? '' }}</strong> and <strong style="color: #000000">
            @if (count($onboardbacis->creators) > 1)
                {{ $onboardbacis->creators[1]->settlor_name ?? 'SETTLOR #2' }}
            @endif
        </strong> known to me (or satisfactorily proven) to be the person whose name is subscribed to the instrument herein and acknowledged that
        he/she executed the same for the uses and purposes therein contained.
        </p>
        <p><strong>Signed <span id="signed" style="width:543px;"></span> </strong> </p>

        <p><strong id="settlor">{{ $onboardbacis->creators[0]->settlor_name ?? '' }}</strong></p>

            <br><span><strong>Signed</strong>
                <span id="signed-two"  style="width:543px;"></span></span> <br> <span>
                    @if (count($onboardbacis->creators) > 1) <p id="settlor2"><strong >

                    {{ $onboardbacis->creators[1]->settlor_name ?? 'SETTLOR #2' }}

                </strong></p>
                @endif
            </span>

        <p style="margin-top: 23px;"> IN WITNESS WHEREOF I hereunto set my hand and official seal.</p>
        <p>UNITED STATES VIRGIN ISLANDS</p>
        <p style="margin-top: 10px;"> <span>JUDICIAL DIVISION OF </span> <span
                id="signed-two" style="margin-top: 5px;width:418px"></span> </p>
                <p>The foregoing instrument was acknowledged before me on this date <span
                id="signed-two" style="margin-top: 20px;"></span> by the above signed person(s).</p>
        <p style="margin-top: 10px; width: 140%;"></span> <span id="signed-two" style="width: 593px;margin-top:35px;"></span></p>
        <p></span>Notary Public in and for the United States Virgin Islands</p>
        <p style="margin-top: 23px;"></span>My commission expires: <span id="signed-two" style="margin-top: 10px;width:432px;"></span></p>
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
