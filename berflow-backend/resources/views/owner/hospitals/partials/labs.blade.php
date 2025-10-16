<h5>Labs</h5>
<div class="table-responsive">
    <table class="table table-flush" id="lab-list">
        <thead class="thead-light">
            <tr>
                <th class="text-dark opacity-9">ID</th>
                <th class="text-dark opacity-9">LAB NAME</th>
                <th class="text-dark opacity-9">EMAIL</th>
                <th class="text-dark opacity-9">CONTACT</th>
                <th class="text-dark opacity-9">LOCATION</th>
            </tr>
        </thead>
        <tbody>
            @if ($labs->isEmpty())
                <tr>
                    <td colspan="7" class="text-center">No labs found.</td>
                </tr>
            @endif
            @foreach ($labs as $key => $lb)
                <tr>
                    <td>
                        <h6 class=" my-auto">{{ $key + 1 }}</h6>
                    </td>
                    <td>
                        <div class="d-flex  py-1">

                            <div class="d-flex flex-column justify-content-center">
                                <h6 class="text-dark  mb-0">{{ $lb->name }}
                                </h6>
                            </div>
                        </div>
                    </td>
                    <td class="text-sm">{{ $lb->email }}</td>
                    <td class="text-sm">{{ $lb->contact }}</td>
                    <td class="text-sm">{{ $lb->location }}</td>
                </tr>
            @endforeach


        </tbody>

    </table>
</div>
