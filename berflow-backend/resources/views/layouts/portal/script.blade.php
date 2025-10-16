<script src="{{ asset('portal/assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/fullcalendar.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/choices.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/datatables.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/chartjs.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/quill.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/multistep-form.js?v=' . time()) }}"></script>
<script src="{{ asset('portal/assets/js/plugins/dragula/dragula.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/jkanban/jkanban.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/flatpickr.min.js') }}"></script>




<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<!-- jQuery Notify -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/mouse0270-bootstrap-notify/3.1.7/bootstrap-notify.min.js"></script>
<script src="{{ asset('portal/assets/js/ajax-form-handler.js') }}?v={{ time() }}"></script>
<!-- Script for validate.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/validate.js/0.13.1/validate.min.js"></script>
<!-- Sweet Alert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

{{-- <script src="{{ asset('portal/assets/js/ajax-form-init.js') }}?v={{ time() }}"></script> --}}
<script>
    // if (typeof ctx2 !== 'undefined' && ctx2) {
    //     var gradientStroke1 = ctx2.createLinearGradient(0, 230, 0, 50);
    //     gradientStroke1.addColorStop(0.8, 'rgba(219, 227, 249)');
    //     gradientStroke1.addColorStop(0.4, 'rgba(219, 227, 249)');
    //     gradientStroke1.addColorStop(0.5, 'rgba(219, 227, 249)');
    // } //purple colors



    if (document.getElementById('products-list')) {
        const dataTableSearch = new simpleDatatables.DataTable("#products-list", {
            searchable: true,
            fixedHeight: false,
            perPage: 7
        });
    }
    if (document.getElementById('choices-category')) {
        var element = document.getElementById('choices-category');
        const example = new Choices(element, {
            searchEnabled: false
        });
    };

    if (document.getElementById('choices-sizes')) {
        var element = document.getElementById('choices-sizes');
        const example = new Choices(element, {
            searchEnabled: false
        });
    };

    function initializeDataTables() {
        // Doctors table
        if (document.getElementById('doctor-list')) {
            new simpleDatatables.DataTable("#doctor-list", {
                searchable: true,
                fixedHeight: true,
                perPage: 7
            });
        }

        // Patients table
        if (document.getElementById('patient-list')) {
            new simpleDatatables.DataTable("#patient-list", {
                searchable: true,
                fixedHeight: false
            });
        }

        // Pharmacies table
        if (document.getElementById('pharmacies-list')) {
            new simpleDatatables.DataTable("#pharmacies-list", {
                searchable: true,
                fixedHeight: false
            });
        }

        // Labs table
        if (document.getElementById('lab-list')) {
            new simpleDatatables.DataTable("#lab-list", {
                searchable: true,
                fixedHeight: false
            });
        }
    }

    if (document.getElementById('choices-doctors-one')) {
        var element = document.getElementById('choices-doctors-one');
        const example = new Choices(element, {
            position: 'top', // Explicitly set dropdown position
            searchEnabled: false,
            shouldSort: false,
            itemSelectText: '' // Removes "Press to select" text
        });
    };
    if (document.getElementById('choices-hospital-one')) {
        var element = document.getElementById('choices-hospital-one');
        const example = new Choices(element, {
            position: 'auto',
            searchEnabled: false
        });
    };

    if (document.getElementById('choices-doctors-two')) {
        new Choices(document.getElementById('choices-doctors-two'), {
            position: 'auto',
            searchEnabled: false
        });
    }
    if (document.getElementById('choices-hospital-three')) {
        var element = document.getElementById('choices-hospital-three');
        const example = new Choices(element, {
            position: 'auto',
            searchEnabled: false
        });
    };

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
                let responseShowVal = response.profile_pic_value ?? '';
                let responseTitle = response.title;
                let responseMessage = response.message;
                let responseIcon = response.icon;
                let responseStatus = response.status;
                $.notify({
                    title: responseTitle,
                    message: responseMessage,
                    icon: responseIcon,
                }, {
                    // settings
                    type: responseStatus,
                    z_index: 2000,
                    animate: {
                        enter: 'animated bounceInDown',
                        exit: 'animated bounceOutUp'
                    },
                    template: `
                <div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert" style="color: white;">
                    <span data-notify="icon"></span>
                    <span data-notify="title" style="color: white;">{1}</span>
                    <span data-notify="message" style="color: white;">{2}</span>
                </div>
            `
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

                $.notify({
                    title: '<strong>Error!</strong>',
                    message: responseMessage,
                    icon: 'fa fa-exclamation-triangle',
                }, {
                    type: 'danger',
                    z_index: 2000,
                    animate: {
                        enter: 'animated bounceInDown',
                        exit: 'animated bounceOutUp'
                    },
                    template: `
                    <div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert" style="color: white;">
                        <span data-notify="icon"></span>
                        <span data-notify="title" style="color: white;">{1}</span>
                        <span data-notify="message" style="color: white;">{2}</span>
                    </div>
                `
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
    initializeDataTables();

    function showNotify(message, type = 'success') {
        $.notify({
            // Notification content
            title: type === 'success' ? '<strong>Success!</strong>' : '<strong>Error!</strong>',
            message: message,
            icon: type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-triangle'
        }, {
            // Notification settings
            type: type === 'success' ? 'success' : 'danger',
            placement: {
                from: 'top',
                align: 'right'
            },
            animate: {
                enter: 'animated fadeInRight',
                exit: 'animated fadeOutRight'
            },
            delay: 5000,
            z_index: 9999
        });
    }
</script>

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


@yield('script')
