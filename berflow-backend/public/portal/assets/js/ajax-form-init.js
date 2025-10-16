// ajax-form-init.js
$(document).ready(function () {
    // Initialize all forms with class 'ajax-form'
    $("form.ajax-form").on("submit", function (e) {
        e.preventDefault();
        $.submitFormAjax(this);
    });

    // Example of custom form handling
    $("#special-form").on("submit", function (e) {
        e.preventDefault();
        $.submitFormAjax(this, {
            success: function (response) {
                if (response.redirect) {
                    window.location.href = response.redirect;
                }
            },
        });
    });
});
