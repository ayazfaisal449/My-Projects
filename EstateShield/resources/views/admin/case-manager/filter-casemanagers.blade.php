<table class="table align-items-center mb-0" id="products-list">
    <thead style="background-color: #F4F6F8;border-radius: 10px !important;">
      <tr>
          <th class="text-xs font-weight-bolder  " style="text-transform: none;">
              <div>
              <div class="d-flex px-3 mb-0  ">
                  <div class="form-check my-auto">
                      <input class="form-check-input customCheckhead" type="checkbox">
                  </div>
                  Name
              </div>
              </div>
          </th>
        <th class="  text-xs font-weight-bolder " style="text-transform: none;">Email</th>
        <th class="text-xs font-weight-bolder " style="text-transform: none;">Contact #</th>
        <th class="text-xs font-weight-bolder " style="text-transform: none;">Assigned Clients</th>
        <th class="text-xs font-weight-bolder  ps-2" style="text-transform: none;">Status</th>
        <th class=" text-xs font-weight-bolder " style="text-transform: none;">Action</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($data as $casemanager)
      <tr>
          <td>
            <div>
              <div class="d-flex px-3 mb-0  ">
                <div class="form-check my-auto">
                  <input class="form-check-input" type="checkbox" id="customCheck1">
                </div>
                <a href="{{route('casemanager.show',encrypt($casemanager->id))}}">
                  <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">{{$casemanager->full_name??''}}</p>
                </a>
              </div>
            </div>
          </td>
         <td class="text-xs text-dark">{{$casemanager->email}}</td>
          <td class="text-xs text-dark">{{$casemanager->contact??'--'}}</td>
          <td class="text-xs text-dark">
            <div class="avatar-group ">
                <a href="javascript:;"
                    class="avatar avatar-lg avatar-xs rounded-circle"
                    data-bs-toggle="tooltip"
                    data-bs-placement="bottom"
                    title="Alexa Tompson">
                    <img alt="Image placeholder"
                        src="{{asset('backend/assets/img/kal-visuals-square.jpg')}}">
                </a>
                <a href="javascript:;"
                    class="avatar avatar-lg avatar-xs rounded-circle"
                    data-bs-toggle="tooltip"
                    data-bs-placement="bottom" title="Romina Hadid">
                    <img alt="Image placeholder"
                        src="{{asset('backend/assets/img/default_icon.png')}}">
                </a>
                <a href="javascript:;"
                    class="avatar avatar-lg avatar-xs rounded-circle"
                    data-bs-toggle="tooltip"
                    data-bs-placement="bottom"
                    title="Alexander Smith">
                    <img alt="Image placeholder"
                        src="{{asset('backend/assets/img/kal-visuals-square.jpg')}}">
                </a>
                <a href="javascript:;"
                    class="avatar avatar-lg avatar-xs rounded-circle"
                    data-bs-toggle="tooltip"
                    data-bs-placement="bottom" title="Martin Doe">
                    <img alt="Image placeholder"
                        src="{{asset('backend/assets/img/default_icon.png')}}">
                </a>
            </div>
          </td>
          @if ($casemanager->status == 1)
          <td class=" text-dark">
              <a href="{{route('update.casemanager.status', $casemanager->id)}}"> <button class="badge border-none badge-success  px-2 py-2"
                   style="border:none;min-width:69px">Active</button></a>
           </td>
           @else
           <td class=" text-dark">
               <a href="{{route('update.casemanager.status', $casemanager->id)}}">  <button class="badge border-none badge-danger px-2 py-2"
                   style="border:none">InActive</button>
               </a>
           </td>
           @endif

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
                      <h6 class="text-xs font-weight-normal my-auto" onclick="editManager(this)" data-edit="{{ $casemanager }}">
                        Edit
                      </h6>
                    </div>
                  </div>
                </li>
                <li>
                  <div class="d-flex align-items-center py-1">
                    <div class="ms-2">
                      <h6 class="text-xs font-weight-normal my-auto">
                    <a href="{{route('casemanager.show', encrypt($casemanager->id))}}"> View</a>
                      </h6>
                    </div>
                  </div>
                </li>

              </ul>
            </div>
            </p>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
