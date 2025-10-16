<!DOCTYPE html>
<html lang="en">
@include('agent.layout.header')

<body class="g-sidenav-show" style="background-color: #F6F8F8;">
    @include('agent.layout.sidebar')
    <main class="main-content position-relative max-height-vh-100 h-100">
        @include('agent.layout.navbar')
        @yield('content')
        @include('agent.layout.footer')
    </main>
    @include('agent.layout.script')
    @include('agent.layout.toasterMessage')


    {{-- <script>
        window.OneSignalDeferred = window.OneSignalDeferred || [];
        OneSignalDeferred.push(async function(OneSignal) {
            try {
                // Initialize with correct worker paths
                await OneSignal.init({
                    appId: "b1955fc6-977e-4823-936f-a41b77fa95a6",
                    safari_web_id: "web.onesignal.auto.257d0569-0e14-4d06-8d17-3d55d768ff68",
                    notifyButton: {
                        enable: false,
                    },
                    serviceWorkerPath: "/OneSignalSDKWorker.js",
                    serviceWorkerParam: {
                        scope: '/'
                    },
                    allowLocalhostAsSecureOrigin: true
                });

                // Ensure permission
                try {
                    await OneSignal.Notifications.requestPermission();
                } catch (_) {}

                // Get current user ID (updated method)
                const subscription = await OneSignal.Notifications.getSubscription();
                const userId = subscription?.userId;
                console.log("OneSignal User ID:", userId);

                // For authenticated users
                @if (auth()->check())
                    // Set email alias for push targeting via include_aliases.email
                    await OneSignal.User.addAlias('email', "{{ auth()->user()->email }}");
                    console.log('Email alias set:', "{{ auth()->user()->email }}");

                    // Optionally set external user id for cross-device identity
                    try {
                        await OneSignal.login("user-{{ auth()->id() }}");
                    } catch (_) {}

                    // Send subscription to your backend
                    if (userId) {
                        fetch('/api/store-notification-subscription', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                onesignal_player_id: userId,
                                device_type: navigator.userAgent
                            })
                        });
                    }
                @endif

            } catch (error) {
                console.error("OneSignal error:", error);
            }
        });
        // Realtime foreground handler: show push even when tab is focused
        OneSignalDeferred.push(async function(OneSignal) {
            try {
                OneSignal.Notifications.addEventListener('foregroundWillDisplay', async (event) => {
                    // Ensure push shows while page focused
                    event.preventDefault();
                    await OneSignal.Notifications.display(event.notification);

                    // Lightweight in-page toast
                    try {
                        const title = event.notification?.title || 'Notification';
                        const body = event.notification?.body || '';
                        const toast = document.createElement('div');
                        toast.style.position = 'fixed';
                        toast.style.right = '16px';
                        toast.style.bottom = '16px';
                        toast.style.zIndex = '99999';
                        toast.style.background = '#111827';
                        toast.style.color = '#fff';
                        toast.style.padding = '12px 16px';
                        toast.style.borderRadius = '8px';
                        toast.style.boxShadow =
                            '0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05)';
                        toast.innerHTML =
                            `<strong>${title}</strong><div style="font-size:12px;margin-top:4px;">${body}</div>`;
                        document.body.appendChild(toast);
                        setTimeout(() => toast.remove(), 5000);

                        // Update a notification badge if present
                        const badge = document.getElementById('notification-count');
                        if (badge) {
                            const n = parseInt(badge.textContent || '0', 10) + 1;
                            badge.textContent = String(n);
                        }
                    } catch (_) {}
                });
            } catch (e) {
                console.warn('OneSignal foreground handler attach failed', e);
            }
        });
    </script> --}}
    {{-- <script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>
    <script>
        window.OneSignalDeferred = window.OneSignalDeferred || [];
        OneSignalDeferred.push(async function(OneSignal) {
            // 1. Silent initialization
            await OneSignal.init({
                appId: "b1955fc6-977e-4823-936f-a41b77fa95a6",
                safari_web_id: "web.onesignal.auto.257d0569-0e14-4d06-8d17-3d55d768ff68",
                notifyButton: {
                    enable: false
                }, // No bell icon
                serviceWorkerPath: "/OneSignalSDKWorker.js",
                autoRegister: true, // Auto-subscribe
                autoResubscribe: true, // Re-subscribe if needed
                promptOptions: {
                    slidedown: {
                        enabled: false
                    }, // No prompts
                    fullscreen: {
                        enabled: false
                    }
                }
            });

            // 2. Force silent subscription
            await OneSignal.Notifications.registerForPushNotifications();

            // 3. Auto-link user data if logged in
            @if (auth()->check())
                const subscription = await OneSignal.Notifications.getSubscription();
                if (subscription?.userId) {
                    // Minimal backend save (no verification)
                    fetch('/api/save-subscription', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            user_id: {{ auth()->id() }},
                            onesignal_id: subscription.userId
                        })
                    }).catch(e => console.error("Save failed (optional)", e));
                }
            @endif
        });
    </script>

    @if (config('onesignal.app_id'))
        <script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>
        <script>
            window.OneSignalDeferred = window.OneSignalDeferred || [];
            OneSignalDeferred.push(function(OneSignal) {
                OneSignal.init({
                    appId: "{{ config('onesignal.app_id') }}",

                    // Important for user identification:
                    allowLocalhostAsSecureOrigin: true,
                    persistNotification: false,

                    notifyButton: {
                        enable: true,
                    },

                    welcomeNotification: {
                        disable: true
                    }
                });

                // Identify user after login
                @auth
                OneSignal.setExternalUserId("{{ auth()->id() }}");
                @if (auth()->user()->email)
                    OneSignal.User.addEmail("{{ auth()->user()->email }}");
                @endif
            @endauth
            });
        </script>
    @endif

    <script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>
    <script>
        // Global initialization tracker with version control
        window._oneSignalInit = window._oneSignalInit || {
            initialized: false,
            version: 2
        };

        window.OneSignalDeferred = window.OneSignalDeferred || [];
        OneSignalDeferred.push(async function(OneSignal) {
            // Prevent duplicate initialization
            if (window._oneSignalInit.initialized) return;
            window._oneSignalInit.initialized = true;

            try {
                // 1. Initialize with modern v16+ settings
                await OneSignal.init({
                    appId: "b1955fc6-977e-4823-936f-a41b77fa95a6",
                    safari_web_id: "web.onesignal.auto.257d0569-0e14-4d06-8d17-3d55d768ff68",
                    notifyButton: {
                        enable: false
                    },
                    serviceWorkerPath: "/OneSignalSDKWorker.js",
                    autoResubscribe: true,
                    promptOptions: {
                        slidedown: {
                            enabled: false
                        },
                        fullscreen: {
                            enabled: false
                        }
                    }
                });

                // 2. Handle user subscription and linking
                const handleUser = async () => {
                    try {
                        // Use modern permission check
                        const hasPermission = await OneSignal.Notifications.permission;

                        if (hasPermission) {
                            @if (auth()->check())
                                // Modern user identification methods
                                await OneSignal.User.setExternalId("user-{{ auth()->id() }}");
                                await OneSignal.User.addAlias("email", "{{ auth()->user()->email }}");
                                console.log("OneSignal: User linked successfully");
                            @endif
                        }
                    } catch (e) {
                        console.warn("User handling:", e.message);
                    }
                };

                await handleUser();
            } catch (error) {
                console.error("OneSignal initialization failed:", error);
            }
        });
    </script> --}}
</body>

</html>
