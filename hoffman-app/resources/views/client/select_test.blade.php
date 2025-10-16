@extends('client.layouts.master',['title'=>'Take Test'])
@section('style')
<style>
    .ms .btn {
        font-size: 0.8571em;
        border: 1px solid #ddd;
        background-color: transparent;
        color: #9b9a99;
    }

    .ms .btn:focus {
        font-size: 0.8571em;
        border: 1px solid #ddd;
        background-color: transparent;
        color: #9b9a99;
    }

    .ms .btn:active {
        font-size: 0.8571em;
        border: 1px solid #ddd;
        background-color: transparent;
        color: #9b9a99;
    }
</style>
@endsection

@section('content')
<div class="content">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
{{--                    <h4 class="card-title ">Take a Test</h4>--}}
                </div>
                <div class="card-body ">
                    <form method='POST' action='{{ route('take_test.store') }}'>
                        @csrf
                    <div class="toolbar">
                        <!--        Here you can write extra buttons/actions for the toolbar              -->
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show">
                                <button type="button" aria-hidden="true" class="close" data-dismiss="alert"
                                        aria-label="Close">
                                    <i class="nc-icon nc-simple-remove"></i>
                                </button>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                    <div class="row justify-content-center">

                        <div class="col-md-5">
                            <div class="form-group mt-2">
                                <label class="form-label">Select Department</label>
                                <div class="form-group">
                                    <select name='department_id' id='department' class="form-select form-control">
                                        @foreach($departments as $department)
                                        <option value='{{ $department->id }}' {{ Auth::user()->department_id == $department->id ? 'selected' : ' '  }}>{{ $department->dep_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="form-group attach" >
                                <label class='form-label'>Select Section( chose as many sections as you wish to test from) </label>
                                <select id='selectbar' required name="section_id[]" class="selectpicker w-100 mg ms" title="Select Section" multiple>
                                    @foreach($sections as $section)
                                        <option value='{{ $section->id }}'>{{ $section->section_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <!--<div class="col-md-6 checkbox-radios ">
                            <div class="form-check float-right">
                                <label class="form-check-label">
                                    <input class="form-check-input" name='all_check' value='1' type="checkbox" id="stOne">
                                    <span class="form-check-sign"></span>
                                    Check To Answer From All Sections
                                </label>
                            </div>
                        </div>-->
                        <div class="col-md-12 ">
                            <div class="form-group">
                                <label>Select Number of Question</label>
                                <select name="no_question" class="form-control">
                                    <option value=" " selected>Select</option>
                                    <option value="20">20</option>
                                    <option value="30">30</option>
                                    <option value="40">40</option>
                                    <option value="50">50</option>
                                    <option value="60">60</option>
                                    <option value="70">70</option>s
                                    <option value="80">80</option>
                                    <option value="90">90</option>
                                    <option value="100">100</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12"></div>
                        <div class="col-md-8 text-right">

                            <button type="submit" class="btn btn-primary ">Next<i class="fa fa-arrow-right ml-2"></i></button>
                        </div>
                    </div>
                        </form>
                    </div>
                </div><!-- end content-->
            </div><!--  end card  -->
        </div>
        <!-- end col-md-12 -->
    </div> <!-- end row -->
</div>
@endsection

@section('scripts')
    <script>
        $( "#stOne" ).change(function() {
            if ($('#stOne').prop('checked')) {
                $("#selectbar").attr("disabled",true);
            }
            else
            {
                $("#selectbar").attr("disabled", false);
            }

        });

        $(document).on('change', '#department', function() {
            let department_id = $(this).val();

            if (department_id) {
                $.ajax({
                    url: "{{ route('selectTest.getAjax') }}",
                    type: 'get',
                    data: {
                        id: department_id
                    },
                    success: function(response) {

                        $('.attach').html(response.options);


                    }
                });

            }
            else{


            }


        });
    </script>
@endsection

