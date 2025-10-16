@extends('layouts.portal.master')
@section('title')
    Subscription Plans
@endsection
@section('type')
    Pharmacy
@endsection
@section('style')
    <style>
        .nav.nav-pills {
            background: #d5cbcb59;
            border-radius: 0.75rem;
            position: relative;
        }

        .nav.nav-pills .active {
            background: #fff;
            border-radius: 0.75rem;
            position: relative;
        }

        .plan-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .plan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .loading-spinner {
            display: none;
        }

        .loading .loading-spinner {
            display: inline-block;
        }
    </style>
@endsection
@section('content')
    <div class="page-header bg-gradient-success position-relative m-3 border-radius-xl min-vh-50"
        style="background-image: url('{{ asset('portal/assets/img/Card Bg.png') }}');">
        <span class="mask bg-gradient-success opacity-2"></span>
        <div class="container  postion-relative z-index-2">
            <div class="row">
                <div class="col-md-6 mx-auto text-center mt-n5">
                    <h6 class="text-white">Pick the best plan for you</h6>
                    <p class="text-white">You have Free Unlimited Updates and Premium Support on each package.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-5">
        <div class="mt-n10 pt-n10">
            <div class="container">
                @if (session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="row mb-5">
                    <div class="col-lg-4 col-md-6 col-7 mx-auto text-center">
                        <div class="nav-wrapper mt-3 position-relative z-index-2">
                            <ul class="nav nav-pills nav-fill flex-row p-1" id="tabs-pricing" role="tablist">
                                @if ($plans->where('interval', 'month')->count() > 0)
                                    <li class="nav-item">
                                        <a class="nav-link mb-0 active" id="tabs-iconpricing-tab-1" data-bs-toggle="tab"
                                            href="#monthly" role="tab" aria-controls="monthly" aria-selected="true">
                                            Monthly
                                        </a>
                                    </li>
                                @endif
                                @if ($plans->where('interval', 'year')->count() > 0)
                                    <li class="nav-item">
                                        <a class="nav-link mb-0" id="tabs-iconpricing-tab-2" data-bs-toggle="tab"
                                            href="#annual" role="tab" aria-controls="annual" aria-selected="false">
                                            Annual
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="tab-content tab-space">
                    <div class="tab-pane active" id="monthly">
                        <div class="row d-flex justify-content-center">
                            @foreach ($plans->where('interval', 'month') as $plan)
                                <div class="col-lg-4 mb-lg-0 mb-4">
                                    <div class="card shadow-lg plan-card">
                                        <div class="card-header text-center pt-4 pb-3">
                                            <span
                                                class="badge rounded-pill bg-light text-dark w-100 mt-n2 mx-auto opacity-9">
                                                {{ $plan->name }}
                                            </span>
                                            <h1 class="font-weight-bold mt-2">
                                                <small
                                                    class="text-lg align-top me-1">$</small>{{ number_format($plan->price, 0) }}
                                                <small class="text-lg">/mo</small>
                                            </h1>
                                            @if ($plan->trial_days > 0)
                                                <small class="text-success">{{ $plan->trial_days }} days free trial</small>
                                            @endif
                                        </div>
                                        <div class="card-body text-lg-start text-center pt-0">
                                            @if ($plan->features)
                                                @foreach ($plan->features as $feature)
                                                    <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                        <i class="fa fa-check-circle text-success my-auto"
                                                            aria-hidden="true"></i>
                                                        <span class="ps-3">{{ $feature }}</span>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                    <i class="fa fa-check-circle text-success my-auto"
                                                        aria-hidden="true"></i>
                                                    <span class="ps-3">Full access to all features</span>
                                                </div>
                                                <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                    <i class="fa fa-check-circle text-success my-auto"
                                                        aria-hidden="true"></i>
                                                    <span class="ps-3">24/7 Premium support</span>
                                                </div>
                                                <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                    <i class="fa fa-check-circle text-success my-auto"
                                                        aria-hidden="true"></i>
                                                    <span class="ps-3">Free updates</span>
                                                </div>
                                            @endif

                                            @if ($currentSubscription && $currentSubscription->subscription_plan_id == $plan->id)
                                                <button class="btn btn-outline-success d-lg-block mt-3 mb-0" disabled>
                                                    Current Plan
                                                </button>
                                            @else
                                                <button
                                                    class="btn btn-icon bg-info text-white d-lg-block mt-3 mb-0 subscribe-btn"
                                                    data-plan-id="{{ $plan->id }}" data-interval="monthly"
                                                    data-bs-toggle="modal" data-bs-target="#paymentModal">
                                                    GET STARTED
                                                    <i class="fas fa-arrow-right ms-1"></i>
                                                    <span
                                                        class="loading-spinner spinner-border spinner-border-sm ms-2"></span>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="tab-pane" id="annual">
                        <div class="row d-flex justify-content-center">
                            @foreach ($plans->where('interval', 'year') as $plan)
                                <div class="col-lg-4 mb-lg-0 mb-4">
                                    <div class="card shadow-lg plan-card">
                                        <div class="card-header text-center pt-4 pb-3">
                                            <span
                                                class="badge rounded-pill bg-light text-dark w-100 mt-n2 mx-auto opacity-9">
                                                {{ $plan->name }}
                                            </span>
                                            <h1 class="font-weight-bold mt-2">
                                                <small
                                                    class="text-lg align-top me-1">$</small>{{ number_format($plan->price / 12, 0) }}
                                                <small class="text-lg">/mo</small>
                                            </h1>
                                            <div class="text-sm text-muted">
                                                Billed annually: ${{ number_format($plan->price, 0) }}
                                            </div>
                                            @if ($plan->trial_days > 0)
                                                <small class="text-success">{{ $plan->trial_days }} days free trial</small>
                                            @endif
                                        </div>
                                        <div class="card-body text-lg-start text-center pt-0">
                                            @if ($plan->features)
                                                @foreach ($plan->features as $feature)
                                                    <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                        <i class="fa fa-check-circle text-success my-auto"
                                                            aria-hidden="true"></i>
                                                        <span class="ps-3">{{ $feature }}</span>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                    <i class="fa fa-check-circle text-success my-auto"
                                                        aria-hidden="true"></i>
                                                    <span class="ps-3">Full access to all features</span>
                                                </div>
                                                <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                    <i class="fa fa-check-circle text-success my-auto"
                                                        aria-hidden="true"></i>
                                                    <span class="ps-3">24/7 Premium support</span>
                                                </div>
                                                <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                    <i class="fa fa-check-circle text-success my-auto"
                                                        aria-hidden="true"></i>
                                                    <span class="ps-3">Free updates</span>
                                                </div>
                                            @endif

                                            @if ($currentSubscription && $currentSubscription->subscription_plan_id == $plan->id)
                                                <button class="btn btn-outline-success d-lg-block mt-3 mb-0" disabled>
                                                    Current Plan
                                                </button>
                                            @else
                                                <button
                                                    class="btn btn-icon bg-dark text-white d-lg-block mt-3 mb-0 subscribe-btn"
                                                    data-plan-id="{{ $plan->id }}" data-interval="annual"
                                                    data-bs-toggle="modal" data-bs-target="#paymentModal">
                                                    GET STARTED
                                                    <i class="fas fa-arrow-right ms-1"></i>
                                                    <span
                                                        class="loading-spinner spinner-border spinner-border-sm ms-2"></span>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Payment Modal -->
                <div class="modal fade" id="paymentModal" tabindex="-1" role="dialog"
                    aria-labelledby="paymentModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content p-3">
                            <div class="modal-header">
                                <h5 class="modal-title" id="paymentModalLabel">Payment Method</h5>
                                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal"
                                    aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form id="paymentForm">
                                @csrf
                                <input type="hidden" id="selectedPlanId" name="plan_id">
                                <input type="hidden" id="selectedInterval" name="billing_interval">

                                <div class="modal-body">
                                    <!-- PayPal Option -->
                                    <div class="row border-radius-lg mb-3" style="border: 1px solid #cfcfcf;">
                                        <div class="form-check m-2">
                                            <input class="form-check-input" type="radio" name="payment_method"
                                                value="paypal" id="paypal">
                                            <label class="form-check-label d-flex align-items-center" for="paypal">
                                                <img src="{{ asset('portal/assets/img/paypal.png') }}"
                                                    style="max-height: 30px;" />
                                                <span class="ms-2">Pay with PayPal</span>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Stripe Option -->
                                    <div class="row border-radius-lg mb-3" style="border: 1px solid #cfcfcf;">
                                        <div class="form-check m-2">
                                            <input class="form-check-input" type="radio" name="payment_method"
                                                value="stripe" id="stripe">
                                            <label class="form-check-label d-flex align-items-center" for="stripe">
                                                <img src="{{ asset('portal/assets/img/stripe.png') }}"
                                                    style="max-height: 30px;" />
                                                <span class="ms-2">Pay with Credit Card</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="alert alert-info mt-3">
                                        <small>
                                            <i class="fa fa-info-circle me-2"></i>
                                            You'll be redirected to a secure payment page to complete your subscription.
                                            Your subscription will be automatically renewed. You can cancel anytime from
                                            your dashboard.
                                        </small>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="button" class="btn btn-outline-info btn-sm"
                                            data-bs-dismiss="modal">
                                            Cancel
                                        </button>
                                        <button type="submit" class="btn btn-info btn-sm text-white" id="payButton">
                                            <span class="button-text">CONTINUE TO PAYMENT</span>
                                            <span class="loading-spinner spinner-border spinner-border-sm ms-2"
                                                style="display: none;"></span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle plan selection
            document.querySelectorAll('.subscribe-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const planId = this.getAttribute('data-plan-id');
                    const interval = this.getAttribute('data-interval');

                    document.getElementById('selectedPlanId').value = planId;
                    document.getElementById('selectedInterval').value = interval;

                    // Clear any existing errors when selecting a new plan
                    clearErrors();
                });
            });

            // Handle payment method selection - Remove card details functionality
            document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    // No card details needed for hosted checkout
                    // Clear any existing errors when changing payment method
                    clearErrors();
                });
            });

            // Remove card number formatting since we're using hosted checkout

            // Function to clear error messages
            function clearErrors() {
                const errorAlerts = document.querySelectorAll('.alert-danger');
                errorAlerts.forEach(alert => {
                    alert.remove();
                });
            }

            // Handle form submission
            document.getElementById('paymentForm').addEventListener('submit', function(e) {
                e.preventDefault();

                // Clear any existing errors before new submission
                clearErrors();

                const payButton = document.getElementById('payButton');
                const buttonText = payButton.querySelector('.button-text');
                const spinner = payButton.querySelector('.loading-spinner');

                // Show loading state
                payButton.disabled = true;
                buttonText.textContent = 'Processing...';
                spinner.style.display = 'inline-block';

                const formData = new FormData(this);

                fetch('{{ route(request()->route()->getName() === 'doctor.subscription.plans' ? 'doctor.subscription.process' : (request()->route()->getName() === 'owner.subscription.plans' ? 'owner.subscription.process' : 'pharmacy.subscription.process')) }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Redirect to hosted checkout page
                            if (data.redirect_url) {
                                window.location.href = data.redirect_url;
                            } else {
                                // Show success message and reload
                                const alert = document.createElement('div');
                                alert.className = 'alert alert-success alert-dismissible fade show';
                                alert.innerHTML = `
                                ${data.message}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            `;
                                document.querySelector('.container').insertBefore(alert, document
                                    .querySelector('.row'));

                                // Close modal
                                const modal = bootstrap.Modal.getInstance(document.getElementById(
                                    'paymentModal'));
                                modal.hide();

                                // Reload after delay if no redirect
                                setTimeout(() => location.reload(), 2000);
                            }
                        } else {
                            throw new Error(data.message || 'Payment setup failed');
                        }
                    })
                    .catch(error => {
                        // Show error message
                        const alert = document.createElement('div');
                        alert.className = 'alert alert-danger alert-dismissible fade show';
                        alert.innerHTML = `
                        ${error.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                        document.querySelector('.modal-body').insertBefore(alert, document
                            .querySelector('.modal-body').firstChild);
                    })
                    .finally(() => {
                        // Reset button state
                        payButton.disabled = false;
                        buttonText.textContent = 'CONTINUE TO PAYMENT';
                        spinner.style.display = 'none';
                    });
            });
        });
    </script>
@endsection
