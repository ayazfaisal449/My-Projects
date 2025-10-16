<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $subject }}</title>
    <style>
        /* ─────────  Basic responsive styles  ───────── */
        body {
            margin: 0;
            padding: 0;
            background: #f6f9fc;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #333;
        }

        .wrapper {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
        }

        .header {
            padding: 24px;
            text-align: center;
        }

        .content {
            padding: 24px;
            font-size: 16px;
            line-height: 1.5;
        }

        .attachments {
            margin: 24px 0 0;
            padding: 0 0 0 20px;
        }

        .attachments li {
            margin-bottom: 6px;
            font-size: 15px;
        }

        @media(max-width:620px) {
            .content {
                padding: 16px;
                font-size: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="header">
            <h1>{{ $subject }}</h1>
        </div>

        <div class="content">
            <p>Hi {{ $name }},</p>

            {{ $content }}

            {{-- Attached file names (if any) --}}
            @if (!empty($attachments))
                <p style="margin:24px 0 6px;"><strong>Attached file{{ count($attachments) > 1 ? 's' : '' }}:</strong></p>
                <ul class="attachments">
                    @foreach ($attachments as $file)
                        @php
                            $displayName = is_array($file)
                                ? $file['as'] ?? basename($file['path'])
                                : (is_object($file)
                                    ? $file->getClientOriginalName() ?? 'attachment'
                                    : basename($file));
                        @endphp
                        <li>{{ $displayName }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</body>

</html>
