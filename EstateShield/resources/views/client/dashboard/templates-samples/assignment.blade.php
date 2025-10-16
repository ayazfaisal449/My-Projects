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
            margin-inline: 0.8cm;
            background-color: #fff;
            text-align: justify;
            /*  border: 1px solid #ccc;*/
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

        h3 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            /* margin-left: 100px; */
            color: #000000;
            text-align: center;
            /* margin-left: 35%; */
        }

        .lineone {
            border: none;
            display: inline-block;
            width: 100%;
            /* Adjust the width as needed */
            margin-top: 30px;
            /* Adjust the margin as needed */
        }

        #dateline {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 10%;
            /* Adjust the width as needed */
            margin-top: 20px;
        }

        #sigdate {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 25%;
            /* Adjust the width as needed */
            margin-top: 18px;

        }

        #signature {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 22.5%;
            /* Adjust the width as needed */
            margin-top: 18px;
            /* margin-left: 30%; */
        }

        #day {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 25%;
            /* Adjust the width as needed */
            margin-top: 15px;

        }

        /* #setlor {
            color: #000000;
            margin-left: 4%;
        } */


        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            font-size: 16px;
            border: 1px solid #000;
            padding: 2px;
            text-align: left;

        }


        tr {
            color: #000000;
        }

        /* td {
            color: #000000
        } */

        p {
            font-size: 16px;
            line-height: 1.6;
            color: #000000;
            text-align: justify;
            /* margin-top: 20px;
            padding: 10px; */
        }
        h5,h6{
            font-size: 16px;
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

        strong {
            font-size: 16px;
        }
        ul li{
            line-height: 1.6;
            font-size: 16px;
        }
        ol li{
            line-height: 1.6;
            font-size: 16px;
        }
    </style>
    <title> MyEstateShield – USVI Wills & Trusts</title>
</head>

<body>

    <div class="trust-page">
        {{-- <div class="header">
            <div class="logo">
                <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('backend/assets/img/Logo.png'))) }}"
                    alt="Logo">
            </div>
        </div> --}}
        <h3>ASSIGNMENT OF PERSONAL EFFECTS, FURNITURE, AND FURNISHINGS</h3>
        <p> I,<strong style="color: hsl(0, 0%, 0%);  "> {{ $onboardbacis->creators[0]->settlor_name??''}}</strong>, do hereby assign and transfer without consideration to <strong
                style="text-align: center; color:#000000">{{ $onboardbacis->trust_name ?? '' }}</strong></p>
        <p style="margin-top: 0px; padding-top: 0px;">DATED <span id="dateline"></span></p>

        <p>All rights, title, and interest in and to the following items of personal property now owned and hereafter
            acquired including:</p>
        <p>All furniture and furnishings, fixtures, appliances, antiques, works of art, coins and coin collections,
            china, silverware, crystal, books, jewellery, wearing apparel, tools, mobile homes, boats, vehicles, all
            policies of fire, burglary, property damage and other insurance on or in connection with this property, and
            all other personal effects, subject to any liens or encumbrances.</p>

        <h6 style="margin-top: 2%;margin-bottom: 0%">SIGNATURE & NOTARY ACKNOWLEDGEMENT</h6>
        <p>
            On this date <span id="day" style=" width: 10%;"></span> before me, the undersigned person(s), <strong style="color: #000000">{{
                $onboardbacis->creators[0]->settlor_name??'' }}</strong> known to me (or satisfactorily proven) to be
            the person whose name is subscribed to the instrument herein and acknowledged that he/she executed the same
            for the uses and purposes therein contained.
        </p>
        <p><strong>IN WITNESS WHERE OF</strong> my signature on this date</p>
        {{-- <div id="sigdate" style="float: left;width:220px;margin-top:50px"></div>
        <div id="sigdate"style="float: left; margin-left: 16%;margin-right: 20%;width:220px;margin-top:50px;"></div>
        <div style="clear: both"></div>
       <div style="float: left;width:220px;">Notary</div>
       <div style="margin-left: 16%;float: left">Date</div>
       <div style="clear: both"></div> --}}
      <div style="float: left;width:250px">
       <strong>Signed</strong> <span id="signature" style="width: 180px;margin-top:50px"></span>
       </div>
        <div id="sigdate" style="margin-left: 160px;float: left;width:220px;margin-top:40px"></div>
        <div style="clear: both"></div>
       <div id="setlor" style="color: #000000;float: left;width:220px">{{ $onboardbacis->creators[0]->settlor_name??'' }}</div>
       <div style="margin-left: 190px;float: left">Date</div>
       <div style="clear: both"></div>

        {{-- <p><strong>IN WITNESS WHERE OF</strong> I hereunto set my hand and official seal.</p> --}}
        <!-- <strong>UNITED STATES VIRGIN ISLANDS</strong>
    <p><strong>JUDICIAL DIVISION OF  <span id="sigdate"></span></strong> </p>
    <p>The foregoing instrument was acknowledged before me on this date <span id="sigdate"></span>by {{ $onboardbacis->creators[0]->settlor_name??'' }}.</p>
    <span id="sigdate"></span>
    <p>Notary Public in and for the United States Virgin Islands</p>
    <p>My commission expires<span id="sigdate"></span></p> -->



        {{-- <h6 style="padding:0px;">INSERT NOTARY SEAL BELOW</h6>
        <hr class="lineone">
        <hr class="lineone">
        <hr class="lineone">
        <hr class="lineone">
        <hr class="lineone">
        <hr class="lineone">
        <hr class="lineone">
        <hr class="lineone"> --}}
        <div style="page-break-after: always;"></div>
        <h3 style="text-align: center; ">DIRECTIVE TO SUCCESSOR TRUSTEE</h3>
        <!-- <h4 style="text-align: center">Incorporated by Reference Into</h4>
        <p style="text-align: center"> <strong > {{ $onboardbacis->trust_name ?? '' }}</strong> -->
        </p>
        <h3 style="text-align: center">TANGIBLE PERSONAL PROPERTY
        </h3>
        <h3> DIRECTIVE OF <span style="text-transform:uppercase">{{ $onboardbacis->creators[0]->settlor_name }}</span></h3>
        <p>I, <strong style="color: #000000;">{{ $onboardbacis->creators[0]->settlor_name }}</strong>, Settlor and
            Trustee, pursuant to the terms of <strong style="color: #000000">
                {{ $onboardbacis->trust_name ?? '' }}</strong>, hereby make this Tangible Personal Property Directive.
            Upon my death, I give the following assets to each beneficiary or contingent beneficiary listed below, if
            they survive me. However, if the listed beneficiary or contingent beneficiary does not survive me, then the
            asset shall go to the Successor Trustee of the aforementioned trust to distribute according to the terms of
            said trust.</p>
        <h6 class="mb-4" style="margin-top: 10px;margin-bottom:10px;">FURNITURE & HOUSEHOLD ITEMS & PERSONAL EFFECTS & SPECIAL GIFTS</h6>
        <table>
            @php
            $houseHold1Count = count($houseHold1);
            $houseHold1CountEmptyRowCount = max(5 - $houseHold1Count, 0);
            @endphp
            <tr>
                <th>#</th>
                <th>Assets Description</th>
                <th>Beneficiary</th>
                <th>Contigent Beneficiary</th>
                <th>Gifted</th>
                <th>Terms/Conditions </th>
            </tr>
            @foreach ($houseHold1 as $household)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{$household->household_asset_name??'' }}</td>
                <td>{{$household->household_asset_receiver??'' }}</td>
                <td>{{$household->household_asset_contigent_beneficiary??'' }}</td>
                <td>{{$household->household_asset_gift_percentage??'0' }} %</td>
                <td>{{$household->household_terms_conditions??'' }}</td>
            </tr>
            @endforeach
            @for ($i = 0; $i < $houseHold1CountEmptyRowCount; $i++)
                <tr>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                </tr>
            @endfor
        </table>
        <h6 class="mb-4" style="margin-top: 10px;margin-bottom:10px;">AUTOMOBILE & OTHER PERSONAL PROPERTY </h3>
            <table>
                @php
                $autoMobile1Count = count($autoMobile1);
                $autoMobile1CountEmptyRowCount = max(5 - $autoMobile1Count, 0);
                @endphp
                <tr>
                    <th>#</th>
                    <th>Assets Description</th>
                    <th>Beneficiary</th>
                    <th>Contigent Beneficiary</th>
                    <th>Gifted</th>
                    <th>Terms/Conditions</th>
                </tr>
                @foreach ($autoMobile1 as $automobile)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{$automobile->automobile_asset_name??'' }}</td>
                    <td>{{$automobile->automobile_asset_receiver??'' }}</td>
                    <td>{{$automobile->automobile_asset_contingent_beneficiary??'' }}</td>
                    <td>{{$automobile->automobile_asset_gift_percentage??'0' }} %</td>
                    <td>{{$automobile->automobile_terms_conditions??'' }}</td>
                </tr>
                @endforeach
                @for ($i = 0; $i < $autoMobile1CountEmptyRowCount; $i++)
                <tr>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                </tr>
            @endfor
            </table>
            <h6 style="margin-top: 2%;margin-bottom: 0%">SIGNATURE & NOTARY ACKNOWLEDGEMENT</h6>
            <p>
                On this date <span id="day"></span> before me, the undersigned person(s), personally appeared <strong
                    style="color: #000000">{{ $onboardbacis->creators[0]->settlor_name??'' }}</strong> known to me (or
                satisfactorily proven) to be the person whose name is subscribed to the instrument herein and
                acknowledged that he/she executed the same for the uses and purposes therein contained.
            </p>
            <div style="page-break-after: always;"></div>
            <p><strong>IN WITNESS WHERE OF</strong> my signature on this date</p>
            {{-- <div id="sigdate" style="float: left;width:220px;margin-top:50px"></div>
        <div id="sigdate"style="float: left; margin-left: 16%;margin-right: 20%;width:220px;margin-top:50px;"></div>
        <div style="clear: both"></div>
       <div style="float: left;width:220px;">Notary</div>
       <div style="margin-left: 16%;float: left">Date</div>
       <div style="clear: both"></div> --}}
       <div style="float: left;width:250px">
        <strong>Signed</strong> <span id="signature" style="width: 180px;margin-top:50px"></span>
        </div>
         <div id="sigdate" style="margin-left: 160px;float: left;width:220px;margin-top:40px"></div>
         <div style="clear: both"></div>
        <div id="setlor" style="color: #000000;float: left;width:220px">{{ $onboardbacis->creators[0]->settlor_name??'' }}</div>
        <div style="margin-left: 190px;float: left">Date</div>
        <div style="clear: both"></div>
            <p><strong>IN WITNESS WHERE OF</strong> I hereunto set my hand and official seal.</p>
            <strong>UNITED STATES VIRGIN ISLANDS</strong>
            <p><strong>JUDICIAL DIVISION OF <span id="sigdate" style="width: 390px"></span></strong> </p>
            <p>The foregoing instrument was acknowledged before me on this date <span id="sigdate"></span>by {{ $onboardbacis->creators[0]->settlor_name??'' }}.
            </p>
            <span id="sigdate" style="width: 574px"></span>
            <p>Notary Public in and for the United States Virgin Islands</p>
            <p>My commission expires<span id="sigdate" style="width:419px;"></span></p>
            {{-- <strong>INSERT NOTARY SEAL BELOW</strong> --}}
            <!--***********Settlor 2 section-->
            <!-- @if (isset($onboardbacis->creators[1])) -->

            <div style="page-break-after: always;"></div>
            <br>
            {{-- <div class="header mt-3">
                <div class="logo">
                    <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('backend/assets/img/Logo.png'))) }}"
                        alt="Logo">
                </div>
            </div> --}}
            <h3>ASSIGNMENT OF PERSONAL EFFECTS, FURNITURE, AND FURNISHINGS</h3>



            <p>I, <strong style="color: #000000">{{ $onboardbacis->creators[1]->settlor_name }}</strong>, do here by
                assign and transfer without consideration to <strong style="text-align: center; ">{{
                    $onboardbacis->trust_name ?? '' }}</strong></p>

            <p style="text-align: center; "><strong style="color: #000000">{{ $onboardbais->trust_name ?? '' }}</strong>
            </p>
            <small style="font-size: 16px;font-weight: bold;">DATED <span id="dateline"></span></small>

            <p>All rights, title, and interest in and to the following items of personal property now owned and
                hereafter acquired including:</p>
            <p>All furniture and furnishings, fixtures, appliances, antiques, works of art, coins and coin collections,
                china, silverware, crystal, books, jewellery, wearing apparel, tools, mobile homes, boats, vehicles, all
                policies of fire, burglary, property damage and other insurance on or in connection with this property,
                and all other personal effects, subject to any liens or encumbrances. </p>

            <h6 style="margin-top: 3%;margin-bottom: 0%">SIGNATURE & NOTARY ACKNOWLEDGEMENT</h6>
            <p>
                On this date <span id="day"></span> before me, the undersigned person(s), <strong
                    style="color: #000000">{{ $onboardbacis->creators[1]->settlor_name??'' }}</strong> known to me (or
                satisfactorily proven) to be the person whose name is subscribed to the instrument herein and
                acknowledged that he/she executed the same for the uses and purposes therein contained. </p>
            {{-- <p><span>WITNESS </span> my signature on this date </p> --}}
            <p><strong>IN WITNESS WHERE OF</strong> my signature on this date</p>
            {{-- <div id="sigdate" style="float: left;width:220px;margin-top:50px"></div>
            <div id="sigdate"style="float: left; margin-left: 16%;margin-right: 20%;width:220px;margin-top:50px;"></div>
            <div style="clear: both"></div>
           <div style="float: left;width:220px;">Notary</div>
           <div style="margin-left: 16%;float: left">Date</div>
           <div style="clear: both"></div> --}}
           <div style="float: left;width:250px">
            <strong>Signed</strong> <span id="signature" style="width: 180px;margin-top:50px"></span>
            </div>
             <div id="sigdate" style="margin-left: 160px;float: left;width:220px;margin-top:40px"></div>
             <div style="clear: both"></div>
            <div id="setlor" style="color: #000000;float: left;width:220px">{{ $onboardbacis->creators[0]->settlor_name??'' }}</div>
            <div style="margin-left: 190px;float: left">Date</div>
            <div style="clear: both"></div>
            {{-- <p><strong>IN WITNESS WHERE OF</strong> I hereunto set my hand and official seal.</p>
            <strong>UNITED STATES VIRGIN ISLANDS</strong>
            <p><strong>JUDICIAL DIVISION OF <span id="sigdate" style="width:390px"></span></strong> </p>
            <p>The foregoing instrument was acknowledged before me on this date <span id="sigdate"></span>by {{ $onboardbacis->creators[1]->settlor_name??'' }}.
            </p>
            <span id="sigdate" style="width: 574px;"></span>
            <p>Notary Public in and for the United States Virgin Islands</p>
            <p>My commission expires<span id="sigdate" style="width:419px;"></span></p> --}}



            {{-- <h6 style="padding:10px;">INSERT NOTARY SEAL BELOW</h6>

            <hr class="lineone">
            <hr class="lineone">
            <hr class="lineone">
            <hr class="lineone">
            <hr class="lineone">
            <hr class="lineone">
            <hr class="lineone">
            <hr class="lineone"> --}}
            <div style="page-break-after: always;"></div>
            <h3 style="text-align: center; ">DIRECTIVE TO SUCCESSOR TRUSTEE</h3>
            <!-- <h4 style="text-align: center">Incorporated by Reference Into</h4>
            <p style="text-align: center"><strong >
                    {{ $onboardbacis->trust_name ?? '' }}</strong></p> -->
            <h3 style="text-align: center">TANGIBLE PERSONAL PROPERTY
            </h3>
            <h3> DIRECTIVE OF <span style="text-transform:uppercase">{{ $onboardbacis->creators[1]->settlor_name }}</span></h3>

            <p>I, <strong style="color: #000000">{{ $onboardbacis->creators[1]->settlor_name }}</strong>, Settlor and
                Trustee, pursuant to the terms of <strong style="color: #000000">{{ $onboardbacis->trust_name ?? ''
                    }}</strong>, hereby make this Tangible Personal Property Directive. Upon my death, I give the
                following assets to each beneficiary or contingent beneficiary listed below, if they survive me.
                However, if the listed beneficiary or contingent beneficiary does not survive me, then the asset shall
                go to the Successor Trustee of the aforementioned trust to distribute according to the terms of said
                trust.</p>
            <h6 class="mb-4" style="margin-top: 10px;margin-bottom:10px;">FURNITURE & HOUSEHOLD ITEMS & PERSONAL EFFECTS & SPECIAL GIFTS</h6>
            <table>
                @php
            $houseHold2Count = count($houseHold2);
            $houseHold2CountEmptyRowCount = max(5 - $houseHold2Count, 0);
            @endphp
                <tr>
                    <th>#</th>
                    <th>Assets Description</th>
                    <th>Beneficiary</th>
                    <th>Contigent Beneficiary</th>
                    <th>Gifted</th>
                    <th>Terms/Conditions</th>
                </tr>
                @foreach ($houseHold2 as $household)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{$household->household_asset_name??'' }}</td>
                    <td>{{$household->household_asset_receiver??'' }}</td>
                    <td>{{$household->household_asset_contigent_beneficiary??'' }}</td>
                    <td>{{$household->household_asset_gift_percentage??'0' }} %</td>
                    <td>{{$household->household_terms_conditions??'' }}</td>
                </tr>
                @endforeach
                @for ($i = 0; $i < $houseHold2CountEmptyRowCount; $i++)
                <tr>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                </tr>
            @endfor
            </table>
            <h6 class="mb-4" style="margin-top: 10px;margin-bottom:10px;">AUTOMOBILE & OTHER PERSONAL PROPERTY</h6>
            <table>
                @php
                $autoMobile2Count = count($autoMobile2);
                $autoMobile2CountEmptyRowCount = max(5 - $autoMobile2Count, 0);
                @endphp
                <tr>
                    <th>#</th>
                    <th>Assets Description</th>
                    <th>Beneficiary</th>
                    <th>Contigent Beneficiary</th>
                    <th>Gifted</th>
                    <th>Terms/Conditions </th>
                </tr>
                @foreach ($autoMobile2 as $automobile)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{$automobile->automobile_asset_name??'' }}</td>
                    <td>{{$automobile->automobile_asset_receiver??'' }}</td>
                    <td>{{$automobile->automobile_asset_contingent_beneficiary??'' }}</td>
                    <td>{{$automobile->automobile_asset_gift_percentage??'0' }} %</td>
                    <td>{{$automobile->automobile_terms_conditions??'' }}</td>
                </tr>
                @endforeach
                @for ($i = 0; $i < $autoMobile2CountEmptyRowCount; $i++)
                <tr>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                    <td style="height: 12px"></td>
                </tr>
            @endfor
            </table>
            <h6 style="margin-top: 2%;margin-bottom: 0%">SIGNATURE & NOTARY ACKNOWLEDGEMENT</h6>
            <p>
                On this date <span id="day"></span> before me, the undersigned person(s), personally appeared <strong
                    style="color: #000000">{{ $onboardbacis->creators[1]->settlor_name??'' }}</strong> known to me (or
                satisfactorily proven) to be the person whose name is subscribed to the instrument herein and
                acknowledged that he/she executed the same for the uses and purposes therein contained.
            </p>
            <div style="page-break-after: always;"></div>
            <p><strong>IN WITNESS WHERE OF</strong> my signature on this date</p>
            {{-- <div id="sigdate" style="float: left;width:220px;margin-top:50px"></div>
        <div id="sigdate"style="float: left; margin-left: 16%;margin-right: 20%;width:220px;margin-top:50px;"></div>
        <div style="clear: both"></div>
       <div style="float: left;width:220px;">Notary</div>
       <div style="margin-left: 16%;float: left">Date</div>
       <div style="clear: both"></div> --}}
       <div style="float: left;width:250px">
        <strong>Signed</strong> <span id="signature" style="width: 180px;margin-top:50px"></span>
        </div>
         <div id="sigdate" style="margin-left: 160px;float: left;width:220px;margin-top:40px"></div>
         <div style="clear: both"></div>
        <div id="setlor" style="color: #000000;float: left;width:220px">{{ $onboardbacis->creators[0]->settlor_name??'' }}</div>
        <div style="margin-left: 190px;float: left">Date</div>
        <div style="clear: both"></div>
            <p><strong>IN WITNESS WHERE OF</strong> I hereunto set my hand and official seal.</p>
            <strong>UNITED STATES VIRGIN ISLANDS</strong>
            <p><strong>JUDICIAL DIVISION OF <span id="sigdate" style="width: 390px"></span></strong> </p>
            <p>The foregoing instrument was acknowledged before me on this date <span id="sigdate"></span>by {{ $onboardbacis->creators[1]->settlor_name??'' }}.
            </p>
            <span id="sigdate" style="width: 574px;"></span>
            <p>Notary Public in and for the United States Virgin Islands</p>
            <p>My commission expires<span id="sigdate" style="width:419px;"></span></p>
            {{-- <strong>INSERT NOTARY SEAL BELOW</strong> --}}

            <!-- <p>By the spouse's initial above, consent is hereby given to the distribution of the above-mentioned
                personal property.</p> -->
            @endif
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
