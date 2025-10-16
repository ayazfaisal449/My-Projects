<div class="sidebar" data-color="white" data-active-color="danger">
    <!--
        Tip 1: You can change the color of the sidebar using: data-color=" default | primary | info | success | warning | danger |"
    -->
    <div class="logo">
        <a href="" class="simple-text logo-mini">
            <div class="logo-image-small">
                <img src="{{ asset('assets/img/logo-small.png') }}">
            </div>
            <!-- <p>CT</p> -->
        </a>
        <a href="" class="simple-text logo-normal">
            LOGO
            <!-- <div class="logo-image-big">
              <img src="../assets/img/logo-big.png">
            </div> -->
        </a>
    </div>
    <div class="sidebar-wrapper">
        <div class="user">
            <div class="photo">
                <img src="{{  auth::user()->image ? asset('image/admin/'.auth::user()->image) : asset('image/admin/default.jpg') }}" />
            </div>
            <div class="info">
                <a data-toggle="collapse" href="#collapseExample" class="collapsed">
                    <span>
                        {{ Auth::user()->name }}
                        <b class="caret"></b>
                    </span>
                </a>
                <div class="clearfix"></div>
                <div class="collapse" id="collapseExample">
                    <ul class="nav">
                        <li>
                            <a href="{{route('adminprofile.index')}}">
                                <span class="sidebar-mini-icon">MP</span>
                                <span class="sidebar-normal">Profile</span>
                            </a>
                        </li>

                        <li>
                            <a href=""
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <span class="sidebar-mini-icon">LO</span>
                                <span class="sidebar-normal">Log Out</span>
                            </a>
                        </li>

                        {{-- logout form --}}
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf

                        </form>
                        {{-- logout form end --}}
                    </ul>
                </div>
            </div>
        </div>
        <ul class="nav">
            <li class="">
                <a href="{{ route('admin.index') }}">
                    <i class="nc-icon nc-bank"></i>
                    <p>Dashboard</p>
                </a>
            </li>
            <li class="">
                <a href="{{ route('questionbank.index') }}">
                    <i class="nc-icon nc-box"></i>
                    <p>Question Bank</p>
                </a>
            </li>
            <li class="">
                <a href="{{ route('allresults.index') }}">
                    <i class="nc-icon nc-chart-bar-32"></i>
                    <p>Test Results</p>
                </a>
            </li>
            <li class="">
                <a href="{{ route('team.index') }}">
                    <i class="nc-icon nc-circle-10"></i>
                    <p>Team</p>
                </a>
            </li>

            <li class="">
                <a href="{{ route('client.index') }}">
                    <i class="nc-icon nc-single-02"></i>
                    <p>Clients</p>
                </a>
            </li>

            <li class="">
                <a href="{{ route('reportedquestions.index') }}">
                    <i class="fa fa-exclamation-triangle"></i>
                    <p>Reported Questions</p>
                </a>
            </li>
            <li class="">
                <a href="{{route('subscriptions.index')}}">
                    <i class="nc-icon nc-credit-card"></i>
                    <p>Subscriptions</p>
                </a>
            </li>
{{--            <li class="">--}}
{{--                <a href="">--}}
{{--                    <i class="nc-icon nc-box"></i>--}}
{{--                    <p>Take a Test</p>--}}
{{--                </a>--}}
{{--            </li>--}}

{{--            <li class="">--}}
{{--                <a href="">--}}
{{--                    <i class="nc-icon nc-credit-card"></i>--}}
{{--                    <p>Payment</p>--}}
{{--                </a>--}}
{{--            </li>--}}
            <li class="">
                <a href="{{ route('section.index') }}">
                    <i class="nc-icon nc-single-copy-04"></i>
                    <p>Manage Section</p>
                </a>
            </li>
            <li class="">
                <a href="{{ route('ranks.index') }}">
                    <i class="nc-icon nc-trophy"></i>
                    <p>Manage Ranks </p>
                </a>
            </li>
        </ul>
    </div>
</div>
