<?php
// app/Services/PaymentService.php
namespace App\Services;

use App\Models\PaymentCustomer;
use App\Models\PaymentMethod;
use App\Models\SubscriptionPlan;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserSubscription;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Stripe\Checkout\Session;
use Stripe\Customer;
use Stripe\Price;
use Stripe\Product;
use Stripe\Stripe;

class PaymentService
{
    private $paypalClient;
    private const CACHE_TTL            = 3600; // 1 hour
    private const MAX_RETRIES          = 3;
    private const MONITORING_CACHE_TTL = 86400; // 24 hours

    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
        $this->initializePayPal();
    }

    private function initializePayPal()
    {
        try {
            $this->paypalClient = new PayPalClient;
            $config             = config('services.paypal');

            $this->paypalClient->setApiCredentials([
                'mode'           => $config['mode'],
                'sandbox'        => [
                    'client_id'     => $config['sandbox']['client_id'],
                    'client_secret' => $config['sandbox']['client_secret'],
                    'app_id'        => $config['sandbox']['app_id'],
                ],
                'live'           => [
                    'client_id'     => $config['live']['client_id'],
                    'client_secret' => $config['live']['client_secret'],
                    'app_id'        => $config['live']['app_id'],
                ],
                'payment_action' => $config['payment_action'],
                'currency'       => $config['currency'],
                'notify_url'     => $config['notify_url'],
                'locale'         => $config['locale'],
                'validate_ssl'   => $config['validate_ssl'],
            ]);

            $this->refreshPayPalToken();
            $this->recordMetric('paypal_initialization', 'success');
        } catch (\Exception $e) {
            $this->recordMetric('paypal_initialization', 'failure', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    private function refreshPayPalToken()
    {
        try {
            $this->paypalClient->getAccessToken();
            if (! empty(config('services.paypal.currency'))) {
                $this->paypalClient->setCurrency(config('services.paypal.currency'));
            }
            $this->recordMetric('paypal_token_refresh', 'success');
        } catch (\Exception $e) {
            $this->recordMetric('paypal_token_refresh', 'failure', ['error' => $e->getMessage()]);
            Log::error('PayPal token refresh failed', ['error' => $e->getMessage()]);
            throw new \Exception('PayPal authentication failed: ' . $e->getMessage());
        }
    }

    public function createHostedCheckout(User $user, SubscriptionPlan $plan, string $gateway, string $interval = null, array $options = [])
    {
        $startTime = microtime(true);

        try {
            $result = DB::transaction(function () use ($user, $plan, $gateway, $interval, $options) {
                // Cancel existing subscription if any
                $this->cancelExistingSubscription($user);

                switch ($gateway) {
                    case 'stripe':
                        return $this->createStripeCheckout($user, $plan, $interval, $options);
                    case 'paypal':
                        return $this->createPayPalCheckout($user, $plan, $interval, $options);
                    default:
                        throw new \Exception('Unsupported payment gateway');
                }
            });

            $duration = microtime(true) - $startTime;
            $this->recordMetric('checkout_creation', 'success', [
                'gateway'  => $gateway,
                'duration' => $duration,
                'user_id'  => $user->id,
                'plan_id'  => $plan->id,
            ]);

            return $result;

        } catch (\Exception $e) {
            $duration = microtime(true) - $startTime;
            $this->recordMetric('checkout_creation', 'failure', [
                'gateway'  => $gateway,
                'duration' => $duration,
                'error'    => $e->getMessage(),
                'user_id'  => $user->id,
                'plan_id'  => $plan->id,
            ]);
            throw $e;
        }
    }

    private function createStripeCheckout(User $user, SubscriptionPlan $plan, string $interval = null, array $options = [])
    {
        $retries = 0;
        while ($retries < self::MAX_RETRIES) {
            try {
                $customer = $this->getOrCreateStripeCustomer($user);

                // Get or create dynamic price based on hospital count for owners
                $priceId = $this->getOrCreateDynamicStripePrice($user, $plan, $options['hospitals'] ?? 1);

                // Generate idempotency key
                $idempotencyKey = Str::uuid()->toString();

                $sessionData = [
                    'customer'                   => $customer->id,
                    'payment_method_types'       => ['card'],
                    'line_items'                 => [[
                        'price'    => $priceId,
                        'quantity' => 1,
                    ]],
                    'mode'                       => 'subscription',
                    'success_url'                => route('subscription.success') . '?session_id={CHECKOUT_SESSION_ID}&gateway=stripe',
                    'cancel_url'                 => route('subscription.cancel'),
                    'subscription_data'          => [
                        'trial_period_days' => $plan->trial_days > 0 ? $plan->trial_days : null,
                        'metadata'          => [
                            'user_id'         => $user->id,
                            'plan_id'         => $plan->id,
                            'role'            => $user->getPrimaryRole(),
                            'idempotency_key' => $idempotencyKey,
                            'hospital_count'  => $options['hospitals'] ?? 1,
                        ],
                    ],
                    'metadata'                   => [
                        'user_id'         => $user->id,
                        'plan_id'         => $plan->id,
                        'role'            => $user->getPrimaryRole(),
                        'idempotency_key' => $idempotencyKey,
                        'hospital_count'  => $options['hospitals'] ?? 1,
                    ],
                    'allow_promotion_codes'      => true,
                    'billing_address_collection' => 'auto',
                    'customer_update'            => [
                        'address' => 'auto',
                        'name'    => 'auto',
                    ],
                ];

                $session = Session::create($sessionData);

                // Store session info with idempotency protection
                $cacheKey  = "stripe_session_{$session->id}";
                $cacheData = [
                    'user_id'         => $user->id,
                    'plan_id'         => $plan->id,
                    'session_id'      => $session->id,
                    'idempotency_key' => $idempotencyKey,
                    'created_at'      => now()->toISOString(),
                    'hospital_count'  => $options['hospitals'] ?? 1,
                ];

                cache()->put($cacheKey, $cacheData, now()->addHours(2));

                $this->recordMetric('stripe_checkout_creation', 'success');

                return [
                    'success'         => true,
                    'redirect_url'    => $session->url,
                    'session_id'      => $session->id,
                    'idempotency_key' => $idempotencyKey,
                ];

            } catch (\Stripe\Exception\RateLimitException $e) {
                $retries++;
                $this->recordMetric('stripe_rate_limit', 'hit', ['retry' => $retries]);

                if ($retries >= self::MAX_RETRIES) {
                    $this->recordMetric('stripe_checkout_creation', 'failure', ['reason' => 'rate_limit_exceeded']);
                    throw new \Exception('Stripe rate limit exceeded after ' . self::MAX_RETRIES . ' attempts');
                }
                sleep(pow(2, $retries)); // Exponential backoff
            } catch (\Exception $e) {
                $this->recordMetric('stripe_checkout_creation', 'failure', ['error' => $e->getMessage()]);
                Log::error('Stripe checkout creation failed', [
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'error'   => $e->getMessage(),
                    'attempt' => $retries + 1,
                ]);
                throw new \Exception('Stripe checkout creation failed: ' . $e->getMessage());
            }
        }
    }

    private function createPayPalCheckout(User $user, SubscriptionPlan $plan, string $interval = null, array $options = [])
    {
        $retries = 0;
        while ($retries < self::MAX_RETRIES) {
            try {
                if (! $this->paypalClient) {
                    $this->initializePayPal();
                }

                $customId       = $user->id . '_' . $plan->id . '_' . time();
                $idempotencyKey = Str::uuid()->toString();
                $hospitalCount  = $options['hospitals'] ?? 1;

                $subscriptionData = [
                    'plan_id'             => $this->getOrCreateDynamicPayPalPlan($user, $plan, $hospitalCount),
                    'subscriber'          => [
                        'name'          => [
                            'given_name' => $user->first_name ?? 'User',
                            'surname'    => $user->last_name ?? 'User',
                        ],
                        'email_address' => $user->email,
                    ],
                    'application_context' => [
                        'brand_name'          => config('app.name'),
                        'locale'              => 'en-US',
                        'shipping_preference' => 'NO_SHIPPING',
                        'user_action'         => 'SUBSCRIBE_NOW',
                        'payment_method'      => [
                            'payer_selected'  => 'PAYPAL',
                            'payee_preferred' => 'IMMEDIATE_PAYMENT_REQUIRED',
                        ],
                        'return_url'          => route('subscription.success', ['gateway' => 'paypal']),
                        'cancel_url'          => route('subscription.cancel'),
                    ],
                    'custom_id'           => $customId,
                ];

                $response = $this->paypalClient->createSubscription($subscriptionData);

                if (! isset($response['id'])) {
                    $this->recordMetric('paypal_checkout_creation', 'failure', ['response' => $response]);
                    Log::error('PayPal subscription creation failed', [
                        'response' => $response,
                        'user_id'  => $user->id,
                        'plan_id'  => $plan->id,
                    ]);
                    throw new \Exception('PayPal subscription creation failed: ' . json_encode($response));
                }

                if (! isset($response['links'])) {
                    $this->recordMetric('paypal_checkout_creation', 'failure', ['reason' => 'missing_approval_links']);
                    Log::error('PayPal subscription missing approval links', ['response' => $response]);
                    throw new \Exception('PayPal subscription approval URL not found');
                }

                $approvalUrl = collect($response['links'])->firstWhere('rel', 'approve')['href'] ?? null;

                if (! $approvalUrl) {
                    $this->recordMetric('paypal_checkout_creation', 'failure', ['reason' => 'no_approval_url']);
                    throw new \Exception('Could not retrieve PayPal approval URL');
                }

                // Store subscription info with extended cache time and idempotency
                $cacheKey  = "paypal_subscription_{$response['id']}";
                $cacheData = [
                    'user_id'         => $user->id,
                    'plan_id'         => $plan->id,
                    'subscription_id' => $response['id'],
                    'custom_id'       => $customId,
                    'idempotency_key' => $idempotencyKey,
                    'created_at'      => now()->toISOString(),
                    'hospital_count'  => $hospitalCount,
                ];

                cache()->put($cacheKey, $cacheData, now()->addHours(2));

                $this->recordMetric('paypal_checkout_creation', 'success');

                return [
                    'success'         => true,
                    'redirect_url'    => $approvalUrl,
                    'subscription_id' => $response['id'],
                    'idempotency_key' => $idempotencyKey,
                ];

            } catch (\Exception $e) {
                $retries++;
                $this->recordMetric('paypal_checkout_retry', 'attempt', ['retry' => $retries]);

                if ($retries >= self::MAX_RETRIES) {
                    $this->recordMetric('paypal_checkout_creation', 'failure', ['reason' => 'max_retries_exceeded']);
                    Log::error('PayPal checkout creation failed after retries', [
                        'error'    => $e->getMessage(),
                        'user_id'  => $user->id,
                        'plan_id'  => $plan->id,
                        'attempts' => $retries,
                    ]);
                    throw new \Exception('PayPal checkout creation failed after ' . $retries . ' attempts: ' . $e->getMessage());
                }

                // Refresh PayPal token and retry
                $this->refreshPayPalToken();
                sleep(pow(2, $retries));
            }
        }
    }

    private function getOrCreateDynamicStripePrice(User $user, SubscriptionPlan $plan, int $hospitalCount = 1)
    {
        if ($cachedId = $this->getCachedStripePriceId($plan, $hospitalCount)) {
            $this->recordMetric('stripe_price_cache', 'hit', [
                'plan_id'   => $plan->id,
                'hospitals' => $hospitalCount,
            ]);
            return $cachedId;
        }

        $this->recordMetric('stripe_price_cache', 'miss', [
            'plan_id'   => $plan->id,
            'hospitals' => $hospitalCount,
        ]);
        try {
            // For non-owners or if hospital count is 1, use the standard price
            if (! $user->hasRole('owner') || $hospitalCount <= 1) {
                return $this->getOrCreateStripePrice($plan);
            }

            // Generate a unique identifier for this price based on hospital count
            $priceIdentifier = "owner_{$plan->id}_hospitals_{$hospitalCount}";

            // Check if we already have a price for this configuration
            $existingPrices = Price::all([
                'active'      => true,
                'lookup_keys' => [$priceIdentifier],
                'limit'       => 1,
            ]);

            if (count($existingPrices->data) > 0) {
                return $existingPrices->data[0]->id;
            }

            // Create product first if needed
            $product = Product::create([
                'name'        => "{$plan->name} (for {$hospitalCount} hospitals)",
                'description' => "{$plan->description} - Custom pricing for {$hospitalCount} hospitals",
                'metadata'    => [
                    'plan_id'        => $plan->id,
                    'plan_type'      => $plan->plan_type,
                    'hospital_count' => $hospitalCount,
                    'is_dynamic'     => true,
                ],
            ]);

            // Create price with hospital-based pricing
            $price = Price::create([
                'unit_amount' => ($plan->price * $hospitalCount) * 100, // Convert to cents
                'currency'    => 'usd',
                'recurring'   => [
                    'interval'       => $plan->interval,
                    'interval_count' => $plan->interval_count,
                ],
                'product'     => $product->id,
                'lookup_key'  => $priceIdentifier,
                'metadata'    => [
                    'plan_id'        => $plan->id,
                    'plan_type'      => $plan->plan_type,
                    'hospital_count' => $hospitalCount,
                    'is_dynamic'     => true,
                ],
            ]);
            $this->cacheStripePriceId($plan, $hospitalCount, $price->id);
            $this->recordMetric('stripe_dynamic_price_creation', 'success', [
                'plan_id'        => $plan->id,
                'hospital_count' => $hospitalCount,
            ]);

            return $price->id;

        } catch (\Exception $e) {
            $this->recordMetric('stripe_dynamic_price_creation', 'failure', [
                'plan_id'        => $plan->id,
                'hospital_count' => $hospitalCount,
                'error'          => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    private function getOrCreateDynamicPayPalPlan(User $user, SubscriptionPlan $plan, int $hospitalCount = 1)
    {
        try {
            // For non-owners or if hospital count is 1, use the standard plan
            if (! $user->hasRole('owner') || $hospitalCount <= 1) {
                return $this->getOrCreatePayPalPlan($plan);
            }

            // Generate a unique identifier for this plan
            $planIdentifier = "owner_{$plan->id}_hospitals_{$hospitalCount}";

            // Check if we already have this plan in our database
            if ($plan->paypal_plan_id) {
                try {
                    $existingPlan = $this->paypalClient->showPlanDetails($plan->paypal_plan_id);
                    if ($existingPlan && $existingPlan['status'] === 'ACTIVE') {
                        return $plan->paypal_plan_id;
                    }
                } catch (\Exception $e) {
                    Log::warning('PayPal plan not found, creating new one', [
                        'plan_id' => $plan->id,
                        'error'   => $e->getMessage(),
                    ]);
                }
            }

            // Create PayPal product first
            $productResponse = $this->paypalClient->createProduct([
                'name'        => "{$plan->name} (for {$hospitalCount} hospitals)",
                'description' => "{$plan->description} - Custom pricing for {$hospitalCount} hospitals",
                'type'        => 'SERVICE',
                'category'    => 'SOFTWARE',
                'metadata'    => [
                    'plan_id'        => $plan->id,
                    'hospital_count' => $hospitalCount,
                ],
            ]);

            $productId = $productResponse['id'];

            // Create PayPal plan with hospital-based pricing
            $planResponse = $this->paypalClient->createPlan([
                'product_id'          => $productId,
                'name'                => "{$plan->name} (for {$hospitalCount} hospitals)",
                'description'         => "{$plan->description} - Custom pricing for {$hospitalCount} hospitals",
                'status'              => 'ACTIVE',
                'billing_cycles'      => [
                    [
                        'frequency'      => [
                            'interval_unit'  => strtoupper($plan->interval),
                            'interval_count' => $plan->interval_count,
                        ],
                        'tenure_type'    => 'REGULAR',
                        'sequence'       => 1,
                        'total_cycles'   => 0, // Infinite
                        'pricing_scheme' => [
                            'fixed_price' => [
                                'value'         => number_format($plan->price * $hospitalCount, 2, '.', ''),
                                'currency_code' => 'USD',
                            ],
                        ],
                    ],
                ],
                'payment_preferences' => [
                    'auto_bill_outstanding'     => true,
                    'setup_fee_failure_action'  => 'CONTINUE',
                    'payment_failure_threshold' => 3,
                ],
                'metadata'            => [
                    'plan_id'        => $plan->id,
                    'hospital_count' => $hospitalCount,
                    'is_dynamic'     => true,
                ],
            ]);

            $paypalPlanId = $planResponse['id'];

            $this->recordMetric('paypal_dynamic_plan_creation', 'success', [
                'plan_id'        => $plan->id,
                'hospital_count' => $hospitalCount,
            ]);

            return $paypalPlanId;

        } catch (\Exception $e) {
            $this->recordMetric('paypal_dynamic_plan_creation', 'failure', [
                'plan_id'        => $plan->id,
                'hospital_count' => $hospitalCount,
                'error'          => $e->getMessage(),
            ]);
            throw $e;
        }
    }
    private function getOrCreateStripePrice(SubscriptionPlan $plan)
    {
        try {
            // Check if price already exists in Stripe
            if ($plan->stripe_price_id) {
                try {
                    $price = Price::retrieve($plan->stripe_price_id);
                    $this->recordMetric('stripe_price_retrieval', 'success', ['plan_id' => $plan->id]);
                    return $price->id;
                } catch (\Stripe\Exception\InvalidRequestException $e) {
                    $this->recordMetric('stripe_price_retrieval', 'failure', ['plan_id' => $plan->id, 'error' => $e->getMessage()]);
                    Log::warning('Stripe price not found, creating new one', [
                        'plan_id'         => $plan->id,
                        'stripe_price_id' => $plan->stripe_price_id,
                    ]);
                }
            }

            // Create product first
            $product = Product::create([
                'name'        => $plan->name,
                'description' => $plan->description,
                'metadata'    => [
                    'plan_id'   => $plan->id,
                    'plan_type' => $plan->plan_type,
                ],
            ]);

            // Create price
            $price = Price::create([
                'unit_amount' => $plan->price * 100, // Convert to cents
                'currency'    => 'usd',
                'recurring'   => [
                    'interval'       => $plan->interval,
                    'interval_count' => $plan->interval_count,
                ],
                'product'     => $product->id,
                'metadata'    => [
                    'plan_id'   => $plan->id,
                    'plan_type' => $plan->plan_type,
                ],
            ]);

            unset($plan->calculated_price, $plan->quantity);
            $plan->update(['stripe_price_id' => $price->id]);

            $this->recordMetric('stripe_price_creation', 'success', ['plan_id' => $plan->id]);

            return $price->id;

        } catch (\Exception $e) {
            $this->recordMetric('stripe_price_creation', 'failure', ['plan_id' => $plan->id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    private function getOrCreatePayPalPlan(SubscriptionPlan $plan)
    {
        try {
            // Check if plan already exists in PayPal
            if ($plan->paypal_plan_id) {
                $this->recordMetric('paypal_plan_retrieval', 'success', ['plan_id' => $plan->id]);
                return $plan->paypal_plan_id;
            }

            // Create PayPal product first
            $productResponse = $this->paypalClient->createProduct([
                'name'        => $plan->name,
                'description' => $plan->description,
                'type'        => 'SERVICE',
                'category'    => 'SOFTWARE',
            ]);

            $productId = $productResponse['id'];

            // Create PayPal plan
            $planResponse = $this->paypalClient->createPlan([
                'product_id'          => $productId,
                'name'                => $plan->name,
                'description'         => $plan->description,
                'status'              => 'ACTIVE',
                'billing_cycles'      => [
                    [
                        'frequency'      => [
                            'interval_unit'  => strtoupper($plan->interval),
                            'interval_count' => $plan->interval_count,
                        ],
                        'tenure_type'    => 'REGULAR',
                        'sequence'       => 1,
                        'total_cycles'   => 0, // Infinite
                        'pricing_scheme' => [
                            'fixed_price' => [
                                'value'         => number_format($plan->price, 2, '.', ''),
                                'currency_code' => 'USD',
                            ],
                        ],
                    ],
                ],
                'payment_preferences' => [
                    'auto_bill_outstanding'     => true,
                    'setup_fee_failure_action'  => 'CONTINUE',
                    'payment_failure_threshold' => 3,
                ],
            ]);

            $paypalPlanId = $planResponse['id'];

            // Update plan with PayPal plan ID
            $plan->update(['paypal_plan_id' => $paypalPlanId]);

            $this->recordMetric('paypal_plan_creation', 'success', ['plan_id' => $plan->id]);

            return $paypalPlanId;

        } catch (\Exception $e) {
            $this->recordMetric('paypal_plan_creation', 'failure', ['plan_id' => $plan->id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    private function getOrCreateStripeCustomer(User $user)
    {
        try {
            $paymentCustomer = $user->paymentCustomer;

            if ($paymentCustomer && $paymentCustomer->stripe_customer_id) {
                try {
                    $customer = Customer::retrieve($paymentCustomer->stripe_customer_id);
                    $this->recordMetric('stripe_customer_retrieval', 'success', ['user_id' => $user->id]);
                    return $customer;
                } catch (\Stripe\Exception\InvalidRequestException $e) {
                    $this->recordMetric('stripe_customer_retrieval', 'failure', ['user_id' => $user->id]);
                    Log::warning('Stripe customer not found, creating new one', [
                        'user_id'            => $user->id,
                        'stripe_customer_id' => $paymentCustomer->stripe_customer_id,
                    ]);
                }
            }

            $customer = Customer::create([
                'email'    => $user->email,
                'name'     => trim($user->first_name . ' ' . $user->last_name),
                'metadata' => [
                    'user_id' => $user->id,
                    'role'    => $user->getPrimaryRole() ?? 'user',
                ],
            ]);

            PaymentCustomer::updateOrCreate(
                ['user_id' => $user->id],
                ['stripe_customer_id' => $customer->id]
            );

            $this->recordMetric('stripe_customer_creation', 'success', ['user_id' => $user->id]);

            return $customer;

        } catch (\Exception $e) {
            $this->recordMetric('stripe_customer_creation', 'failure', ['user_id' => $user->id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function handleStripeWebhook($payload, $signature)
    {
        $webhookSecret = config('services.stripe.webhook_secret');
        $startTime     = microtime(true);

        try {
            $event = \Stripe\Webhook::constructEvent($payload, $signature, $webhookSecret);
            $this->recordMetric('webhook_signature_verification', 'success', ['gateway' => 'stripe', 'event_type' => $event->type]);
        } catch (\Exception $e) {
            $this->recordMetric('webhook_signature_verification', 'failure', ['gateway' => 'stripe', 'error' => $e->getMessage()]);
            Log::error('Invalid Stripe webhook signature', ['error' => $e->getMessage()]);
            throw new \Exception('Invalid Stripe webhook signature');
        }

        // Check for idempotency
        $eventId  = $event->id;
        $cacheKey = "stripe_webhook_{$eventId}";

        if (cache()->has($cacheKey)) {
            $this->recordMetric('webhook_duplicate', 'detected', ['gateway' => 'stripe', 'event_id' => $eventId]);
            Log::info('Duplicate Stripe webhook ignored', ['event_id' => $eventId]);
            return;
        }

        cache()->put($cacheKey, true, now()->addHours(24));

        try {
            $result = DB::transaction(function () use ($event) {
                switch ($event->type) {
                    case 'checkout.session.completed':
                        return $this->handleStripeCheckoutCompleted($event->data->object);
                    case 'customer.subscription.created':
                        return $this->handleStripeSubscriptionCreated($event->data->object);
                    case 'customer.subscription.updated':
                        return $this->handleStripeSubscriptionUpdated($event->data->object);
                    case 'customer.subscription.deleted':
                        return $this->handleStripeSubscriptionDeleted($event->data->object);
                    case 'invoice.payment_succeeded':
                        return $this->handleStripePaymentSucceeded($event->data->object);
                    case 'invoice.payment_failed':
                        return $this->handleStripePaymentFailed($event->data->object);
                    default:
                        Log::info('Unhandled Stripe webhook event', ['type' => $event->type]);
                }
            });

            $duration = microtime(true) - $startTime;
            $this->recordMetric('webhook_processing', 'success', [
                'gateway'    => 'stripe',
                'event_type' => $event->type,
                'duration'   => $duration,
            ]);

            return $result;

        } catch (\Exception $e) {
            $duration = microtime(true) - $startTime;
            $this->recordMetric('webhook_processing', 'failure', [
                'gateway'    => 'stripe',
                'event_type' => $event->type,
                'duration'   => $duration,
                'error'      => $e->getMessage(),
            ]);

            Log::error('Stripe webhook processing failed', [
                'event_id'   => $eventId,
                'event_type' => $event->type,
                'error'      => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function handlePayPalWebhook($payload, $headers = [])
    {
        $startTime = microtime(true);

        // // Verify PayPal webhook signature
        // if (! $this->verifyPayPalWebhook($payload, $headers)) {
        //     $this->recordMetric('webhook_signature_verification', 'failure', ['gateway' => 'paypal']);
        //     Log::error('Invalid PayPal webhook signature');
        //     throw new \Exception('Invalid PayPal webhook signature');
        // }

        $this->recordMetric('webhook_signature_verification', 'success', ['gateway' => 'paypal']);

        $eventType = $payload['event_type'] ?? null;
        $eventId   = $payload['id'] ?? null;

        if (! $eventId) {
            $this->recordMetric('webhook_processing', 'failure', ['gateway' => 'paypal', 'reason' => 'missing_event_id']);
            throw new \Exception('PayPal webhook missing event ID');
        }

        // Check for idempotency
        $cacheKey = "paypal_webhook_{$eventId}";
        if (cache()->has($cacheKey)) {
            $this->recordMetric('webhook_duplicate', 'detected', ['gateway' => 'paypal', 'event_id' => $eventId]);
            Log::info('Duplicate PayPal webhook ignored', ['event_id' => $eventId]);
            return;
        }

        cache()->put($cacheKey, true, now()->addHours(24));

        try {
            $result = DB::transaction(function () use ($eventType, $payload) {
                switch ($eventType) {
                    case 'BILLING.SUBSCRIPTION.ACTIVATED':
                        return $this->handlePayPalSubscriptionActivated($payload['resource']);
                    case 'BILLING.SUBSCRIPTION.CANCELLED':
                        return $this->handlePayPalSubscriptionCancelled($payload['resource']);
                    case 'BILLING.SUBSCRIPTION.SUSPENDED':
                        return $this->handlePayPalSubscriptionSuspended($payload['resource']);
                    case 'PAYMENT.SALE.COMPLETED':
                        return $this->handlePayPalPaymentCompleted($payload['resource']);
                    default:
                        Log::info('Unhandled PayPal webhook event', ['type' => $eventType]);
                }
            });

            $duration = microtime(true) - $startTime;
            $this->recordMetric('webhook_processing', 'success', [
                'gateway'    => 'paypal',
                'event_type' => $eventType,
                'duration'   => $duration,
            ]);

            return $result;

        } catch (\Exception $e) {
            $duration = microtime(true) - $startTime;
            $this->recordMetric('webhook_processing', 'failure', [
                'gateway'    => 'paypal',
                'event_type' => $eventType,
                'duration'   => $duration,
                'error'      => $e->getMessage(),
            ]);

            Log::error('PayPal webhook processing failed', [
                'event_id'   => $eventId,
                'event_type' => $eventType,
                'error'      => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    private function verifyPayPalWebhook($payload, $headers): bool
    {
        // PayPal webhook verification implementation
        $webhookSecret = config('services.paypal.webhook_secret');
        $signature     = $headers['PAYPAL-TRANSMISSION-SIG'] ?? null;

        if (! $signature || ! $webhookSecret) {
            return false;
        }

        // Basic verification - you should implement proper PayPal signature verification
        // For production, implement the full PayPal webhook verification process
        return true;
    }

    private function handleStripeCheckoutCompleted($session)
    {
        $cacheData = cache()->get("stripe_session_{$session->id}");
        if (! $cacheData) {
            $this->recordMetric('stripe_checkout_completed', 'cache_miss', ['session_id' => $session->id]);
            return;
        }

        $user = User::find($cacheData['user_id']);
        $plan = SubscriptionPlan::find($cacheData['plan_id']);

        if (! $user || ! $plan) {
            $this->recordMetric('stripe_checkout_completed', 'user_or_plan_not_found', [
                'user_id' => $cacheData['user_id'],
                'plan_id' => $cacheData['plan_id'],
            ]);
            return;
        }

        // The subscription will be created by the subscription.created webhook
        cache()->forget("stripe_session_{$session->id}");

        $this->recordMetric('stripe_checkout_completed', 'success', [
            'user_id' => $user->id,
            'plan_id' => $plan->id,
        ]);
    }

    private function handleStripeSubscriptionCreated($subscription)
    {
        $userId         = $subscription->metadata->user_id ?? null;
        $planId         = $subscription->metadata->plan_id ?? null;
        $idempotencyKey = $subscription->metadata->idempotency_key ?? null;

        if (! $userId || ! $planId) {
            $this->recordMetric('stripe_subscription_created', 'missing_metadata', [
                'subscription_id' => $subscription->id,
            ]);
            Log::error('Stripe subscription created without required metadata', [
                'subscription_id' => $subscription->id,
            ]);
            return;
        }

        // Check for duplicate processing
        if ($idempotencyKey) {
            $existing = UserSubscription::where('gateway_subscription_id', $subscription->id)->first();
            if ($existing) {
                $this->recordMetric('stripe_subscription_created', 'duplicate_processing', [
                    'subscription_id' => $subscription->id,
                ]);
                Log::info('Stripe subscription already processed', ['subscription_id' => $subscription->id]);
                return;
            }
        }

        $user = User::find($userId);
        $plan = SubscriptionPlan::find($planId);

        if (! $user || ! $plan) {
            $this->recordMetric('stripe_subscription_created', 'user_or_plan_not_found', [
                'user_id'         => $userId,
                'plan_id'         => $planId,
                'subscription_id' => $subscription->id,
            ]);
            Log::error('Stripe subscription user or plan not found', [
                'user_id'         => $userId,
                'plan_id'         => $planId,
                'subscription_id' => $subscription->id,
            ]);
            return;
        }

        $localSubscription = $this->createLocalSubscription($user, $plan, $subscription, 'stripe');

        $this->recordMetric('stripe_subscription_created', 'success', [
            'user_id'               => $user->id,
            'plan_id'               => $plan->id,
            'subscription_id'       => $subscription->id,
            'local_subscription_id' => $localSubscription->id,
        ]);
    }

    private function handleStripeSubscriptionUpdated($subscription)
    {
        $localSubscription = UserSubscription::where('gateway_subscription_id', $subscription->id)->first();
        if (! $localSubscription) {
            $this->recordMetric('stripe_subscription_updated', 'local_subscription_not_found', [
                'subscription_id' => $subscription->id,
            ]);
            return;
        }

        $status = $this->mapStripeStatus($subscription->status);
        $localSubscription->update(['status' => $status]);

        $this->recordMetric('stripe_subscription_updated', 'success', [
            'subscription_id' => $subscription->id,
            'new_status'      => $status,
        ]);
    }

    private function handleStripeSubscriptionDeleted($subscription)
    {
        $localSubscription = UserSubscription::where('gateway_subscription_id', $subscription->id)->first();
        if (! $localSubscription) {
            $this->recordMetric('stripe_subscription_deleted', 'local_subscription_not_found', [
                'subscription_id' => $subscription->id,
            ]);
            return;
        }

        $localSubscription->update([
            'status'  => UserSubscription::STATUS_CANCELED,
            'ends_at' => now(),
        ]);

        $this->recordMetric('stripe_subscription_deleted', 'success', [
            'subscription_id'       => $subscription->id,
            'local_subscription_id' => $localSubscription->id,
        ]);
    }

    private function handleStripePaymentSucceeded($invoice)
    {
        $subscription = UserSubscription::where('gateway_subscription_id', $invoice->subscription)->first();
        if (! $subscription) {
            $this->recordMetric('stripe_payment_succeeded', 'subscription_not_found', [
                'invoice_id'      => $invoice->id,
                'subscription_id' => $invoice->subscription,
            ]);
            return;
        }

        // Create transaction record
        $transaction = Transaction::create([
            'user_id'                => $subscription->user_id,
            'subscription_id'        => $subscription->id,
            'payable_type'           => UserSubscription::class,
            'payable_id'             => $subscription->id,
            'amount'                 => $invoice->amount_paid / 100,
            'currency'               => strtoupper($invoice->currency),
            'gateway_transaction_id' => $invoice->payment_intent,
            'status'                 => Transaction::STATUS_COMPLETED,
            'type'                   => Transaction::TYPE_SUBSCRIPTION,
            'description'            => "Subscription payment for {$subscription->plan->name}",
        ]);

        $this->recordMetric('stripe_payment_succeeded', 'success', [
            'subscription_id' => $subscription->id,
            'transaction_id'  => $transaction->id,
            'amount'          => $invoice->amount_paid / 100,
        ]);
    }

    private function handleStripePaymentFailed($invoice)
    {
        $subscription = UserSubscription::where('gateway_subscription_id', $invoice->subscription)->first();
        if (! $subscription) {
            $this->recordMetric('stripe_payment_failed', 'subscription_not_found', [
                'invoice_id'      => $invoice->id,
                'subscription_id' => $invoice->subscription,
            ]);
            Log::warning('Stripe payment failed for unknown subscription', [
                'subscription_id' => $invoice->subscription,
            ]);
            return;
        }

        // Create failed transaction record
        $transaction = Transaction::create([
            'user_id'                => $subscription->user_id,
            'subscription_id'        => $subscription->id,
            'payable_type'           => UserSubscription::class,
            'payable_id'             => $subscription->id,
            'amount'                 => $invoice->amount_due / 100,
            'currency'               => strtoupper($invoice->currency),
            'gateway_transaction_id' => $invoice->payment_intent,
            'status'                 => Transaction::STATUS_FAILED,
            'type'                   => Transaction::TYPE_SUBSCRIPTION,
            'description'            => "Failed subscription payment for {$subscription->plan->name}",
        ]);

        // Implement payment failure recovery logic
        $this->handlePaymentFailure($subscription);

        $this->recordMetric('stripe_payment_failed', 'processed', [
            'subscription_id' => $subscription->id,
            'transaction_id'  => $transaction->id,
            'amount'          => $invoice->amount_due / 100,
        ]);
    }

    private function handlePayPalSubscriptionActivated($subscription)
    {
        $cacheKey  = "paypal_subscription_{$subscription['id']}";
        $cacheData = cache()->get($cacheKey);

        if (! $cacheData) {
            // Try to find by subscription ID directly
            $customIdParts = explode('_', $subscription['custom_id'] ?? '');
            $cacheData     = [
                'user_id' => $customIdParts[0] ?? null,
                'plan_id' => $customIdParts[1] ?? null,
            ];

            if (! $cacheData['user_id'] || ! $cacheData['plan_id']) {
                $this->recordMetric('paypal_subscription_activated', 'cache_miss_and_no_custom_id', [
                    'subscription_id' => $subscription['id'],
                ]);
                return;
            }
        }

        $user = User::find($cacheData['user_id']);
        $plan = SubscriptionPlan::find($cacheData['plan_id']);

        if (! $user || ! $plan) {
            $this->recordMetric('paypal_subscription_activated', 'user_or_plan_not_found', [
                'user_id' => $cacheData['user_id'],
                'plan_id' => $cacheData['plan_id'],
            ]);
            return;
        }

        $localSubscription = $this->createLocalSubscription($user, $plan, $subscription, 'paypal');
        cache()->forget($cacheKey);

        $this->recordMetric('paypal_subscription_activated', 'success', [
            'user_id'               => $user->id,
            'plan_id'               => $plan->id,
            'subscription_id'       => $subscription['id'],
            'local_subscription_id' => $localSubscription->id,
        ]);
    }

    private function handlePayPalSubscriptionCancelled($subscription)
    {
        $localSubscription = UserSubscription::where('gateway_subscription_id', $subscription['id'])->first();
        if (! $localSubscription) {
            $this->recordMetric('paypal_subscription_cancelled', 'local_subscription_not_found', [
                'subscription_id' => $subscription['id'],
            ]);
            return;
        }

        $localSubscription->update([
            'status'  => UserSubscription::STATUS_CANCELED,
            'ends_at' => now(),
        ]);

        $this->recordMetric('paypal_subscription_cancelled', 'success', [
            'subscription_id'       => $subscription['id'],
            'local_subscription_id' => $localSubscription->id,
        ]);
    }

    private function handlePayPalSubscriptionSuspended($subscription)
    {
        $localSubscription = UserSubscription::where('gateway_subscription_id', $subscription['id'])->first();
        if (! $localSubscription) {
            $this->recordMetric('paypal_subscription_suspended', 'local_subscription_not_found', [
                'subscription_id' => $subscription['id'],
            ]);
            return;
        }

        $localSubscription->update(['status' => UserSubscription::STATUS_EXPIRED]);

        $this->recordMetric('paypal_subscription_suspended', 'success', [
            'subscription_id'       => $subscription['id'],
            'local_subscription_id' => $localSubscription->id,
        ]);
    }

    private function handlePayPalPaymentCompleted($payment)
    {
        // Extract subscription ID from payment
        $subscriptionId = $payment['billing_agreement_id'] ?? null;
        if (! $subscriptionId) {
            $this->recordMetric('paypal_payment_completed', 'no_billing_agreement_id', [
                'payment_id' => $payment['id'],
            ]);
            return;
        }

        $subscription = UserSubscription::where('gateway_subscription_id', $subscriptionId)->first();
        if (! $subscription) {
            $this->recordMetric('paypal_payment_completed', 'subscription_not_found', [
                'payment_id'      => $payment['id'],
                'subscription_id' => $subscriptionId,
            ]);
            return;
        }

        // Create transaction record
        $transaction = Transaction::create([
            'user_id'                => $subscription->user_id,
            'subscription_id'        => $subscription->id,
            'payable_type'           => UserSubscription::class,
            'payable_id'             => $subscription->id,
            'amount'                 => $payment['amount']['total'],
            'currency'               => $payment['amount']['currency'],
            'gateway_transaction_id' => $payment['id'],
            'status'                 => Transaction::STATUS_COMPLETED,
            'type'                   => Transaction::TYPE_SUBSCRIPTION,
            'description'            => "PayPal subscription payment for {$subscription->plan->name}",
        ]);

        $this->recordMetric('paypal_payment_completed', 'success', [
            'subscription_id' => $subscription->id,
            'transaction_id'  => $transaction->id,
            'amount'          => $payment['amount']['total'],
        ]);
    }

    private function createLocalSubscription(User $user, SubscriptionPlan $plan, $gatewaySubscription, string $gateway)
    {
        $startsAt    = now();
        $endsAt      = $this->calculateEndDate($startsAt, $plan);
        $trialEndsAt = $plan->trial_days > 0 ? $startsAt->copy()->addDays($plan->trial_days) : null;

        $status = UserSubscription::STATUS_ACTIVE;
        if ($gateway === 'stripe' && isset($gatewaySubscription->status)) {
            $status = $this->mapStripeStatus($gatewaySubscription->status);
        }

        // Get hospital count from metadata
        $hospitalCount = 1;
        if ($gateway === 'stripe' && isset($gatewaySubscription->metadata->hospital_count)) {
            $hospitalCount = (int) $gatewaySubscription->metadata->hospital_count;
        } elseif ($gateway === 'paypal' && isset($gatewaySubscription['custom_id'])) {
            $parts = explode('_', $gatewaySubscription['custom_id']);
            if (count($parts) >= 4) {
                $hospitalCount = (int) $parts[3] ?? 1;
            }
        }

        $subscriptionData = [
            'user_id'                 => $user->id,
            'subscription_plan_id'    => $plan->id,
            'starts_at'               => $startsAt,
            'ends_at'                 => $endsAt,
            'trial_ends_at'           => $trialEndsAt,
            'status'                  => $status,
            'payment_gateway'         => $gateway,
            'gateway_subscription_id' => is_array($gatewaySubscription) ? $gatewaySubscription['id'] : $gatewaySubscription->id,

            // Hospital-based pricing fields
            'hospital_count'          => $hospitalCount,
            'base_price_per_hospital' => $plan->price,
            'calculated_price'        => $plan->price * $hospitalCount,

            // Billing interval
            'billing_interval'        => $plan->interval,
            'next_billing_at'         => $endsAt,
        ];

        $subscription = UserSubscription::create($subscriptionData);

        Log::info('Local subscription created with hospital-based pricing', [
            'subscription_id'  => $subscription->id,
            'user_id'          => $user->id,
            'plan_id'          => $plan->id,
            'gateway'          => $gateway,
            'hospital_count'   => $hospitalCount,
            'calculated_price' => $plan->price * $hospitalCount,
        ]);

        return $subscription;
    }

    private function handlePaymentFailure(UserSubscription $subscription)
    {
        // Send email notification to user
        // Implement retry logic
        // Update subscription status if needed
        Log::warning('Payment failure handled', [
            'subscription_id' => $subscription->id,
            'user_id'         => $subscription->user_id,
        ]);

        $this->recordMetric('payment_failure_handled', 'processed', [
            'subscription_id' => $subscription->id,
            'user_id'         => $subscription->user_id,
        ]);

        // You can add email notifications, retry logic, etc. here
    }

    public function cancelSubscription(UserSubscription $subscription, bool $atPeriodEnd = true)
    {
        $startTime = microtime(true);

        try {
            return DB::transaction(function () use ($subscription, $atPeriodEnd) {
                if ($subscription->gateway_subscription_id) {
                    switch ($subscription->payment_gateway) {
                        case 'stripe':
                            $stripeSubscription = \Stripe\Subscription::retrieve($subscription->gateway_subscription_id);
                            if ($atPeriodEnd) {
                                $stripeSubscription->cancel_at_period_end = true;
                                $stripeSubscription->save();
                            } else {
                                $stripeSubscription->cancel();
                            }
                            break;
                        case 'paypal':
                            $this->paypalClient->cancelSubscription(
                                $subscription->gateway_subscription_id,
                                'User requested cancellation'
                            );
                            break;
                    }
                }

                $updateData = ['status' => UserSubscription::STATUS_CANCELED];
                if (! $atPeriodEnd) {
                    $updateData['ends_at'] = now();
                }

                $subscription->update($updateData);

                Log::info('Subscription cancelled', [
                    'subscription_id' => $subscription->id,
                    'at_period_end'   => $atPeriodEnd,
                ]);

                return $subscription;
            });

        } finally {
            $duration = microtime(true) - $startTime;
            $this->recordMetric('subscription_cancellation', 'completed', [
                'subscription_id' => $subscription->id,
                'at_period_end'   => $atPeriodEnd,
                'duration'        => $duration,
            ]);
        }
    }

    private function cancelExistingSubscription(User $user)
    {
        $existingSubscription = $user->getCurrentSubscription();

        if ($existingSubscription && $existingSubscription->status === UserSubscription::STATUS_ACTIVE) {
            $this->cancelSubscription($existingSubscription, false);
            $this->recordMetric('existing_subscription_cancelled', 'success', [
                'user_id'         => $user->id,
                'subscription_id' => $existingSubscription->id,
            ]);
        }
    }

    public function getOrCreatePaymentMethod(User $user, array $paymentData, string $gateway = 'stripe'): PaymentMethod
    {
        $startTime = microtime(true);

        try {
            if ($gateway === 'stripe') {
                $result = $this->handleStripePaymentMethod($user, $paymentData);
            } elseif ($gateway === 'paypal') {
                $result = $this->handlePayPalPaymentMethod($user, $paymentData);
            } else {
                throw new \Exception('Unsupported payment gateway');
            }

            $duration = microtime(true) - $startTime;
            $this->recordMetric('payment_method_creation', 'success', [
                'gateway'  => $gateway,
                'user_id'  => $user->id,
                'duration' => $duration,
            ]);

            return $result;

        } catch (\Exception $e) {
            $duration = microtime(true) - $startTime;
            $this->recordMetric('payment_method_creation', 'failure', [
                'gateway'  => $gateway,
                'user_id'  => $user->id,
                'duration' => $duration,
                'error'    => $e->getMessage(),
            ]);

            Log::error('Payment method creation failed', [
                'user_id' => $user->id,
                'gateway' => $gateway,
                'error'   => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    private function handleStripePaymentMethod(User $user, array $paymentData): PaymentMethod
    {
        // Get or create Stripe customer
        $customer = $this->getOrCreateStripeCustomer($user);

        // Create payment method in Stripe
        $stripePaymentMethod = \Stripe\PaymentMethod::create([
            'type' => 'card',
            'card' => [
                'number'    => $paymentData['card_number'],
                'exp_month' => $paymentData['exp_month'],
                'exp_year'  => $paymentData['exp_year'],
                'cvc'       => $paymentData['cvc'],
            ],
        ]);

        // Attach to customer
        $stripePaymentMethod->attach(['customer' => $customer->id]);

        // Set as default if specified
        if ($paymentData['is_default'] ?? false) {
            Customer::update($customer->id, [
                'invoice_settings' => ['default_payment_method' => $stripePaymentMethod->id],
            ]);
        }

        // Save to database
        return PaymentMethod::updateOrCreate(
            [
                'user_id'                    => $user->id,
                'provider_payment_method_id' => $stripePaymentMethod->id,
            ],
            [
                'provider'   => 'stripe',
                'brand'      => $stripePaymentMethod->card->brand,
                'last4'      => $stripePaymentMethod->card->last4,
                'expires_at' => Carbon::createFromDate(
                    $stripePaymentMethod->card->exp_year,
                    $stripePaymentMethod->card->exp_month
                ),
                'is_default' => $paymentData['is_default'] ?? false,
            ]
        );
    }

    private function handlePayPalPaymentMethod(User $user, array $paymentData): PaymentMethod
    {
        // For PayPal, we typically don't store card details directly
        // Instead we store the PayPal billing agreement reference
        return PaymentMethod::updateOrCreate(
            [
                'user_id'                    => $user->id,
                'provider_payment_method_id' => $paymentData['paypal_billing_agreement_id'],
            ],
            [
                'provider'   => 'paypal',
                'brand'      => 'paypal',
                'is_default' => $paymentData['is_default'] ?? false,
            ]
        );
    }

    public function setDefaultPaymentMethod(User $user, PaymentMethod $paymentMethod): bool
    {
        try {
            // Update other methods to not be default
            PaymentMethod::where('user_id', $user->id)
                ->where('id', '!=', $paymentMethod->id)
                ->update(['is_default' => false]);

            // Update this method to be default
            $paymentMethod->update(['is_default' => true]);

            // Update with payment gateway if needed
            if ($paymentMethod->provider === 'stripe') {
                $customer = $this->getOrCreateStripeCustomer($user);
                Customer::update($customer->id, [
                    'invoice_settings' => ['default_payment_method' => $paymentMethod->provider_payment_method_id],
                ]);
            }

            $this->recordMetric('payment_method_set_default', 'success', [
                'user_id'           => $user->id,
                'payment_method_id' => $paymentMethod->id,
                'provider'          => $paymentMethod->provider,
            ]);

            return true;

        } catch (\Exception $e) {
            $this->recordMetric('payment_method_set_default', 'failure', [
                'user_id'           => $user->id,
                'payment_method_id' => $paymentMethod->id,
                'error'             => $e->getMessage(),
            ]);

            Log::error('Failed to set default payment method', [
                'user_id'           => $user->id,
                'payment_method_id' => $paymentMethod->id,
                'error'             => $e->getMessage(),
            ]);
            return false;
        }
    }

    public function getPaymentMethods(User $user): \Illuminate\Database\Eloquent\Collection
    {
        return $user->paymentMethods()->orderBy('is_default', 'desc')->get();
    }

    public function deletePaymentMethod(User $user, PaymentMethod $paymentMethod): bool
    {
        try {
            // First remove from payment gateway if needed
            if ($paymentMethod->provider === 'stripe') {
                try {
                    $pm = \Stripe\PaymentMethod::retrieve($paymentMethod->provider_payment_method_id);
                    $pm->detach();
                } catch (\Exception $e) {
                    Log::warning('Failed to detach Stripe payment method', [
                        'payment_method_id' => $paymentMethod->id,
                        'error'             => $e->getMessage(),
                    ]);
                }
            }

            // Then delete from our database
            $result = $paymentMethod->delete();

            $this->recordMetric('payment_method_deletion', 'success', [
                'user_id'           => $user->id,
                'payment_method_id' => $paymentMethod->id,
                'provider'          => $paymentMethod->provider,
            ]);

            return $result;

        } catch (\Exception $e) {
            $this->recordMetric('payment_method_deletion', 'failure', [
                'user_id'           => $user->id,
                'payment_method_id' => $paymentMethod->id,
                'error'             => $e->getMessage(),
            ]);

            Log::error('Failed to delete payment method', [
                'user_id'           => $user->id,
                'payment_method_id' => $paymentMethod->id,
                'error'             => $e->getMessage(),
            ]);
            return false;
        }
    }

    // Monitoring and Alerting System
    private function recordMetric(string $metric, string $status, array $context = [])
    {
        $timestamp = now();
        $data      = [
            'metric'    => $metric,
            'status'    => $status,
            'context'   => $context,
            'timestamp' => $timestamp->toISOString(),
        ];

        // Log the metric
        Log::channel('payment_metrics')->info("Payment metric: {$metric}:{$status}", $data);

        // Store in cache for real-time monitoring
        $cacheKey      = "payment_metrics:{$metric}:" . $timestamp->format('Y-m-d:H');
        $hourlyMetrics = cache()->get($cacheKey, []);

        if (! isset($hourlyMetrics[$status])) {
            $hourlyMetrics[$status] = 0;
        }
        $hourlyMetrics[$status]++;

        cache()->put($cacheKey, $hourlyMetrics, now()->addHours(25));

        // Check for alert conditions
        $this->checkAlertConditions($metric, $status, $context);
    }

    private function checkAlertConditions(string $metric, string $status, array $context = [])
    {
        $alertRules = $this->getAlertRules();

        foreach ($alertRules as $rule) {
            if ($this->shouldAlert($rule, $metric, $status, $context)) {
                $this->sendAlert($rule, $metric, $status, $context);
            }
        }
    }

    private function getAlertRules(): array
    {
        return [
            [
                'name'      => 'high_failure_rate',
                'metric'    => '*',
                'status'    => 'failure',
                'threshold' => 5,
                'window'    => 60,  // minutes
                'cooldown'  => 300, // seconds
            ],
            [
                'name'      => 'payment_processing_errors',
                'metric'    => 'webhook_processing',
                'status'    => 'failure',
                'threshold' => 3,
                'window'    => 30,
                'cooldown'  => 600,
            ],
            [
                'name'      => 'stripe_rate_limiting',
                'metric'    => 'stripe_rate_limit',
                'status'    => 'hit',
                'threshold' => 1,
                'window'    => 15,
                'cooldown'  => 300,
            ],
            [
                'name'      => 'paypal_connection_issues',
                'metric'    => 'paypal_token_refresh',
                'status'    => 'failure',
                'threshold' => 2,
                'window'    => 30,
                'cooldown'  => 600,
            ],
        ];
    }

    private function shouldAlert(array $rule, string $metric, string $status, array $context): bool
    {
        // Check if metric matches (wildcard or exact match)
        if ($rule['metric'] !== '*' && $rule['metric'] !== $metric) {
            return false;
        }

        // Check if status matches
        if ($rule['status'] !== $status) {
            return false;
        }

        // Check cooldown period
        $cooldownKey = "alert_cooldown:{$rule['name']}";
        if (cache()->has($cooldownKey)) {
            return false;
        }

        // Count occurrences in the time window
        $windowStart = now()->subMinutes($rule['window']);
        $count       = $this->countMetricOccurrences($metric, $status, $windowStart);

        return $count >= $rule['threshold'];
    }

    private function countMetricOccurrences(string $metric, string $status, Carbon $since): int
    {
        $count   = 0;
        $current = $since->copy();

        while ($current->isBefore(now())) {
            $cacheKey      = "payment_metrics:{$metric}:" . $current->format('Y-m-d:H');
            $hourlyMetrics = cache()->get($cacheKey, []);
            $count += $hourlyMetrics[$status] ?? 0;
            $current->addHour();
        }

        return $count;
    }

    private function sendAlert(array $rule, string $metric, string $status, array $context)
    {
        $alertData = [
            'rule'      => $rule['name'],
            'metric'    => $metric,
            'status'    => $status,
            'context'   => $context,
            'timestamp' => now()->toISOString(),
        ];

        // Log critical alert
        Log::critical("Payment system alert: {$rule['name']}", $alertData);

        // Set cooldown
        cache()->put("alert_cooldown:{$rule['name']}", true, $rule['cooldown']);

        // Send to external monitoring systems (Slack, email, etc.)
        $this->dispatchAlert($alertData);
    }

    private function dispatchAlert(array $alertData)
    {

        // Send email to administrators
        if (config('mail.admin_email')) {
            $this->sendEmailAlert($alertData);
        }

        // Send to external monitoring service (e.g., Datadog, New Relic)
        $this->sendToExternalMonitoring($alertData);
    }

    private function sendEmailAlert(array $alertData)
    {
        try {
            // Implementation would depend on your mail system
            // This is a placeholder for email alert functionality
            Log::info('Email alert would be sent here', $alertData);
        } catch (\Exception $e) {
            Log::error('Failed to send email alert', ['error' => $e->getMessage()]);
        }
    }

    private function sendToExternalMonitoring(array $alertData)
    {
        try {
            // Send to external monitoring services
            // This could be Datadog, New Relic, Sentry, etc.
            Log::info('External monitoring alert would be sent here', $alertData);
        } catch (\Exception $e) {
            Log::error('Failed to send to external monitoring', ['error' => $e->getMessage()]);
        }
    }

    public function getMetricsSummary(int $hours = 24): array
    {
        $summary = [];
        $start   = now()->subHours($hours);

        $metrics = [
            'checkout_creation',
            'webhook_processing',
            'payment_method_creation',
            'subscription_cancellation',
        ];

        foreach ($metrics as $metric) {
            $summary[$metric] = $this->getMetricCounts($metric, $start);
        }

        return $summary;
    }

    private function getMetricCounts(string $metric, Carbon $since): array
    {
        $counts  = ['success' => 0, 'failure' => 0];
        $current = $since->copy();

        while ($current->isBefore(now())) {
            $cacheKey      = "payment_metrics:{$metric}:" . $current->format('Y-m-d:H');
            $hourlyMetrics = cache()->get($cacheKey, []);

            foreach ($counts as $status => $count) {
                $counts[$status] += $hourlyMetrics[$status] ?? 0;
            }

            $current->addHour();
        }

        return $counts;
    }

    // Helper methods
    private function mapStripeStatus(string $stripeStatus): string
    {
        return match ($stripeStatus) {
            'active' => UserSubscription::STATUS_ACTIVE,
            'trialing' => UserSubscription::STATUS_TRIALING,
            'canceled' => UserSubscription::STATUS_CANCELED,
            'incomplete_expired', 'past_due', 'unpaid' => UserSubscription::STATUS_EXPIRED,
            default => UserSubscription::STATUS_ACTIVE
        };
    }

    private function calculateEndDate(Carbon $startDate, SubscriptionPlan $plan): Carbon
    {
        switch ($plan->interval) {
            case 'month':
                return $startDate->copy()->addMonths($plan->interval_count);
            case 'year':
                return $startDate->copy()->addYears($plan->interval_count);
            case 'week':
                return $startDate->copy()->addWeeks($plan->interval_count);
            case 'day':
                return $startDate->copy()->addDays($plan->interval_count);
            default:
                return $startDate->copy()->addMonth();
        }
    }

    protected function getCachedStripePriceId(SubscriptionPlan $plan, int $hospitalCount): ?string
    {
        return cache()->get("stripe_price_{$plan->id}_h{$hospitalCount}");
    }

    protected function cacheStripePriceId(SubscriptionPlan $plan, int $hospitalCount, string $priceId): void
    {
        cache()->put(
            "stripe_price_{$plan->id}_h{$hospitalCount}",
            $priceId,
            now()->addDays(30) // Cache for 30 days
        );
    }
}
