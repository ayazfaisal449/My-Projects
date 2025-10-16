<script>
    $(document).ready(function () {
        $(document).on("click", ".delete-shift", function () {
            let paytypeId = $(this).data("id");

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
                        action: `/settings/shift/${paytypeId}`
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
<script>
     $(document).ready(function () {
        jQuery.validator.addMethod("timeFormat", function (value, element) {
            return /^([01]\d|2[0-3]):([0-5]\d)$/.test(value);
        }, "Please enter a valid time in HH:mm format");

        // Check if end is after start
        jQuery.validator.addMethod("afterTime", function (value, element, params) {
            const startVal = $(params).val();
            return value > startVal;
        }, "End time must be after start time");

        // Check if time is after or equal to another
        jQuery.validator.addMethod("afterOrEqualTime", function (value, element, params) {
            const startVal = $(params).val();
            return value >= startVal;
        }, "This time must be after or equal to start time");


        $('#shiftForm').validate({
            rules: {
                'title': {
                    required: true,
                    minlength: 3,
                },
                'shift_start': {
                    required: true,
                    timeFormat: true
                },
                'shift_end': {
                    required: true,
                    timeFormat: true,
                    afterTime: '[name="shift_start"]'
                },
                'break_start': {
                    required: true,
                    timeFormat: true,
                    afterOrEqualTime: '[name="shift_start"]'
                },
                'break_end': {
                    required: true,
                    timeFormat: true,
                    afterTime: '[name="break_start"]'
                }
            },
            messages: {
                'title': {
                    required: "Please enter shift title",
                },
                'shift_start': {
                    required: "Please enter shift start time",
                },
                'shift_end': {
                    required: "Please enter shift end time",
                },
                'break_start': {
                    required: "Please enter break start time",
                },
                'break_end': {
                    required: "Please enter break end time",
                }
            }
        });

        // Whenever shift_start changes, revalidate shift_end and break_start
        $('[name="shift_start"]').on('change', function () {
            $('[name="shift_end"]').valid();
        });

        // Whenever break_start changes, revalidate break_end
        $('[name="break_start"]').on('change', function () {
            $('[name="break_end"]').valid();
        });

        $(document).on("click", ".btn_edit_shift", function (e) {
            let shiftId = $(this).attr('id');
            $('#shift_edit_'+shiftId).validate({
                rules: {
                    'title': {
                        required: true,
                        minlength: 3,
                    },
                    'shift_start': {
                        required: true,
                        timeFormat: true
                    },
                    'shift_end': {
                        required: true,
                        timeFormat: true,
                        afterTime: '[name="shift_start"]'
                    },
                    'break_start': {
                        required: true,
                        timeFormat: true,
                        afterOrEqualTime: '[name="shift_start"]'
                    },
                    'break_end': {
                        required: true,
                        timeFormat: true,
                        afterTime: '[name="break_start"]'
                    }
                },
                messages: {
                    'title': {
                        required: "Please enter shift title",
                    },
                    'shift_start': {
                        required: "Please enter shift start time",
                    },
                    'shift_end': {
                        required: "Please enter shift end time",
                    },
                    'break_start': {
                        required: "Please enter break start time",
                    },
                    'break_end': {
                        required: "Please enter break end time",
                    }
                }
            });
            
            $('[name="shift_start"]').on('change', function () {
                $('[name="shift_end"]').valid();
            });

            // Whenever break_start changes, revalidate break_end
            $('[name="break_start"]').on('change', function () {
                $('[name="break_end"]').valid();
            });
        });
    });
</script>

