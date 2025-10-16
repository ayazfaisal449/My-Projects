  <h5>Doctors</h5>
  <div class="table-responsive">
      <table class="table table-flush" id="doctor-list">
          <thead class="thead-light">
              <tr>
                  <th class="text-dark opacity-9">ID</th>
                  <th class="text-dark opacity-9">DOCTOR NAME</th>
                  <th class="text-dark opacity-9">EMAIL</th>
                  <th class="text-dark opacity-9">TITLE</th>
                  <th class="text-dark opacity-9">DEAPRTMENT</th>
                  <th class="text-dark opacity-9">CONTACT</th>
                  <th class="text-dark opacity-9">ACTION</th>
              </tr>
          </thead>
          <tbody>
              @if ($doctors->isEmpty())
                  <tr>
                      <td colspan="7" class="text-center">No doctors found.</td>
                  </tr>
              @else
                  @foreach ($doctors as $key => $doc)
                      <tr>
                          <td>
                              <h6 class=" my-auto">{{ $key + 1 }}</h6>
                          </td>
                          <td>
                              <div class="d-flex  py-1">
                                  <div>
                                      @if (file_exists(public_path('portal/assets/upload' . $doc->profile_picture) && $doc->profile_picture))
                                          <img src="{{ asset('portal/assets/upload' . $doc->profile_picture) }}') }}"
                                              class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                      @else
                                          <img src="{{ asset('portal/assets/images/user.png') }}"
                                              class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                      @endif
                                  </div>
                                  <div class="d-flex flex-column justify-content-center">
                                      <h6 class="text-dark  mb-0">
                                          {{ $doc->first_name . ' ' . $doc->last_name }}
                                      </h6>
                                  </div>
                              </div>
                          </td>
                          <td class="text-sm">{{ $doc->email }}</td>
                          <td class="text-sm">{{ $doc->doctor->specialty->title }}
                          </td>
                          <td class="text-sm">{{ $doc->doctor->department }}</td>
                          <td class="text-sm">
                              {{ $doc->doctor->phone_number }}
                          </td>
                          <td class="">
                              @php
                                  $encryptedId = encrypt_id($doc->doctor->id);
                              @endphp
                              <a href="{{ route('owner.hospitals.doctor.view', $encryptedId) }}">
                                  <i class="fas fa-eye text-secondary text-lg"></i>
                              </a>
                              <a href="javascript:void(0);" class="delete-doctor" data-id="{{ $encryptedId }}">
                                  <i class="fas fa-trash  text-lg text-secondary"></i>
                              </a>
                          </td>
                      </tr>
                  @endforeach
              @endif


          </tbody>

      </table>
  </div>
