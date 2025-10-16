<div class="row card">
    <div class="card-header pb-1">
        <div class="row">
            <div class="col-8">
                <h6 class="card-title">Attendance</h6>
            </div>

        </div>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table align-items-center mb-0 table-borderless ">
                <thead class="bg-lightgreen">
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                            Date</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                            Day</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Time In
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Time Out
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Total Hours
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Payable Hours
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Overtime Hours
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Status
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="px-4 py-1">
                            01-March-2024
                        </td>
                        <td>
                            Friday
                        </td>
                        <td>
                            9:30am
                            <div class="text-danger text-xs">
                                Late by 30 min
                            </div>
                        </td>
                        <td>
                            6:01 pm
                        </td>
                        <td>
                            08:06:00
                        </td>
                        <td>
                            08:06:00
                        </td>
                        <td>
                            -
                        </td>
                        <td class="px-2 py-1">
                            <img src="{{asset('assets/img/icons/weekend.png')}}" width="15%" alt="">
                            <span class="text-info">
                                Weekend
                            </span>
                        </td>
                        <td class="px-2 py-1">
                            <a href="" class="text-success" data-bs-toggle="modal" data-bs-target="#next-step"><i class="fa fa-edit"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-1">
                            01-March-2024
                        </td>
                        <td>
                            Saturday
                        </td>
                        <td>
                            9:30am
                        </td>
                        <td>
                            -
                        </td>
                        <td>
                            -
                        </td>
                        <td>
                            -
                        </td>
                        <td>
                            -
                        </td>
                        <td class="px-2 py-1">
                            <img src="{{asset('assets/img/icons/present.png')}}" width="15%" alt="">
                            <span class="text-success">
                                Present
                            </span>
                        </td>
                        <td class="px-2 py-1">
                            <a href="" class="text-success" data-bs-toggle="modal" data-bs-target="#next-step"><i class="fa fa-edit"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-1">
                            01-March-2024
                        </td>
                        <td>
                            Sunday
                        </td>
                        <td>
                            9:30am
                        </td>
                        <td>
                            -
                        </td>
                        <td>
                            -
                        </td>
                        <td>
                            -
                        </td>
                        <td>
                            -
                        </td>
                        <td class="px-2 py-1">
                            <img src="{{asset('assets/img/icons/absent.png')}}" width="15%" alt="">
                            <span class="text-danger">
                                Absent
                            </span>
                        </td>
                        <td class="px-2 py-1">
                            <a href="" class="text-success" data-bs-toggle="modal" data-bs-target="#next-step"><i class="fa fa-edit"></i></a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="next-step" tabindex="-1" role="dialog" aria-labelledby="modal-notification"
    aria-hidden="true">
    <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Edit Attendance</h6>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-6">
                        Date: {{date('Y-m-d')}}
                    </div>
                    <div class="col-6 text-end">
                        Day: {{date('D')}}
                    </div>
                    
                </div>
                <div class="py-1 ">
                    <label class="form-label text-bold mb-0">Time in</label>
                    <div class="input-group input-group-outline my-1">
                        <input type="time" class="form-control" placeholder="" value="{{ date('H:i:s') }}">
                    </div>

                </div>
                <div class="py-1 ">
                    <label class="form-label text-bold mb-0">Time Out</label>
                    <div class="input-group input-group-outline my-1">
                        <input type="time" class="form-control" placeholder="" value="{{ date('H:i:s') }}">
                    </div>

                </div>
                <div class="py-1 my-3 text-end">
                    <a href="" class="btn btn-sm btn-success  border-radius-md green-gradient px-5">
                        Save
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
