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

//---------|||--- Cancel Info Function ---|||---------//
function cancelInfo(
    action_url,
    action_type,
    process_data,
    cancel_class = null,
    closed_modal_id = null,
    loader_id = null
) {
    $.ajax({
        url: action_url,
        type: action_type,
        dataType: "json",
        cache: false,
        data: process_data,
        beforeSend: function () {
            loader_id !== null ? $(`#${loader_id}`).removeClass("d-none") : "";
        },
        success: function (response) {
            let responseTitle = response.title;
            let responseMessage = response.message;
            let responseIcon = response.icon;
            let responseStatus = response.status;
            let responseCancel = response.cancel;
            $.notify(
                {
                    title: responseTitle,
                    message: responseMessage,
                    icon: responseIcon,
                },
                {
                    // settings
                    type: responseStatus,
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );

            //Close Modal
            closed_modal_id !== null
                ? $(`#${closed_modal_id}`).modal("hide")
                : "";

            //Remove Row
            cancel_class !== null
                ? $(`.${cancel_class}`).html(responseCancel)
                : "";

            //Redirect to URL
            setTimeout(function () {
                if (response.redirect_url) {
                    window.location.href = response.redirect_url;
                }
            }, 1000);
        },
        error: function (response) {
            let responseMessage = response.responseJSON.message;
            $.notify(
                {
                    title: "<strong>Error!</strong>",
                    message: `<br>${responseMessage}`,
                    icon: "fa fa-exclamation-triangle",
                },
                {
                    // settings
                    type: "danger",
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );
            // location.reload();
        },
        complete: function (data) {
            loader_id !== null ? $(`#${loader_id}`).addClass("d-none") : "";
        },
    });
}

//---------|||--- Cancel Info Function ---|||---------//
function removeInfo(
    action_url,
    action_type,
    process_data,
    removed_class = null,
    closed_modal_id = null,
    loader_id = null
) {
    $.ajax({
        url: action_url,
        type: action_type,
        dataType: "json",
        cache: false,
        data: process_data,
        beforeSend: function () {
            loader_id !== null ? $(`#${loader_id}`).removeClass("d-none") : "";
        },
        success: function (response) {
            let responseTitle = response.title;
            let responseMessage = response.message;
            let responseIcon = response.icon;
            let responseStatus = response.status;
            $.notify(
                {
                    title: responseTitle,
                    message: responseMessage,
                    icon: responseIcon,
                },
                {
                    // settings
                    type: responseStatus,
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );

            //Close Modal
            closed_modal_id !== null
                ? $(`#${closed_modal_id}`).modal("hide")
                : "";

            //Remove Row
            removed_class !== null ? $(`.${removed_class}`).remove() : "";

            //Redirect to URL
            setTimeout(function () {
                if (response.redirect_url) {
                    window.location.href = response.redirect_url;
                }
            }, 1000);
        },
        error: function (response) {
            let responseMessage = response.responseJSON.message;
            $.notify(
                {
                    title: "<strong>Error!</strong>",
                    message: `<br>${responseMessage}`,
                    icon: "fa fa-exclamation-triangle",
                },
                {
                    // settings
                    type: "danger",
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );
            // location.reload();
        },
        complete: function (data) {
            loader_id !== null ? $(`#${loader_id}`).addClass("d-none") : "";
        },
    });
}

//---------|||--- Upload File Function ---|||---------//
function uploadFile(
    action_url,
    action_type,
    process_data,
    loader_id = null,
    hide_data_id = null,
    show_value_class = null
) {
    $.ajax({
        url: action_url,
        type: action_type,
        dataType: "json",
        contentType: false,
        processData: false,
        cache: false,
        data: process_data,
        beforeSend: function () {
            //Loader
            loader_id !== null ? $(`#${loader_id}`).removeClass("d-none") : "";

            //Hide Data By Id
            hide_data_id !== null
                ? $(`#${hide_data_id}`).addClass("d-none")
                : "";
        },
        success: function (response) {
            let responseShowVal = response.show_val ?? "";
            let responseTitle = response.title;
            let responseMessage = response.message;
            let responseIcon = response.icon;
            let responseStatus = response.status;
            $.notify(
                {
                    title: responseTitle,
                    message: responseMessage,
                    icon: responseIcon,
                },
                {
                    // settings
                    type: responseStatus,
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );

            //Show Uploaded File
            show_value_class !== null
                ? $(`.${show_value_class}`).attr("src", responseShowVal)
                : "";

            //Redirect to URL
            setTimeout(function () {
                if (response.redirect_url) {
                    window.location.href = response.redirect_url;
                }
            }, 1000);
        },
        error: function (response) {
            let responseMessage = response.responseJSON.message;
            $.notify(
                {
                    title: "<strong>Error!</strong>",
                    message: `<br>${responseMessage}`,
                    icon: "fa fa-exclamation-triangle",
                },
                {
                    // settings
                    type: "danger",
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );
            // location.reload();
        },
        complete: function (data) {
            //Loader
            loader_id !== null ? $(`#${loader_id}`).addClass("d-none") : "";

            //Hide Data By Id
            hide_data_id !== null
                ? $(`#${hide_data_id}`).removeClass("d-none")
                : "";
        },
    });
}

//---------|||--- Save Info Function ---|||---------//
function saveInfo(
    action_url,
    action_type,
    process_data,
    loader_id = null,
    reset_form_id = null,
    show_render_data_class = null,
    close_modal_id = null,
    render_type = null,
    click_button_class = null
) {
    $.ajax({
        url: action_url,
        type: action_type,
        dataType: "json",
        cache: false,
        data: process_data,
        beforeSend: function () {
            loader_id !== null ? $(`#${loader_id}`).removeClass("d-none") : "";
        },
        success: function (response) {
            let responseTitle = response.title;
            let responseMessage = response.message;
            let responseIcon = response.icon;
            let responseStatus = response.status;
            let responseRenderData = response.rendered_info;

            $.notify(
                {
                    title: responseTitle,
                    message: responseMessage,
                    icon: responseIcon,
                },
                {
                    // settings
                    type: responseStatus,
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );

            //Reset Form
            reset_form_id !== null ? $(`#${reset_form_id}`)[0].reset() : "";

            //Reset Form
            close_modal_id !== null
                ? $(`#${close_modal_id}`).modal("hide")
                : "";

            //Render Information
            show_render_data_class !== null
                ? $(`.${show_render_data_class}`).removeClass("d-none")
                : null;
            show_render_data_class !== null
                ? render_type !== null
                    ? $(`.${show_render_data_class}`).html("")
                    : null
                : null;
            show_render_data_class !== null
                ? render_type !== null
                    ? $(`.${show_render_data_class}`).html(responseRenderData)
                    : $(`.${show_render_data_class}`).append(responseRenderData)
                : "";

            //Click Information
            click_button_class !== null
                ? $(`.${click_button_class}`).click()
                : "";

            //Redirect to URL
            setTimeout(function () {
                if (response.redirect_url) {
                    window.location.href = response.redirect_url;
                }
            }, 1000);
        },
        error: function (response) {
            let responseMessage = response.responseJSON.message;
            $.notify(
                {
                    title: "<strong>Error!</strong>",
                    message: `<br>${responseMessage}`,
                    icon: "fa fa-exclamation-triangle",
                },
                {
                    // settings
                    type: "danger",
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );
            // location.reload();
        },
        complete: function (data) {
            loader_id !== null ? $(`#${loader_id}`).addClass("d-none") : "";
        },
    });
}

//---------|||--- Get Info Function ---|||---------//
function getInfo(
    action_url,
    action_type,
    process_data,
    loader_id = null,
    show_render_data_class,
    remove_input_value = null,
    show_data_type = null
) {
    $.ajax({
        url: action_url,
        type: action_type,
        dataType: "json",
        cache: false,
        data: process_data,
        beforeSend: function () {
            $(`.${show_render_data_class}`).addClass("d-none");
            loader_id !== null ? $(`#${loader_id}`).removeClass("d-none") : "";
        },
        success: function (response) {
            let responseTitle = response.title;
            let responseMessage = response.message;
            let responseIcon = response.icon;
            let responseStatus = response.status;
            let responseRenderData = response.rendered_info;
            $.notify(
                {
                    title: responseTitle,
                    message: responseMessage,
                    icon: responseIcon,
                },
                {
                    // settings
                    type: responseStatus,
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );

            //Render Information
            $(`.${show_render_data_class}`).html(responseRenderData);

            //Remove the input Information
            $(`.${remove_input_value}`).val("");

            //Redirect to URL
            setTimeout(function () {
                if (response.redirect_url) {
                    window.location.href = response.redirect_url;
                }
            }, 1000);

            //If Payment Type is Stripe then need to Initialize Stripe elements
            if (show_data_type === "Stripe") initializeStripeElements();
        },
        error: function (response) {
            let responseMessage = response.responseJSON.message;
            $.notify(
                {
                    title: "<strong>Error!</strong>",
                    message: `<br>${responseMessage}`,
                    icon: "fa fa-exclamation-triangle",
                },
                {
                    // settings
                    type: "danger",
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );
            // location.reload();
        },
        complete: function (data) {
            $(`.${show_render_data_class}`).removeClass("d-none");
            loader_id !== null ? $(`#${loader_id}`).addClass("d-none") : "";
        },
    });
}

//---------|||--- Get Filtered Info Function ---|||---------//
function getFilterInfo(
    action_url,
    action_type,
    process_data,
    loader_id = null,
    show_hide_data_class,
    show_render_data_class,
    show_success_msg = null
) {
    $.ajax({
        url: action_url,
        type: action_type,
        dataType: "json",
        cache: false,
        data: process_data,
        beforeSend: function () {
            $(".dataTable-info").hide();
            $(`.${show_render_data_class}`).html("");
            $(`.${show_hide_data_class}`).addClass("d-none");
            loader_id !== null ? $(`#${loader_id}`).removeClass("d-none") : "";
        },
        success: function (response) {
            let responseTitle = response.title;
            let responseMessage = response.message;
            let responseIcon = response.icon;
            let responseStatus = response.status;
            let responseRenderData = response.rendered_info;

            if (show_success_msg != null) {
                $.notify(
                    {
                        title: responseTitle,
                        message: responseMessage,
                        icon: responseIcon,
                    },
                    {
                        // settings
                        type: responseStatus,
                        z_index: 2000,
                        animate: {
                            enter: "animated bounceInDown",
                            exit: "animated bounceOutUp",
                        },
                    }
                );
            }

            //Render Information
            $(`.${show_render_data_class}`).html(responseRenderData);

            //Redirect to URL
            setTimeout(function () {
                if (response.redirect_url) {
                    window.location.href = response.redirect_url;
                }
            }, 1000);
        },
        error: function (response) {
            let responseMessage = response.responseJSON.message;
            $.notify(
                {
                    title: "<strong>Error!</strong>",
                    message: `<br>${responseMessage}`,
                    icon: "fa fa-exclamation-triangle",
                },
                {
                    // settings
                    type: "danger",
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );
            // location.reload();
        },
        complete: function (data) {
            $(`.${show_hide_data_class}`).removeClass("d-none");
            loader_id !== null ? $(`#${loader_id}`).addClass("d-none") : "";
        },
    });
}

//---------|||--- Google Address Autofill Function ---|||---------//
function initAutocomplete() {
    const addressInputs = document.querySelectorAll(".google-address");

    addressInputs.forEach((input) => {
        const autocomplete = new google.maps.places.Autocomplete(input);
        autocomplete.setFields(["geometry", "formatted_address"]);

        autocomplete.addListener("place_changed", () => {
            const place = autocomplete.getPlace();
            const id = input.getAttribute("data-id");

            if (place.geometry) {
                document.getElementById(`${id}_lat`).value =
                    place.geometry.location.lat();
                document.getElementById(`${id}_lng`).value =
                    place.geometry.location.lng();
            }
        });
    });
}

//---------|||--- Google Address Autofill Function ---|||---------//
function getImagePreviewUrls(inputElement, callback) {
    const files = inputElement.files;
    const imageUrls = [];

    if (!files || files.length === 0) {
        callback([]); // return empty array if no files selected
        return;
    }

    let loaded = 0;

    Array.from(files).forEach((file) => {
        if (file.type.startsWith("image/")) {
            const reader = new FileReader();

            reader.onload = function (e) {
                imageUrls.push(e.target.result);
                loaded++;

                if (loaded === files.length) {
                    callback(imageUrls);
                }
            };

            reader.readAsDataURL(file);
        } else {
            loaded++;
            if (loaded === files.length) {
                callback(imageUrls);
            }
        }
    });
}

//---------|||--- Review Order Function ---|||---------//
function reviewOrderInfo(
    action_url,
    action_type,
    process_data,
    loader_id = null,
    show_render_data_class = null,
    render_type = null,
    review_loader_id,
    hide_data_class,
    file_input,
    preview_class
) {
    $.ajax({
        url: action_url,
        type: action_type,
        dataType: "json",
        contentType: false,
        processData: false,
        cache: false,
        data: process_data,
        beforeSend: function () {
            loader_id !== null ? $(`#${loader_id}`).removeClass("d-none") : "";
        },
        success: function (response) {
            let responseTitle = response.title;
            let responseMessage = response.message;
            let responseIcon = response.icon;
            let responseStatus = response.status;
            let responseRenderData = response.rendered_info;

            $.notify(
                {
                    title: responseTitle,
                    message: responseMessage,
                    icon: responseIcon,
                },
                {
                    // settings
                    type: responseStatus,
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );

            //Render Information
            show_render_data_class !== null
                ? render_type !== null
                    ? $(`.${show_render_data_class}`).html("")
                    : null
                : null;
            show_render_data_class !== null
                ? render_type !== null
                    ? $(`.${show_render_data_class}`).html(responseRenderData)
                    : $(`.${show_render_data_class}`).append(responseRenderData)
                : "";

            //Show Div to show info
            $(".main-content").animate({ scrollTop: 0 }, 500);
            $(`.${hide_data_class}`).addClass("d-none");
            $(`#${review_loader_id}`).removeClass("d-none");

            //Show Data
            setTimeout(function () {
                getImagePreviewUrls(file_input, function (imageUrls) {
                    $(`.${preview_class}`).html("");

                    if (imageUrls.length === 0) {
                        $(`.${preview_class}`).html(
                            '<p class="text-sm">No attachments found.</p>'
                        );
                    }

                    imageUrls.forEach((url) => {
                        $(`.${preview_class}`).append(`
                                    <div class="col-2 mb-3">
                                        <img alt="icon" src="${url}" class="border-radius-lg w-100"/>
                                    </div>
                                `);
                    });
                });
                $(`#${review_loader_id}`).addClass("d-none");
                $(`.${show_render_data_class}`).removeClass("d-none");
            }, 1000);
        },
        error: function (response) {
            let responseMessage = response.responseJSON.message;
            $.notify(
                {
                    title: "<strong>Error!</strong>",
                    message: `<br>${responseMessage}`,
                    icon: "fa fa-exclamation-triangle",
                },
                {
                    // settings
                    type: "danger",
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );
            // location.reload();
        },
        complete: function (data) {
            loader_id !== null ? $(`#${loader_id}`).addClass("d-none") : "";
        },
    });
}

//---------|||--- Cancel Order Penalty Function ---|||---------//
function cancelOrderPenaltyInfo(
    action_url,
    action_type,
    process_data,
    show_modal_id = null,
    showHide_order_confirmation_class = null,
    showHide_order_penalty_class = null,
    showHide_order_penalty_confirmation_class = null,
    loader_id = null
) {
    $.ajax({
        url: action_url,
        type: action_type,
        dataType: "json",
        cache: false,
        data: process_data,
        beforeSend: function () {
            loader_id !== null ? $(`#${loader_id}`).removeClass("d-none") : "";
            showHide_order_confirmation_class !== null
                ? $(`.${showHide_order_confirmation_class}`).addClass("d-none")
                : "";
            showHide_order_penalty_class !== null
                ? $(`.${showHide_order_penalty_class}`).addClass("d-none")
                : "";
            showHide_order_penalty_confirmation_class !== null
                ? $(`.${showHide_order_penalty_confirmation_class}`).addClass(
                      "d-none"
                  )
                : "";
            show_modal_id !== null ? $(`#${show_modal_id}`).modal("show") : "";
        },
        success: function (response) {
            let responseOlder = response.older_24_hours;

            if (responseOlder === "no")
                showHide_order_confirmation_class !== null
                    ? $(`.${showHide_order_confirmation_class}`).removeClass(
                          "d-none"
                      )
                    : "";
            else
                showHide_order_penalty_class !== null
                    ? $(`.${showHide_order_penalty_class}`).removeClass(
                          "d-none"
                      )
                    : "";
        },
        error: function (response) {
            let responseMessage = response.responseJSON.message;
            $.notify(
                {
                    title: "<strong>Error!</strong>",
                    message: `<br>${responseMessage}`,
                    icon: "fa fa-exclamation-triangle",
                },
                {
                    // settings
                    type: "danger",
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );
            // location.reload();
        },
        complete: function (data) {
            loader_id !== null ? $(`#${loader_id}`).addClass("d-none") : "";
        },
    });
}

//---------|||--- Cancel Order Penalty Payment Function ---|||---------//
function cancelOrderPenaltyPaymentInfo(
    action_url,
    action_type,
    process_data,
    closed_modal_id,
    loader_id = null
) {
    $.ajax({
        url: action_url,
        type: action_type,
        dataType: "json",
        cache: false,
        data: process_data,
        beforeSend: function () {
            loader_id !== null ? $(`#${loader_id}`).removeClass("d-none") : "";
        },
        success: function (response) {
            let responseTitle = response.title;
            let responseMessage = response.message;
            let responseIcon = response.icon;
            let responseStatus = response.status;
            $.notify(
                {
                    title: responseTitle,
                    message: responseMessage,
                    icon: responseIcon,
                },
                {
                    // settings
                    type: responseStatus,
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );

            //Close Modal
            closed_modal_id !== null
                ? $(`#${closed_modal_id}`).modal("hide")
                : "";

            //Redirect to URL
            setTimeout(function () {
                if (response.redirect_url) {
                    window.location.href = response.redirect_url;
                }
            }, 1000);
        },
        error: function (response) {
            let responseMessage = response.responseJSON.message;
            $.notify(
                {
                    title: "<strong>Error!</strong>",
                    message: `<br>${responseMessage}`,
                    icon: "fa fa-exclamation-triangle",
                },
                {
                    // settings
                    type: "danger",
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );
            // location.reload();
        },
        complete: function (data) {
            loader_id !== null ? $(`#${loader_id}`).addClass("d-none") : "";
        },
    });
}

//---------|||--- Transfer Payment & Generate Order Function ---|||---------//
function transferPaymentGenerateOrderInfo(
    action_url,
    action_type,
    process_data,
    loader_id = null,
    show_modal_id = null,
    hide_modal_id = null,
    btnDisableTransferPayment = null
) {
    // Validate sign placement before proceeding
    if (
        typeof validateSignPlacement === "function" &&
        !validateSignPlacement()
    ) {
        return;
    }

    $.ajax({
        url: action_url,
        type: action_type,
        dataType: "json",
        contentType: false,
        processData: false,
        cache: false,
        data: process_data,
        beforeSend: function () {
            loader_id !== null ? $(`#${loader_id}`).removeClass("d-none") : "";
            $("#" + btnDisableTransferPayment).attr("disabled", true);
        },
        success: function (response) {
            $("#" + btnDisableTransferPayment).attr("disabled", false);
            $(`#${hide_modal_id}`).modal("hide");
            $(`#${show_modal_id}`).modal("show");
        },
        error: function (response) {
            let responseMessage = response.responseJSON.message;
            $("#" + btnDisableTransferPayment).attr("disabled", false);
            $.notify(
                {
                    title: "<strong>Error!</strong>",
                    message: `<br>${responseMessage}`,
                    icon: "fa fa-exclamation-triangle",
                },
                {
                    // settings
                    type: "danger",
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );
            // location.reload();
        },
        complete: function (data) {
            loader_id !== null ? $(`#${loader_id}`).addClass("d-none") : "";
            $("#" + btnDisableTransferPayment).attr("disabled", false);
        },
    });
}

function handlePaypal(
    paypalActionURL,
    actionType,
    processData,
    loader_id,
    btnDisableTransferPayment
) {
    $.ajax({
        url: paypalActionURL,
        type: actionType,
        data: processData,
        contentType: false,
        processData: false,
        beforeSend: function () {
            $("#" + btnDisableTransferPayment).attr("disabled", true);
            loader_id !== null ? $(`#${loader_id}`).removeClass("d-none") : "";
        },
        success: function (response) {
            let responseTitle = response.message.title;
            let responseMessage = response.message.message;
            let responseIcon = response.message.icon;
            let responseStatus = response.message.status;

            $.notify(
                {
                    title: responseTitle,
                    message: responseMessage,
                    icon: responseIcon,
                },
                {
                    // settings
                    type: responseStatus,
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );

            if (response.status === true && response.redirect_url) {
                setTimeout(function () {
                    window.location.href = response.redirect_url;
                }, 5000);
            }

            if (response.show_btn == true) {
                $("#" + btnDisableTransferPayment).attr("disabled", false);
            }
        },
        error: function (response) {
            let responseMessage = response.responseJSON.message;
            $("#" + btnDisableTransferPayment).attr("disabled", false);
            $.notify(
                {
                    title: "<strong>Error!</strong>",
                    message: `<br>${responseMessage}`,
                    icon: "fa fa-exclamation-triangle",
                },
                {
                    // settings
                    type: "danger",
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );
        },
        complete: function (data) {
            loader_id !== null ? $(`#${loader_id}`).addClass("d-none") : "";
        },
    });
}

function updateOrderInfo(
    action_url,
    action_type,
    process_data,
    loader_id = null,
    reset_form_id = null,
    show_render_data_class = null,
    close_modal_id = null,
    render_type = null,
    click_button_class = null
) {
    $.ajax({
        url: action_url,
        type: action_type,
        dataType: "json",
        contentType: false,
        processData: false,
        cache: false,
        data: process_data,
        beforeSend: function () {
            loader_id !== null ? $(`#${loader_id}`).removeClass("d-none") : "";
        },
        success: function (response) {
            let responseTitle = response.title;
            let responseMessage = response.message;
            let responseIcon = response.icon;
            let responseStatus = response.status;
            let responseRenderData = response.rendered_info;

            $.notify(
                {
                    title: responseTitle,
                    message: responseMessage,
                    icon: responseIcon,
                },
                {
                    // settings
                    type: responseStatus,
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );

            //Reset Form
            reset_form_id !== null ? $(`#${reset_form_id}`)[0].reset() : "";

            //Reset Form
            close_modal_id !== null
                ? $(`#${close_modal_id}`).modal("hide")
                : "";

            //Render Information
            show_render_data_class !== null
                ? $(`.${show_render_data_class}`).removeClass("d-none")
                : null;
            show_render_data_class !== null
                ? render_type !== null
                    ? $(`.${show_render_data_class}`).html("")
                    : null
                : null;
            show_render_data_class !== null
                ? render_type !== null
                    ? $(`.${show_render_data_class}`).html(responseRenderData)
                    : $(`.${show_render_data_class}`).append(responseRenderData)
                : "";

            //Click Information
            click_button_class !== null
                ? $(`.${click_button_class}`).click()
                : "";

            //Redirect to URL
            setTimeout(function () {
                if (response.redirect_url) {
                    window.location.href = response.redirect_url;
                }
            }, 1000);
        },
        error: function (response) {
            let responseMessage = response.responseJSON.message;
            $.notify(
                {
                    title: "<strong>Error!</strong>",
                    message: `<br>${responseMessage}`,
                    icon: "fa fa-exclamation-triangle",
                },
                {
                    // settings
                    type: "danger",
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );
            // location.reload();
        },
        complete: function (data) {
            loader_id !== null ? $(`#${loader_id}`).addClass("d-none") : "";
        },
    });
}

//---------|||--- Initialize Stripe Elements Function ---|||---------//
let stripe, cardNumber, cardExpiry, cardCvc;
function initializeStripeElements() {
    stripe = Stripe(STRIPE_PUBLIC_KEY);
    const elements = stripe.elements();

    const style = {
        base: {
            color: "#32325d",
            fontFamily: "Arial, sans-serif",
            fontSmoothing: "antialiased",
            fontSize: "16px",
            "::placeholder": {
                color: "#a0aec0",
            },
        },
        invalid: {
            color: "#fa755a",
            iconColor: "#fa755a",
        },
    };

    cardNumber = elements.create("cardNumber", { style });
    cardExpiry = elements.create("cardExpiry", { style });
    cardCvc = elements.create("cardCvc", { style });

    cardNumber.mount("#card-number");
    cardExpiry.mount("#card-expiry");
    cardCvc.mount("#card-cvc");
}

//---------|||--- Dynamic Sign Adjustment Functions ---|||---------//

// Global variables for dynamic sign management
let selectedPlacementPricing = null;
let currentSignCount = 0;
let baseSignCount = 0;
let maxSignCount = 0;
let minSignCount = 0;
let basePrice = 0;
let additionalPrice = 0;

// Initialize dynamic sign adjustment when placement pricing is selected
$(document).on("change", ".noSigns-info", function () {
    const selectedOption = $(this).find("option:selected");
    const placementId = selectedOption.val();

    if (placementId) {
        // Get placement pricing data from the option
        const basePriceValue = parseFloat(
            selectedOption.data("sings-price") || 0
        );
        const maxSignsValue = parseInt(
            selectedOption.data("sings-address-no") || 0
        );

        // Extract min signs from the option text (e.g., "3-5" -> min: 3, max: 5)
        const optionText = selectedOption.text().replace(/\s+/g, "").trim();
        const signRange = optionText.match(/(\d+)-(\d+)/);
        const minSignsValue = signRange
            ? parseInt(signRange[1])
            : maxSignsValue;

        // Set global variables
        selectedPlacementPricing = {
            id: placementId,
            basePrice: basePriceValue,
            minSigns: minSignsValue,
            maxSigns: maxSignsValue,
        };

        baseSignCount = minSignsValue;
        maxSignCount = maxSignsValue;
        minSignCount = minSignsValue;
        basePrice = basePriceValue;
        currentSignCount = maxSignsValue; // Default to max signs

        // Show dynamic sign adjustment section
        $("#dynamicSignAdjustment").show();

        // Update UI
        updateSignCountAndPricing();
    } else {
        // Hide dynamic sign adjustment section
        $("#dynamicSignAdjustment").hide();
    }
});

// Increase sign count
$(document).on("click", "#increaseSigns", function () {
    currentSignCount++;
    updateSignCountAndPricing();
});

// Decrease sign count
$(document).on("click", "#decreaseSigns", function () {
    if (currentSignCount > maxSignCount) {
        currentSignCount--;
        updateSignCountAndPricing();
    }
});

// Update sign count and pricing display
function updateSignCountAndPricing() {
    // Calculate pricing
    if (currentSignCount > maxSignCount) {
        additionalPrice = (currentSignCount - maxSignCount) * 10;
    } else {
        additionalPrice = 0;
    }

    let totalPrice = basePrice + additionalPrice;

    // Update UI
    $("#currentSignCount").text(currentSignCount);
    $("#signPrice-info").text(totalPrice);
    $("#signCountInfo").text(
        `(Base: ${minSignCount}-${maxSignCount}, Additional: ${Math.max(
            0,
            currentSignCount - maxSignCount
        )})`
    );

    // Update pricing breakdown
    if (currentSignCount > maxSignCount) {
        let extraSigns = currentSignCount - maxSignCount;
        $("#pricingBreakdown").html(`
            <strong>Pricing Breakdown:</strong><br>
            Base: $${basePrice} (${minSignCount}-${maxSignCount} signs)<br>
            Additional: $${additionalPrice} (${extraSigns} extra signs × $10)<br>
            <strong>Total: $${totalPrice}</strong>
        `);

        // Show warning
        $("#warningText").html(`
            You're adding <strong>${extraSigns} extra signs</strong> beyond the base limit (${minSignCount}-${maxSignCount} signs)<br>
            Additional cost: <strong>$${additionalPrice}</strong> (${extraSigns} × $10)
        `);
        $("#signLimitWarning").show();
    } else {
        $("#pricingBreakdown").html(`
            <strong>Pricing:</strong> $${totalPrice} (${currentSignCount} signs within base limit)
        `);
        $("#signLimitWarning").hide();
    }

    // Update form data for submission
    updateFormDataForSubmission();

    // Update map button
    updateMapButton();
}

// Update form data for submission
function updateFormDataForSubmission() {
    // Add hidden input for agent requested sign count
    let existingInput = $('input[name="agent_requested_sign_count"]');
    if (existingInput.length > 0) {
        existingInput.val(currentSignCount);
    } else {
        $("<input>")
            .attr({
                type: "hidden",
                name: "agent_requested_sign_count",
                value: currentSignCount,
            })
            .appendTo("#addOrders-form");
    }

    // Add hidden input for total price (base + additional)
    let totalPrice = basePrice + additionalPrice;
    let priceInput = $('input[name="total_price"]');
    if (priceInput.length > 0) {
        priceInput.val(totalPrice);
    } else {
        $("<input>")
            .attr({
                type: "hidden",
                name: "total_price",
                value: totalPrice,
            })
            .appendTo("#addOrders-form");
    }

    // Add hidden input for additional cost
    let additionalCostInput = $('input[name="additional_cost"]');
    if (additionalCostInput.length > 0) {
        additionalCostInput.val(additionalPrice);
    } else {
        $("<input>")
            .attr({
                type: "hidden",
                name: "additional_cost",
                value: additionalPrice,
            })
            .appendTo("#addOrders-form");
    }
}

// Update map button to reflect current sign count
function updateMapButton() {
    const mapButton = $('button[onclick*="openSignLocationMap"]');
    if (mapButton.length > 0) {
        const currentOnclick = mapButton.attr("onclick");
        const newOnclick = currentOnclick.replace(
            /openSignLocationMap\(\d+\)/,
            `openSignLocationMap(${currentSignCount})`
        );
        mapButton.attr("onclick", newOnclick);
        mapButton.text(`Select Sign Locations (${currentSignCount} signs)`);
    }
}

// Validate sign placement matches current sign count
function validateSignPlacement() {
    const placedSigns = signMarkers.length + (openHouseIncluded ? 1 : 0);
    if (placedSigns !== currentSignCount) {
        $.notify(
            {
                title: "<strong>Sign Count Mismatch!</strong>",
                message: `<br>You have placed ${placedSigns} signs but selected ${currentSignCount} signs. Please adjust your sign count or place the correct number of signs on the map.`,
                icon: "fa fa-exclamation-triangle",
            },
            {
                type: "warning",
                z_index: 2000,
                animate: {
                    enter: "animated bounceInDown",
                    exit: "animated bounceOutUp",
                },
            }
        );
        return false;
    }
    return true;
}

// Initialize on page load
$(document).ready(function () {
    // Check if a placement pricing is already selected
    const selectedOption = $(".noSigns-info option:selected");
    if (selectedOption.val()) {
        $(".noSigns-info").trigger("change");
    }
});

//---------|||--- No of Sign points through Google Maps ---|||---------//

function displayExistingSignLocations(existingLocations, maxSigns) {
    if (!existingLocations || Object.keys(existingLocations).length === 0)
        return;

    let listHtml =
        '<div class="card p-3"><h6>Existing Sign Locations:</h6><ul class="list-group">';

    Object.keys(existingLocations).forEach((key, index) => {
        const location = existingLocations[key];
        const signNum = parseInt(key);

        if (location && location.lat && location.lng) {
            $("#signHiddenInputs").append(`
                        <input type="hidden" name="signs_value[${signNum}]" value="${
                location.address || ""
            }">
                        <input type="hidden" name="signs_value_lat[${signNum}]" value="${
                location.lat
            }">
                        <input type="hidden" name="signs_value_lng[${signNum}]" value="${
                location.lng
            }">
                    `);

            listHtml += `
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Sign ${signNum}:</strong> ${
                location.address || "Location selected"
            }
                                </div>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-primary"
                                            onclick="viewSignLocation(${
                                                location.lat
                                            }, ${
                location.lng
            }, 'Sign ${signNum}', false, ${maxSigns}, window.agentRequestedSignCount || ${maxSigns})">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                    <button type="button" class="btn btn-outline-warning"
                                            onclick="viewSignLocation(${
                                                location.lat
                                            }, ${
                location.lng
            }, 'Sign ${signNum}', true, ${maxSigns}, window.agentRequestedSignCount || ${maxSigns})">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                </div>
                            </li>
                        `;
        }
    });

    listHtml += "</ul></div>";
    $("#signLocationsList").html(listHtml);
    $("#selectedSignsCount").html(
        `<strong>${
            Object.keys(existingLocations).length
        } sign location(s) configured</strong>`
    );
}
let signMap;
let signMarkers = [];
let maxSignsAllowed = 0;
let signGeocoder;
let openHouseIncluded = true;
let openHouseMarker = null;

function openSignLocationMap(maxSigns) {
    const openHouseAddress = $("#open_house_address").val();
    if (!openHouseAddress || openHouseAddress.trim() === "") {
        $.notify(
            {
                title: "<strong>Error!</strong>",
                message:
                    "<br>Please enter the Open House Address first before selecting sign locations.",
                icon: "fa fa-exclamation-triangle",
            },
            {
                type: "danger",
                z_index: 2000,
                animate: {
                    enter: "animated bounceInDown",
                    exit: "animated bounceOutUp",
                },
            }
        );
        return;
    }

    maxSignsAllowed = maxSigns;
    signMarkers = [];
    $("#mapModal").remove();
    createMapModal();

    $("#mapModal").modal("show");

    setTimeout(() => {
        initSignMap();
    }, 300);
}

function createMapModal(editMode = false, viewMode = false) {
    const openHouseAddress = $("#open_house_address").val();
    const modalHtml = `
                                <div class="modal fade" id="mapModal" tabindex="-1" role="dialog">
                                    <div class="modal-dialog modal-xl" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    Select Sign Locations (Click on map to place markers)
                                                    ${
                                                        openHouseAddress
                                                            ? '<br><small class="text-muted">Open House: ' +
                                                              openHouseAddress +
                                                              "</small>"
                                                            : ""
                                                    }
                                                </h5>
                                                <button type="button" class="close" onclick="$('#mapModal').modal('hide')">
                                                    <span>&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                ${
                                                    editMode
                                                        ? `
                                                                                                    <div class="alert alert-info">
                                                                                                        <i class="fas fa-info-circle"></i>
                                                                                                        <strong>Edit Mode:</strong> Drag markers to move, click to remove, click map to add new ones
                                                                                                    </div>
                                                                                                `
                                                        : ""
                                                }
                                                <div class="map-controls mb-3">
                                                    <div class="row">
                                                        <div class="col-md-8">
                                                            <input id="map-search-input" class="form-control" type="text" placeholder="Search for a location..." ${
                                                                viewMode
                                                                    ? "readonly"
                                                                    : ""
                                                            }>
                                                        </div>
                                                        ${
                                                            !viewMode
                                                                ? `
                                                                                                            <div class="col-md-4">
                                                                                                                <button class="btn btn-warning btn-sm" onclick="clearAllSignMarkers()">Clear All</button>
                                                                                                                <button class="btn btn-info btn-sm" onclick="fitMapToMarkers()">Fit to Markers</button>
                                                                                                            </div>
                                                                                                        `
                                                                : `
                                                                                                            <div class="col-md-4">
                                                                                                                <button class="btn btn-info btn-sm" onclick="fitMapToMarkers()">Fit to Markers</button>
                                                                                                            </div>
                                                                                                        `
                                                        }
                                                    </div>
                                                    <div class="mt-2">
                                                        <div class="row">
                                                            <div class="col-md-8">
                                                                <span class="badge badge-info">Signs Placed: <span id="signCount">0</span> / <span id="maxSignCount">0</span></span>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox" id="includeOpenHouseAddress" checked ${
                                                                        viewMode
                                                                            ? "disabled"
                                                                            : ""
                                                                    } onchange="toggleOpenHouseInclusion()">
                                                                    <label class="form-check-label" for="includeOpenHouseAddress" style="font-size: 12px;">
                                                                        <i class="fas fa-home text-primary"></i> Include Open House
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="signMap" style="height: 500px; width: 100%;"></div>
                                                <div id="signLocationSummary" class="mt-3"></div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" onclick="$('#mapModal').modal('hide')">
                                                    ${
                                                        viewMode
                                                            ? "Close"
                                                            : "Cancel"
                                                    }
                                                </button>
                                                ${
                                                    !viewMode
                                                        ? `
                                                                                                    <button type="button" class="btn btn-primary" onclick="saveSignLocations()">
                                                                                                        ${
                                                                                                            editMode
                                                                                                                ? "Update Locations"
                                                                                                                : "Save Locations"
                                                                                                        }
                                                                                                    </button>
                                                                                                `
                                                        : ""
                                                }
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
    $("body").append(modalHtml);
}

function initSignMap() {
    const openHouseLat = $("#open_house_address_lat").val();
    const openHouseLng = $("#open_house_address_lng").val();
    const openHouseAddress = $("#open_house_address").val();

    let centerLocation;
    let initialZoom = 12;
    if (
        openHouseLat &&
        openHouseLng &&
        openHouseLat !== "" &&
        openHouseLng !== ""
    ) {
        centerLocation = {
            lat: parseFloat(openHouseLat),
            lng: parseFloat(openHouseLng),
        };
        initialZoom = 15;
    } else {
        centerLocation = {
            lat: 33.6844,
            lng: 73.0479,
        };
    }

    signMap = new google.maps.Map(document.getElementById("signMap"), {
        zoom: initialZoom,
        center: centerLocation,
        mapTypeControl: true,
        streetViewControl: true,
        fullscreenControl: true,
        mapTypeControlOptions: {
            style: google.maps.MapTypeControlStyle.DROPDOWN_MENU,
            mapTypeIds: ["roadmap", "satellite", "hybrid", "terrain"],
        },
    });

    if (
        openHouseLat &&
        openHouseLng &&
        openHouseLat !== "" &&
        openHouseLng !== ""
    ) {
        openHouseMarker = new google.maps.Marker({
            position: centerLocation,
            map: signMap,
            title: "Open House Location",
            label: openHouseIncluded
                ? {
                      text: "1",
                      color: "white",
                      fontSize: "14px",
                      fontWeight: "bold",
                  }
                : null,
            icon: openHouseIncluded
                ? null
                : {
                      url: "http://maps.google.com/mapfiles/ms/icons/blue-dot.png",
                      scaledSize: new google.maps.Size(40, 40),
                  },
            zIndex: 1000,
        });

        // Create info window for Open House marker
        const infoWindow = new google.maps.InfoWindow({
            content: `<div style="padding: 5px;">
                                    <strong>Open House Location</strong><br>
                                    ${openHouseAddress || "Open House Address"}
                              </div>`,
        });

        openHouseMarker.addListener("click", function () {
            infoWindow.open(signMap, openHouseMarker);
        });
    }

    signGeocoder = new google.maps.Geocoder();
    const searchInput = document.getElementById("map-search-input");
    const searchBox = new google.maps.places.SearchBox(searchInput);

    signMap.addListener("bounds_changed", function () {
        searchBox.setBounds(signMap.getBounds());
    });

    searchBox.addListener("places_changed", function () {
        const places = searchBox.getPlaces();
        if (places.length == 0) return;

        const place = places[0];
        if (!place.geometry || !place.geometry.location) return;

        if (place.geometry.viewport) {
            signMap.fitBounds(place.geometry.viewport);
        } else {
            signMap.setCenter(place.geometry.location);
            signMap.setZoom(17);
        }
    });

    // Add click listener to map
    signMap.addListener("click", function (event) {
        const maxTotalSigns = currentSignCount || maxSignsAllowed; // Use dynamic sign count
        const currentTotalSigns =
            signMarkers.length + (openHouseIncluded ? 1 : 0);

        if (currentTotalSigns < maxTotalSigns) {
            addSignMarker(event.latLng);
        } else {
            // Use notification instead of alert
            const message = openHouseIncluded
                ? `<br>You can only place up to ${maxTotalSigns} signs total (including Open House Address).`
                : `<br>You can only place up to ${maxTotalSigns} signs.`;
            $.notify(
                {
                    title: "<strong>Error!</strong>",
                    message: message,
                    icon: "fa fa-exclamation-triangle",
                },
                {
                    type: "danger",
                    z_index: 2000,
                    animate: {
                        enter: "animated bounceInDown",
                        exit: "animated bounceOutUp",
                    },
                }
            );
        }
    });

    $("#maxSignCount").text(currentSignCount || maxSignsAllowed); // Use dynamic sign count
    updateSignCount();
}

function addSignMarker(location) {
    const baseNumber = openHouseIncluded ? 2 : 1;
    const markerNumber = signMarkers.length + baseNumber;

    const marker = new google.maps.Marker({
        position: location,
        map: signMap,
        title: `Sign ${markerNumber}`,
        label: {
            text: markerNumber.toString(),
            color: "white",
            fontSize: "14px",
            fontWeight: "bold",
        },
        animation: google.maps.Animation.DROP,
    });
    signGeocoder.geocode(
        {
            location: location,
        },
        function (results, status) {
            if (status === "OK" && results[0]) {
                marker.address = results[0].formatted_address;
                // Update marker title with address and coordinates
                marker.setTitle(`Sign ${markerNumber}: ${results[0].formatted_address} (Lat: ${location.lat().toFixed(6)}, Lng: ${location.lng().toFixed(6)})`);
                updateSignLocationSummary();
            } else {
                marker.address = `Lat: ${location
                    .lat()
                    .toFixed(6)}, Lng: ${location.lng().toFixed(6)}`;
                // Update marker title with coordinates only
                marker.setTitle(`Sign ${markerNumber}: Lat: ${location.lat().toFixed(6)}, Lng: ${location.lng().toFixed(6)}`);
                updateSignLocationSummary();
            }
        }
    );

    marker.addListener("click", function () {
        removeSignMarker(marker);
    });

    signMarkers.push(marker);
    updateSignCount();
    updateSignLocationSummary();
}

function removeSignMarker(markerToRemove) {
    const index = signMarkers.indexOf(markerToRemove);
    if (index > -1) {
        signMarkers[index].setMap(null);
        signMarkers.splice(index, 1);

        // Renumber remaining markers
        const baseNumber = openHouseIncluded ? 2 : 1;
        signMarkers.forEach((marker, i) => {
            const markerNumber = i + baseNumber;
            marker.setLabel({
                text: markerNumber.toString(),
                color: "white",
                fontSize: "14px",
                fontWeight: "bold",
            });
            marker.setTitle(`Sign ${markerNumber}`);
        });

        updateSignCount();
        updateSignLocationSummary();
    }
}

function clearAllSignMarkers() {
    signMarkers.forEach((marker) => marker.setMap(null));
    signMarkers = [];
    updateSignCount();
    updateSignLocationSummary();
}

function updateSignCount() {
    const regularSignCount = signMarkers.length;
    const totalCount = openHouseIncluded
        ? regularSignCount + 1
        : regularSignCount;
    $("#signCount").text(totalCount);
}

function updateSignLocationSummary() {
    const summaryDiv = $("#signLocationSummary");
    summaryDiv.empty();

    if (signMarkers.length === 0 && !openHouseIncluded) return;

    let summaryHtml = `<h6>Selected Locations:</h6><div class="list-group">`;

    // Add Open House Address if included
    if (openHouseIncluded) {
        const openHouseAddress = $("#open_house_address").val();
        summaryHtml += `<div class="list-group-item bg-light">
            <strong>Sign 1: Open House Address</strong><br>
            <small class="text-muted">${
                openHouseAddress || "Open House Address"
            }</small>
        </div>`;
    }

    // Add regular sign locations with correct numbering
    const baseNumber = openHouseIncluded ? 2 : 1;
    signMarkers.forEach((marker, index) => {
        const signNumber = index + baseNumber;
        summaryHtml += `<div class="list-group-item">
            <strong>Sign ${signNumber}:</strong> ${
            marker.address || "Loading address..."
        }
        </div>`;
    });

    summaryHtml += `</div>`;
    summaryDiv.html(summaryHtml);
}

function toggleOpenHouseInclusion() {
    const checkbox = document.getElementById("includeOpenHouseAddress");
    const newState = checkbox.checked;

    // Check if trying to include Open House when already at max total signs
    const currentTotalSigns = signMarkers.length + (openHouseIncluded ? 1 : 0);
    const maxTotalSigns = currentSignCount || maxSignsAllowed; // Use dynamic sign count

    if (newState && !openHouseIncluded && currentTotalSigns >= maxTotalSigns) {
        // Prevent checking and show warning
        checkbox.checked = false;
        $.notify(
            {
                title: "<strong>Cannot Include!</strong>",
                message: `<br>You already have ${maxTotalSigns} signs. Remove some signs first to include Open House Address.`,
                icon: "fa fa-exclamation-triangle",
            },
            {
                type: "warning",
                z_index: 2000,
                animate: {
                    enter: "animated bounceInDown",
                    exit: "animated bounceOutUp",
                },
            }
        );
        return;
    }

    openHouseIncluded = newState;

    // Update Open House marker appearance
    if (openHouseIncluded) {
        // Create Open House marker if it doesn't exist
        if (!openHouseMarker) {
            const openHouseLat = parseFloat($("#open_house_address_lat").val());
            const openHouseLng = parseFloat($("#open_house_address_lng").val());

            if (
                openHouseLat &&
                openHouseLng &&
                !isNaN(openHouseLat) &&
                !isNaN(openHouseLng)
            ) {
                openHouseMarker = new google.maps.Marker({
                    position: {
                        lat: openHouseLat,
                        lng: openHouseLng,
                    },
                    map: signMap,
                    title: "Open House Location",
                    draggable: false,
                    zIndex: 1000,
                });

                // Add info window for the Open House marker
                const openHouseAddress = $("#open_house_address").val();
                const infoWindow = new google.maps.InfoWindow({
                    content: `<div style="padding: 5px;">
                                <strong>Open House Location</strong><br>
                                ${openHouseAddress || "Open House Address"}
                              </div>`,
                });

                openHouseMarker.addListener("click", function () {
                    infoWindow.open(signMap, openHouseMarker);
                });
            }
        }

        // Show as red marker with number "1"
        if (openHouseMarker) {
            openHouseMarker.setIcon(null); // Use default red marker
            openHouseMarker.setLabel({
                text: "1",
                color: "white",
                fontSize: "14px",
                fontWeight: "bold",
            });
        }
    } else {
        // Show as blue marker without number (keep existing behavior)
        if (openHouseMarker) {
            openHouseMarker.setIcon({
                url: "http://maps.google.com/mapfiles/ms/icons/blue-dot.png",
                scaledSize: new google.maps.Size(40, 40),
            });
            openHouseMarker.setLabel(null);
        }
    }

    // Renumber all regular markers
    const baseNumber = openHouseIncluded ? 2 : 1;
    signMarkers.forEach((marker, i) => {
        const markerNumber = i + baseNumber;
        marker.setLabel({
            text: markerNumber.toString(),
            color: "white",
            fontSize: "14px",
            fontWeight: "bold",
        });
        marker.setTitle(`Sign ${markerNumber}`);
    });

    // Update count display and summary
    updateSignCount();
    updateSignLocationSummary();
}

function fitMapToMarkers() {
    if (signMarkers.length === 0) return;

    const bounds = new google.maps.LatLngBounds();
    signMarkers.forEach((marker) => {
        bounds.extend(marker.getPosition());
    });
    signMap.fitBounds(bounds);

    if (signMarkers.length === 1) {
        signMap.setZoom(15);
    }
}

function saveSignLocations() {
    // Check if we have any signs to save (including Open House if checked)
    const totalSigns = signMarkers.length + (openHouseIncluded ? 1 : 0);
    if (totalSigns === 0) {
        $.notify(
            {
                title: "<strong>Error!</strong>",
                message:
                    "<br>Please place at least one sign marker on the map or include Open House Address.",
                icon: "fa fa-exclamation-triangle",
            },
            {
                type: "danger",
                z_index: 2000,
                animate: {
                    enter: "animated bounceInDown",
                    exit: "animated bounceOutUp",
                },
            }
        );
        return;
    }

    $("#signHiddenInputs").empty();
    $("#signLocationsList").empty();

    let listHtml =
        '<div class="card p-3"><h6>Selected Sign Locations:</h6><ul class="list-group">';

    let currentSignNum = 1;

    // Add Open House Address first if included
    if (openHouseIncluded) {
        const openHouseAddress = $("#open_house_address").val();
        const openHouseLat = $("#open_house_address_lat").val();
        const openHouseLng = $("#open_house_address_lng").val();

        $("#signHiddenInputs").append(`
            <input type="hidden" name="signs_value[${currentSignNum}]" value="${openHouseAddress}">
            <input type="hidden" name="signs_value_lat[${currentSignNum}]" value="${openHouseLat}">
            <input type="hidden" name="signs_value_lng[${currentSignNum}]" value="${openHouseLng}">
        `);

        listHtml += `
            <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                <div>
                    <strong>Sign ${currentSignNum}: Open House Address</strong><br>
                    <small class="text-muted">${openHouseAddress}</small>
                </div>
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-outline-primary"
                            onclick="viewSignLocation(${openHouseLat}, ${openHouseLng}, 'Open House Address', false)">
                        <i class="fas fa-eye"></i> View
                    </button>
                </div>
            </li>
        `;
        currentSignNum++;
    }

    // Add regular sign markers
    signMarkers.forEach((marker, index) => {
        const signNum = currentSignNum + index;
        const position = marker.getPosition();

        $("#signHiddenInputs").append(`
            <input type="hidden" name="signs_value[${signNum}]" value="${
            marker.address || ""
        }">
            <input type="hidden" name="signs_value_lat[${signNum}]" value="${position.lat()}">
            <input type="hidden" name="signs_value_lng[${signNum}]" value="${position.lng()}">
        `);

        listHtml += `
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <strong>Sign ${signNum}:</strong> ${
            marker.address || "Location selected"
        }
                </div>
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-outline-primary"
                            onclick="viewSignLocation(${position.lat()}, ${position.lng()}, 'Sign ${signNum}', false)">
                        <i class="fas fa-eye"></i> View
                    </button>
                    <button type="button" class="btn btn-outline-warning"
                            onclick="viewSignLocation(${position.lat()}, ${position.lng()}, 'Sign ${signNum}', true)">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                </div>
            </li>
        `;
    });

    listHtml += "</ul></div>";
    $("#signLocationsList").html(listHtml);
    $("#selectedSignsCount").html(
        `<strong>${totalSigns} sign location(s) selected</strong>`
    );

    $.notify(
        {
            title: "<strong>Success!</strong>",
            message: `<br>${totalSigns} sign location(s) saved successfully.`,
            icon: "fa fa-check",
        },
        {
            type: "success",
            z_index: 2000,
            animate: {
                enter: "animated bounceInDown",
                exit: "animated bounceOutUp",
            },
        }
    );

    $("#mapModal").modal("hide");
}

function viewSignLocation(
    targetLat,
    targetLng,
    address,
    editMode = false,
    maxSigns = null,
    agentRequestedSignCount = null
) {
    const savedLocations = [];
    $('#signHiddenInputs input[name^="signs_value_lat"]').each(function (
        index
    ) {
        const lat = parseFloat($(this).val());
        const lng = parseFloat(
            $(`input[name="signs_value_lng[${index + 1}]"]`).val()
        );
        const addr = $(`input[name="signs_value[${index + 1}]"]`).val();

        if (lat && lng) {
            savedLocations.push({
                lat: lat,
                lng: lng,
                address: `${addr} (Lat: ${lat}, Lng: ${lng})`,
                number: index + 1,
            });
        }
    });

    if (savedLocations.length === 0) return;

    // Check if first location is Open House Address
    const openHouseAddress = $("#open_house_address").val();
    const openHouseLat = parseFloat($("#open_house_address_lat").val());
    const openHouseLng = parseFloat($("#open_house_address_lng").val());

    const firstLocation = savedLocations[0];
    const isFirstLocationOpenHouse =
        firstLocation &&
        Math.abs(firstLocation.lat - openHouseLat) < 0.0001 &&
        Math.abs(firstLocation.lng - openHouseLng) < 0.0001;

    // Reset everything first - clear all existing markers
    if (signMarkers && signMarkers.length > 0) {
        signMarkers.forEach((marker) => marker.setMap(null));
    }
    signMarkers = [];

    if (openHouseMarker) {
        openHouseMarker.setMap(null);
        openHouseMarker = null;
    }

    // Set initial state
    openHouseIncluded = isFirstLocationOpenHouse;
    maxSignsAllowed = maxSigns || 5; // Use dynamic sign count or fallback to 5

    // Set currentSignCount to the agent's requested sign count
    currentSignCount = agentRequestedSignCount || maxSigns || 5;

    console.log(
        "viewSignLocation - maxSigns:",
        maxSigns,
        "agentRequestedSignCount:",
        agentRequestedSignCount
    );
    console.log(
        "maxSignsAllowed set to:",
        maxSignsAllowed,
        "currentSignCount set to:",
        currentSignCount
    );

    // Ensure clean slate
    $("#mapModal").remove();

    // Clear any existing map instance
    if (signMap) {
        signMap = null;
    }

    createMapModal(editMode, !editMode);
    $("#mapModal").modal("show");

    setTimeout(() => {
        signMap = new google.maps.Map(document.getElementById("signMap"), {
            zoom: 12,
            center: {
                lat: parseFloat(targetLat),
                lng: parseFloat(targetLng),
            },
            mapTypeControl: true,
            streetViewControl: true,
            fullscreenControl: true,
            mapTypeControlOptions: {
                style: google.maps.MapTypeControlStyle.DROPDOWN_MENU,
                mapTypeIds: ["roadmap", "satellite", "hybrid", "terrain"],
            },
        });

        signGeocoder = new google.maps.Geocoder();
        const bounds = new google.maps.LatLngBounds();
        let targetMarker = null;

        // Add Open House marker if included
        if (isFirstLocationOpenHouse) {
            const firstLocation = savedLocations[0];
            openHouseMarker = new google.maps.Marker({
                position: {
                    lat: firstLocation.lat,
                    lng: firstLocation.lng,
                },
                map: signMap,
                title: "Open House Location",
                label: {
                    text: "1",
                    color: "white",
                    fontSize: "14px",
                    fontWeight: "bold",
                },
                draggable: false, // Open House marker is not draggable
                zIndex: 1000,
            });
            bounds.extend(openHouseMarker.getPosition());
        }

        // Add regular markers (starting from location 2 if Open House is included)
        const regularLocations = isFirstLocationOpenHouse
            ? savedLocations.slice(1)
            : savedLocations;
        regularLocations.forEach((location, index) => {
            const isTarget =
                location.lat === parseFloat(targetLat) &&
                location.lng === parseFloat(targetLng);

            // Calculate correct marker number for display
            const displayNumber = isFirstLocationOpenHouse
                ? index + 2
                : index + 1;

            const marker = new google.maps.Marker({
                position: {
                    lat: location.lat,
                    lng: location.lng,
                },
                map: signMap,
                title: location.address,
                label: {
                    text: displayNumber.toString(),
                    color: "white",
                    fontSize: "14px",
                    fontWeight: "bold",
                },
                icon: isTarget
                    ? {
                          url: "http://maps.google.com/mapfiles/ms/icons/red-dot.png",
                          scaledSize: new google.maps.Size(40, 40),
                      }
                    : undefined,
                draggable: editMode,
            });

            marker.address = location.address;
            marker.originalNumber = location.number;
            signMarkers.push(marker);

            const infoWindow = new google.maps.InfoWindow({
                content: `<div style="padding: 5px;">
                    <strong>Sign ${displayNumber}</strong><br>
                    ${location.address}<br>
                    <small>Lat: ${location.lat}, Lng: ${location.lng}</small>
                    ${
                        editMode
                            ? '<br><small class="text-info">Drag to move, click to remove</small>'
                            : ""
                    }
                </div>`,
            });

            marker.addListener("click", function () {
                if (editMode) {
                    if (confirm(`Remove Sign ${displayNumber}?`)) {
                        removeEditMarker(marker);
                    }
                } else {
                    infoWindow.open(signMap, marker);
                }
            });

            if (editMode) {
                marker.addListener("dragend", function (event) {
                    // Update address when marker is moved
                    signGeocoder.geocode(
                        {
                            location: event.latLng,
                        },
                        function (results, status) {
                            if (status === "OK" && results[0]) {
                                marker.address = results[0].formatted_address;
                            } else {
                                marker.address = `Lat: ${event.latLng
                                    .lat()
                                    .toFixed(6)}, Lng: ${event.latLng
                                    .lng()
                                    .toFixed(6)}`;
                            }
                            updateSignLocationSummary();
                        }
                    );
                });
            }

            bounds.extend(marker.getPosition());

            if (isTarget) {
                targetMarker = marker;
                if (!editMode) {
                    infoWindow.open(signMap, marker);
                }
            }
        });

        if (editMode) {
            signMap.addListener("click", function (event) {
                const maxTotalSigns = currentSignCount || maxSignsAllowed; // Use dynamic sign count
                const currentTotalSigns =
                    signMarkers.length + (openHouseIncluded ? 1 : 0);

                if (currentTotalSigns < maxTotalSigns) {
                    addSignMarker(event.latLng);
                } else {
                    // Use notification instead of alert
                    const message = openHouseIncluded
                        ? `<br>You can only place up to ${maxTotalSigns} signs total (including Open House Address).`
                        : `<br>You can only place up to ${maxTotalSigns} signs.`;
                    $.notify(
                        {
                            title: "<strong>Error!</strong>",
                            message: message,
                            icon: "fa fa-exclamation-triangle",
                        },
                        {
                            type: "danger",
                            z_index: 2000,
                            animate: {
                                enter: "animated bounceInDown",
                                exit: "animated bounceOutUp",
                            },
                        }
                    );
                }
            });
        }

        signMap.fitBounds(bounds);
        if (targetMarker && !editMode) {
            let blinkCount = 0;
            const maxBlinks = 6;

            const blinkInterval = setInterval(() => {
                if (blinkCount >= maxBlinks) {
                    clearInterval(blinkInterval);
                    return;
                }

                const isVisible = targetMarker.getVisible();
                targetMarker.setVisible(!isVisible);
                blinkCount++;

                if (blinkCount >= maxBlinks) {
                    targetMarker.setVisible(true);
                }
            }, 300);
        }
        const signNumber =
            savedLocations.find(
                (loc) =>
                    loc.lat === parseFloat(targetLat) &&
                    loc.lng === parseFloat(targetLng)
            )?.number || "";

        const modeText = editMode ? "Edit" : "View";
        $("#mapModal .modal-title").html(`
                                                    ${modeText} Sign Locations ${
            signNumber ? `- Highlighting Sign ${signNumber}` : ""
        }
                                                    <br><small class="text-muted">${
                                                        editMode
                                                            ? "Drag to move, click to remove, click map to add"
                                                            : "All saved locations shown"
                                                    }</small>
                                                `);

        $("#maxSignCount").text(currentSignCount || maxSignsAllowed); // Use dynamic sign count
        updateSignCount();
        updateSignLocationSummary();

        // Set checkbox state after modal is created - do this immediately
        const checkbox = document.getElementById("includeOpenHouseAddress");
        if (checkbox) {
            checkbox.checked = openHouseIncluded;
        }
    }, 300);
}

function removeEditMarker(markerToRemove) {
    const index = signMarkers.indexOf(markerToRemove);
    if (index > -1) {
        signMarkers[index].setMap(null);
        signMarkers.splice(index, 1);

        // Renumber remaining markers based on Open House inclusion
        const baseNumber = openHouseIncluded ? 2 : 1;
        signMarkers.forEach((marker, i) => {
            const newNumber = i + baseNumber;
            marker.setLabel({
                text: newNumber.toString(),
                color: "white",
                fontSize: "14px",
                fontWeight: "bold",
            });
            marker.setTitle(`Sign ${newNumber}`);
        });

        updateSignCount();
        updateSignLocationSummary();
    }
}

//---------|||--- View Sign Locations on Map (Review Page) ---|||---------//
let viewSignMap;
let viewSignMarkers = [];

function viewSignLocationsOnMap() {
    // Get sign locations from the page data
    const signLocations = [];

    // PRIORITY: Use global variable with coordinates if available (most accurate)
    if (
        typeof window.orderSignLocations !== "undefined" &&
        window.orderSignLocations
    ) {
        console.log(
            "Using global orderSignLocations data:",
            window.orderSignLocations
        );

        // Handle both array and object formats
        const locations = Array.isArray(window.orderSignLocations)
            ? window.orderSignLocations
            : Object.values(window.orderSignLocations);

        locations.forEach((location, index) => {
            if (location && location.address) {
                const lat = parseFloat(location.lat);
                const lng = parseFloat(location.lng);
                console.log(
                    `Processing location ${
                        index + 1
                    }: lat=${lat}, lng=${lng}, address=${location.address}`
                );

                signLocations.push({
                    number: index + 1,
                    address: location.address,
                    lat: lat,
                    lng: lng,
                });
            }
        });

        console.log(
            "Processed sign locations with coordinates:",
            signLocations
        );

        // Debug each location's coordinates
        signLocations.forEach((loc, idx) => {
            console.log(
                `Location ${idx + 1}: lat=${loc.lat}, lng=${
                    loc.lng
                }, isNaN(lat)=${isNaN(loc.lat)}, isNaN(lng)=${isNaN(loc.lng)}`
            );
        });
    }

    // FALLBACK: Extract from DOM only if no global data available
    if (signLocations.length === 0) {
        console.log("No global data found, falling back to DOM extraction");
        $(".viewSignLocations-info")
            .siblings()
            .each(function (index) {
                const signElement = $(this);
                const signText = signElement.find("p").text().trim();

                if (signText && signText !== "") {
                    signLocations.push({
                        number: index + 1,
                        address: signText,
                    });
                }
            });
        console.log("DOM extracted sign locations:", signLocations);
    }

    if (signLocations.length === 0) {
        $.notify(
            {
                title: "<strong>Info!</strong>",
                message: "<br>No sign locations found to display on map.",
                icon: "fa fa-info-circle",
            },
            {
                type: "info",
                z_index: 2000,
                animate: {
                    enter: "animated bounceInDown",
                    exit: "animated bounceOutUp",
                },
            }
        );
        return;
    }

    // Show the modal
    $("#viewSignLocationsModal").modal("show");

    // Initialize map after modal is shown
    setTimeout(() => {
        initViewSignMap(signLocations);
    }, 300);
}

function initViewSignMap(signLocations) {
    // Clear existing markers
    viewSignMarkers.forEach((marker) => marker.setMap(null));
    viewSignMarkers = [];

    // Get open house address for center
    const openHouseAddress = $('p:contains("Open House Address:")')
        .next()
        .text()
        .trim();

    let centerLocation = {
        lat: 33.6844,
        lng: 73.0479,
    };

    // Try to geocode the open house address for center
    if (openHouseAddress) {
        const geocoder = new google.maps.Geocoder();
        geocoder.geocode(
            { address: openHouseAddress },
            function (results, status) {
                if (status === "OK" && results[0]) {
                    centerLocation = results[0].geometry.location;
                    viewSignMap.setCenter(centerLocation);
                    viewSignMap.setZoom(15);
                }
            }
        );
    }

    // Initialize map
    viewSignMap = new google.maps.Map(document.getElementById("viewSignMap"), {
        zoom: 12,
        center: centerLocation,
        mapTypeControl: true,
        streetViewControl: true,
        fullscreenControl: true,
        mapTypeControlOptions: {
            style: google.maps.MapTypeControlStyle.DROPDOWN_MENU,
            mapTypeIds: ["roadmap", "satellite", "hybrid", "terrain"],
        },
    });

    // Add open house marker if available
    if (openHouseAddress) {
        openHouseMarker = new google.maps.Marker({
            position: centerLocation,
            map: viewSignMap,
            title: "Open House Location",
            icon: {
                url: "http://maps.google.com/mapfiles/ms/icons/blue-dot.png",
                scaledSize: new google.maps.Size(40, 40),
            },
            zIndex: 1000,
        });

        const infoWindow = new google.maps.InfoWindow({
            content: `<div style="padding: 5px;">
                        <strong>Open House Location</strong><br>
                        ${openHouseAddress}
                      </div>`,
        });

        openHouseMarker.addListener("click", function () {
            infoWindow.open(viewSignMap, openHouseMarker);
        });
    }

    // Add sign location markers
    const bounds = new google.maps.LatLngBounds();
    let processedCount = 0;

    signLocations.forEach((location, index) => {
        let position;

        console.log(
            `Checking Sign ${location.number}: lat=${location.lat}, lng=${
                location.lng
            }, lat type=${typeof location.lat}, lng type=${typeof location.lng}`
        );

        // If coordinates are available, use them directly
        if (
            location.lat &&
            location.lng &&
            !isNaN(location.lat) &&
            !isNaN(location.lng)
        ) {
            console.log(
                `Using direct coordinates for Sign ${location.number}: ${location.lat}, ${location.lng}`
            );
            position = new google.maps.LatLng(location.lat, location.lng);
            addSignMarker(position, location, bounds);
            processedCount++;

            // When all locations are processed, fit map to bounds
            if (processedCount === signLocations.length) {
                if (viewSignMarkers.length > 0) {
                    viewSignMap.fitBounds(bounds);
                    if (viewSignMarkers.length === 1) {
                        viewSignMap.setZoom(15);
                    }
                }
                updateViewSignCount();
                updateViewSignLocationSummary(signLocations);
            }
        } else {
            // Fallback to geocoding if coordinates are not available
            console.log(
                `No valid coordinates for Sign ${location.number}, geocoding address: ${location.address}`
            );
            console.log(
                `Location data: lat=${location.lat}, lng=${
                    location.lng
                }, isNaN(lat)=${isNaN(location.lat)}, isNaN(lng)=${isNaN(
                    location.lng
                )}`
            );
            const geocoder = new google.maps.Geocoder();
            geocoder.geocode(
                { address: location.address },
                function (results, status) {
                    processedCount++;

                    if (status === "OK" && results[0]) {
                        position = results[0].geometry.location;
                        console.log(
                            `Geocoded Sign ${
                                location.number
                            } to: ${position.lat()}, ${position.lng()}`
                        );
                        addSignMarker(position, location, bounds);
                    } else {
                        console.log(
                            `Failed to geocode Sign ${location.number}: ${status}`
                        );
                    }

                    // When all geocoding is complete, fit map to bounds
                    if (processedCount === signLocations.length) {
                        if (viewSignMarkers.length > 0) {
                            viewSignMap.fitBounds(bounds);
                            if (viewSignMarkers.length === 1) {
                                viewSignMap.setZoom(15);
                            }
                        }
                        updateViewSignCount();
                        updateViewSignLocationSummary(signLocations);
                    }
                }
            );
        }
    });

    // Helper function to add sign marker
    function addSignMarker(position, location, bounds) {
        const marker = new google.maps.Marker({
            position: position,
            map: viewSignMap,
            title: `Sign ${location.number}`,
            label: {
                text: location.number.toString(),
                color: "white",
                fontSize: "14px",
                fontWeight: "bold",
            },
            icon: {
                url: "http://maps.google.com/mapfiles/ms/icons/red-dot.png",
                scaledSize: new google.maps.Size(30, 30),
            },
        });

        const infoWindow = new google.maps.InfoWindow({
            content: `<div style="padding: 5px;">
                    <strong>Sign ${location.number}</strong><br>
                    ${location.address}<br>
                    <small>Lat: ${position.lat().toFixed(6)}, Lng: ${position
                .lng()
                .toFixed(6)}</small>
                  </div>`,
        });

        marker.addListener("click", function () {
            infoWindow.open(viewSignMap, marker);
        });

        viewSignMarkers.push(marker);
        bounds.extend(position);
    }
}

function fitMapToAllMarkers() {
    if (viewSignMarkers.length === 0) return;

    const bounds = new google.maps.LatLngBounds();
    viewSignMarkers.forEach((marker) => {
        bounds.extend(marker.getPosition());
    });
    viewSignMap.fitBounds(bounds);

    if (viewSignMarkers.length === 1) {
        viewSignMap.setZoom(15);
    }
}

function updateViewSignCount() {
    $("#viewSignCount").text(viewSignMarkers.length);
}

function updateViewSignLocationSummary(signLocations) {
    const summaryDiv = $("#viewSignLocationSummary");
    summaryDiv.empty();

    if (signLocations.length === 0) return;

    const summaryHtml = `<h6>Sign Locations:</h6>
                        <div class="list-group">
                            ${signLocations
                                .map(
                                    (location, index) =>
                                        `<div class="list-group-item">
                                    <strong>Sign ${location.number}:</strong> ${location.address}
                                </div>`
                                )
                                .join("")}
                        </div>`;

    summaryDiv.html(summaryHtml);
}
