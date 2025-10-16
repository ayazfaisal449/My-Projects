<!DOCTYPE html>
<html lang="en">
@include('admin.layout.header')

<body class="g-sidenav-show" style="background-color: #F6F8F8;">
    @include('admin.layout.sidebar')
    <main class="main-content position-relative max-height-vh-100 h-100">
        @include('admin.layout.navbar')
        @yield('content')
        @include('admin.layout.footer')
    </main>
    @include('admin.layout.script')
    @include('admin.layout.toasterMessage')

    {{-- <script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>
    <script>
        window.OneSignalDeferred = window.OneSignalDeferred || [];
        OneSignalDeferred.push(async function(OneSignal) {
            try {
                // Initialize OneSignal
                await OneSignal.init({
                    appId: "b1955fc6-977e-4823-936f-a41b77fa95a6",
                    safari_web_id: "web.onesignal.auto.257d0569-0e14-4d06-8d17-3d55d768ff68",
                    notifyButton: {
                        enable: true,
                    },
                    allowLocalhostAsSecureOrigin: true,
                    serviceWorkerPath: "/OneSignalSDK.sw.js"
                });

                // For authenticated users
                @if (auth()->check())
                    // Create JSON object with user data
                    const userData = {
                        email: "{{ auth()->user()->email }}",
                    };

                    // Convert to JSON string and add as tag
                    await OneSignal.User.addTag("user_info", JSON.stringify(userData));

                    console.log("User data added to OneSignal tags:", userData);
                @endif

                // Verify tags were added
                const tags = await OneSignal.User.getTags();
                console.log("Current OneSignal tags:", tags);

            } catch (error) {
                console.error("OneSignal error:", error);
            }
        });
    </script> --}}
</body>

</html>
