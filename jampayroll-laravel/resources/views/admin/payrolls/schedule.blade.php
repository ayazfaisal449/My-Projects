@extends('admin.layouts.app') 
@section('page_heading', 'Payroll Management') 
@section('content') 
@include('admin.payrolls.tabs')
<div class="container-fluid py-1">
    <div class="row mt-2">
        <div class="col-12">
            <div class="card">
                <!-- Card header -->
                <div class="card-header pb-0">
                    <div class="row align-items-stretch">
                        <div class="col-md-5">
                            <h5 class="mb-0">Payroll Schedule</h5>
                        </div>
                        <div class="col-md-1 align-content-end">
                            {{--
                            <div class="input-group input-group-outline mb-3">
                                <span class="right-input-group-text px-3"><i class="fas fa fa-search"></i></span>
                                <input placeholder="Search" id="mysearch" type="text" name="city" class="form-control right-group" />
                            </div>
                            --}}
                        </div>
                        <div class="col-md-6 text-end">
                            {{-- <a href="{{ route('payroll-processor.process') }}">
                                <button class="btn btn-success green-gradient text-xxs px-3">
                                    Process Current Payroll
                                </button>
                            </a> --}}
                            <a href="{{route('payroll-processor.off-cycle')}}">
                                <button class="btn btn-warning text-xxs px-3">Off Cycle</button>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-flush" id="datatable-search">
                        <thead class="thead-light bg-lightgreen">
                            <tr>
                                <th>From</th>
                                <th>To</th>
                                <th>Check Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody style="font-size: 14px;">
                            @forelse ($periods as $period)
                            <tr>
                                <td class="px-4 py-1">{{ $period['from'] }}</td>
                                <td class="px-4 py-1">{{ $period['to'] }}</td>
                                <td class="px-4 py-1">{{ $period['check_date'] }}</td>
                                <td>
                                    @if($period['status'] === 'Current')
                                    <a href="{{ route('payroll-processor.process',['from' => $period['from'], 'to' => $period['to'], 'check_date' => $period['check_date']]) }}">
                                        <span class="btn btn-success green-gradient text-xxs w-50 py-2">Process Current</span>
                                    </a>
                                    @elseif($period['status'] === 'Upcoming')
                                    <div class="badge w-50 py-2 badge-info">{{ $period['status'] }}</div>
                                    @else
                                    <div class="badge w-50 py-2 badge-secondary">{{ $period['status'] }}</div>
                                    @endif
                                </td>                                
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">No data found !!</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h6 class="modal-title font-weight-bold" id="exampleModalLabel"><i class="fa fa-bell text-success"></i> Notification</h6>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body text-dark my-2">
                <form>
                    <div class="form-group">
                        <label for="recipient-name" class="col-form-label">When do you want to be notified for the upcoming payroll?</label>
                        <div class="input-group-outline">
                            <select class="form-control border" name="choices-state" id="notification-time">
                                <option value="" selected>Before 5 Days</option>
                                <option value="">Before 6 Days</option>
                                <option value="">Before 7 Days</option>
                                <option value="">Before 8 Days</option>
                                <option value="">Before 9 Days</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-primary green-gradient px-4">Save</button>
            </div>
        </div>
    </div>
</div>
@endsection 
@section('scripts')
<script src="{{asset('assets/js/plugins/choices.min.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const dataTableSearch = new simpleDatatables.DataTable("#datatable-search", {
        searchable: false,
        fixedHeight: true,
        perPageSelect: false,
    });
    $("#mysearch").on("keyup", function () {
        dataTableSearch.search(this.value).draw();
    });
</script>
<script>
    var win = navigator.platform.indexOf("Win") > -1;
    if (win && document.querySelector("#sidenav-scrollbar")) {
        var options = {
            damping: "0.5",
        };
        Scrollbar.init(document.querySelector("#sidenav-scrollbar"), options);
    }
</script>
<script>
    if (document.getElementById("notification-time")) {
        var element = document.getElementById("notification-time");
        const example = new Choices(element, {
            searchEnabled: false,
        });
    }
    $(document).ready(function () {
        // Error display
        @if(session('success'))
            Swal.fire({
                title: "Success!",
                text: @json(session('success')),
                icon: "success",
                confirmButtonText: "OK",
            });
        @endif
        @if(session('error'))
            Swal.fire({
                title: "Error!",
                text: @json(session('error')),
                icon: "error",
                confirmButtonText: "OK",
            });
        @endif
    });
</script>
@endsection
