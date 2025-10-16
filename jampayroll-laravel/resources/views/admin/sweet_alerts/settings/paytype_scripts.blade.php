<script>
    $(document).ready(function () {
        $('.select-pay-type').select2({
            placeholder: 'Select or type to add Pay Type',
            tags: true,
            allowClear: true,
            tokenSeparators: [',']
        });
        $('#addPayTypeForm').validate({
            rules: {
                'pay_types[]': {
                    required: true
                }
            },
            messages: {
                'pay_types[]': {
                    required: 'Please select or enter at least one pay type'
                }
            },
            errorPlacement: function (error, element) {
                $('#payrollerror').html(error);
            }
        });
        $(document).on("click", ".delete-paytype", function () {
            let shiftId = $(this).data("id");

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
                        action: `/settings/paytype/${shiftId}`
                    });

                    deleteForm.append('<input type="hidden" name="_token" value="{{ csrf_token() }}">');
                    deleteForm.append('<input type="hidden" name="_method" value="DELETE">');

                    $("body").append(deleteForm);
                    deleteForm.submit();
                }
            });
        });
    });
</script>
