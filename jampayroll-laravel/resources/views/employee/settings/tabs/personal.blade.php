<div class="tab-pane fade show active my-3" id="personal" role="tabpanel" aria-labelledby="home-tab">
   <form id="profileUpdae" action="{{ route('employee.settings.update') }}" method="post" enctype="multipart/form-data">
      @csrf @method('PUT')
      <input type="hidden" name="employee_id" value="{{ $employee->id }}" />
      <div class="row">
         <div class="col-10">
            <h5>Personal Information</h5>
         </div>
         <div class="col-2 text-end">
            <a href="javascript:void" id="edit-personal">
               <span class="avatar avatar-xs text-success bg-light"> <i class="fa fa-edit"></i></span>
            </a>
         </div>
         <div class="col-3">
            <div class="d-flex">
               <label class="form-label mt-2">TRN: </label>
               <div class="input-group input-group-outline edit-personal mx-1 d-none">
                  <input type="text" name="trn" class="form-control w-100 rounded custom-padding" placeholder="11-1111-1111" value="{{ $employee->trn ?? '' }}" />
               </div>
               <label class="form-label mt-2 personal_Info">{{ $employee->trn ?? '' }}</label>
            </div>
         </div>
         <div class="col-7">
            <div class="d-flex justify-content-center">
               <div class="d-flex justify-content-center position-relative">
                  <!-- Hidden file input -->
                  <input type="file" id="imageUpload" accept="image/*" style="display: none;" name="profile_image" />

                  <!-- Image preview -->
                  <img
                     id="defaultImage"
                     class="defaultImage avatar avatar-xl border rounded-circle"
                     src="{{ getProfileImage() }}"
                     alt="Default Image"
                     style="width: 60%; border-radius: 100px; cursor: pointer;"
                     onclick="document.getElementById('imageUpload').click();"
                  />

                  <!-- Upload icon label -->
                  <label for="imageUpload" style="position: absolute; cursor: pointer;">
                     <img src="{{ asset('assets/img/upload_photo.png') }}" class="border rounded-circle opacity-5 mt-4 me-2 edit-personal d-none" />
                  </label>
               </div>
            </div>
         </div>
      </div>
      <div class="row px-1">
         <div class="col-md-4 col-sm-12 px-4">
            <div class="">
               <label class="form-label mt-2 text-bold">First Name</label>
               <div class="input-group input-group-outline edit-personal mx-1 d-none">
                  <input type="text" class="form-control w-100 rounded custom-padding" name="first_name" placeholder="John" value="{{ $employee->first_name ?? '' }}" />
               </div>
               <div class="personal_Info">
                  <label class="form-label mt-2">{{ $employee->first_name ?? '' }}</label>
               </div>
            </div>
         </div>
         <div class="col-md-4 col-sm-12 px-4">
            <div class="">
               <label class="form-label mt-2 text-bold">Last Name</label>
               <div class="input-group input-group-outline edit-personal mx-1 d-none">
                  <input type="text" class="form-control w-100 rounded custom-padding" name="last_name" placeholder="Doe" value="{{ $employee->last_name ?? '' }}" />
               </div>
               <div class="personal_Info">
                  <label class="form-label mt-2">{{ $employee->last_name }}</label>
               </div>
            </div>
         </div>
         <div class="col-md-4 col-sm-12 px-4">
            <div class="">
               <label class="form-label mt-2 text-bold">Email Address</label>
               <div class="input-group input-group-outline edit-personal mx-1 d-none">
                  <input type="text" class="form-control w-100 rounded custom-padding" name="email" placeholder="john@gmail.com" value="{{ $employee->email ?? '' }}" />
               </div>
               <div class="personal_Info">
                  <label class="form-label mt-2">{{ $employee->email ?? '' }}</label>
               </div>
            </div>
         </div>
         <div class="col-md-4 col-sm-12 px-4">
            <div class="">
               <label class="form-label mt-2 text-bold">Date of Birth</label>
               <div class="input-group input-group-outline edit-personal mx-1 d-none">
                  <input type="date" class="form-control w-100 rounded custom-padding" name="dob" placeholder="12-02-1995" value="{{ $employee->dob ?? '' }}" />
               </div>
               <div class="personal_Info">
                  <label class="form-label mt-2">{{ $employee->dob ?? '' }}</label>
               </div>
            </div>
         </div>
         <div class="col-md-4 col-sm-12 px-4">
            <div class="">
               <label class="form-label mt-2 text-bold">Gender</label>
               @php $genders = ['male' => 'Male', 'female' => 'Female']; @endphp
               <div class="input-group input-group-outline edit-personal mx-1 d-none">
                  <select class="form-control w-100 rounded" name="gender">
                     @foreach ($genders as $key => $gender)
                     <option value="{{ $key }}" @selected($employee->gender == $key)>{{ $gender }}</option>
                     @endforeach
                  </select>
               </div>
               <div class="personal_Info">
                  <label class="form-label mt-2">{{ ucfirst($employee->gender) ?? '' }}</label>
               </div>
            </div>
         </div>
         <div class="col-md-4 col-sm-12 px-4">
            <div class="">
               <label class="form-label mt-2 text-bold">Mobile Number</label>
               <div class="input-group input-group-outline edit-personal mx-1 d-none">
                  <input type="number" class="form-control w-100 rounded custom-padding" name="mobile" placeholder="(012) 345 6789" value="{{ $employee->mobile ?? '' }}" />
               </div>
               <div class="personal_Info">
                  <label class="form-label mt-2">{{ $employee->mobile ?? '' }}</label>
               </div>
            </div>
         </div>
         <div class="col-md-4 col-sm-12 px-4">
            <div class="">
               <label class="form-label mt-2 text-bold">Nationality</label>
               <div class="input-group input-group-outline edit-personal mx-1 d-none">
                  <input type="text" class="form-control w-100 rounded custom-padding" name="nationality" placeholder="FIlipinos" value="{{ $employee->nationality ?? '' }}" />
               </div>
               <div class="personal_Info">
                  <label class="form-label mt-2">{{ $employee->nationality ?? '' }}</label>
               </div>
            </div>
         </div>
         <div class="col-md-4 col-sm-12 px-4">
            <div class="">
               <label class="form-label mt-2 text-bold">Marital Status</label>
               @php $maritalStatuses = ['single' => 'Single', 'married' => 'Married']; @endphp
               <div class="input-group input-group-outline edit-personal mx-1 d-none">
                  <select class="form-control w-100 rounded" name="martial_status">
                     @foreach ($maritalStatuses as $key => $maritalStatus)
                     <option value="{{ $key }}" @selected($employee->martial_status == $key)>{{ $maritalStatus }}</option>
                     @endforeach
                  </select>
               </div>
               <div class="personal_Info">
                  <label class="form-label mt-2">{{ ucfirst($employee->martial_status ?? '') }}</label>
               </div>
            </div>
         </div>
         <div class="col-md-4 col-sm-12 px-4">
            <div class="">
               <label class="form-label mt-2 text-bold">Comment</label>
               <div class="input-group input-group-outline edit-personal mx-1 d-none">
                  <input type="text" class="form-control w-100 rounded custom-padding" name="comment" placeholder="Lorem ipsum" value="{{ $employee->comment ?? '' }}" />
               </div>
               <div class="personal_Info">
                  <label class="form-label mt-2">{{ $employee->comment ?? '' }}</label>
               </div>
            </div>
         </div>
         <div class="col-md-4 col-sm-12 px-4">
            <div class="">
               <label class="form-label mt-2 text-bold">NIS ID Number</label>
               <div class="input-group input-group-outline edit-personal mx-1 d-none">
                  <input type="text" class="form-control w-100 rounded custom-padding" name="comment" placeholder="Lorem ipsum" value="{{ $employee->comment ?? '' }}" />
               </div>
               <div class="personal_Info">
                  <label class="form-label mt-2">{{ $employee->nis_id ?? '' }}</label>
               </div>
            </div>
         </div>
         <hr class="horizontal dark my-3" />
         <div class="col-12 px-4">
            <h5>Residential Address</h5>
         </div>

         <div class="col-md-4 col-sm-12 px-4">
            <div class="">
               <label class="form-label mt-2 text-bold">Street Address/District</label>
               <div class="input-group input-group-outline edit-personal mx-1 d-none">
                  <input type="text" class="form-control w-100 rounded custom-padding" name="street_address" placeholder="Enter Address..." value="{{ $employee->address->street_address ?? '' }}" />
               </div>
               <div class="personal_Info">
                  <label class="form-label mt-2">{{ $employee->address->street_address ?? '' }}</label>
               </div>
            </div>
         </div>
         <div class="col-md-4 col-sm-12 px-4">
            <div class="">
               <label class="form-label mt-2 text-bold">City/Town</label>
               <div class="input-group input-group-outline edit-personal mx-1 d-none">
                  <input type="text" class="form-control w-100 rounded custom-padding" name="city" placeholder="Lorem ipsum" value="{{ $employee->address->city ?? '' }}" />
               </div>
               <div class="personal_Info">
                  <label class="form-label mt-2">{{ $employee->address->city ?? '' }}</label>
               </div>
            </div>
         </div>
         <div class="col-md-4 col-sm-12 px-4">
            <div class="">
               <label class="form-label mt-2 text-bold">Post Office</label>
               <div class="input-group input-group-outline edit-personal mx-1 d-none">
                  <input type="text" class="form-control w-100 rounded custom-padding" name="post_office" placeholder="Lorem ipsum" value="{{ $employee->address->post_office ?? '' }}" />
               </div>
               <div class="personal_Info">
                  <label class="form-label mt-2">{{ $employee->address->post_office ?? '' }}</label>
               </div>
            </div>
         </div>
         <div class="col-md-4 col-sm-12 px-4">
            <div class="">
               <label class="form-label mt-2 text-bold">Parish</label>
               <div class="input-group input-group-outline edit-personal mx-1 d-none">
                  <input type="text" class="form-control w-100 rounded custom-padding" name="parish_city" placeholder="Lorem ipsum" value="{{ $employee->address->parish_city ?? '' }}" />
               </div>
               <div class="personal_Info">
                  <label class="form-label mt-2">{{ $employee->address->parish_city ?? '' }}</label>
               </div>
            </div>
         </div>
      </div>
      <div class="row">
         <div class="py-0 my-1 px-3 text-end edit-personal d-none">
            <button type="submit" class="btn btn-sm btn-success border-radius-md green-gradient p-2 px-4">
               Save
            </button>
            <a href="javascript:void(0)" id="cancel-edit" class="btn btn-sm btn-outline-success border-radius-md p-2 px-4">
               Cancel
            </a>
         </div>
      </div>
   </form>
</div>
