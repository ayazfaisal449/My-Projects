<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <style>
        .logo img {
            width: 100px;
        }

        th,
        td {
            border: 1px solid #ccc !important;
            padding: 6px;
            text-align: left;
        }

        td {
            color: #000000
        }

        /* //PDF header, footer css\\ */
        @page {
            margin: 100px 55px;
        }

        header {
            position: fixed;
            top: -85px;
            left: 0px;
            right: 0px;
            height: 50px;
            bottom: 30px;
            align-items: center;
            line-height: 45px;
        }

        footer {
            position: fixed;
            bottom: -60px;
            left: 0px;
            right: 0px;
            height: 50px;
            font-size: 12px !important;
            color: #000;
            text-align: center;
            line-height: 35px;

        }
    </style>
    <title>MyEstateShield – USVI Wills & Trusts</title>
</head>

<body>

    <!-- Define header and footer blocks before your content -->
    <header>
        <div class="logo">
            <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('backend/assets/img/Logo.png'))) }}"
                alt="Logo">
        </div>
    </header>

    <footer>
        {{ $pdfname }}
    </footer>
    {!! $temps->details ?? 'NA' !!}
</body>

</html>
