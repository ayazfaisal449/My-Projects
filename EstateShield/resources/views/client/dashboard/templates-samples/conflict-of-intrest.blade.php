<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> MyEstateShield – USVI Wills & Trusts</title>
    <style>
        .trust-page {
            margin: 0 auto;
            padding: 0px;
            margin-inline: 0.8cm;
            background-color: #fff;
            font-family: 'Times New Roman';
            font-size: 16px !important;
            line-height: 1.3;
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

        h1 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;

            color: #000000;
        }
        h3,h4,h4,h5{
            font-size: 16px;
        }

        p {
            font-size: 16px;
            text-align: justify;
            margin-top: 20px;
            padding: 3px;
        }

        #line {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 60%;
            /* Adjust the width as needed */
            margin-top: 43px;
            /* Adjust the margin as needed */

        }

        #line-two {
            border-bottom: 1px solid #17253E;
            display: block;
            width: 60%;
            /* Adjust the width as needed */
            /* margin-left: 75%; */
        }

        .line_sign {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            width: 41%;

            float: left;

        }

        .line-two_sign {
            border-bottom: 1px solid #17253E;
            display: block;
            width: 41%;
            float: left;
            margin-left: 16%;
        }

        .sign_first {

            display: inline-block;
            width: 41%;

            float: left;

        }

        .sign_second {

            display: block;
            width: 41%;
            float: left;
            margin-left: 16%;
        }

        #short-line {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            margin-top: 43px;
            /* Adjust the margin as needed */
            width: 15%;
        }

        #short-line-date {
            border-bottom: 1px solid #17253E;
            display: inline-block;
            margin-top: 43px;
            /* Adjust the margin as needed */
            width: 15%;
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
        {{-- <div class="header">
            <div class="logo">
                <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('backend/assets/img/Logo.png'))) }}"
                    alt="Logo">
            </div>
        </div> --}}
        <h3 style="text-align: center;font-size:16px;text-transform:uppercase;">{{ $clientCaseData->attorney->full_name??'' }}</h3>
        <h3 style="text-align: center; margin:0px;font-size:16pxtext-transform:uppercase;">ATTORNEY AT LAW</h3>
        <h1 style="text-align: center;">CONFLICT OF INTEREST DISCLOSURE AND WAIVER</h1>
        <p>The purpose of this document is to satisfy the requirements of the United States Virgin Islands Bar’s Rules of Professional Conduct which apply whenever an attorney represents a husband and wife in estate planning matters.

            Because of the expense of legal representation, and for general convenience, most married couples employ the same law firm for advice and document preparation when planning their estates. However, no attorney in United States Virgin Islands may represent multiple clients whose interest may conflict without their written consent. Before I can complete my representation of both of you. I must inform you of the existence of the potential conflict and advise you regarding the areas where a conflict may occur. What follows are the potential adverse effects arising from representing both of you:

            Firstly, anything either of you discuss with me cannot be withheld from your spouse on the grounds of the attorney-client privilege. As always, however, anything either of you discuss with me is privileged from disclosure to third persons.

            Second, you may each have a difference of opinion regarding your proposed estate plan. Since I represent both of you, I cannot support one position over the other, except to the extent of pointing out the pros and cons of each position.

            Finally, although this is extremely unlikely, an actual conflict may arise which would make it impossible for me to go on representing both of you. Should this occur, I would have to withdraw and advise one or both of you to seek independent counsel.

            To allow me to continue to work for you, please sign this form. By doing so, you are acknowledging you have read and do understand this letter, and wish me proceed.
            </p>
            <p>CONSENT TO JOINT REPRESENTATION AND WAIVER OF CONFLICT:</p>
            <p>WE, THE UNDERSIGNED, HAVE READ THE ABOVE AND UNDERSTAND ITS
                 CONTENTS. WE CONSENT TO HAVING <strong style="text-transform: uppercase">{{ $clientCaseData->attorney->full_name??'' }}</strong> REPRESENT
                 BOTH OF US, AND FURHTER AGREE THAT YOU MAY DISCLOSE ANYTHING TO THE
                  OTHER WHICH ONE OF US MAY TELL YOU.</p>
                  <div id="short-line" style="float: left;width:220px;margin-top:50px"></div>
                <div id="short-line"style="float: left; margin-left: 16%;margin-right: 20%;width:220px;margin-top:50px;"></div>
                <div style="clear: both"></div>
               <div style="float: left;width:220px;">{{ $onboardbacis->creators[0]->settlor_name ?? 'Settlor name'}}</div>
               <div style="margin-left: 16%;float: left">Date</div>
               <div style="clear: both"></div>
               <div id="short-line" style="float: left;width:220px;margin-top:50px"></div>
                <div id="short-line"style="float: left; margin-left: 16%;margin-right: 20%;width:220px;margin-top:50px;"></div>
                <div style="clear: both"></div>
               <div style="float: left;width:220px;">{{ $onboardbacis->creators[0]->spouse_name ?? 'Spouse name'}}</div>
               <div style="margin-left: 16%;float: left">Date</div>
               <div style="clear: both"></div>
        </div>
</body>

</html>
