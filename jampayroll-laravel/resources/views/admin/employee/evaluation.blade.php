@extends('admin.layouts.app') 
@section('page_heading', 'Employee Management') 
@section('content') 
@include('admin.employee.cards')
<div class="container-fluid py-1">
    <div class="row px-1 py-1">
        <div class="col-8 align-items-center px-2">
            <div class="col-lg-12 col-sm-8">
                <div class="nav-wrapper position-relative end-0">
                    <ul class="nav nav-pills nav-fill p-1" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link mb-0 px-0 py-1 {{ str_contains(request()->segment(3), 'assign') || request()->segment(3) == '' ? 'active' : '' }}" href="{{ route('emp.performance-evaluations.lists', 'assigned') }}">
                                Assigned Evaluations
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link mb-0 px-0 py-1 {{ str_contains(request()->segment(3), 'templates') || str_contains(request()->segment(3), 'edit_template') || str_contains(request()->segment(3), 'new_template') || str_contains(request()->segment(3), 'template_detail') ? 'active' : '' }}" href="{{ route('emp.performance-evaluations.lists', 'templates') }}">
                                Evaluation Templates
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link mb-0 px-0 py-1 {{ str_contains(request()->segment(3), 'rating_scales') ? 'active' : '' }}" href="{{ route('emp.performance-evaluations.lists', 'rating_scales') }}">
                                <button class="custom-button" style="color: white;">
                                    <i class="fa-solid fa-gear"></i>
                                </button>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    {{-- @dd($view) --}}
    @includeif('admin.employee.evaluation_tabs.' . $view)
    <input type="hidden" id="edatable_evaluation_id" value="{{ isset($assignEvaluation->id) ? $assignEvaluation->id : '' }}">
</div>
@endsection 
@push('custom-css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/superfish/1.7.10/css/superfish.min.css" />
<!-- Bootstrap Datepicker CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .row-bg-green{background:rgba(78,200,96,.1);border-radius:8px}.small-icon{font-size:20px}.nav-pills .nav-link{color:#333;background-color:transparent;border-bottom:2px solid transparent}.nav-pills .nav-link.active{color:#09c063;background-color:transparent;box-shadow:none;border-bottom:3px solid #09c063;border-radius:0}.form-switch .form-check-input:checked{border-color:#09c063;background-color:#09c063}.bg-greengradient{background:#8ac267}#main-nav ul,.custonSelect2Label,.custonSelect2LabelForAssignTo{background-color:#fff;position:absolute}#main-nav{list-style-type:none;margin:0;padding:0;width:100%!important;z-index:999!important}#main-nav li{display:block;position:relative;padding:10px}#main-nav li a{display:block;padding:10px 20px;text-decoration:none;color:#333}#main-nav ul{display:none;border:1px solid #ccc;box-shadow:0 2px 5px rgba(0,0,0,.1);width:100%!important}#main-nav li.sfHover ul,#main-nav li:hover ul{display:block;position:absolute;right:0;top:100%}.custonSelect2Label{font-size:11px;color:#000;left:52%;z-index:1;top:41%}.custonSelect2LabelForAssignTo{font-size:11px;color:#000;left:3%;z-index:1;top:41%}.select2-container .select2-selection--multiple{border-radius:5px;border:3px solid #ddd;color:#000;padding-top:4px!important;padding-bottom:6px!important}.select2-container--default .select2-selection--multiple .select2-selection__choice{background-color:#e4e4e4;border:1px solid #aaa;border-radius:4px;box-sizing:border-box;display:inline-block;margin-left:5px;padding:0 0 0 20px;position:relative;max-width:100%;overflow:hidden;text-overflow:ellipsis;vertical-align:bottom;white-space:nowrap;margin-top:0}.select2-container--default .select2-selection--multiple{font-size:14px}.select2-container--default .select2-results__option{font-size:13px}.custom-button{background-color:#2e8b57;border:none;width:25px;height:25px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:2px 2px 5px rgba(0,0,0,.2)}.custom-button i{font-size:20px;color:#fff}
</style>
<style>
   button.accordion{width:70vw;background-color:#f5f5f5;border:none;outline:0;text-align:left;padding:8px;font-size:16px;font-weight:700;color:#333;cursor:pointer;transition:background-color .2s linear;margin-bottom:10px;border-radius:8px}button.accordion.green-bg{background-color:#bee6d4!important}button.accordion:after{content:"⏷";font-size:18px;float:right}button.accordion.is-open,button.accordion:hover{background-color:#ddd}.accordion-content{padding:0 20px;max-height:0;overflow:hidden;transition:max-height .2s ease-in-out}.checkbox-group{display:flex;flex-direction:column;gap:10px}.checkbox-item{display:flex;align-items:center;gap:10px}.checkbox-item input[type=checkbox]{width:16px;height:16px;accent-color:#28a745}.checkbox-labels{accent-color:#28a745}.tooltip-wrapper{position:absolute;background:#fff;border:1px solid #ccc;padding:10px;display:none;box-shadow:2px 2px 10px rgba(0,0,0,.2);border-radius:5px;z-index:1000}.tooltip-content{display:flex;flex-direction:column;text-align:center}.tooltip-trigger{cursor:pointer;font-size:20px}.tooltip-wrapper.show{display:block}@media (max-width:768px){.checkbox-item{flex-direction:column;align-items:flex-start}.tooltip-wrapper{left:auto!important;top:auto!important;position:relative}}.modal-dialog{max-width:70%;width:45vw}
</style>
@endpush 
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/superfish/1.7.9/js/superfish.min.js"></script>
<!-- Bootstrap Datepicker JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $("#reptition_mode").change(function () {
        if ($(this).val() == "custom") {
            console.log("toggle", $(this).val());
            $("#repitition_modal").modal("toggle");
        }
    });

    // $('#assign_to').on('change', function() {
    //     var selectedValue = $(this).val();
    //     if (selectedValue === 'limited') {
    //         $('.limited_assign').removeClass('d-none');
    //     } else if(selectedValue == 'everyone') {
    //         $('.limited_assign').removeClass('d-none');
    //     } else {
    //         $('.limited_assign').addClass('d-none');
    //     }
    // });

    const dataTableSearch = new simpleDatatables.DataTable("#datatable-search", {
        searchable: false,
        fixedHeight: true,
        perPageSelect: false,
    });
    $("#mysearch").on("keyup", function () {
        dataTableSearch.search(this.value).draw();
    });
    $(document).ready(function () {
        $("#main-nav").superfish({
            delay: 0,
            animation: {
                opacity: "show",
            },
            speed: "fast",
            autoArrows: false,
            cssArroes: false,
            dropShadows: false,
            disableHI: true,
        });

        $("#dropdownMarketingCard").click(function (e) {
            e.stopPropagation();
            e.preventDefault();

            $(this).next("ul").toggle();

            $("#main-nav ul ul").not($(this).next("ul")).hide();
        });

        $(document).click(function () {
            $("#main-nav ul ul").hide();
        });
    });
</script>
<script>
    $(document).ready(function () {
        $(".datePicker").datepicker({
            format: "yyyy-mm-dd",
            autoclose: true,
            todayHighlight: true,
        });
        $(".datePicker").on("changeDate", function (event) {
            var dataId = $(this).attr("data-id");
            var dataType = $(this).attr("data-type");
            var id = $(this).attr("id");
            var evaluation_id = $('#edatable_evaluation_id').val();
            var selectedDate = $(this).datepicker("getFormattedDate", "d M, yyyy");
            $("#datepickerInputVal_"+dataId).val($(this).datepicker("getFormattedDate"));
            $("#datePickerDisplayVal_"+dataId).text('Saving...');
            $.ajax({
                type: "POST",
                url: "{{ route('emp.performance-evaluations.update.due.date',['id'=>':id']) }}".replace(":id", id),
                data: {due_date: selectedDate, evaluation_id: evaluation_id, dataType: dataType},
                headers:{
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.success) {
                        $("#datePickerDisplayVal_"+dataId).text(selectedDate);
                    }
                }
            });
        });
        $(document).ready(function () {
            $("#employee_select").select2({
                placeholder: "Select Employee",
                allowClear: true,
                width: "100%",
            });
        });
        $(document).ready(function () {
            $("#assign_to").select2({
                placeholder: "Select",
                allowClear: true,
                width: "100%",
            });
        });

        $(document).ready(function () {
            $("#response").select2({
                placeholder: "Select",
                allowClear: true,
                width: "100%",
            });
        });
    });
</script>
<script>
    var win = navigator.platform.indexOf("Win") > -1;
    if (win && document.querySelector("#sidenav-scrollbar")) {
        var options = { damping: "0.5" };
        Scrollbar.init(document.querySelector("#sidenav-scrollbar"), options);
    }
</script>
<script>
    $(document).ready(function () {
        // Form validation
        $('#add_new_scale_form').validate({
            rules: {
                'answer_type': {
                    required: true
                },
                "option[1]['options']": {
                    required: true
                }
            }
        });

        $('#assignTemplate').validate({
            ignore: [], // Ensures hidden fields like select2 get validated
            rules: {
                evaluation_type: {
                    required: true
                },
                template: {
                    required: true
                },
                schedule: {
                    required: true
                },
                'assign_to[]': {
                    required: function () {
                        let type = $('[name="evaluation_type"]').val();
                        return ['self_evaluation', 'peer_evaluation', 'manager_evaluation'].includes(type);
                    },
                    minlength: function () {
                        let type = $('[name="evaluation_type"]').val();
                        return ['self_evaluation', 'peer_evaluation', 'manager_evaluation'].includes(type) ? 1 : 0;
                    }
                },
                'evaluation_for[]': {
                    required: function () {
                        let type = $('[name="evaluation_type"]').val();
                        return ['peer_evaluation', 'manager_evaluation'].includes(type);
                    },
                    minlength: function () {
                        let type = $('[name="evaluation_type"]').val();
                        return ['peer_evaluation', 'manager_evaluation'].includes(type) ? 1 : 0;
                    }
                },
                custom_schedule_val: {
                    required: function () {
                        return $('[name="schedule"]').val() === 'custom';
                    }
                },
                custom_schedule: {
                    required: function () {
                        return $('[name="schedule"]').val() === 'custom';
                    }
                }
            },
            messages: {
                evaluation_type: {
                    required: 'Please select evaluation type'
                },
                template: {
                    required: 'Please select template'
                },
                schedule: {
                    required: 'Please select schedule'
                },
                'assign_to[]': {
                    required: 'Please assign to at least one user',
                    minlength: 'Select at least one user'
                },
                'evaluation_for[]': {
                    required: 'Please choose at least one person to evaluate',
                    minlength: 'Select at least one person'
                },
                custom_schedule_val: {
                    required: 'Please specify custom schedule value'
                },
                custom_schedule: {
                    required: 'Please select a custom schedule'
                }
            }
        });

    });
</script>
@endsection
