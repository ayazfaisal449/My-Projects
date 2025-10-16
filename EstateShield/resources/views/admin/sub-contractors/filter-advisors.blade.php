<table class="table align-items-center mb-0" id="products-list">
    <thead
        style="background-color: #F4F6F8;border-radius: 10px !important;">
        <tr>
            <th class="text-xs font-weight-bolder  "
                style="text-transform: none;">
                <div>
                    <div class="d-flex px-3 mb-0  ">
                        <div class="form-check my-auto">
                            <input class="form-check-input customCheckhead"
                                type="checkbox">
                        </div>
                        Name
                    </div>
                </div>
            </th>
            <th class="text-center  text-xs font-weight-bolder "
                style="text-transform: none;">Email</th>
            <th class="text-xs font-weight-bolder "
                style="text-transform: none;">Contact</th>
            <th class="text-xs font-weight-bolder "
                style="text-transform: none;">Role</th>
            <th class="text-xs font-weight-bolder  ps-2"
                style="text-transform: none;">Status</th>
            <th class="text-center text-xs font-weight-bolder "
                style="text-transform: none;">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $advisor)
            <tr>
                <td>
                    <div>
                        <div class="d-flex px-3 mb-0  ">
                            <div class="form-check my-auto">
                                <input class="form-check-input"
                                    type="checkbox" id="customCheck1">
                            </div>
                            <a
                                href="{{ route('advisors.show', encrypt($advisor->id)) }}">
                                <p
                                    class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                    {{ $advisor->full_name ?? '' }}</p>
                            </a>
                        </div>
                    </div>
                </td>
                <td class="text-xs text-dark">{{ $advisor->email }}</td>
                <td class="text-xs text-dark">{{ $advisor->contact ?? '' }}
                </td>
                <td class="text-xs text-dark">
                    {{ $advisor->roles->first()->name ?? 'No Role Assigned' }}
                </td>
                @if ($advisor->status == 1)
                    <td class=" text-dark">
                        <a
                            href="{{ route('update.advisor.status', $advisor->id) }}">
                            <button
                                class="badge border-none badge-success  px-2 py-2"
                                style="border:none;min-width:69px">Active</button></a>
                    </td>
                @else
                    <td class=" text-dark">
                        <a
                            href="{{ route('update.advisor.status', $advisor->id) }}">
                            <button
                                class="badge border-none badge-danger px-2 py-2"
                                style="border:none">InActive</button>
                        </a>
                    </td>
                @endif
                <td class="align-middle text-center">
                    <a href="javascript:;" data-bs-toggle="tooltip"
                        data-bs-original-title="Preview product">
                        <i class="material-icons text-secondary position-relative text-lg pe-3"
                            onclick="editAdvisor(this)"
                            data-edit="{{ $advisor }}">edit</i>
                    </a>
                    <a href="{{ route('advisors.show', encrypt($advisor->id)) }}"
                        data-bs-toggle="tooltip"
                        data-bs-original-title="Preview product">
                        <i
                            class="material-icons text-secondary position-relative text-lg">visibility</i>
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>