<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Question Has Been Answered</title>
    <style>
        /* Similar styling to your template */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .header {
            background: linear-gradient(135deg, #4f46e5 0%, #10b981 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }

        /* Add other styles as needed */
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Your Question Has Been Answered</h1>
        </div>

        <div class="content" style="padding: 30px;">
            <div class="greeting" style="font-size: 18px; color: #333; margin-bottom: 20px;">
                Hello {{ $user->first_name }},
            </div>

            <p>We're happy to inform you that your question has been answered by our team.</p>

            <div class="question-box"
                style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 20px; margin: 20px 0;">
                <h3 style="margin-top: 0; color: #047857;">Your Question:</h3>
                <div class="question-text" style="color: #333; font-size: 16px; line-height: 1.7;">
                    {{ $faq->question }}
                </div>
            </div>

            <div class="answer-box"
                style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin: 20px 0;">
                <h3 style="margin-top: 0; color: #1e40af;">Our Answer:</h3>
                <div class="answer-text" style="color: #333; font-size: 16px; line-height: 1.7;">
                    {{ $faq->answer }}
                </div>
            </div>

            <div style="text-align: center;">
                <a href="{{ $faqUrl }}" class="action-button"
                    style="display: inline-block; background: linear-gradient(135deg, #4f46e5 0%, #10b981 100%); color: white; padding: 14px 28px; text-decoration: none; border-radius: 6px; font-weight: 600; margin: 20px 0;">
                    View in FAQ Section
                </a>
            </div>

            <div class="footer"
                style="background-color: #f7fafc; padding: 20px; text-align: center; color: #718096; font-size: 14px; border-top: 1px solid #e2e8f0;">
                <p>This is an automated notification from {{ config('app.name') }}.</p>
                <p style="margin: 5px 0 0 0;">
                    <small>{{ now()->format('Y') }}</small>
                </p>
            </div>
        </div>
    </div>
</body>

</html>
