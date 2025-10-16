<h5>Patients</h5>
<div class="table-responsive">
    <table class="table table-flush" id="patient-list">
        <thead class="thead-light">
            <tr>
                <th class="text-dark opacity-9">ID</th>
                <th class="text-dark opacity-9">PATIENT NAME</th>
                <th class="text-dark opacity-9">EMAIL</th>
                <th class="text-dark opacity-9">APPOINTMENT</th>
                <th class="text-dark opacity-9">CONTACT</th>
                <th class="text-dark opacity-9">GENDER</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($patients as $key => $pat)
                <tr>
                    <td>
                        <h6 class=" my-auto">{{ $key + 1 }}</h6>
                    </td>
                    <td>
                        <div class="d-flex  py-1">
                            <div>
                                @if (file_exists(public_path('portal/assets/upload' . $pat->user->profile_picture) && $pat->profile_picture))
                                    <img src="{{ asset('portal/assets/upload' . $pat->user->profile_picture) }}') }}"
                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                @else
                                    <img src="{{ asset('portal/assets/images/user.png') }}"
                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                @endif
                            </div>
                            <div class="d-flex flex-column justify-content-center">
                                <h6 class="text-dark  mb-0">
                                    {{ $pat->user->first_name . ' ' . $pat->user->last_name }}
                                </h6>
                            </div>
                        </div>
                    </td>
                    <td class="text-sm">{{ $pat->user->email }}</td>
                    <td class="text-sm">
                        {{ $pat->appointments->count() ?? 0 }}</td>
                    <td class="text-sm">{{ $pat->contact }}</td>
                    <td class="text-sm">
                        {{ $pat->gender }}
                    </td>
                </tr>
            @endforeach


        </tbody>

    </table>
</div>
