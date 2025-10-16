 <h5>Pharmacies</h5>
 <div class="table-responsive">
     <table class="table table-flush" id="pharmacies-list">
         <thead class="thead-light">
             <tr>
                 <th class="text-dark opacity-9">ID</th>
                 <th class="text-dark opacity-9">PHARMACY NAME</th>
                 <th class="text-dark opacity-9">PHARMACIST NAME</th>
                 <th class="text-dark opacity-9">EMAIL</th>
                 <th class="text-dark opacity-9">LOCATION</th>
             </tr>
         </thead>
         <tbody>
             @foreach ($affiliatedPharmacies as $pkey => $pharm)
                 <tr>
                     <td>
                         <h6 class=" my-auto">{{ $pkey + 1 }}</h6>
                     </td>
                     <td>
                         <div class="d-flex  py-1">
                             <div>
                                 @if (file_exists(public_path('portal/assets/upload' . $pharm->user->profile_picture) && $pharm->user->profile_picture))
                                     <img src="{{ asset('portal/assets/upload' . $pharm->user->profile_picture) }}') }}"
                                         class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                 @else
                                     <img src="{{ asset('portal/assets/images/user.png') }}"
                                         class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                 @endif

                             </div>
                             <div class="d-flex flex-column justify-content-center">
                                 <h6 class="text-dark  mb-0">
                                     {{ $pharm->user->first_name . ' ' . $pharm->user->last_name }}
                                 </h6>
                             </div>
                         </div>
                     </td>
                     <td>
                         <div class="d-flex  py-1">
                             <div>
                                 <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                     class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                             </div>
                             <div class="d-flex flex-column justify-content-center">
                                 <h6 class="text-dark  mb-0">
                                     {{ $pharm->pharmacist }}
                                 </h6>
                             </div>
                         </div>
                     </td>
                     <td class="text-sm">{{ $pharm->user->email }}</td>
                     <td class="text-sm">{{ $pharm->your_location }}</td>
                 </tr>
             @endforeach


         </tbody>

     </table>
 </div>
