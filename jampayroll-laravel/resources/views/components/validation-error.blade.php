@if ($errors->any())
<ul style="background-color: #ffe6e6; border: 1px solid #ff4d4d;font-size:13px; padding: 7px; border-radius: 5px; list-style-type: none;text-align: left;">
    @foreach ($errors->all() as $error)
        <li style="color: #cc0000; margin-bottom: 5px;">
            <i class="fa fa-exclamation-circle"></i> {{ $error }}
        </li>
    @endforeach
</ul>
@endif