@extends('agent.layout.master')
@section('title')
    Dashboard
@endsection
@section('type')
    Agent
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm text-dark font-weight-bold" aria-current="page">Home</li>
        </ol>
    </nav>
@endsection
@section('style')
    <style>
        /* Add pointer cursor for buttons */
        .clickable {
            cursor: pointer;
        }

        /* Highlight active button (optional) */
        .active {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        /* Remove default card styles */
        .banner-container {
            position: relative;
            border-radius: 21px;
            overflow: hidden;
            height: 200px;
            /* Default height */
        }

        /* Background image */
        .banner-background {
            object-fit: cover;
            height: 100%;
        }

        /* Text and content styling */
        .banner-content {
            background: transparent;
            /* No background */
            display: flex;
            justify-content: flex-start;
            align-items: center;
            height: 100%;
            padding: 20px;
            z-index: 1;
        }

        .banner-content h4 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        .financial-insights-active {
            border: 1px solid #2E5069;
            border-radius: 5px !important;
            color: #2E5069;
            margin: 0.8px !important;
        }


        /* Responsive design */
        @media (max-width: 768px) {
            .banner-container {
                height: 150px;
                /* Adjust height for smaller screens */
            }

            .banner-content h4 {
                font-size: 18px;
                /* Adjust font size for smaller screens */
            }
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row mx-0">
            <div class="col-12">
                <div class="banner-container position-relative mb-0">
                    <img src="{{ asset('portal/assets/img/Group 54114.png') }}" alt="pattern-lines"
                        class="banner-background w-100">
                    <div class="banner-content position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center">
                        <h3 class="text-white font-weight-normal">
                            <span class="ps-2">Welcome to</span>
                            <img class="px-3" src="{{ asset('portal/assets/img/Group 52935.png') }}"
                                style="width: 48% !important;" alt="Sign" />
                        </h3>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="row mx-0">
            <div class="mt-2 col-sm-4">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-9">
                                <div class="numbers">
                                    <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                        Total Orders Created</p>
                                    <h5 class="text-dark font-weight-normal my-3">
                                        0
                                    </h5>
                                    <small class="text-dark text-xs mb-0 text-capitalize font-weight-bold opacity-7">
                                        <span class="text-danger text-sl">0%<i class="fa fa-arrow-down" aria-hidden="true"></i></span> then last year
                                    </small>
                                </div>
                            </div>
                            <div class="col-3 ms-auto my-auto ">
                                <div class="icon icon-shape  bg-white shadow rounded-circle top-10 text-center   ">
                                    <img src="{{ asset('portal/assets/img/Group 52855.svg') }}" class="d-flex justify-content-center position-relative " alt="icon"/>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-2 col-sm-4">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-9">
                                <div class="numbers">
                                    <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                        Delivered Orders</p>
                                    <h5 class="text-dark font-weight-normal my-3">
                                        0
                                    </h5>
                                    <small class="text-dark text-xs mb-0 text-capitalize font-weight-bold opacity-7">
                                        <span class="text-danger text-sl">0%<i class="fa fa-arrow-down" aria-hidden="true"></i></span> then last year
                                    </small>
                                </div>
                            </div>
                            <div class="col-3 ms-auto my-auto ">
                                <div class="icon icon-shape  bg-white shadow rounded-circle top-10 text-center   ">
                                    <img src="{{ asset('portal/assets/img/Group 52855.svg') }}" class="d-flex justify-content-center position-relative " alt="icon"/>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-2 col-sm-4">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-9">
                                <div class="numbers">
                                    <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                        Completed Orders</p>
                                    <h5 class="text-dark font-weight-normal my-3">
                                        0
                                    </h5>
                                    <small class="text-dark text-xs mb-0 text-capitalize font-weight-bold opacity-7">
                                        <span class="text-danger text-sl">0%<i class="fa fa-arrow-down" aria-hidden="true"></i></span> then last year
                                    </small>
                                </div>
                            </div>
                            <div class="col-3 ms-auto my-auto ">
                                <div class="icon icon-shape  bg-white shadow rounded-circle top-10 text-center   ">
                                    <img src="{{ asset('portal/assets/img/Group 52855.svg') }}" class="d-flex justify-content-center position-relative " alt="icon"/>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
        <div class="row mt-3 mx-0">
            <div class="col-12">
                <div class="card p-3">
                    <div class="d-flex justify-content-between mb-0">
                        <h5 class="mb-0 py-2">Orders In Progress</h5>
                        <div class="ms-auto">
                            <a href="{{ route('agent.orders.create') }}"><button type="button"
                                    class="btn btn-primary btn-sl mb-0">CREATE ORDER</button></a>
                            <a href="{{ route('agent.dashboard.placement.pricing') }}"><button type="button"
                                    class="btn btn-dark btn-sl mb-0">PLACEMENT PRICING</button></a>
                        </div>
                    </div>
                    <hr class="horizontal dark" />
                    <div style="text-align: center;">
                        <img src="{{ asset('portal/assets/img/no-data-found.png') }}" alt="No Data Available"
                            style="width: 200px; height: auto; margin: 20px 0;">
                        <br>
                        <p class="font-weight-bold">No entries found</p>
                    </div>
                    {{-- <div class="border-radius-lg p-3 mb-2" style="border: 1px solid #cecece;">
                        <div class="row">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-6 text-start d-flex">
                                        <img alt="icon" src="{{ asset('portal/assets/img/sign-road-icon.png') }}" width="30px"/>
                                        <h5 class="mx-1 font-weight-bold">05</h5>
                                    </div>
                                    <div class="col-6 text-end">
                                        <h5 class="text-primary">$50</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12">
                                        <p class="text-secondary mb-0">
                                            <img alt="icon" src="{{ asset('portal/assets/img/location-svgrepo-com.svg') }}"/> 132, My Street, Kingston
                                        </p>
                                    </div>
                                    <div class="col-6 text-start">
                                        <small class="text-secondary">09/08/2024,02:00 PM</small>
                                    </div>
                                    <div class="col-6 text-end">
                                        <span class="rounded-pill badge me-2 badge-success">COMPLETED</span>
                                        <img alt="icon" src="{{ asset('portal/assets/img/tracking-track-svgrepo-com.svg') }}"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="border-radius-lg p-3 mb-2" style="border: 1px solid #cecece;">
                        <div class="row">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-6 text-start d-flex">
                                        <img alt="icon" src="{{ asset('portal/assets/img/sign-road-icon.png') }}" width="30px"/>
                                        <h5 class="mx-1 font-weight-bold">05</h5>
                                    </div>
                                    <div class="col-6 text-end">
                                        <h5 class="text-primary">$50</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12">
                                        <p class="text-secondary mb-0">
                                            <img alt="icon" src="{{ asset('portal/assets/img/location-svgrepo-com.svg') }}"/> 132, My Street, Kingston
                                        </p>
                                    </div>
                                    <div class="col-6 text-start">
                                        <small class="text-secondary">09/08/2024,02:00 PM</small>
                                    </div>
                                    <div class="col-6 text-end">
                                        <span class="rounded-pill badge me-2 badge-info">REACHED</span>
                                        <img alt="icon" src="{{ asset('portal/assets/img/tracking-track-svgrepo-com.svg') }}"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="border-radius-lg p-3 mb-2" style="border: 1px solid #cecece;">
                        <div class="row">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-6 text-start d-flex">
                                        <img alt="icon" src="{{ asset('portal/assets/img/sign-road-icon.png') }}" width="30px"/>
                                        <h5 class="mx-1 font-weight-bold">05</h5>
                                    </div>
                                    <div class="col-6 text-end">
                                        <h5 class="text-primary">$50</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12">
                                        <p class="text-secondary mb-0">
                                            <img alt="icon" src="{{ asset('portal/assets/img/location-svgrepo-com.svg') }}"/> 132, My Street, Kingston
                                        </p>
                                    </div>
                                    <div class="col-6 text-start">
                                        <small class="text-secondary">09/08/2024,02:00 PM</small>
                                    </div>
                                    <div class="col-6 text-end">
                                        <span class="rounded-pill badge me-2 badge-warning">PICKED</span>
                                        <img alt="icon" src="{{ asset('portal/assets/img/tracking-track-svgrepo-com.svg') }}"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="border-radius-lg p-3 mb-2" style="border: 1px solid #cecece;">
                        <div class="row">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-6 text-start d-flex">
                                        <img alt="icon" src="{{ asset('portal/assets/img/sign-road-icon.png') }}" width="30px"/>
                                        <h5 class="mx-1 font-weight-bold">05</h5>
                                    </div>
                                    <div class="col-6 text-end">
                                        <h5 class="text-primary">$50</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12">
                                        <p class="text-secondary mb-0">
                                            <img alt="icon" src="{{ asset('portal/assets/img/location-svgrepo-com.svg') }}"/> 132, My Street, Kingston
                                        </p>
                                    </div>
                                    <div class="col-6 text-start">
                                        <small class="text-secondary">09/08/2024,02:00 PM</small>
                                    </div>
                                    <div class="col-6 text-end">
                                        <span class="rounded-pill badge me-2 badge-secondary">DELIVERED</span>
                                        <img alt="icon" src="{{ asset('portal/assets/img/tracking-track-svgrepo-com.svg') }}"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="border-radius-lg p-3 mb-2" style="border: 1px solid #cecece;">
                        <div class="row">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-6 text-start d-flex">
                                        <img alt="icon" src="{{ asset('portal/assets/img/sign-road-icon.png') }}" width="30px"/>
                                        <h5 class="mx-1 font-weight-bold">05</h5>
                                    </div>
                                    <div class="col-6 text-end">
                                        <h5 class="text-primary">$50</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12">
                                        <p class="text-secondary mb-0">
                                            <img alt="icon" src="{{ asset('portal/assets/img/location-svgrepo-com.svg') }}"/> 132, My Street, Kingston
                                        </p>
                                    </div>
                                    <div class="col-6 text-start">
                                        <small class="text-secondary">09/08/2024,02:00 PM</small>
                                    </div>
                                    <div class="col-6 text-end">
                                        <span class="rounded-pill badge me-2 badge-success">APPROVED</span>
                                        <img alt="icon" src="{{ asset('portal/assets/img/tracking-track-svgrepo-com.svg') }}"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('portal/assets/js/plugins/leaflet.js') }}"></script>
    <script src="{{ asset('portal/assets/js/plugins/nouislider.min.js') }}"></script>
    <script src="{{ asset('portal/assets/js/plugins/chartjs.min.js') }}"></script>
    <script>
        var ctx2 = document.getElementById("line-chart-gradient").getContext("2d");
        var ctx3 = document.getElementById("line-chart-gradient-one").getContext("2d");
        var gradientStroke1 = ctx2.createLinearGradient(0, 230, 0, 50);
        var gradientStroke1 = ctx3.createLinearGradient(0, 230, 0, 50);
        gradientStroke1.addColorStop(1, 'rgba(243, 247, 248)');
        gradientStroke1.addColorStop(0.2, 'rgba(72,72,176,0.0)');
        gradientStroke1.addColorStop(0, 'rgba(203,12,159,0)'); //purple colors

        var gradientStroke2 = ctx2.createLinearGradient(0, 230, 0, 50);
        var gradientStroke2 = ctx3.createLinearGradient(0, 230, 0, 50);
        gradientStroke2.addColorStop(1, 'rgba(20,23,39,0.2)');
        gradientStroke2.addColorStop(0.2, 'rgba(72,72,176,0.0)');
        gradientStroke2.addColorStop(0, 'rgba(20,23,39,0)'); //purple colors

        new Chart(ctx2, {
            type: "line",
            data: {
                labels: ["Jan 23", "Feb 23", "Mar 23", "Apr 23", "May 23", "Jun 23", "Jul 23"],
                datasets: [{
                        label: "Payment Spent",
                        tension: 0.4,
                        borderWidth: 0,
                        pointRadius: 0,
                        borderColor: "#2E5069",
                        borderWidth: 3,
                        backgroundColor: gradientStroke1,
                        fill: true,
                        data: [50, 40, 300, 220, 500, 250, 400, 230, 500],
                        maxBarThickness: 6

                    },

                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                scales: {
                    y: {
                        grid: {
                            drawBorder: false,
                            display: true,
                            drawOnChartArea: true,
                            drawTicks: false,
                            borderDash: [5, 5]
                        },
                        ticks: {
                            display: true,
                            padding: 10,
                            color: '#b2b9bf',
                            font: {
                                size: 11,
                                family: "Inter",
                                style: 'normal',
                                lineHeight: 2
                            },
                        }
                    },
                    x: {
                        grid: {
                            drawBorder: false,
                            display: false,
                            drawOnChartArea: false,
                            drawTicks: false,
                            borderDash: [5, 5]
                        },
                        ticks: {
                            display: true,
                            color: '#b2b9bf',
                            padding: 10,
                            font: {
                                size: 13,
                                family: "Inter",
                                style: 'normal',
                                lineHeight: 2
                            },
                        }
                    },
                },
            },
        });
        new Chart(ctx3, {
            type: "line",
            data: {
                labels: ["1991", "1992", "1993", "1994", "1995", "1996", "1997"],
                datasets: [{
                        label: "Payment Spent",
                        tension: 0.4,
                        borderWidth: 0,
                        pointRadius: 0,
                        borderColor: "#2E5069",
                        borderWidth: 3,
                        backgroundColor: gradientStroke1,
                        fill: true,
                        data: [50, 40, 300, 220, 500, 250, 400, 230, 500],
                        maxBarThickness: 6

                    },

                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                scales: {
                    y: {
                        grid: {
                            drawBorder: false,
                            display: true,
                            drawOnChartArea: true,
                            drawTicks: false,
                            borderDash: [5, 5]
                        },
                        ticks: {
                            display: true,
                            padding: 10,
                            color: '#b2b9bf',
                            font: {
                                size: 11,
                                family: "Inter",
                                style: 'normal',
                                lineHeight: 2
                            },
                        }
                    },
                    x: {
                        grid: {
                            drawBorder: false,
                            display: false,
                            drawOnChartArea: false,
                            drawTicks: false,
                            borderDash: [5, 5]
                        },
                        ticks: {
                            display: true,
                            color: '#b2b9bf',
                            padding: 10,
                            font: {
                                size: 13,
                                family: "Inter",
                                style: 'normal',
                                lineHeight: 2
                            },
                        }
                    },
                },
            },
        });
    </script>
    <script>
        // Get the buttons and sections
        const monthButton = document.getElementById("month-button");
        const yearButton = document.getElementById("year-button");
        const graphSection = document.getElementById("graph-section");
        const yearSection = document.getElementById("year-section");

        // Add click event listeners
        monthButton.addEventListener("click", () => {
            // Show graph section and hide year section
            graphSection.style.display = "block";
            yearSection.style.display = "none";

            // Highlight the active button
            monthButton.classList.add("active");
            yearButton.classList.remove("active");
        });

        yearButton.addEventListener("click", () => {
            // Show year section and hide graph section
            yearSection.style.display = "block";
            graphSection.style.display = "none";

            // Highlight the active button
            yearButton.classList.add("active");
            monthButton.classList.remove("active");
        });

        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>

    {{-- OneSignal Subscription Check --}}
    {{-- <script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>
    <script>
        // Initialize OneSignal when SDK loads
        window.OneSignalDeferred = window.OneSignalDeferred || [];
        OneSignalDeferred.push(async function(OneSignal) {
            try {
                // Initialize SDK
                await OneSignal.init({
                    appId: "b1955fc6-977e-4823-936f-a41b77fa95a6",
                    allowLocalhostAsSecureOrigin: true,
                    serviceWorkerParam: {
                        scope: "/onesignal/"
                    },
                    serviceWorkerPath: "OneSignalSDKWorker.js"
                });

                // Get current user
                const userEmail = "<?php echo auth()->user()->email; ?>";
                const userId = "<?php echo auth()->user()->id; ?>";

                // Check if user is already subscribed in OneSignal
                const isSubscribed = await checkOneSignalSubscription(userId);

                if (isSubscribed) {
                    console.log("User is already subscribed in OneSignal");
                    await updateOneSignalTags(userEmail, userId);
                } else {
                    console.log("User not subscribed - attempting subscription");
                    await handleNewSubscription(userEmail, userId);
                }
            } catch (error) {
                console.error("OneSignal initialization error:", error);
            }
        });

        // Check if user exists in OneSignal with our tags
        async function checkOneSignalSubscription(userId) {
            try {
                const OneSignal = window.OneSignal;

                // First check if browser has push permission
                const permission = await OneSignal.Notifications.permission;
                if (permission !== 'granted') return false;

                // Check if push is supported
                const isPushSupported = await OneSignal.Notifications.isPushSupported();
                if (!isPushSupported) return false;

                // Get current subscription state
                const isSubscribed = await OneSignal.User.pushSubscription.optedIn;
                if (!isSubscribed) return false;

                // Verify with our server that the subscription exists in OneSignal
                const response = await fetch('/api/verify-subscription', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        user_id: "<?php echo auth()->user()->id; ?>"
                    })
                });

                const data = await response.json();
                return data.exists;
            } catch (error) {
                console.error("Subscription check error:", error);
                return false;
            }
        }

        async function handleNewSubscription(userEmail, userId) {
            try {
                const OneSignal = window.OneSignal;

                // Request permission
                const accepted = await OneSignal.Notifications.requestPermission();
                if (!accepted) {
                    console.log("Notification permission not granted");
                    return;
                }

                // Opt in to push
                await OneSignal.User.pushSubscription.optIn();

                // Set external user ID and tags
                await OneSignal.login("user-" + userId);
                await updateOneSignalTags(userEmail, userId);

                // Notify server about new subscription
                const playerId = await OneSignal.User.pushSubscription.getId();
                await sendSubscriptionToServer(playerId);

                console.log("Successfully subscribed to notifications");
            } catch (error) {
                console.error("Subscription error:", error);
            }
        }

        async function updateOneSignalTags(email, userId) {
            try {
                const OneSignal = window.OneSignal;
                await OneSignal.User.addTags({
                    email: email,
                    user_id: userId.toString(),
                    last_updated: new Date().toISOString()
                });
                console.log("OneSignal tags updated");
            } catch (error) {
                console.error("Tag update error:", error);
            }
        }

        async function sendSubscriptionToServer(playerId) {
            try {
                await fetch('/api/verify-subscription', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        player_id: playerId,
                        user_id: "<?php echo auth()->user()->id; ?>",
                        email: "<?php echo auth()->user()->email; ?>"
                    })
                });
            } catch (error) {
                console.error("Error sending subscription to server:", error);
            }
        }
    </script> --}}
    {{-- OneSignal Subscription Script --}}
    <!-- OneSignal Web SDK -->
    <script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>

    <script>
        // Authenticated user data from Laravel
        const authUser = {
            id: "<?php echo auth()->user()->id ?? ''; ?>",
            email: "<?php echo auth()->user()->email ?? ''; ?>"
        };

        // Create a subscription button dynamically
        document.addEventListener("DOMContentLoaded", function() {
            const btn = document.createElement("button");
            btn.id = "enable-notifications";
            btn.innerText = "Enable Notifications";
            btn.style.display = "none"; // hidden by default
            btn.style.padding = "10px 15px";
            btn.style.border = "none";
            btn.style.background = "#4CAF50";
            btn.style.color = "#fff";
            btn.style.cursor = "pointer";
            btn.style.borderRadius = "5px";
            document.body.appendChild(btn);
        });

        // OneSignal initialization
        window.OneSignalDeferred = window.OneSignalDeferred || [];
        OneSignalDeferred.push(async function(OneSignal) {
            try {
                // Init only once
                if (!OneSignal.initialized) {
                    await OneSignal.init({
                        appId: "b1955fc6-977e-4823-936f-a41b77fa95a6",
                        allowLocalhostAsSecureOrigin: true,
                        serviceWorkerPath: "OneSignalSDKWorker.js"
                    });
                }

                if (authUser.id) {
                    // Login user
                    await OneSignal.login("user-" + authUser.id);

                    // Check permission
                    const permission = await OneSignal.Notifications.permission;

                    if (permission === "granted") {
                        await subscribeUser(authUser);
                    } else if (permission === "default") {
                        // Show button if not yet granted
                        document.getElementById("enable-notifications").style.display = "inline-block";
                        document.getElementById("enable-notifications").onclick = async () => {
                            const accepted = await OneSignal.Notifications.requestPermission();
                            if (accepted) {
                                await subscribeUser(authUser);
                                document.getElementById("enable-notifications").style.display = "none";
                            } else {
                                alert("You declined notification permission.");
                            }
                        };
                    } else if (permission === "denied") {
                        console.warn(
                            "Notifications were blocked. Ask user to enable manually in browser settings.");
                    }
                }
            } catch (e) {
                console.error("OneSignal init error:", e);
            }
        });

        // Subscribe and tag user
        async function subscribeUser(user) {
            try {
                const OneSignal = window.OneSignal;
                await OneSignal.User.pushSubscription.optIn();
                await OneSignal.User.addTags({
                    email: user.email,
                    user_id: user.id.toString(),
                    last_updated: new Date().toISOString()
                });

                // Get playerId for server
                const playerId = await OneSignal.User.pushSubscription.getId();
                await sendSubscriptionToServer(playerId, user);

                console.log("User subscribed successfully with tags & playerId:", playerId);
            } catch (err) {
                console.error("Error subscribing user:", err);
            }
        }

        // Send playerId + user info to backend
        async function sendSubscriptionToServer(playerId, user) {
            try {
                const response = await fetch('/api/verify-subscription', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        player_id: playerId,
                        user_id: user.id,
                        email: user.email
                    })
                });

                if (!response.ok) throw new Error("Failed to send subscription to server");
                console.log("Subscription saved to server");
            } catch (err) {
                console.error("Server subscription error:", err);
            }
        }
    </script>
@endsection
