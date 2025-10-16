<script>
$(document).ready(function () {
    $(".paytype-status").change(function () {
        var id = $(this).data("id");
        var isChecked = $(this).prop("checked");

        $.ajax({
            url: "{{ route('setting.paytype.status') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id
            },
            success: function (response) {
                if (response.success) {
                    let statusLabel = $('#pay_type_badge_'+id);

                    // Update badge text and color
                    if (isChecked) {
                        statusLabel.text("Active").removeClass("badge-danger").addClass("badge-success");
                    } else {
                        statusLabel.text("Inactive").removeClass("badge-success").addClass("badge-danger");
                    }
                } else {
                    alert("Failed to update status!");
                }
            },
            error: function () {
                alert("Error updating status!");
            }
        });
    });
});
</script>
