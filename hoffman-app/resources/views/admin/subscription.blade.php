@extends('admin.layouts.master',['title'=> 'Team'])

@section('content')
<div class="content">
    <div class="row">
        <div class=" col-md-6 col-sm-6">
            <div class="card card-stats">
                <div class="card-body ">
                    <div class="row">
                        <div class="col-5 col-md-4">
                            <div class="icon-big text-center icon-warning">
                                <i class="nc-icon nc-money-coins  text-warning"></i>
                            </div>
                        </div>
                        @php
                            $this_month = 0;
                            $all_time = 0;
                            $last_seven_days = 0;
                            foreach($invoices as $invoice){
                                $all_time +=$invoice->amount_paid/100;
                                if(date('M-y') == date("M-y", $invoice->created)){
                                    $this_month += $invoice->amount_paid/100;
                                }

                                            }
                        @endphp
                        <div class="col-7 col-md-8">
                            <div class="numbers">
                                <p class="card-category">Earnings  </p>
                                <p class="card-title">{{ $this_month }}<p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer ">
                    <hr>
                    <div class="stats">
                        <i class="fa fa-refresh"></i>
                        (This Month)
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-sm-6">
            <div class="card card-stats">
                <div class="card-body ">
                    <div class="row">
                        <div class="col-5 col-md-4">
                            <div class="icon-big text-center icon-warning">
                                <i class="nc-icon nc-money-coins text-success"></i>
                            </div>
                        </div>
                        <div class="col-7 col-md-8">
                            <div class="numbers">
                                <p class="card-category">Earnings </p>
                                <p class="card-title">{{ '$'. $all_time }}<p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer ">
                    <hr>
                    <div class="stats">
                        <i class="fa fa-calendar-o"></i>
                        (Since the Beginning)
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="row">

        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Subscriptions</h4>
                </div>
                <div class="card-body">
                    <div class="toolbar">
                        <!--        Here you can write extra buttons/actions for the toolbar              -->
                    </div>
                    <table id="datatable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                        <thead>
                        <tr>
                            <th> Payment Date</th>
                            <th>Period</th>
                            <th>Client</th>
                            <th>Amount</th>
                            <th>Package</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($invoices as $invoice)
                            <tr>
                                <td>{{ date('m/d/Y' , $invoice->created) }}</td>
                                <td>Until Test Date</td>
                                <td>{{ $invoice->customer_name }}</td>
                                <td>{{ '$'. $invoice->total/100 }}</td>
                                <td>@if(isset($invoice->lines->data[0]->description))
                                        {{ $invoice->lines->data[0]->description }}
                                    @else
                                        N/A
                                    @endif</td>
                            </tr>


                        @endforeach



                        </tbody>
                    </table>
                </div><!-- end content-->
            </div><!--  end card  -->
        </div>
        <!-- end col-md-12 -->
    </div> <!-- end row -->
</div>

@endsection

