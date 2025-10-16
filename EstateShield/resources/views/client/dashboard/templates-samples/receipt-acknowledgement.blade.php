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
            margin: 0 auto;
            padding: 0px;
            margin-inline: 0.8cm;
            background-color: #fff;
            font-family: 'Times New Roman';
            color: black;
            font-size: 16px !important;
            line-height: 1.3;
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


        h1 {

            font-weight: bold;
            margin-bottom: 20px;
            font-size: 16px !important;

            color: #000000;
        }
        h3,h4,h4,h5,label{
            font-size: 16px !important;
            color: #000000;
        }

        p {
          ;
          font-size: 16px !important;
            color: #000000;
            text-align: justify;
        }

        #short-line {
            border-bottom: 1px solid #000000;
            display: inline-block;
            margin-top: 43px;
            /* Adjust the margin as needed */
            width: 20%;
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

    </style>

</head>

<body>
    <div class="trust-page">
        {{-- <div class="header">
            <div class="logo">
                <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('backend/assets/img/Logo.png'))) }}"
                    alt="Logo">
            </div>
        </div> --}}
        <h1 style="text-align: center;color: #000000;text-transform:uppercase;">RECEIPT ACKNOWLEDGEMENT AND DISCLAIMER</h1>
        <p>This acknowledges delivery of the enclosed: </p>
        <div>
            <span style="width: 18px;height:18px;border:2px solid #d0cbcb;background:#f8f8f8;padding:0px !important;float: left;margin-right:10px;"></span>
            <span>Last Will & Testament to</span>
        </div>
        <div style="clear: both"></div>
        <div style="margin-top: 15px">
            <span style="width: 18px;height:18px;border:2px solid #d0cbcb;background:#f8f8f8;padding:0px !important;float: left;margin-right:10px;"></span>
            <span>Revocable Living Trust to</span>
        </div>
        <div style="clear: both"></div>
     {{-- <input type="checkbox" readonly disabled style="margin: 0px"> <label for=""> Revocable Living Trust to</label> --}}
     <h3 style="margin-top: 25px; text-align: center;font-size:16px;text-transform:uppercase;color: #000000;">{{ $onboardbacis->creators[0]->settlor_name ?? 'Sattelor Name'}} and {{ $onboardbacis->creators[1]->settlor_name ?? 'Sattelor Name'}}</h3>
     {{-- <h3 style="text-align: center; margin:0px;font-size:16px;ext-transform:uppercase;color: #000000;">{{ $onboardbacis->creators[0]->settlor_email ?? 'Address '}}</h3> --}}
     <p>hereafter called Client(s), on this date <span id="short-line"></span>
        from the delivery person named below. The delivery person named below has delivered full and complete documents to the Client(s)
         as created by their EstateShield VI, LLC provider attorney. The enclosed estate plan is based on the information supplied by the
          Client(s) and the expressed desires of the Client(s) in consultation with a licensed attorney. These documents represent professional
           services tailored specifically to the client(s), which have now been completed. The Client(s) acknowledge(s) that as a result, no refunds may be made.
    </p>
<p>Client(s) is/are responsible for reviewing all documents prepared by EstateShield VI, LLC provider attorneys for their accuracy and conformity with the Client(s) desires.</p>
<p>Client(s) acknowledge(s) that a EstateShield VI, LLC provider attorney has assisted in preparing gift/quitclaim deed(s) and that a notary public has been provided to assist
     in executing your documents. Pursuant to your request, no title search has been performed.</p>
<p>EstateShield VI, LLC and its provider attorney are not responsible for any claims from an invalid Trust, Will or Power of Attorney. It is the Clients’ responsibility to
     validate all signatures by getting witnesses required by law.  EstateShield VI, LLC and its provider attorneys are not responsible for clearing or establishing title
      or ownership of Clients’ assets. Clients understand that while certain forms and guidance in transferring title of assets for estate planning purposes are provided by
       EstateShield VI, LLC representatives and provider attorneys, it is ultimately the client's responsibility to complete such retitling or “funding”, if applicable,
        with each of their personal financial institutions. </p>
        <p> Any service needs or questions that Client(s) has/have may be directed to our Customer Service
            Team at (340) 514-9506. EstateShield VI, LLC stands ready to assist you with your customer
        service needs. Your purchase of a EstateShield VI, LLC plan entitles you to one year membership
        in our exclusive EverGuard membership program. During this period, any changes, or
        amendments you request to your estate plan documents will be completed for you without additional
        charge. Beyond the first year, we will auto renew your membership unless you elect not to renew
        after receiving your courtesy reminder. As long as your membership remains in force, you will be
        provided with changes and amendments free of charge, in addition to many other fantastic member
        benefits outlined in your attached certificate.</p>
        <p></p>
        <div style="page-break-after: always;"></div>
        <p></p>
        <div style="margin-top: 20px">
                <div id="short-line" style="float: left;width:240px;margin-top:50px"></div>
                <div id="short-line"style="float: left; margin-left: 16%;margin-right: 20%;width:240px;margin-top:50px;"></div>
            </div>
                <div style="clear: both"></div>
               <div style="float: left;width:240px;">{{ $onboardbacis->creators[0]->settlor_name ?? 'Sattelor Name'}}</div>
               <div style="margin-left: 16%;float: left">{{ $onboardbacis->creators[0]->spouse_name ?? 'Spouse name'}}</div>
               <div style="clear: both"></div>
               <div id="short-line" style="float: left;width:240px;margin-top:50px"></div>
                <div id="short-line"style="float: left; margin-left: 16%;margin-right: 20%;width:240px;margin-top:50px;"></div>
                <div style="clear: both"></div>
               <div style="float: left;width:240px;">DELIVERY PERSON (print name)</div>
               <div style="margin-left: 16%;float: left">DELIVERY PERSON (signature)</div>
               <div style="clear: both"></div>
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
