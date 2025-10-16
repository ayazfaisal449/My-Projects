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
                        First Name
                    </div>
                </div>
            </th>
            <th class="text-xs font-weight-bolder"
                style="text-transform: none;">Last Name
            </th>
            <th class="text-xs font-weight-bolder"
                style="text-transform: none;">Contact #
            </th>
            <th class="text-xs font-weight-bolder"
                style="text-transform: none;">Email</th>
            <th class="text-xs font-weight-bolder"
                style="text-transform: none;"> Status
            </th>
             <th class="text-xs font-weight-bolder"
                style="text-transform: none;"> Client Type
            </th>
            {{-- <th class="text-xs font-weight-bolder"
                style="text-transform: none;"> Added By
            </th> --}}
            <th class="text-xs font-weight-bolder"
                style="text-transform: none;"> Onboarding
            </th>
            <th class="text-xs font-weight-bolder"
                style="text-transform: none;">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($clients as $client)
        @if ($client->is_paid ==1)
            <tr>
                <td>
                    <div>
                        <div class="d-flex px-3 mb-0  ">
                            <div class="form-check my-auto">
                                <input class="form-check-input"
                                    type="checkbox" id="customCheck1">
                            </div>
                            <a
                                href="{{ route('clients.show', encrypt($client->id)) }}">
                                <p
                                    class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                    {{ $client->first_name }}</p>
                            </a>
                        </div>
                    </div>
                </td>
                <td class="  text-xs">{{ $client->last_name ?? 'NA' }}</td>
                <td class="text-xs text-dark">
                    {{ $client->contact ?? 'NA' }}</td>
                <td class="text-xs text-dark">{{ $client->email }}</td>
                @if ($client->status == 1)
                    <td class=" text-dark">
                        <a
                            href="{{ route('manager.update.client.status', $client->id) }}">
                            <button
                                class="badge border-none badge-success  px-2 py-2"
                                style="border:none;min-width:69px">Active</button></a>
                    </td>
                @else
                    <td class=" text-dark">
                        <a
                            href="{{ route('manager.update.client.status', $client->id) }}">
                            <button
                                class="badge border-none badge-danger px-2 py-2"
                                style="border:none">InActive</button>
                        </a>
                    </td>
                @endif
                 <td class="text-dark">
                    @if ($client->client_case_type == 'manual')
                        <button
                            class="badge border-none badge-danger  px-2 py-2"
                            style="border:none;min-width:69px "
                            onclick="UpdateClientCaseType(this, '{{ $client->id }}', '{{ $client->client_case_type }}')">Manual</button>
                    @else
                        <button
                            class="badge border-none badge-success px-2 py-2"
                            onclick="UpdateClientCaseType(this, '{{ $client->id }}', '{{ $client->client_case_type }}')"
                            style="border:none; min-width:69px">Gavel</button>
                    @endif
                </td>
                @if ($client->onboarding_completed_steps == 7)
                    <td class=" text-dark">
                        <button
                            class="badge border-none badge-success  px-2 py-2"
                            style="border:none;min-width:69px">Completed</button>
                    </td>
                @else
                    <td class=" text-dark">
                        <button
                            class="badge border-none badge-danger px-2 py-2"
                            style="border:none">Pending</button>
                    </td>
                @endif

                <td class="align-middle text-center">
                    <a href="javascript:;" data-bs-toggle="tooltip"
                        data-bs-original-title="Preview product">
                        <i class="material-icons text-secondary position-relative text-lg pe-3"
                            onclick="editClient(this)"
                            data-edit="{{ $client }}">edit</i>
                    </a>
                    <a href="{{ route('clients.show', encrypt($client->id)) }}"
                        data-bs-toggle="tooltip"
                        data-bs-original-title="Preview product">
                        <i
                            class="material-icons text-secondary position-relative text-lg">visibility</i>
                    </a>

                </td>
            </tr>
            @endif
        @endforeach
    </tbody>
</table>
</div>
