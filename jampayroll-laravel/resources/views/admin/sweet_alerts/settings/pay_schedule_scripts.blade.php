<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function () {
        $(document).on("click", ".delete-pay-schedule", function () {
            let payScheduleId = $(this).data("id");

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    let deleteForm = $("<form>", {
                        method: "POST",
                        action: `/settings/pay_schedule/${payScheduleId}`
                    });

                    deleteForm.append('<input type="hidden" name="_token" value="{{ csrf_token() }}">');
                    deleteForm.append('<input type="hidden" name="_method" value="DELETE">');

                    $("body").append(deleteForm);
                    deleteForm.submit();
                }
            });
        });

        // Display success message if session has 'success'
        @if(session('success'))
            Swal.fire({
                title: "Success!",
                text: @json(session('success')),
                icon: "success",
                confirmButtonText: "OK"
            });
        @endif
    });
</script>
