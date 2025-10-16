<x-mail::message>
# Hello,

Your two-factor authentication code is: **{{ $twoFactorCode }}**

This code will expire in 15 minutes.

If you did not request this, please ignore this email.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>

