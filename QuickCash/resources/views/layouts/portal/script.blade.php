<script src="{{ asset('portal/assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/dragula/dragula.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/jkanban/jkanban.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/chartjs.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/threejs.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/orbit-controls.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/datatables.js') }}"></script>
<script src="{{ asset("portal/assets/js/toaster.js?v=' . time() . '") }}"></script>




<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<!-- jQuery Notify -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/mouse0270-bootstrap-notify/3.1.7/bootstrap-notify.min.js"></script>
{{-- <script src="{{ asset('portal/assets/js/ajax-form-handler.js') }}?v={{ time() }}"></script> --}}
<!-- Script for validate.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/validate.js/0.13.1/validate.min.js"></script>
<!-- Sweet Alert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>


<script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
        var options = {
            damping: '0.5'
        }
        Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
    $(document).ready(function() {
        $('.alert-success').delay(3000).fadeOut();
    });
</script>
<!-- Github buttons -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
<!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
<script src="{{ asset('portal/assets/js/soft-ui-dashboard.min.js?v=1.2.0') }}"></script>

<script>
    function uploadFile(action_url, action_type, process_data, loader_id = null, hide_data_id = null, show_value_class =
        null) {
        $.ajax({
            url: action_url,
            type: action_type,
            dataType: 'json',
            contentType: false,
            processData: false,
            cache: false,
            data: process_data,
            beforeSend: function() {
                //Loader
                loader_id !== null ? $(`#${loader_id}`).removeClass('d-none') : '';

                //Hide Data By Id
                hide_data_id !== null ? $(`#${hide_data_id}`).addClass('d-none') : '';
            },
            success: function(response) {
                console.log(response);
                let responseShowVal = response.profile_pic_value ?? '';
                let responseTitle = response.title;
                let responseMessage = response.message;
                let responseIcon = response.icon;
                let responseStatus = response.status;
                Toaster.show(responseMessage, {
                    type: responseStatus,
                    title: responseTitle,
                    icon: '<i class="' + responseIcon + '"></i>',
                    duration: 5000,
                    dismissible: true
                });

                //Show Uploaded File
                show_value_class !== null ? (
                    $(`.${show_value_class}`).attr('src', responseShowVal),
                    $('#profileDropdown img').attr('src', responseShowVal)
                ) : '';


                //Redirect to URL
                setTimeout(function() {
                    if (response.redirect_url) {
                        window.location.href = response.redirect_url;
                    }
                }, 1000);
            },
            error: function(response) {
                let responseMessage = "An error occurred. Please try again.";

                if (response.status === 422 && response.responseJSON.errors) {
                    let errors = response.responseJSON.errors;
                    responseMessage = '<ul>';
                    $.each(errors, function(key, value) {
                        if (Array.isArray(value)) {
                            responseMessage += `<li>${value[0]}</li>`;
                        } else {
                            responseMessage += `<li>${value}</li>`;
                        }
                    });
                    responseMessage += '</ul>';
                } else if (response.responseJSON && response.responseJSON.message) {
                    responseMessage = response.responseJSON.message;
                }

                Toaster.show(responseMessage, {
                    type: 'danger',
                    title: '<strong>Error!</strong>',
                    icon: '<i class="fa fa-exclamation-triangle"></i>',
                    duration: 5000,
                    dismissible: true
                });
            },
            complete: function(data) {
                //Loader
                loader_id !== null ? $(`#${loader_id}`).addClass('d-none') : '';

                //Hide Data By Id
                hide_data_id !== null ? $(`#${hide_data_id}`).removeClass('d-none') : '';
            }
        });
    }
    $(document).ready(function() {
        $('.alert').delay(3000).fadeOut();
    });
</script>
<script>
    function togglePasswordVisibility(inputId, toggleElement) {
        const input = document.getElementById(inputId);
        const icon = toggleElement.querySelector("i");
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }

    function markNotificationAsRead(notificationId) {
        fetch('/notifications/mark-as-read/' + notificationId, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': {{ csrf_token() }},
                'Content-Type': 'application/json'
            }
        });
    }


    function markAllNotificationsAsRead() {
        fetch('{{ route('notifications.markAllRead') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        }).then(response => {
            if (response.ok) {
                window.location.reload();
            }
        });
    }
</script>
@yield('script')
