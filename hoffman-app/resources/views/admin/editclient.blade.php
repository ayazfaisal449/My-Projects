
    @foreach($clients as $client)
    {{--Edit Client Modal --}}

    <div class="modal fade" id="exampleModaledit{{ $client->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <form method="post" action="{{ route('client.update',$client->id) }}">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit Client</h5>

                    </div>
                    <div class="modal-body">
                        @php

                            $firstname = head(explode(' ', trim($client->name)));
                         $lastname = last(explode(' ', trim($client->name)));


                        @endphp

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name" class="col-form-label">First Name:</label>
                                    <input required name="first_name" value="{{ $firstname }}" type="text" class="form-control @error('first_name') is-invalid @enderror" id="recipient-name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name" class="col-form-label">Last Name:</label>
                                    <input required name="last_name" value="{{  $lastname }}" type="text" class="form-control @error('last_name') is-invalid @enderror" id="recipient-name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name" class="col-form-label">Department:</label>
                                    <select class="form-select form-control" name="department_id">
                                        @foreach ($department as $item)
                                            <option value="{{ $item->id }}"{{ $item->id==$client->id ? 'selected': ''}}>{{ $item->dep_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name" class="col-form-label">Address:</label>
                                    <input name="address" value="{{ $client->address }}" type="text" class="form-control @error('address') is-invalid @enderror" id="recipient-name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name" class="col-form-label">State:</label>
                                    <input name="state" value="{{ $client->state }}" type="text" class="form-control @error('state') is-invalid @enderror" id="recipient-name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name" class="col-form-label">Country:</label>
                                    <input required name="country" value="{{ $client->country }}" type="text" class="form-control @error('country') is-invalid @enderror" id="recipient-name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name" class="col-form-label">City:</label>
                                    <input required name="city" value="{{ $client->city }}"  type="text" class="form-control @error('city') is-invalid @enderror" id="recipient-name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name" class="col-form-label">Contact:</label>
                                    <input name="contact" value="{{ $client->contact }}" type="text" class="form-control @error('contact') is-invalid @enderror" id="recipient-name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name" class="col-form-label">Email:</label>
                                    <input name="email" value="{{ $client->email }}" type="email" class="form-control @error('email') is-invalid @enderror" id="recipient-name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name" class="col-form-label">Password:</label>
                                    <input name="password" type="password" class="form-control @error('password') is-invalid @enderror" id="recipient-name">
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-round" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-round">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    {{-- End Edit Client Modal--}}

    @endforeach
