//---------|||--- Toggle Password Visibility Function ---|||---------//
function togglePasswordVisibility(fieldId, toggleButton) {
    const $field = $(fieldId);
    const $toggle = $(toggleButton);

    $toggle.on("click", function () {
        const type = $field.attr("type") === "password" ? "text" : "password";
        $field.attr("type", type);

        // Update the icon
        if (type === "text") {
            $toggle.html('<i class="fas fa-eye-slash"></i>'); // Change icon
        } else {
            $toggle.html('<i class="fas fa-eye"></i>'); // Revert icon
        }
    });
}

//---------|||--- Remove Info Function ---|||---------//
function removeInfo(action_url, action_type, process_data, removed_class = null, closed_modal_id = null, loader_id = null) {
    $.ajax({
        url: action_url,
        type: action_type,
        dataType: 'json',
        cache: false,
        data: process_data,
        beforeSend: function () {
            loader_id !== null ? $(`#${loader_id}`).removeClass('d-none') : '';
        },
        success: function (response) {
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
                }
            });

            //Close Modal
            closed_modal_id !== null ? $(`#${closed_modal_id}`).modal('hide') : '';

            //Remove Row
            removed_class !== null ? $(`.${removed_class}`).remove() : '';

            //Redirect to URL
            setTimeout(function () {
                if (response.redirect_url) {
                    window.location.href = response.redirect_url;
                }
            }, 1000);
        },
        error: function (response) {
            let responseMessage = response.responseJSON.message;
            $.notify({
                title: '<strong>Error!</strong>',
                message: `<br>${responseMessage}`,
                icon: 'fa fa-exclamation-triangle',
            }, {
                // settings
                type: 'danger',
                z_index: 2000,
                animate: {
                    enter: 'animated bounceInDown',
                    exit: 'animated bounceOutUp'
                }
            });
            // location.reload();
        },
        complete: function (data) {
            loader_id !== null ? $(`#${loader_id}`).addClass('d-none') : '';
        }
    });
}

//---------|||--- Upload File Function ---|||---------//
function uploadFile(action_url, action_type, process_data, loader_id = null, hide_data_id = null, show_value_class = null) {
    $.ajax({
        url: action_url,
        type: action_type,
        dataType: 'json',
        contentType: false,
        processData: false,
        cache: false,
        data: process_data,
        beforeSend: function () {
            //Loader
            loader_id !== null ? $(`#${loader_id}`).removeClass('d-none') : '';

            //Hide Data By Id
            hide_data_id !== null ? $(`#${hide_data_id}`).addClass('d-none') : '';
        },
        success: function (response) {
            let responseShowVal = response.show_val ?? '';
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
            show_value_class !== null ? $(`.${show_value_class}`).attr('src', responseShowVal) : '';

            //Redirect to URL
            setTimeout(function () {
                if (response.redirect_url) {
                    window.location.href = response.redirect_url;
                }
            }, 1000);
        },
        error: function (response) {
            let responseMessage = "An error occurred. Please try again.";

            if (response.status === 422 && response.responseJSON.errors) {
                let errors = response.responseJSON.errors;
                responseMessage = '<ul>';
                $.each(errors, function (key, value) {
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
        complete: function (data) {
            //Loader
            loader_id !== null ? $(`#${loader_id}`).addClass('d-none') : '';

            //Hide Data By Id
            hide_data_id !== null ? $(`#${hide_data_id}`).removeClass('d-none') : '';
        }
    });
}

//---------|||--- Save Info Function ---|||---------//
function saveInfo(action_url, action_type, process_data, loader_id = null, reset_form_id = null, show_render_data_class = null, close_modal_id = null, render_type = null, click_button_class = null,) {
    $.ajax({
        url: action_url,
        type: action_type,
        dataType: 'json',
        cache: false,
        data: process_data,
        beforeSend: function () {
            loader_id !== null ? $(`#${loader_id}`).removeClass('d-none') : '';
        },
        success: function (response) {
            let responseTitle = response.title;
            let responseMessage = response.message;
            let responseIcon = response.icon;
            let responseStatus = response.status;
            let responseRenderData = response.rendered_info;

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

            //Reset Form
            reset_form_id !== null ? $(`#${reset_form_id}`)[0].reset() : '';

            //Reset Form
            close_modal_id !== null ? $(`#${close_modal_id}`).modal('hide') : '';

            //Render Information
            show_render_data_class !== null ? render_type !== null ? $(`.${show_render_data_class}`).html(responseRenderData) : $(`.${show_render_data_class}`).append(responseRenderData) : '';

            //Click Information
            click_button_class !== null ? $(`.${click_button_class}`).click() : '';

            //Redirect to URL
            setTimeout(function () {
                if (response.redirect_url) {
                    window.location.href = response.redirect_url;
                }
            }, 1000);
        },
        error: function (response) {
            let responseMessage = "An error occurred. Please try again.";

            if (response.status === 422 && response.responseJSON.errors) {
                let errors = response.responseJSON.errors;
                responseMessage = '<ul>';
                $.each(errors, function (key, value) {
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

        complete: function (data) {
            loader_id !== null ? $(`#${loader_id}`).addClass('d-none') : '';
        }
    });
}

//---------|||--- Save Info with file upload Function ---|||---------//
function saveInfoWithFile(action_url, action_type, process_data, loader_id = null, reset_form_id = null, show_render_data_class = null, close_modal_id = null, render_type = null, click_button_class = null,) {
    $.ajax({
        url: action_url,
        type: action_type,
        contentType: false,
        processData: false,
        dataType: 'json',
        cache: false,
        data: process_data,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function () {
            loader_id !== null ? $(`#${loader_id}`).removeClass('d-none') : '';
        },
        success: function (response) {
            let responseTitle = response.title;
            let responseMessage = response.message;
            let responseIcon = response.icon;
            let responseStatus = response.status;
            let responseRenderData = response.rendered_info;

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

            //Reset Form
            reset_form_id !== null ? $(`#${reset_form_id}`)[0].reset() : '';

            //Reset Form
            close_modal_id !== null ? $(`#${close_modal_id}`).modal('hide') : '';

            //Render Information
            show_render_data_class !== null ? render_type !== null ? $(`.${show_render_data_class}`).html(responseRenderData) : $(`.${show_render_data_class}`).append(responseRenderData) : '';

            //Click Information
            click_button_class !== null ? $(`.${click_button_class}`).click() : '';

            //Redirect to URL
            setTimeout(function () {
                if (response.redirect_url) {
                    window.location.href = response.redirect_url;
                }
            }, 1000);
        },
        error: function (response) {
            let responseMessage = "An error occurred. Please try again.";

            if (response.status === 422 && response.responseJSON.errors) {
                let errors = response.responseJSON.errors;
                responseMessage = '<ul>';
                $.each(errors, function (key, value) {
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

        complete: function (data) {
            loader_id !== null ? $(`#${loader_id}`).addClass('d-none') : '';
        }
    });
}


//---------|||--- Get Info Function ---|||---------//
function getInfo(action_url, action_type, process_data, loader_id = null, show_render_data_class) {
    $.ajax({
        url: action_url,
        type: action_type,
        dataType: 'json',
        cache: false,
        data: process_data,
        beforeSend: function () {
            $(`.${show_render_data_class}`).addClass('d-none');
            loader_id !== null ? $(`#${loader_id}`).removeClass('d-none') : '';
        },
        success: function (response) {
            let responseTitle = response.title;
            let responseMessage = response.message;
            let responseIcon = response.icon;
            let responseStatus = response.status;
            let responseRenderData = response.rendered_info;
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
                }
            });

            //Render Information
            $(`.${show_render_data_class}`).html(responseRenderData)

            //Redirect to URL
            setTimeout(function () {
                if (response.redirect_url) {
                    window.location.href = response.redirect_url;
                }
            }, 1000);
        },
        error: function (response) {
            let responseMessage = response.responseJSON.message;
            $.notify({
                title: '<strong>Error!</strong>',
                message: `<br>${responseMessage}`,
                icon: 'fa fa-exclamation-triangle',
            }, {
                // settings
                type: 'danger',
                z_index: 2000,
                animate: {
                    enter: 'animated bounceInDown',
                    exit: 'animated bounceOutUp'
                }
            });
            // location.reload();
        },
        complete: function (data) {
            $(`.${show_render_data_class}`).removeClass('d-none');
            loader_id !== null ? $(`#${loader_id}`).addClass('d-none') : '';
        }
    });
}

//---------|||--- Get Filtered Info Function ---|||---------//
function getFilterInfo(action_url, action_type, process_data, loader_id = null, show_hide_data_class, show_render_data_class, show_success_msg = null) {
    $.ajax({
        url: action_url,
        type: action_type,
        dataType: 'json',
        cache: false,
        data: process_data,
        beforeSend: function () {
            $('.dataTable-info').hide();
            $(`.${show_render_data_class}`).html('');
            $(`.${show_hide_data_class}`).addClass('d-none');
            loader_id !== null ? $(`#${loader_id}`).removeClass('d-none') : '';
        },
        success: function (response) {
            let responseTitle = response.title;
            let responseMessage = response.message;
            let responseIcon = response.icon;
            let responseStatus = response.status;
            let responseRenderData = response.rendered_info;

            if (show_success_msg != null) {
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
                    }
                });
            }

            //Render Information
            $(`.${show_render_data_class}`).html(responseRenderData)

            //Redirect to URL
            setTimeout(function () {
                if (response.redirect_url) {
                    window.location.href = response.redirect_url;
                }
            }, 1000);
        },
        error: function (response) {
            let responseMessage = response.responseJSON.message;
            $.notify({
                title: '<strong>Error!</strong>',
                message: `<br>${responseMessage}`,
                icon: 'fa fa-exclamation-triangle',
            }, {
                // settings
                type: 'danger',
                z_index: 2000,
                animate: {
                    enter: 'animated bounceInDown',
                    exit: 'animated bounceOutUp'
                }
            });
            // location.reload();
        },
        complete: function (data) {
            $(`.${show_hide_data_class}`).removeClass('d-none');
            loader_id !== null ? $(`#${loader_id}`).addClass('d-none') : '';
        }
    });
}
//---------|||--- Get Cities By State Function ---|||---------//
function getCitiesByState(url, stateId, cityInputId, selectedCityId = null) {
    let citySelect = $(`#${cityInputId}`);

    citySelect.prop('disabled', true).html('<option value="">Loading cities...</option>');

    if (stateId) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            data: {
                type: 'getCities',
                state_id: stateId,
                city_id: selectedCityId
            },
            success: function (response) {
                console.log(response);
                if (response.success && response.data.length > 0) {
                    let options = '<option value="">Select a city</option>';
                    $.each(response.data, function (index, city) {
                        options += `<option value="${city.id}" ${city.is_selected ? 'selected' : ''}>${city.name}</option>`;
                    });
                    citySelect.html(options).prop('disabled', false);
                } else {
                    citySelect.html(`<option value="">${response.message || 'No cities available'}</option>`)
                        .prop('disabled', true);
                }
            },
            error: function (xhr) {
                let message = 'An unexpected error occurred';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }

                citySelect.html(`<option value="">${message}</option>`).prop('disabled', true);
            }
        });
    } else {
        citySelect.html('<option value="">Select a city</option>').prop('disabled', true);
    }
}
