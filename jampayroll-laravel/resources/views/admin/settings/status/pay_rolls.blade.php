<script>

    $(document).ready(function () {
    $(".payroll-status").change(function () {
        var id = $(this).data("id");
        var isChecked = $(this).prop("checked");

        $.ajax({
            url: "{{ route('setting.payroll.status') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id
            },
            success: function (response) {
                if (response.success) {
                    let statusLabel = $("#flexSwitchCheckDefault-" + id).closest("td").find(".status-label");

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
