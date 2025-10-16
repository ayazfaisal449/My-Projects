// ajax-form-handler.js
(function ($) {
    /**
     * Global AJAX form submission handler
     */
    $.submitFormAjax = function (form, options = {}) {
        const $form = $(form);
        const url = options.url || $form.attr("action");
        const method = options.method || $form.attr("method") || "POST";

        const formData = new FormData($form[0]);

        if (options.data) {
            Object.entries(options.data).forEach(([key, value]) => {
                formData.append(key, value);
            });
        }

        return $.ajax({
            url: url,
            type: method,
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            beforeSend: function (xhr) {
                $form.find('[type="submit"]').prop("disabled", true);
                $form.find(".submit-text").addClass("d-none");
                $form.find(".loading-spinner").removeClass("d-none");

                if (options.beforeSend) options.beforeSend(xhr, $form);
            },
            success: function (response, status, xhr) {
                if (response.title || response.message) {
                    showNotification(
                        response.title || "Success!",
                        response.message || "Operation completed successfully",
                        response.icon || "fa fa-check-circle",
                        response.status || "success"
                    );
                }

                if (response.success && options.resetForm !== false) {
                    $form.trigger("reset");
                }

                if (options.success)
                    options.success(response, status, xhr, $form);
            },
            error: function (xhr, status, error) {
                handleAjaxError(xhr, $form);
                if (options.error) options.error(xhr, status, error, $form);
            },
            complete: function (xhr, status) {
                $form.find('[type="submit"]').prop("disabled", false);
                $form.find(".submit-text").removeClass("d-none");
                $form.find(".loading-spinner").addClass("d-none");

                if (options.complete) options.complete(xhr, status, $form);
            },
        });
    };

    /**
     * Helper function to show notifications
     */
    function showNotification(title, message, icon, type) {
        $.notify(
            {
                title: title,
                message: message,
                icon: icon,
            },
            {
                type: type,
                z_index: 2000,
                animate: {
                    enter: "animated bounceInDown",
                    exit: "animated bounceOutUp",
                },
                template: `
                <div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert" style="color: white;">
                    <span data-notify="icon"></span>
                    <span data-notify="title" style="color: white;">{1}</span>
                    <span data-notify="message" style="color: white;">{2}</span>
                </div>
            `,
            }
        );
    }

    /**
     * Handle AJAX errors
     */
    function handleAjaxError(xhr, $form) {
        let response = xhr.responseJSON;
        let responseMessage = "An error occurred. Please try again.";

        if (response) {
            if (xhr.status === 422) {
                // Handle validation errors
                responseMessage =
                    response.message || "Please fix the errors below.";
                clearValidationErrors($form);

                if (response.errors) {
                    displayValidationErrors($form, response.errors);
                }
            } else if (response.message) {
                // Handle other error messages
                responseMessage = response.message;
            }
        } else if (xhr.status === 404) {
            responseMessage = "Resource not found";
        } else if (xhr.status === 500) {
            responseMessage = "Server error occurred";
        }

        showNotification(
            "<strong>Error!</strong>",
            responseMessage,
            "fa fa-exclamation-triangle",
            "danger"
        );
    }

    /**
     * Clear validation errors
     */
    function clearValidationErrors($form) {
        $form.find(".is-invalid").removeClass("is-invalid");
        $form.find(".invalid-feedback").remove();
    }

    /**
     * Display validation errors
     */
    function displayValidationErrors($form, errors) {
        $.each(errors, function (field, messages) {
            const $field = $form.find('[name="' + field + '"]');
            const $group = $field.closest(".form-group");

            $field.addClass("is-invalid");

            if ($group.length) {
                $group.append(
                    '<div class="invalid-feedback">' +
                        messages.join("<br>") +
                        "</div>"
                );
            } else {
                $field.after(
                    '<div class="invalid-feedback">' +
                        messages.join("<br>") +
                        "</div>"
                );
            }
        });
    }
})(jQuery);
