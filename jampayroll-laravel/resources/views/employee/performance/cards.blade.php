<div class="container-fluid py-1 pb-0 mb-1">
    <div class="row">
        <div class="col-md-3 col-sm-12">
            <a href="{{ route('employee.performance.self_evaluation') }}" class="card  {{request()->segment(3) == '' || request()->segment(3) == 'self_evaluation'  ? 'bg-success' : ''}}  text-center w-100">
                <div class="">
                    <img src="{{ asset('assets/img/employees.png') }}" class="my-2" style="width: 46%;" />
                </div>
                <h6 class="{{request()->segment(3) == '' || request()->segment(3) == 'self_evaluation'  ? 'text-white' : 'text-success'}}">
                    Self Evaluation
                </h6>
            </a>
        </div>
        <div class="col-md-3 col-sm-12">
            <a href="{{ route('employee.performance.peer_evaluation') }}" class="card {{request()->segment(3) == 'peer' || request()->segment(3) == 'peer_evaluation' || request()->segment(3) == 'create_peer'  ? 'bg-success' : ''}}   text-center w-100">
                <div class="">
                    <img src="{{ asset('assets/img/employees.png') }}" class="my-2" style="width: 46%;" />
                </div>
                <h6 class=" {{request()->segment(3) == 'peer' || request()->segment(3) == 'peer_evaluation' || request()->segment(3) == 'create_peer'   ? 'text-white' : 'text-success'}}">
                    Peer Evaluation
                </h6>
            </a>
        </div>
        <div class="col-md-3 col-sm-12">
            <a href="{{ route('employee.performance.hr_evaluation') }}" class="card {{request()->segment(3) == 'hr_evaluation'  ? 'bg-success' : ''}} text-center w-100">
                <div class="">
                    <img src="{{ asset('assets/img/employees.png') }}" class="my-2" style="width: 46%;" />
                </div>
                <h6 class="{{request()->segment(3) == 'hr_evaluation'  ? 'text-white' : 'text-success'}}">
                    HR Evaluation
                </h6>
            </a>
        </div>
        <div class="col-md-3 col-sm-12">
            <a href="{{ route('employee.performance.requested_evaluations') }}" class="card {{request()->segment(3) == 'requested_evaluations' || request()->is('employee/performance/to_evaluation/view*')  ? 'bg-success' : ''}} text-center w-100">
                <div class="">
                    <img src="{{ asset('assets/img/employees.png') }}" class="my-2" style="width: 46%;" />
                </div>
                <h6 class="{{request()->segment(3) == 'requested_evaluations' || request()->is('employee/performance/to_evaluation/view*')  ? 'text-white' : 'text-success'}}">
                    To Evaluate
                </h6>
            </a>
        </div>
    </div>
</div>
