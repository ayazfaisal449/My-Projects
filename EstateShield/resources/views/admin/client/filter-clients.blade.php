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
            <th class="text-xs font-weight-bolder"
                style="text-transform: none;"> Onboarding
            </th>
            <th class="text-xs font-weight-bolder"
                style="text-transform: none;"> Promotional SMS
            </th>
            <th class="text-xs font-weight-bolder"
                style="text-transform: none;">Action</th>
        </tr>
    </thead>
    <tbody >
        @foreach ($data as $client)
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
                                href="{{ route('client.show', encrypt($client->id)) }}">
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
                            href="{{ route('update.client.status', $client->id) }}">
                            <button
                                class="badge border-none badge-success  px-2 py-2"
                                style="border:none;min-width:69px">Active</button></a>
                    </td>
                @else
                    <td class=" text-dark">
                        <a
                            href="{{ route('update.client.status', $client->id) }}">
                            <button
                                class="badge border-none badge-danger px-2 py-2"
                                style="border:none">In-Active</button>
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
                        <button class="badge border-none badge-success  px-2 py-2"
                            style="border:none;min-width:69px">Completed</button>
                    </td>
                @else
                    <td class=" text-dark">
                        <button
                            class="badge border-none badge-danger px-2 py-2"
                            style="border:none">Pending</button>
                    </td>
                @endif
                <td class=" text-dark">
                    @if ($client->promotional_sms_status == 'yes')

                    <button
                    class="badge border-none badge-success  px-2 py-2"
                    style="border:none;min-width:69px">Yes</button>
                    @else
                    <button
                    class="badge border-none badge-danger px-2 py-2"
                style="border:none">No</button>
                        @endif
                </td>
                <td class="align-middle text-center">
                    <p class="text-xs font-weight-normal mb-0">
                    <div class="dropstart">
                      <a href="javascript:;" class="text-secondary" id="dropdownMarketingCard"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="material-icons text-xl">more_vert</i>
                      </a>
                      <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                        aria-labelledby="dropdownMarketingCard">
                        <li class="d-flex">
                          <div class="d-flex align-items-center py-1">
                            <div class="ms-2">
                              <h6 class="text-xs font-weight-normal my-auto" onclick="editClient(this)" data-edit="{{ $client }}">
                                Edit
                              </h6>
                            </div>
                          </div>
                        </li>
                        <li>
                          <div class="d-flex align-items-center py-1">
                            <div class="ms-2">
                              <h6 class="text-xs font-weight-normal my-auto">
                            <a href="{{route('client.show', encrypt($client->id))}}"> View</a>
                              </h6>
                            </div>
                          </div>
                        </li>

                      </ul>
                    </div>
                    </p>
                  </td>
            </tr>
            @endif
        @endforeach
    </tbody>
</table>
