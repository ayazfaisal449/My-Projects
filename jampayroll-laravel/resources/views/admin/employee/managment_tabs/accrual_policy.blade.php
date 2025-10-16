<div class="row card">
    <div class="card-header pb-1">
        <div class="row">
            <div class="col-8">
                <h6 class="card-title">
                    Accrual Details
                </h6>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body p-3">
            <div class="row border rounded pt-2 pb-2" style="font-size: 11px;">
                <div class="col">
                    <div>Yearly Total</div>
                    <div>{{ $totals['yearly_total'] ?? '' }} Days</div>
                </div>
                <div class="col">
                    <div>Accrued</div>
                    <div>{{ $totals['accrued'] ?? '' }} Days</div>
                </div>
                <div class="col">
                    <div>Used</div>
                    <div>{{ $totals['used'] ?? '' }} Days</div>
                </div>
                <div class="col">
                    <div>Reserved</div>
                    <div>{{ $totals['reserved'] ?? '' }} Days</div>
                </div>
                <div class="col">
                    <div>Rollover</div>
                    <div>{{ $totals['rollover'] ?? '' }} Days</div>
                </div>
                <div class="col">
                    <div>Lost</div>
                    <div>{{ $totals['lost'] ?? '' }} Days</div>
                </div>
                <div class="col">
                    <div>Borrowed Last Year</div>
                    <div>{{ $totals['borrowed_last_year'] ?? '' }} Days</div>
                </div>
                <div class="col">
                    <div>Pending Approval</div>
                    <div>{{ $totals['pending_approval'] }} Day</div>
                </div>
                <div class="col">
                    <div>Available</div>
                    <div class="text-success">{{ $totals['available_now'] }} Days</div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-items-center mb-0 table-borderless ">
                <thead class="bg-lightgreen">
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                            Leave Type
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                            Yearly Total
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Accrued
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Used
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Reserved
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Rollover
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Lost
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Barrowed Last Year
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Pending Approval
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Available
                        </th>
                    </tr>
                </thead>
                <tbody class="text-sm text-center">
                    @forelse ($balances ?? [] as $balance)
                    @php
                        $total = (float) $balance->yearly_total;
                        $rounded = (int) $total == $total ? (int) $total : number_format($total, 2);
                        $label = $rounded == 1 ? 'Day' : 'Days';
                    @endphp
                    <tr>
                        <td>
                            <span class="text-xs font-weight-bold mb-0">
                                {{ ucwords($balance->leaveType->title ?? '') }}
                            </span>
                        </td>
                        <td>{{ $rounded }} {{ $label }}</td>
                        <td>{{ number_format($balance->accrued, 1) ?? '' }} Days</td>
                        <td>{{ number_format($balance->used, 1) ?? '' }} Days</td>
                        <td>{{ number_format($balance->reserved, 1) ?? '' }} Days</td>
                        <td>{{ number_format($balance->rollover, 1) ?? '' }} Days</td>
                        <td>{{ number_format($balance->lost, 1) ?? '' }} Days</td>
                        <td>{{ number_format($balance->borrowed_last_year, 1) ?? '' }} Days</td>
                        <td>{{ number_format($balance->pending_approval, 1) ?? '' }} Days</td>
                        <td>{{ number_format($balance->available_now, 2) }} Days</td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">No data available !!</td>
                        </tr>
                    @endforelse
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
