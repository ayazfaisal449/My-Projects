<!--   Core JS Files   -->
<script src="{{ asset('portal/assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
{{-- <script src="{{ asset('portal/assets/js/plugins/datatables.js') }}"></script> --}}
<script src="{{ asset('portal/assets/js/plugins/chartjs.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/sweetalert.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/choices.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/multistep-form.js') }}"></script>

<!-- Kanban scripts -->
<script src="{{ asset('portal/assets/js/plugins/dragula/dragula.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/jkanban/jkanban.js') }}"></script>

<!-- jQuery -->
{{--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js" integrity="sha512-pumBsjNRGGqkPzKHndZMaAG+bir374sORyzM3uulLV14lN5LyykqNk8eEeUlUkB3U0M4FApyaHraT65ihJhDpQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>--}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>


<script src="{{ asset('portal/assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/threejs.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/orbit-controls.js') }}"></script>

<script async defer src="https://buttons.github.io/buttons.js"></script>
<script src="{{ asset('portal/assets/js/soft-ui-dashboard.min.js?v=1.2.0') }}"></script>

<!--bootstrap-notify-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/mouse0270-bootstrap-notify/3.1.7/bootstrap-notify.min.js"></script>
<script>
    $(document).on('click', '.tab-link-update', function (event) {
        event.preventDefault();
        const tabName = $(this).data('tab');
        const url = new URL(window.location);
        url.searchParams.set('tab', tabName);
        window.history.pushState({}, '', url);
    });

    $(document).on('click', '.tab-link-remove', function (event) {
        event.preventDefault();
        const url = new URL(window.location);
        let tabName = $(this).data('tab');

        // Remove the 'tab' parameter from the URL
        url.searchParams.delete(tabName);

        // Update the browser's history without reloading the page
        window.history.pushState({}, '', url);
    });
</script>

<!-- Google Translator Disabled -->
<!-- 
<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({pageLanguage: 'en', includedLanguages: 'pt,en,it,fr,es,ca,eu,gl,pt'}, 'google_translate_element');
    }

    function removeGoogleTranslateBranding() {
        const gadget = document.querySelector('.goog-te-gadget');
        const sideNav = document.querySelector('.g-sidenav-show');
        const translateElement = document.getElementById('google_translate_element');

        if (gadget) {
            // Remove "Powered by" text
            gadget.childNodes.forEach(node => {
                if (node.nodeType === Node.TEXT_NODE && node.nodeValue.includes('Powered by')) {
                    node.nodeValue = '';
                }
            });

            // Remove the branding span (logo + link)
            const brandingSpan = gadget.querySelector('span');
            if (brandingSpan) brandingSpan.remove();
        }

        // Show the translate element
        if (translateElement) {
            translateElement.style.display = 'block';
        }

        // Add custom class to the <select> element
        const selectEl = document.querySelector('.goog-te-combo');
        if (selectEl && !selectEl.classList.contains('form-select')) {
            selectEl.classList.add('form-select');
        }

        // Enforce body top: 0px
        document.body.style.top = '0px';
    }

    // Run after the widget loads
    window.addEventListener('load', () => {
        setTimeout(removeGoogleTranslateBranding, 1000);
    });
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
-->
<script src="{{ asset('portal/assets/js/functions.js') }}"></script>

<!-- Sidebar Toggle Functionality -->
<script>
    // Sidebar Toggle Functionality
    function toggleSidebar() {
        const sidebar = document.getElementById('sidenav-main');
        const mainContent = document.querySelector('.main-content');
        const toggleIcon = document.getElementById('toggleIcon');
        const navTexts = document.querySelectorAll('.nav-link-text');
        const logo = document.getElementById('sidebarLogo');
        
        const isCollapsed = sidebar.classList.contains('collapsed');
        
        if (isCollapsed) {
            // Expand sidebar
            sidebar.classList.remove('collapsed');
            sidebar.style.width = '250px';
            mainContent.style.marginLeft = '270px';
            
            // Change icon to bars
            toggleIcon.classList.remove('fa-angle-double-right');
            toggleIcon.classList.add('fa-bars');
            
            // Show text and logo with smooth animation
            setTimeout(() => {
                navTexts.forEach(text => {
                    text.style.opacity = '1';
                    text.style.display = 'inline';
                });
                logo.style.opacity = '1';
                logo.style.display = 'block';
            }, 150);
            
            // Store state
            localStorage.setItem('sidebarCollapsed', 'false');
        } else {
            // Collapse sidebar
            sidebar.classList.add('collapsed');
            sidebar.style.width = '80px';
            mainContent.style.marginLeft = '100px';
            
            // Change icon to double right arrow
            toggleIcon.classList.remove('fa-bars');
            toggleIcon.classList.add('fa-angle-double-right');
            
            // Hide text and logo smoothly
            navTexts.forEach(text => {
                text.style.opacity = '0';
                text.style.display = 'none';
            });
            logo.style.opacity = '0';
            logo.style.display = 'none';
            
            // Store state
            localStorage.setItem('sidebarCollapsed', 'true');
        }
    }
    
    // Initialize sidebar state on page load
    document.addEventListener('DOMContentLoaded', function() {
        const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        if (isCollapsed) {
            // Apply collapsed state without animation on initial load
            const sidebar = document.getElementById('sidenav-main');
            const mainContent = document.querySelector('.main-content');
            const toggleIcon = document.getElementById('toggleIcon');
            const navTexts = document.querySelectorAll('.nav-link-text');
            const logo = document.getElementById('sidebarLogo');
            
            sidebar.classList.add('collapsed');
            sidebar.style.width = '80px';
            mainContent.style.marginLeft = '100px';
            
            // Set correct icon for collapsed state
            toggleIcon.classList.remove('fa-bars');
            toggleIcon.classList.add('fa-angle-double-right');
            
            navTexts.forEach(text => {
                text.style.display = 'none';
            });
            logo.style.display = 'none';
        }
    });
</script>

@yield('script')
