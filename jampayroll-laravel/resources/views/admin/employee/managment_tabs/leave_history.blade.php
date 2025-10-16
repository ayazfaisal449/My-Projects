<div class="row card">
    <div class="card-header pb-1">
        <div class="row">
            <div class="col-8">
                <h6 class="card-title">Leave History</h6>
            </div>

        </div>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table align-items-center mb-0 table-borderless ">
                <thead class="bg-lightgreen">
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                            Leave Type</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                            Duration</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Date
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Status
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Reason
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="px-4 py-1">
                            Medical
                        </td>
                        <td>
                            1 Day
                        </td>
                        <td>15-March-2024</td>
                        <td>
                            <span class="badge badge-info">
                                <img src="{{asset('assets/img/icons/pending.png')}}" width="20%" alt="">
                                Pending
                            </span>
                        </td>
                        <td>
                            Some Medical Issue
                        </td>
                        <td class="px-2 py-1">
                            <a class="btn btn-success btn-sm mx-1" title="Approve" href=""> <i
                                    class="fa  fa-thumbs-up " style="color: #49BA49"></i></a>
                            <a href="" class="btn btn-danger btn-sm mx-1" title="Decline"> <i class="fa fa-thumbs-down " style="color: #D6343C"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-1">
                            Medical
                        </td>
                        <td>
                            1 Day
                        </td>
                        <td>15-March-2024</td>
                        <td>
                            <span class="badge badge-success"> 
                                <img src="{{asset('assets/img/icons/approved.png')}}" width="17%" alt="">
                                Approved
                            </span>
                        </td>
                        <td>
                            Casual
                        </td>
                        <td class="px-2 py-1">
                            <a class="btn btn-success btn-sm mx-1" title="Approve" href=""> <i
                                    class="fa  fa-thumbs-up " style="color: #49BA49"></i></a>
                            <a href="" class="btn btn-danger btn-sm mx-1" title="Decline"> <i class="fa fa-thumbs-down " style="color: #D6343C"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-1">
                            Medical
                        </td>
                        <td>
                            1 Day
                        </td>
                        <td>15-March-2024</td>
                        <td>
                            <span class="badge badge-danger">
                                <img src="{{asset('assets/img/icons/cancelled.png')}}" width="18%" alt="">
                                Cancelled
                            </span>
                        </td>
                        <td>
                            Visit
                        </td>
                        <td class="px-2 py-1">
                            <a class="btn btn-success btn-sm mx-1" title="Approve" href=""> <i
                                    class="fa  fa-thumbs-up " style="color: #49BA49"></i></a>
                            <a href="" class="btn btn-danger btn-sm mx-1" title="Decline"> <i class="fa fa-thumbs-down " style="color: #D6343C"></i></a>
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
                <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Salary History</h6>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="py-1 ">
                    <label class="form-label text-bold mb-0">From</label>
                    <div class="input-group input-group-outline my-1">
                        <input type="date" class="form-control" placeholder="" value="{{ date('Y-m-d') }}">
                    </div>

                </div>
                <div class="py-1 ">
                    <label class="form-label text-bold mb-0">To</label>
                    <div class="input-group input-group-outline my-1">
                        <input type="date" class="form-control" placeholder="" value="{{ date('Y-m-d') }}">
                    </div>

                </div>
                <div class="py-1 ">
                    <label class="form-label text-bold mb-0">Amount</label>
                    <div class="input-group input-group-outline my-1">
                        <input type="number" class="form-control" placeholder="100">
                    </div>

                </div>
                <div class="py-1 ">
                    <label class="form-label text-bold mb-0">Reason</label>
                    <div class="input-group input-group-outline my-1">
                        <textarea name="" id="" class="form-control" rows="2" placeholder="Lorem ipsum is a dummy text"></textarea>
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
