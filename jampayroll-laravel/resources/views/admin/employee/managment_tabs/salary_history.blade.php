<div class="row card">
    <div class="card-header pb-1">
        <div class="row">
            <div class="col-8">
                <h6 class="card-title">Salary History</h6>
            </div>
            <div class="col-4 text-end">
                <button type="button" data-bs-toggle="modal" data-bs-target="#next-step" class="btn btn-success btn-sm green-gradient">New Record</button>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table align-items-center mb-0 table-borderless ">
                <thead class="bg-lightgreen">
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                            From</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                            To</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Salary Amount
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Reason
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="px-4 py-1">
                            1-March-2024
                        </td>
                        <td>
                            1-May-2024
                        </td>
                        <td>$897.83</td>
                        <td>
                            Annual
                        </td>
                        <td class="px-2 py-1">
                            <a href=""> <i class="fa fa-edit text-success"></i></a>
                            <a href=""> <i class="fa fa-trash text-danger"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-1">
                            1-March-2024
                        </td>
                        <td>
                            1-July-2024
                        </td>
                        <td>$897.83</td>
                        <td>
                            Performance
                        </td>
                        <td class="px-2 py-1">
                            <a href=""> <i class="fa fa-edit text-success"></i></a>
                            <a href=""> <i class="fa fa-trash text-danger"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-1">
                            1-March-2024
                        </td>
                        <td>
                            1-August-2024
                        </td>
                        <td>$897.83</td>
                        <td>
                            Performance
                        </td>
                        <td class="px-2 py-1">
                            <a href=""> <i class="fa fa-edit text-success"></i></a>
                            <a href=""> <i class="fa fa-trash text-danger"></i></a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="next-step" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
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
                <input type="date" class="form-control" placeholder="" value="{{date('Y-m-d')}}">
            </div>
            
          </div>
          <div class="py-1 ">
            <label class="form-label text-bold mb-0">To</label>
            <div class="input-group input-group-outline my-1">
                <input type="date" class="form-control" placeholder="" value="{{date('Y-m-d')}}">
            </div>
            
          </div>
          <div class="py-1 ">
            <label class="form-label text-bold mb-0">Amount</label>
            <div class="input-group input-group-outline my-1">
                <input type="number" class="form-control" placeholder="100" >
            </div>
            
          </div>
          <div class="py-1 ">
            <label class="form-label text-bold mb-0">Reason</label>
            <div class="input-group input-group-outline my-1">
                <textarea name="" id="" class="form-control"  rows="2" placeholder="Lorem ipsum is a dummy text"></textarea>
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
