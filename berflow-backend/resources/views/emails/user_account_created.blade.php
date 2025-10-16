<x-mail::message>
    # Nurse Account Created

    Hello {{ $name }},

    Your nurse account has been successfully created. Here are your login credentials:

    **Email:** {{ $email }}
    **Temporary Password:** `<span style="font-family: monospace">{{ $password }}</span>`

    <x-mail::button :url="$login_url">
        Login to Your Account
    </x-mail::button>

    **Security Notice:**
    Please change your password immediately after first login. Do not share these credentials with anyone.

    <x-mail::panel>
        Account Type: **Nurse**
        Login URL: {{ config('app.url') }}
    </x-mail::panel>

    Thanks,<br>
    {{ config('app.name') }}
</x-mail::message>
