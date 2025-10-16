<x-mail::message>
# Hello, {{ $participant->name ?? '' }}

{!! $body !!}

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
