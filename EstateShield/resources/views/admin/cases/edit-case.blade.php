
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Edit Case</h5>
            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="{{ route('cases.update',$clientcase->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row mb-2">
                    <h6 class="my-0 text-xs">Select Client<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline">
                        <select class="form-control" name="client_id" required>
                            <option value="" selected disabled>Select Client</option>
                            @foreach ($clients as $client)
                                <option value="{{ $client->id }}" {{ $clientcase->client_id == $client->id?'selected':''}}>{{ $client->first_name }}
                                    {{ $client->last_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mb-2">
                    <h6 class="my-0 text-xs">Case Name<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline">
                        <input type="text" class="form-control" name="case_name" value="{{ $clientcase->case_name??'' }}" required autocomplete="off">
                    </div>
                </div>
                {{-- <div class="row mb-2">
                    <h6 class="my-0 text-xs">Case Type<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline">
                        <select class="form-control" name="case_type_id" required>
                            <option value="" selected disabled>Select Case Type</option>
                              <option value="{{ basicPlan()->id }}" {{ $clientcase->case_type_id == basicPlan()->id?'selected':''}}>{{ basicPlan()->name }}</option>
                      <option value="{{ premiumPlan()->id }}" {{ $clientcase->case_type_id == premiumPlan()->id?'selected':''}}>{{ premiumPlan()->name }}</option>
                        </select>
                    </div>
                </div>
                <div class="row mb-2">
                    <h6 class="my-0 text-xs">Case Template<sup class="text-danger ">*</sup></h6>
                    @php
                       $tempids= $clientcase->templates->pluck('id')->toArray();
                    @endphp
                    <div class="input-group input-group-outline">
                        <select class="form-control " name="template_id[]" id="choices-tags1" multiple required>
                            @foreach ($templates as $template)
                                <option value="{{ $template->id }}"  {{ in_array($template->id, $tempids) ? 'selected' : '' }}>{{ $template->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div> --}}
                <div class="row mb-2">
                    <h6 class="my-0 text-sm">Case Manager<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline">
                        <select class="form-control" name="manager_id" required>
                            <option value=""  disabled>Select Case Manager</option>
                            @foreach ($managers as $manager)
                                <option value="{{ $manager->id }}" {{ $clientcase->manager_id == $manager->id?'selected':''}}>{{ $manager->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mb-2">
                    <h6 class="my-0 text-xs">Financial Advisor<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline">
                        <select class="form-control" name="advisor_id" required>
                            <option value=""selected disabled>Select Financial Advisor</option>
                            @foreach ($advisors as $advisor)
                                <option value="{{ $advisor->id }}" {{ $clientcase->advisor_id == $advisor->id?'selected':''}}>{{ $advisor->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mb-2">
                    <h6 class="my-0 text-xs">Attorney<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline">
                        <select class="form-control" name="attorney_id" required>
                            <option value=""selected disabled>Select Attorney</option>
                            @foreach ($attorney as $attorney)
                                <option value="{{ $attorney->id }}" {{ $clientcase->attorney_id == $attorney->id?'selected':''}}>{{ $attorney->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mb-2">
                    <h6 class="my-0 text-xs">Case Close Date<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline">
                        <input type="date" class="form-control" value="{{ $clientcase->close_date??'' }}" name="close_date" required
                            autocomplete="off">
                    </div>
                </div>
                <div class="modal-footer ">
                    <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"
                        data-bs-dismiss="modal" aria-label="Close"
                        class="btn btn-sm py-2  btn_base_color text-white">Update</button>
                </div>
            </form>
        </div>
    </div>
    <script>
         //edit case
         if (document.getElementById('choices-tags1')) {
            var tags = document.getElementById('choices-tags1');
            const examples = new Choices(tags, {
                removeItemButton: true
            });
        }
    </script>
