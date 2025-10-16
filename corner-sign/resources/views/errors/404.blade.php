<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('portal/assets/img/apple-icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('portal/assets/img/fav.png') }}">
    <title>Not Found | {{config('app.name')}}</title>

    <!-- Google font -->
    <link href="https://fonts.googleapis.com/css?family=Raleway:400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Passion+One:900" rel="stylesheet">

    <style>
        * {
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
        }

        body {
            padding: 0;
            margin: 0;
        }

        #notfound {
            position: relative;
            height: 100vh;
        }

        #notfound .notfound {
            position: absolute;
            left: 50%;
            top: 50%;
            -webkit-transform: translate(-50%, -50%);
            -ms-transform: translate(-50%, -50%);
            transform: translate(-50%, -50%);
        }

        .notfound {
            max-width: 710px;
            width: 100%;
            padding-left: 190px;
            line-height: 1.4;
        }

        .notfound .notfound-404 {
            position: absolute;
            left: 0;
            top: 0;
            width: 150px;
            height: 150px;
        }

        .notfound .notfound-404 h1 {
            font-family: 'Passion One', cursive;
            color: #2E5069;
            font-size: 150px;
            letter-spacing: 15.5px;
            margin: 0;
            font-weight: 900;
            position: absolute;
            left: 50%;
            top: 50%;
            -webkit-transform: translate(-50%, -50%);
            -ms-transform: translate(-50%, -50%);
            transform: translate(-50%, -50%);
        }

        .notfound h2 {
            font-family: 'Raleway', sans-serif;
            color: #292929;
            font-size: 28px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2.5px;
            margin-top: 0;
        }

        .notfound p {
            font-family: 'Raleway', sans-serif;
            font-size: 14px;
            font-weight: 400;
            margin-top: 0;
            margin-bottom: 15px;
            color: #333;
        }

        .notfound a {
            font-family: 'Raleway', sans-serif;
            font-size: 14px;
            text-decoration: none;
            text-transform: uppercase;
            background: #fff;
            display: inline-block;
            padding: 15px 30px;
            border-radius: 40px;
            color: #292929;
            font-weight: 700;
            -webkit-box-shadow: 0 4px 15px -5px rgba(0, 0, 0, 0.3);
            box-shadow: 0 4px 15px -5px rgba(0, 0, 0, 0.3);
            -webkit-transition: 0.2s all;
            transition: 0.2s all;
        }

        .notfound a:hover {
            color: #fff;
            background-color: #2E5069;
        }

        @media only screen and (max-width: 480px) {
            .notfound {
                text-align: center;
            }

            .notfound .notfound-404 {
                position: relative;
                width: 100%;
                margin-bottom: 15px;
            }

            .notfound {
                padding-left: 15px;
                padding-right: 15px;
            }
        }
    </style>
</head>

<body>

<div id="notfound">
    <div class="notfound">
        <div class="notfound-404">
            <h1>:(</h1>
        </div>
        <h2>404 - Page not found</h2>
        <p>The page you are looking for might have been removed had its name changed or is temporarily unavailable.</p>
        @php
            if (auth()->user()?->type ?? '' == 'Super Admin')
                $user_route = 'admin.dashboard';
            elseif (auth()->user()?->type ?? '' == 'Agent')
                $user_route = 'agent.dashboard';
            else
                $user_route = 'login';
        @endphp
        <a href="{{ route($user_route) }}">home page</a>
    </div>
</div>

</body>

</html>
