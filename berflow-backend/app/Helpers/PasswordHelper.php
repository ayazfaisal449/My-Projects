<?php

if (! function_exists('generateSecurePassword')) {

    function generateSecurePassword($length = 12)
    {

        $length = max(6, $length);

        $lowercase    = 'abcdefghijklmnopqrstuvwxyz';
        $uppercase    = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers      = '0123456789';
        $specialChars = '!@#$%^&*()_+-=[]{}|;:,.<>?';

        $password = '';

        $password .= $lowercase[random_int(0, strlen($lowercase) - 1)];
        $password .= $uppercase[random_int(0, strlen($uppercase) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];
        $password .= $specialChars[random_int(0, strlen($specialChars) - 1)];

        $allChars = $lowercase . $uppercase . $numbers . $specialChars;
        for ($i = 5; $i < $length; $i++) {
            $password .= $allChars[random_int(0, strlen($allChars) - 1)];
        }

        $passwordArray = str_split($password);
        shuffle($passwordArray);

        return implode('', $passwordArray);
    }
}

if (! function_exists('password_generate')) {

    function password_generate($length = 12)
    {
        return generateSecurePassword($length);
    }
}
