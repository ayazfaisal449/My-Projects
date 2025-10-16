<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Agent & Driver API Routes
|--------------------------------------------------------------------------
*/

/*/:::::::::::::::::: Authentication API (Agent & Driver) ::::::::::::::::::/*/
require __DIR__ . '/apis/apiAuth.php';

/*/:::::::::::::::::: Agent API ::::::::::::::::::/*/
require __DIR__ . '/apis/apiAgent.php';

/*/:::::::::::::::::: Driver API ::::::::::::::::::/*/
require __DIR__ . '/apis/apiDriver.php';

/*/:::::::::::::::::: Driver API ::::::::::::::::::/*/
require __DIR__ . '/apis/apiGuest.php';

/*/:::::::::::::::::: Encrypt & Decrypt API (Agent & Driver) ::::::::::::::::::/*/
require __DIR__ . '/apis/apiEncryptDecrypt.php';


