<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plan Payment</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }

        .card {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border: 1px solid #ccc;
            width: 400px;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
        }

        #paypal-button-container,
        #card-button-container {
            margin-top: 20px;
        }
    </style>
</head>

<body>
    @php
        if ($package_id == '1') {
            $package_amount = basicPlan()->amount;
        } else {
            $package_amount = premiumPlan()->amount;
        }
        if ($package == 'six_month') {
            $installments = '6';
            $total_amount = $amount * 6;
        } elseif ($package == 'twelve_month') {
            $installments = '12';
            $total_amount = $amount * 12;
        } elseif ($package == 'twenty_four_month') {
            $installments = '24';
            $total_amount = $amount * 24;
        } else {
            $installments = '1';
            $total_amount = $amount;
        }
    @endphp
    <div class="card">
        <h2>{{ $plan_name }}</h2>
        @if ($installments == '1')
            <h3>{{ $installments }} installment of ${{ $amount }}</h3>
        @else
            <h3>{{ $installments }} Monthly installments of ${{ $amount }} per month.</h3>
        @endif
        <h3>Total Amount: ${{ $total_amount }}</h3>
        {{-- <h3>${{$amount}} with {{ucwords(str_replace("_"," ",$package))}}s installment</h3> --}}
        <div id="paypal-button-container"></div>
        <div id="card-button-container"></div>
        <div style="margin-top:20px;">
            <a href="{{ url('client/package/' . base64_encode(Auth::user()->id) . '?id=' . $package_id) }}"
                style="border: 1px solid grey; border-radius:7px; background:#01de98; padding:10px; text-decoration:none; color:white;">Go
                Back</a>
        </div>
    </div>

    <script
        src="https://www.paypal.com/sdk/js?client-id={{ env('PAYPAL_SANDBOX_CLIENT_ID') }}&vault=true&intent=subscription">
    </script>

    <script>
        // Get plan_id and finalAmount from the server-side variables passed via compact
        const planId = "{{ $plan_id }}";
        const finalAmount = "{{ $amount }}";
        const package_id = "{{ $package_id }}";
        const package_type = "{{ ucwords(str_replace('_', ' ', $package)) }}";
        const startTime = "{{ $startTime }}";
        const custom_user_id = "{{ Auth::user()->id }}";
        const change_plan = "{{ $change_plan ?? null }}";
        if (change_plan == "yes") {
            var change_sub = "?change_plan=yes";
        } else {
            var change_sub = "?change_plan=no";
        }

        //   console.log('Plan ID:', planId);
        //   console.log('Final Amount after discount:', finalAmount);

        // Render the PayPal button for PayPal payment
        paypal.Buttons({
            fundingSource: paypal.FUNDING.PAYPAL,
            createSubscription: function(data, actions) {
                return actions.subscription.create({
                    plan_id: planId, // Use the plan ID passed from controller
                    start_time: startTime,
                });
            },
            onApprove: function(data, actions) {
                // Handle subscription approval, for example, update the backend and redirect
                //   console.log('Subscription approved with subscription ID:', data.subscriptionID);
                window.location.href = "/client/subscribe_payment_success/" + package_id + "/" + package_type +
                    "/" + data.subscriptionID + change_sub; // Redirect after successful payment
            },
            onError: function(err) {
                console.error(err);
                alert('Something went wrong with PayPal payment.');
            }
        }).render('#paypal-button-container');

        // Render the PayPal button for credit/debit card payment
        paypal.Buttons({
            fundingSource: paypal.FUNDING.CARD, // Explicitly define credit/debit card option
            createSubscription: function(data, actions) {
                return actions.subscription.create({
                    plan_id: planId, // Use the same plan ID for card payments
                    start_time: startTime,
                });
            },
            onApprove: function(data, actions) {
                // Handle subscription approval
                //   console.log('Subscription approved with subscription ID:', data.subscriptionID);
                window.location.href = "/client/subscribe_payment_success/" + package_id + "/" + package_type +
                    "/" + data.subscriptionID + change_sub; // Redirect after successful payment
            },
            onError: function(err) {
                console.error(err);
                alert('Something went wrong with card payment.');
            }
        }).render('#card-button-container');
    </script>
</body>

</html>
