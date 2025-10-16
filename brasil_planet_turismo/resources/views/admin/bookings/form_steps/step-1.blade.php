 <div class="card multisteps-form__panel step-1 p-3 border-radius-xl bg-white js-active" data-animation="FadeIn">
     <h6 style="text-align: left">Basic Information</h6>
     <div class="multisteps-form__content">
         <div id="trip-container">
             <div class="row mt-3 d-flex align-items-center trip-item">
                 <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                     <label>Trip Name</label>
                     <input class="multisteps-form__input form-control mb-3" type="text" name="trip_name" placeholder="Trip Name" value="{{ isset($trip) ? $trip->trip_name : '' }}"  required/>
                 </div>
                 <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                     <label>Number of Person</label>
                     <input class="multisteps-form__input form-control mb-3" type="number" name="no_of_persons" placeholder="Number of Person" value="{{ isset($trip) ? $trip->no_of_persons : '' }}"  required/>
                 </div>
                 <input id="trip_id" type="hidden" name="trip_id" value="{{ isset($trip) ? Crypt::encrypt($trip->id) : '' }}">
             </div>
         </div>
         <div class="button-row d-flex mt-4">
             <button class="btn ms-auto mb-0 save-booking-info" style="background-color: #6bbf50; color: white" type="button" data-step="1">Next</button>
         </div>
     </div>
 </div>
