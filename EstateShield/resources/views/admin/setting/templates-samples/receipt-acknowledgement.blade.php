<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>RECEIPT ACKNOWLEDGEMENT AND DISCLAIMER</title>
    <style>
        .trust-page {
            /*   width: 700px;*/
            /* Assuming standard A4 size (210mm x 297mm) */
            height: 100%;
            margin: 0 auto;
            padding: 0px;
            margin-inline: 0.8cm;
            background-color: #fff;
            font-family: 'Times New Roman';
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
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;

            color: #000000;
        }
        h3,h4,h4,h5,label{
            font-size: 12px;
        }

        p {
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            text-align: justify;
        }

        #short-line {
            border-bottom: 1px solid #000000;
            display: inline-block;
            margin-top: 43px;
            /* Adjust the margin as needed */
            width: 20%;
        }


    </style>

</head>

<body>
    <div class="trust-page">
        <div class="header">
            <div class="logo">
                <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('backend/assets/img/Logo.png'))) }}"
                    alt="Logo">
            </div>
        </div>
        <h1 style="text-align: center;">RECEIPT ACKNOWLEDGEMENT AND DISCLAIMER</h1>
        <p>This acknowledges delivery of the enclosed: </p>
    <input type="checkbox" readonly disabled>Last Will & Testament to
    <p></p>
     <input type="checkbox" readonly disabled> Revocable Living Trust to
     <h3 style="margin-top: 25px; text-align: center;font-size:16px;text-transform:uppercase;">STEVE LOWE and MELISSA LOWE</h3>
     <h3 style="text-align: center; margin:0px;font-size:16px;ext-transform:uppercase;">P.O. Box 6081, St. Thomas, VI 00802</h3>
     <p>hereafter called Client(s), on this date <span id="short-line"></span>
        from the delivery person named below. The delivery person named below has delivered full and complete documents to the Client(s)
         as created by their MYESTATESHIELD VI, LLC provider attorney. The enclosed estate plan is based on the information supplied by the
          Client(s) and the expressed desires of the Client(s) in consultation with a licensed attorney. These documents represent professional
           services tailored specifically to the client(s), which have now been completed. The Client(s) acknowledge(s) that as a result, no refunds may be made.
    </p>
<p>Client(s) is/are responsible for reviewing all documents prepared by MYESTATESHIELD VI, LLC provider attorneys for their accuracy and conformity with the Client(s) desires.</p>
<p>Client(s) acknowledge(s) that a MYESTATESHIELD VI, LLC provider attorney has assisted in preparing gift/quitclaim deed(s) and that a notary public has been provided to assist
     in executing your documents. Pursuant to your request, no title search has been performed.</p>
<p>MYESTATESHIELD VI, LLC and its provider attorney are not responsible for any claims from an invalid Trust, Will or Power of Attorney. It is the Clients’ responsibility to
     validate all signatures by getting witnesses required by law.  MYESTATESHIELD VI, LLC and its provider attorneys are not responsible for clearing or establishing title
      or ownership of Clients’ assets. Clients understand that while certain forms and guidance in transferring title of assets for estate planning purposes are provided by
       MYESTATESHIELD VI, LLC representatives and provider attorneys, it is ultimately the client's responsibility to complete such retitling or “funding”, if applicable,
        with each of their personal financial institutions. </p>
        <p>Any service needs or questions that Client(s) has/have may be directed to our Customer Service Department at (999) 999-999. MYESTATESHIELD VI, LLC stands ready
             to assist you with your customer service needs. Your membership in the MYESTATESHIELD VI, LLC Prepaid Legal Plan will be in force for a period of one year from
              the date first written above, and during this period, any changes, or amendments you request to your estate plan will be completed for you without additional charge.
               Beyond the first year, we will auto renew your membership unless you elect not to renew after receiving your courtesy reminder. As long as your membership remains
                in force, you will be provided with simple changes and amendments free of charge, in addition to other benefits as illustrated in your attached membership certificate.</p>
                <div id="short-line" style="float: left;width:240px;margin-top:50px"></div>
                <div id="short-line"style="float: left; margin-left: 16%;margin-right: 20%;width:240px;margin-top:50px;"></div>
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
