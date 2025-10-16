<x-mail::message>
# Welcome to {{ config('app.name') }}!

Hi @if($user->name) **{{ $user->name ?? '' }}** @endif,  

You've been invited to join our platform. Below are your login details:

---

**Login URL:** [Click here to login]({{ $url }})  
**Email:** {{ $user->email }}  
**Password:** {{ $password }}

Please change your password after your first login for security purposes.

<x-mail::button :url="$url">
Login to Your Account
</x-mail::button>

Thanks,  
{{ config('app.name') }} 
</x-mail::message>
