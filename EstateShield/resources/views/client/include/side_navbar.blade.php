<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3   bg-white" id="sidenav-main" style="background: white">
    <div class="sidenav-header" style="    height: 6rem;">
        <center>
        <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
      <a class=" m-0" href="#">

        <a href="{{route('frontend.index')}}" target="_blank"><img src="{{asset('backend/assets/img/Logo.png')}}" class="navbar-brand-img h-100" alt="main_logo" style="max-height: 5rem;"></a>
        {{-- <span class="ms-1 font-weight-bold text-dark">My EstateShield</span> --}}
      </a>
    </center>
    </div>
    <hr class="horizontal light mt-0 mb-2">
    <div class="collapse navbar-collapse  w-auto h-auto" id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <li class="nav-item mb-2 mt-0">
          <a data-bs-toggle="collapse" href="#ProfileNav" class="nav-link text-dark" aria-controls="ProfileNav" role="button" aria-expanded="false">
            @if (Auth::user()->image)
            <img src="{{Auth::user()->image}}" class="avatar" alt="profile">
            @else
            <img src="{{asset('/backend/assets/img/default_icon.png')}}" class="avatar">
            @endif
            <span class="nav-link-text ms-2 ps-1">{{Auth::user()->full_name}}</span>
          </a>
          <div class="collapse" id="ProfileNav" style="">
            <ul class="nav ">
              <li class="nav-item">
                <a class="nav-link text-dark " href="{{route('csetting.index')}}">
                  <span class="sidenav-mini-icon"> S </span>
                  <span class="sidenav-normal  ms-3  ps-1"> Settings </span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link text-dark " href="{{route('logout')}}"
                onclick="event.preventDefault();
                document.getElementById('form_id').submit();"
                >
                  <span class="sidenav-mini-icon"> L </span>
                  <span class="sidenav-normal  ms-3  ps-1"> Logout </span>
                </a>
                <form id="form_id" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <!-- Form fields here -->
                </form>
              </li>
            </ul>
          </div>
        </li>
        <hr class="horizontal dark mt-0">
        <li class="nav-item">
          <a href="{{route('client.dashboard')}}" style="" class="nav-link   @if(request()->is('client/dashboard'))  bg-light fw-bolder active @else text-dark @endif " >
            <i class="material-icons-round   float-start" style="">dashboard</i>
            <span class="nav-link-text  px-3 " >Dashboard</span>
          </a>
        </li>
        <li class="nav-item">
            <a href="{{route('editonbordingprocess')}}" class="nav-link  @if(request()->is('client/client/editonboarding'))  bg-light active fw-bolder @else text-dark @endif " >
              <span class="material-symbols-outlined" >
                group_add
              </span>
              <span class="nav-link-text text-dark  px-4  "
                >My Info</span>
            </a>
          </li>
        <li class="nav-item">
          <a href="{{route('ccases.index')}}" class=" nav-link   @if(request()->is('client/ccases'))  bg-light active fw-bolder @elseif(request()->is('client/ccases*'))  bg-light active fw-bolder @else text-dark @endif" >
            <i class="fa fa-balance-scale" aria-hidden="true"></i>
            <span class="nav-link-text  px-3 " >Case Progress</span>
          </a>
        </li>
           <li class="nav-item">
            <a href="{{route('my.task')}}" class="nav-link @if(request()->is('my-task'))  bg-light active fw-bolder  @else text-dark @endif ">
                <span class="material-symbols-outlined">
                  task_alt
                  </span>
              <span class="nav-link-text px-4">My Tasks</span>
            </a>
          </li>
        <li class="nav-item">
            <a href="{{route('csetting.index')}}" class="nav-link @if(request()->is('client/csetting'))  bg-light active fw-bolder @else text-dark @endif ">
                <span class="material-symbols-outlined" >
                    settings
                  </span>
              <span class="nav-link-text text-dark  ps-4 px-2 "
               >Settings</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{route('client.vault.index')}}" class="nav-link @if(request()->is('client/my-vault'))  bg-light active fw-bolder @else text-dark @endif ">
                <span class="" >
                    {{-- gallery_thumbnail --}}
                    <img src="{{ asset('backend/assets/vault.png') }}" alt="" height="24px">
                  </span>
              <span class="nav-link-text text-dark  ps-4 px-2 "
               >My Vault</span>
            </a>
          </li>


      </ul>
    </div>
  </aside>
