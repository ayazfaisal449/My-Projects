<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New FAQ Added</title>
    <style>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        .content {
            padding: 30px;
        }

        .greeting {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
        }

        .info-box {
            background-color: #f8f9ff;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin: 20px 0;
            border-radius: 0 4px 4px 0;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }

        .info-label {
            font-weight: 600;
            color: #555;
            min-width: 120px;
        }

        .info-value {
            color: #333;
            flex: 1;
            margin-left: 10px;
        }

        .question-box {
            background-color: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }

        .answer-box {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }

        .question-text,
        .answer-text {
            color: #333;
            font-size: 16px;
            line-height: 1.7;
            word-wrap: break-word;
        }

        .action-button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 28px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            text-align: center;
            margin: 20px 0;
            transition: transform 0.2s;
        }

        .action-button:hover {
            transform: translateY(-1px);
            text-decoration: none;
            color: white;
        }

        .footer {
            background-color: #f7fafc;
            padding: 20px;
            text-align: center;
            color: #718096;
            font-size: 14px;
            border-top: 1px solid #e2e8f0;
        }

        @media (max-width: 600px) {
            .container {
                margin: 10px;
                border-radius: 4px;
            }

            .content {
                padding: 20px;
            }

            .info-row {
                flex-direction: column;
                align-items: flex-start;
            }

            .info-value {
                margin-left: 0;
                margin-top: 5px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>New FAQ Added</h1>
            <p style="margin: 5px 0 0 0; opacity: 0.9;">Check it out!</p>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">
                Hello {{ $user->first_name }} {{ $user->last_name }},
            </div>

            <p>A new FAQ has been added to our knowledge base that might interest you:</p>

            <!-- FAQ Info -->
            <div class="info-box">
                <div class="info-row">
                    <span class="info-label">Added by:</span>
                    <span class="info-value">{{ $admin->first_name }} {{ $admin->last_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Added on:</span>
                    <span class="info-value">{{ $faq->created_at->format('M j, Y \a\t g:i A') }}</span>
                </div>
            </div>

            <!-- Question Text -->
            <div class="question-box">
                <h3 style="margin-top: 0; color: #d69e2e;">Question:</h3>
                <div class="question-text">
                    {{ $faq->question }}
                </div>
            </div>

            <!-- Answer Text -->
            <div class="answer-box">
                <h3 style="margin-top: 0; color: #047857;">Answer:</h3>
                <div class="answer-text">
                    {{ $faq->answer }}
                </div>
            </div>

            <!-- Action Button -->
            <div style="text-align: center;">
                <a href="{{ $faqUrl }}" class="action-button">
                    📋 View All FAQs
                </a>
            </div>

            <!-- Footer -->
            <div class="footer">
                <p>This is an automated notification from {{ config('app.name') }}.</p>
                <p style="margin: 5px 0 0 0;">
                    <small>{{ now()->format('Y') }}</small>
                </p>
            </div>
        </div>
    </div>
</body>

</html>
