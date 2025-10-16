<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('portal/assets/img/favicon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('portal/assets/img/favicon.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title') | @yield('type') - {{ config('app.name') }} </title>

    <!-- jQuery.IME - DISABLED -->
    <!-- 
    <style>
        .ime-list-title, .ime-lang-title {
            color: #344767 !important;
            border-bottom: solid 1px #344767 !important;
            font-weight: bold !important;
        }
        .ime-help-link.selectable-row {
            display: none !important;
        }
    </style>
    <link href="{{ asset('portal/assets/css/jquery.ime.css') }}" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="{{ asset('portal/assets/js/plugins/jquery_ime/jquery.ime.js') }}"></script>
    <script src="{{ asset('portal/assets/js/plugins/jquery_ime/jquery.ime.selector.js') }}"></script>
    <script src="{{ asset('portal/assets/js/plugins/jquery_ime/jquery.ime.preferences.js') }}"></script>
    <script src="{{ asset('portal/assets/js/plugins/jquery_ime/jquery.ime.inputmethods.js') }}"></script>
    -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <!-- IME Initialization Scripts - DISABLED -->
    <!-- 
    <script>
        /*$(document).ready(function() {
            // Attach IME to all input and textarea elements globally
            $( 'textarea, [contenteditable], input[type=text], input[type=search], input:not([type])' ).ime();
            //$('input, textarea').ime();
            /!*{
                languages: ['en', 'es', 'pt', 'it', 'fr', 'ca', 'eu', 'gl']  // Brazil, United States, Italy, France, Spain, Portugal
            }*!/
        });*/
    </script>
    <script>
        // Ensure IME selector is always above Bootstrap modals
        (function () {
            const style = document.createElement('style');
            style.textContent = `
        .imeselector, .imeselector-menu, .ime-menu, .ime-language-list {
            z-index: 20000 !important;
        }`;
            document.head.appendChild(style);
        })();

        // Initialize IME globally for normal inputs
        $(function () {
            $('input[type="text"], input[type="search"], textarea, [contenteditable="true"]').ime();
        });

        // Re-attach IME only inside shown modals
        $(document).on('shown.bs.modal', function (e) {
            const $modal = $(e.target);
            const $targets = $modal.find('input[type="text"], input[type="search"], textarea, [contenteditable="true"]');

            $targets.each(function () {
                const $el = $(this);

                // 🔑 Destroy any previous IME instance to avoid conflicts
                if ($el.data('ime')) {
                    $el.data('ime').destroy();
                }

                // Re-attach IME
                $el.ime();
            });

            // Optional: focus first field
            $targets.filter(':visible:enabled').first().trigger('focus');
        });

    </script>
    -->

    <!-- IME Configuration Script - DISABLED -->
    <!-- 
    <script>
        (function () {
            // -------------------------
            // CONFIG - set to the folder that CONTAINS the "rules/" directory
            // Example: "/portal/assets/js/plugins/jquery_ime/"
            // In a Laravel blade template the asset() call is fine (keep the trailing slash).
            var IME_BASE = "{{ asset('portal/assets/js/plugins/jquery_ime') }}/";

            // -------------------------
            // Ensure the IME menus are above Bootstrap modals (z-index)
            (function injectZindexCSS() {
                var css = '\
            .imeselector, .imeselector-menu, .ime-menu, .ime-language-list { \
                z-index: 20000 !important; \
            }';
                var style = document.createElement('style');
                style.type = 'text/css';
                style.appendChild(document.createTextNode(css));
                document.head.appendChild(style);
            })();

            // -------------------------
            // Make sure jquery.ime knows where to find rules (safe even if plugin not loaded yet)
            if (window.jQuery && window.jQuery.ime && window.jQuery.ime.defaults) {
                jQuery.ime.defaults.imePath = IME_BASE;
            }

            // Global storage for last-focused editable element (so clicks on IME menu know where to apply)
            window.__ime_last_target = null;

            // Helper: initialize IME on inputs within a jQuery root ($root can be document or a modal)
            function initImeIn($root) {
                // selector for editable elements we care about
                var selector = 'input[type="text"], input[type="search"], textarea, [contenteditable="true"]';

                $root.find(selector).each(function () {
                    var $el = $(this);

                    // Remove old instance (prevents stale state when modal reopens)
                    var old = $el.data('ime');
                    if (old && typeof old.destroy === 'function') {
                        try { old.destroy(); } catch (e) { /* ignore */ }
                        $el.removeData('ime');
                    }

                    // Initialize IME with explicit path
                    try {
                        $el.ime({ imePath: IME_BASE });
                    } catch (e) {
                        // if the plugin fails to init we don't want to break the page
                        console.debug('IME init error', e);
                        return;
                    }

                    // Ensure the instance is enabled
                    var inst = $el.data('ime');
                    if (inst && typeof inst.enable === 'function') {
                        try { inst.enable(); } catch (e) { /* ignore */ }
                    }

                    // Track last-focused editable element (useful when IME menu is clicked)
                    // Use focusin instead of focus to bubble; also capture for dynamically added inputs.
                    $el.off('focus.imeLast').on('focus.imeLast', function () {
                        window.__ime_last_target = $el;
                    });

                    // Clear last target when element is removed from DOM (cleanup)
                    // (optional) no-op if MutationObserver isn't required
                });
            }

            // -------------------------
            // Initialize on DOM ready for the whole document
            $(function () {
                initImeIn($(document));
            });

            // -------------------------
            // When any bootstrap modal opens, init IME inside it and focus first input
            $(document).on('#addRoomCategoryModal', function (e) {
                var $modal = $(e.target);
                initImeIn($modal);

                // Focus first visible field inside the modal
                $modal.find('input[type="text"], input[type="search"], textarea, [contenteditable="true"]')
                    .filter(':visible:enabled').first().trigger('focus');
            });

            // -------------------------
            // Prevent the language list click from stealing focus (keeps the input focused)
            // Use mousedown to avoid focus change before click handler runs.
            $(document).on('mousedown', '.ime-language-list .ime-lang', function (ev) {
                // This prevents the focus from moving away from input when user clicks selection
                // (we keep the input as "last target").
                ev.preventDefault();
            });

            // -------------------------
            // MAIN: language click handler (works in modals and normal page)
            // We attach to the language list items that the plugin renders.
            $(document).on('click', '.ime-language-list .ime-lang, .imeselector-menu li', function (ev) {
                ev.preventDefault();
                ev.stopPropagation();

                // Determine language code from the clicked item
                // Different releases sometimes use different attributes; try multiple ways.
                var $li = $(this);
                var lang = $li.attr('lang') || $li.data('lang') || $li.find('[data-lang]').data('lang');
                if (!lang) {
                    // As a fallback try the text (not ideal)
                    lang = $li.attr('lang') || $li.text().trim();
                }
                if (!lang) return;

                // 1) Choose the target input
                // Prefer currently focused element (document.activeElement)
                var $focused = $(document.activeElement);
                var $target = $(); // empty jQuery

                // Accept only editable types
                function isEditable($el) {
                    if (!$el || !$el.length) return false;
                    var node = $el[0];
                    if (!node) return false;
                    if ($el.is('input[type="text"], input[type="search"], textarea')) return true;
                    if ($el.is('[contenteditable="true"]')) return true;
                    return false;
                }

                if (isEditable($focused)) {
                    $target = $focused;
                } else if (window.__ime_last_target && isEditable(window.__ime_last_target)) {
                    // second choice: the last focused element we tracked
                    $target = window.__ime_last_target;
                } else {
                    // third choice: if click happened inside a modal, pick first visible input in that modal
                    var $modal = $li.closest('.modal');
                    if ($modal.length) {
                        $target = $modal.find('input[type="text"], input[type="search"], textarea, [contenteditable="true"]')
                            .filter(':visible:enabled').first();
                    }
                    // last fallback: first editable in document
                    if (!$target || !$target.length) {
                        $target = $('input[type="text"], input[type="search"], textarea, [contenteditable="true"]')
                            .filter(':visible:enabled').first();
                    }
                }

                if (!$target || !$target.length) {
                    // nothing to attach to
                    return;
                }

                // Ensure IME is attached to target
                if (!$target.data('ime')) {
                    try { $target.ime({ imePath: IME_BASE }); } catch (e) { console.debug('ime attach err', e); }
                }
                var inst = $target.data('ime');
                if (!inst) return;

                // Save language preference globally (so other fields pick this too)
                if ($.ime && $.ime.preferences && typeof $.ime.preferences.setLanguage === 'function') {
                    try { $.ime.preferences.setLanguage(lang); } catch (e) { /* ignore */ }
                }

                // Get input methods for this language (may be [] for e.g. English)
                var methods = [];
                if (typeof inst.getInputMethods === 'function') {
                    try {
                        methods = inst.getInputMethods(lang) || [];
                    } catch (e) {
                        methods = [];
                    }
                }

                // Helper: pick a method that is not the 'system' fallback
                function pickMethod(methods) {
                    if (!methods || !methods.length) return null;
                    for (var i = 0; i < methods.length; i++) {
                        var mid = (typeof methods[i] === 'string') ? methods[i] : (methods[i].id || methods[i]);
                        if (!mid) continue;
                        var low = String(mid).toLowerCase();
                        if (low.indexOf('system') === -1 && low.indexOf('none') === -1) {
                            return mid;
                        }
                    }
                    // if all are system-ish, return first (may be 'system')
                    var first = (typeof methods[0] === 'string') ? methods[0] : (methods[0].id || methods[0]);
                    return first || null;
                }

                var methodId = pickMethod(methods);

                // If we have a methodId, try to load it then setIM
                if (methodId) {
                    if (typeof inst.load === 'function') {
                        // inst.load may return a deferred (best path)
                        try {
                            var loadDeferred = inst.load(methodId);
                            // Some releases return a deferred, some don't — handle both
                            if (loadDeferred && typeof loadDeferred.done === 'function') {
                                loadDeferred.done(function () {
                                    if (typeof inst.setIM === 'function') {
                                        try { inst.setIM(methodId); } catch (e) { /* ignore */ }
                                    }
                                    if (typeof inst.enable === 'function') {
                                        try { inst.enable(); } catch (e) { /* ignore */ }
                                    }
                                    // notify UI updates
                                    $target.trigger('imeMethodChange');
                                    $target.trigger('imeLanguageChange');
                                }).fail(function () {
                                    // fallback to direct setIM
                                    if (typeof inst.setIM === 'function') {
                                        try { inst.setIM(methodId); } catch (e) { /* ignore */ }
                                    }
                                });
                            } else {
                                // load returned undefined — just try setIM
                                if (typeof inst.setIM === 'function') {
                                    try { inst.setIM(methodId); } catch (e) { /* ignore */ }
                                }
                                if (typeof inst.enable === 'function') {
                                    try { inst.enable(); } catch (e) { /* ignore */ }
                                }
                                $target.trigger('imeMethodChange');
                                $target.trigger('imeLanguageChange');
                            }
                        } catch (e) {
                            // fallback direct
                            if (typeof inst.setIM === 'function') {
                                try { inst.setIM(methodId); } catch (err) { /* ignore */ }
                            }
                        }
                    } else {
                        // no async loader — directly setIM
                        if (typeof inst.setIM === 'function') {
                            try { inst.setIM(methodId); } catch (e) { /* ignore */ }
                        }
                        if (typeof inst.enable === 'function') {
                            try { inst.enable(); } catch (e) { /* ignore */ }
                        }
                        $target.trigger('imeMethodChange');
                        $target.trigger('imeLanguageChange');
                    }
                    return; // done
                }

                // If no input-methods (e.g. plain English) — try setLanguage() fallback
                if (typeof inst.setLanguage === 'function') {
                    try { inst.setLanguage(lang); } catch (e) { /* ignore */ }
                }
                if (typeof inst.enable === 'function') {
                    try { inst.enable(); } catch (e) { /* ignore */ }
                }
                $target.trigger('imeLanguageChange');
            });

        })();
    </script>
    -->

    <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" rel="stylesheet" />
    <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-svg.css" rel="stylesheet" />
    <link id="pagestyle" href="{{ asset('portal/assets/css/soft-ui-dashboard.css?v=1.2.0') }}" rel="stylesheet" />
    <script defer data-site="YOUR_DOMAIN_HERE" src="https://api.nepcha.com/js/nepcha-analytics.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet"/>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <link rel="stylesheet" href="{{ asset('portal/assets/css/style.css') }}" />
    
    <!-- Sidebar Collapsible Styles -->
    <style>
        /* Sidebar transition styles */
        .sidenav {
            transition: width 0.3s ease;
        }
        
        .main-content {
            transition: margin-left 0.3s ease;
        }
        
        .nav-link-text {
            transition: opacity 0.2s ease;
        }
        
        #sidebarLogo {
            transition: opacity 0.2s ease;
        }
        
        /* Collapsed sidebar styles */
        .sidenav.collapsed {
            overflow: visible;
        }
        
        .sidenav.collapsed .nav-link {
            justify-content: center;
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }
        
        .sidenav.collapsed .custom-icon-container {
            margin-right: 0;
        }
        
        /* Tooltip for collapsed sidebar */
        .sidenav.collapsed .nav-item {
            position: relative;
        }
        
        .sidenav.collapsed .nav-item:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            left: 100%;
            top: 50%;
            transform: translateY(-50%);
            background: #333;
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            white-space: nowrap;
            z-index: 1000;
            margin-left: 10px;
            font-size: 14px;
        }
        
        .sidenav.collapsed .nav-item:hover::before {
            content: '';
            position: absolute;
            left: 100%;
            top: 50%;
            transform: translateY(-50%);
            border: 5px solid transparent;
            border-right-color: #333;
            z-index: 1000;
            margin-left: 5px;
        }
        
        /* Sidebar Toggle Container */
        .sidebar-toggle-container {
            position: absolute;
            top: 50%;
            right: -15px;
            transform: translateY(-50%);
            z-index: 1000;
        }
        
        /* Toggle button styles */
        .sidebar-toggle-btn {
            width: 30px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 0 8px 8px 0;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }
        
        .sidebar-toggle-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .sidebar-toggle-btn:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
            transform: translateX(3px);
            box-shadow: 3px 0 15px rgba(0,0,0,0.2);
        }
        
        .sidebar-toggle-btn:hover::before {
            left: 100%;
        }
        
        .sidebar-toggle-btn i {
            font-size: 14px;
            transition: transform 0.3s ease;
        }
        
        /* Collapsed state styles */
        .sidenav.collapsed .sidebar-toggle-btn {
            border-radius: 8px 0 0 8px;
            right: 0;
        }
        
        .sidenav.collapsed .sidebar-toggle-container {
            right: -15px;
        }
        
        /* Responsive adjustments */
        @media (max-width: 1199.98px) {
            .sidenav.collapsed {
                width: 80px !important;
            }
            
            .main-content {
                margin-left: 100px !important;
            }
        }
        
        .navbar-vertical .navbar-nav .nav-link .avatar {
            width: 3.5rem !important;
            height: 3rem !important;
        }

        /* Remove Number Arrows */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }

        .card {
            box-shadow: 0 4px 25px 1px rgb(0 0 0 / 5%), 0 1px 2px 1px rgb(0 0 0 / 6%);
        }

        .dataTable-wrapper .dataTable-top {
            display: none;
        }

        .dataTable-wrapper .dataTable-bottom .dataTable-info {
            display: none;
        }
    </style>
    @yield('style')
</head>
