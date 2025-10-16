<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <style>
     .trust-page{
        width: 700px;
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
            margin-left: 35%;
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
            background-color:black
            color: #fff;
        }
        td{
            color: #05DA93

        }

   </style>
    <title>Non Trust 4</title>
</head>
<body>
    <div class="trust-page">
        <div class="header">
            <div class="logo">
                <img src="{{asset('backend/assets/img/Logo.png')}}" alt="Logo">
            </div>
            <button class="print-button">Print</button>
        </div>
        <h1>NON-TRUST ASSETS</h1>

        <p>Non-trust assets include (Life Insurance, Annuities, Qualiﬁed Accounts such as IRA's, KEOGHS, 401K's etc.)
        </p>
        <div style="margin-top: 5%;">
            <p>
                The following accounts are non-trust assets of the Settlor(s). Upon the death of the Owner of the accounts listed, proceeds shall pass to the recipient named as beneﬁciary with the Institution listed. A beneﬁciary may be one or more individuals, a Living Trust, or possibly even a charity.
            </p>
        </div>


        <table>
            <tr>
                <th>Financial
                    Institution</th>
                <th>Account Owner</th>
                <th>Account
                    Number</th>
                    <th>Type Of
                        Account</th>
            </tr>
            <tr>
                <td>Account 1</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>Account 2</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>Account 3</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>Account 4</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>Account 5</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>Account 6</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>Account 7</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>Account 8</td>
                <td></td>
                <td></td>
                <td></td>

            </tr>
            <tr>
                <td>Account 9</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>Account 10</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>

        </table>
    </div>

</body>
</html>
