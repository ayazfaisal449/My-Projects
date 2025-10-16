<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <style>
           .trust-page{
            width: 595px;
            /* Assuming standard A4 size (210mm x 297mm) */
            height: 100%;
            margin: 0 auto;
            padding: 100px;
            background-color: #fff;
            border: 1px solid #ccc;
            font-family: Arial, sans-serif;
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
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            margin-left: 100px;
            color: #20639B;
            /* margin-left: 35%; */
        }
        #dateline{
            border-bottom: 1px solid #17253E;
    display: inline-block;
    width: 25%; /* Adjust the width as needed */
    margin-top: 43px;
        }
        #sigdate{
            border-bottom: 1px solid #17253E;
    display: inline-block;
    width: 35%; /* Adjust the width as needed */
    margin-top: 43px;

        }
        #signature{
            border-bottom: 1px solid #17253E;
    display: inline-block;
    width: 45%; /* Adjust the width as needed */
    margin-top: 43px;
    margin-left: 30%;
        }
        #day{
            border-bottom: 1px solid #17253E;
    display: inline-block;
    width: 25%; /* Adjust the width as needed */
    margin-top: 43px;

        }
        #setlor{
            color: #05DA93;
            margin-left: 45%;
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

        th {
            background-color:#17253E
            color: #fff;
        }
        td{
            color: #05DA93

        }
        p{
            font-size: 15px;
            line-height: 1.6;
            color: #333;
            text-align: justify;
            margin-top: 20px;
            padding: 10px;
        }
    </style>
    <title>MyEstateShield - USVI Wills & Trusts</title>
</head>
<body>

    <div class="trust-page">
        <div class="header">
            <div class="logo">
                <img src="{{asset('backend/assets/img/Logo.png')}}" alt="Logo">
            </div>
            <button class="print-button">Print</button>
        </div>
        <h1>ASSIGNMENT OF PERSONAL EFFECTS, FURNITURE, AND FURNISHINGS</h1>
        <p> I,<strong style="color: hsl(118, 76%, 42%);  ">  SETTLOR #1</strong> , do hereby assign and transfer without consideration to:</p>
     <p style="text-align: center; color:#05DA93"><strong>TRUST NAME</strong></p>
       <p><strong style="color: #05DA93; margin-left:23%">DATED <span id="dateline"></span></strong></p>

       <p>All right, title and interest in and to the following items of personal property now owned and hereafter acquired including:</p>
       <p>All furniture and furnishings, fixtures, appliances, antiques, works of art, coins and coin collections, china, silverware,
         crystal, books, jewelry, wearing apparel, tools, mobile homes, boats, vehicles, all policies of fire, burglary, property
          damage and other insurance on or in connection with this property, and all other personal effects, subject to any liens or encumbrances.</p>

     <p><strong style="color:#05DA93">WITNESS </strong> my signature on this date <span id="sigdate"></span></p>

     <p><strong>Signed</strong> <span id="signature"></span></p>
     <p><strong id="setlor">SETTLOR #1</strong></p>
     <p>
        On this day <span id="day"></span> before me, the undersigned ofﬁcer, personally appeared <strong style="color: #05DA93">SETTLOR #1</strong> known to
         me (or satisfactorily proven) to be the person whose name is subscribed to the instrument herein and acknowledged that he/she executed the same for the uses and purposes therein contained
     </p>
     <p><strong>IN WITNESS WHEREOF</strong> I hereunto set my hand and official seal.</p>
     <h4 style="text-align: center">[RESERVED FOR JURISDICTION SPECIFIC NOTARY BLOCK]</h4>
     <h2 style="text-align: center; color:#20639B">DIRECTIVE TO SUCCESSOR TRUSTEE</h2>
     <h4 style="text-align: center">Incorporated by Reference Into</h4>
     <p style="text-align: center">[ <strong style="color: #05DA93;"> ENTER NAME OF TRUST</strong>]</p>
     <h2 style="text-align: center">TANGIBLE PERSONAL PROPERTY DIRECTIVE OF<span style="color: #05DA93">SETTLOR #1</span>  </h2>
     <p>I, <strong style="color: #05DA93">SETTLOR #1</strong>, Settlor and Trustee, pursuant to the terms of [ <strong style="color: #05DA93;">
      ENTER NAME OF TRUST</strong>], hereby make this Tangible Personal Property Directive. Upon my death, I give to each beneficiary listed below the
       that appear next to the Beneficiary's name, if that beneficiary survives me, or if that beneficiary does not survive me, then to the Successor
        Trustee of the aforementioned Trust to distribute according to the terms of said Trust.</p>
     <table>
        <tr>
            <th>Date   Inscribed</th>
            <th>Description of Personal Property</th>
            <th>Desired Recipient & Relationship
            </th>
                <th>Spouse Initial             (if applicable)</th>
        </tr>




        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
 <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>

        </tr>
        <tr>
<td></td>            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>

    </table>
    <p>By the spouse's initial above, consent is hereby given to the distribution of the above-mentioned personal property.</p>
  <h1 style="text-allign:center;">ASSIGNMENT OF PERSONAL EFFECTS, FURNITURE, AND FURNISHINGS</h1>


  <p>I, <strong style="color: #05DA93">SETTLOR #2</strong> , do hereby assign and transfer without consideration to:</p>

  <p style="text-align: center; color:#05DA93"><strong>TRUST NAME</strong></p>
  <p><strong style="color: #05DA93; margin-left:23%">DATED <span id="dateline"></span></strong></p>
  <p>All right, title and interest in and to the following items of personal property now owned and hereafter acquired including</p>
   <p>All furniture and furnishings, fixtures, appliances, antiques, works of art, coins and coin collections, china, silverware, crystal,
     books, jewelry, wearing apparel, tools, mobile homes, boats, vehicles, all policies of fire, burglary, property damage and other insurance
     on or in connection with this property, and all other personal effects, subject to any liens or encumbrances. </p>

    <p><strong style="color:#05DA93">WITNESS </strong> my signature on this date <span id="sigdate"></span></p>

    <p><strong>Signed</strong> <span id="signature"></span></p>
    <p><strong id="setlor">SETTLOR #2</strong></p>


</p>

<p>On this day ________________________, before me, the undersigned ofﬁcer, personally appeared <strong style="color: #05DA93">SETTLOR #2</strong> known to me (or satisfactorily proven)
to be the person whose name is subscribed to the instrument herein and acknowledged that he/she executed the same for the uses and purposes therein contained.</p>

 <p><strong>IN WITNESS WHEREOF </strong>I hereunto set my hand and official seal.</p>

 <h4 style="text-align: center">[RESERVED FOR JURISDICTION SPECIFIC NOTARY BLOCK]</h4>
 <h2 style="text-align: center; color:#20639B">DIRECTIVE TO SUCCESSOR TRUSTEE</h2>
 <h4 style="text-align: center">Incorporated by Reference Into</h4>
 <p style="text-align: center">[ <strong style="color: #05DA93;"> ENTER NAME OF TRUST</strong>]</p>
 <h2 style="text-align: center">TANGIBLE PERSONAL PROPERTY DIRECTIVE OF<span style="color: #05DA93">SETTLOR #2</span>  </h2>

  <p>I, <strong style="color: #05DA93">SETTLOR #2</strong>, Settlor and Trustee, pursuant to the terms of [ <strong style="color: #05DA93;"> ENTER NAME OF TRUST</strong>], hereby make this Tangible Personal Property Directive. Upon my death, I give to each beneficiary listed below the items that appear next to the Beneficiary's name, if that beneficiary survives me, or if that beneficiary does not survive me, then to the Successor Trustee of the aforementioned Trust to distribute according to the terms of said Trust.</p>

  <table>
    <tr>
        <th>Date    Inscribed</th>
        <th>Description of Personal Property</th>
        <th>Desired Recipient & Relationship
        </th>
            <th>Spouse Initial             (if applicable)</th>
    </tr>




    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
<td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>

    </tr>
    <tr>
<td></td>            <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>

</table>
 <p>By the spouse's initial above, consent is hereby given to the distribution of the above-mentioned personal property.</p>
</div>

</body>
</html>
